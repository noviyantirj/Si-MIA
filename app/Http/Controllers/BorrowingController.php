<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Tool;
use App\Models\User;
use App\Notifications\BorrowingStatusNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class BorrowingController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $status = $request->string('status')->value();

        $borrowings = Borrowing::with(['items.tool', 'user'])
            ->when(! $user->canManage(), fn ($q) => $q->where('user_id', $user->id))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('borrowings.index', [
            'borrowings' => $borrowings,
            'status' => $status,
            'statuses' => Borrowing::STATUSES,
        ]);
    }

    public function create(): View
    {
        return view('borrowings.create', [
            'tools' => Tool::available()->orderBy('name')->get(),
        ]);
    }

    /** Ajukan peminjaman (status: diajukan). Bisa lebih dari satu alat. */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $todayWib = now()->timezone(Borrowing::DISPLAY_TIMEZONE)->toDateString();

        $data = $request->validate([
            'borrower_name' => ['required', 'string', 'max:255'],
            'due_at' => ['nullable', 'date', 'after_or_equal:'.$todayWib],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1', 'max:10'],
            'items.*.tool_id' => ['required', 'integer', 'distinct', 'exists:tools,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ], [
            'items.required' => 'Pilih minimal satu alat.',
            'items.min' => 'Pilih minimal satu alat.',
            'items.max' => 'Maksimal 10 jenis alat dalam satu pengajuan.',
            'items.*.tool_id.distinct' => 'Alat yang sama tidak boleh dipilih dua kali.',
            'items.*.tool_id.exists' => 'Alat tidak ditemukan.',
            'items.*.quantity.min' => 'Jumlah minimal 1.',
        ]);

        $items = collect($data['items'])
            ->map(fn ($item) => [
                'tool_id' => (int) $item['tool_id'],
                'quantity' => (int) $item['quantity'],
            ])
            ->values();

        $tools = Tool::whereIn('id', $items->pluck('tool_id'))->get()->keyBy('id');

        foreach ($items as $item) {
            $tool = $tools->get($item['tool_id']);

            if (! $tool) {
                throw ValidationException::withMessages(['items' => 'Alat tidak ditemukan.']);
            }

            if ($tool->condition !== 'baik' || $tool->quantity_available < $item['quantity']) {
                throw ValidationException::withMessages([
                    'items' => 'Stok '.$tool->name.' tidak mencukupi (tersedia '.$tool->quantity_available.').',
                ]);
            }
        }

        $dueAt = $data['due_at']
            ? Carbon::parse($data['due_at'], Borrowing::DISPLAY_TIMEZONE)->endOfDay()->utc()
            : null;

        $borrowing = DB::transaction(function () use ($data, $items, $user, $dueAt) {
            $first = $items->first();

            $borrowing = Borrowing::create([
                'tool_id' => $first['tool_id'],
                'user_id' => $user->id,
                'borrower_name' => $data['borrower_name'],
                // Diisi sementara; akan diperbarui ke waktu persetujuan admin.
                'borrowed_at' => now(),
                'due_at' => $dueAt,
                'notes' => $data['notes'] ?? null,
                'status' => 'diajukan',
            ]);

            foreach ($items as $item) {
                $borrowing->items()->create($item);
            }

            return $borrowing;
        });

        $borrowing->load('items.tool');
        $this->notifyAdmins($borrowing);

        return redirect()->route('borrowings.index')
            ->with('status', 'Pengajuan peminjaman berhasil dikirim. Tunggu persetujuan admin ya.');
    }

    /** Setujui pengajuan + kurangi stok semua alat (transaksi). */
    public function approve(Borrowing $borrowing): RedirectResponse
    {
        if (in_array($borrowing->status, ['disetujui', 'dipinjam', 'dikembalikan'], true)) {
            return back()->with('status', 'Peminjaman ini sudah diproses.');
        }

        if ($borrowing->status === 'ditolak') {
            return back()->with('error', 'Peminjaman ini sudah ditolak.');
        }

        $borrowing->load('items.tool', 'user');

        if ($borrowing->items->isEmpty()) {
            return back()->with('error', 'Data alat pada peminjaman ini tidak ditemukan.');
        }

        try {
            DB::transaction(function () use ($borrowing) {
                $toolIds = $borrowing->items->pluck('tool_id')->all();
                $tools = Tool::whereIn('id', $toolIds)->lockForUpdate()->get()->keyBy('id');

                foreach ($borrowing->items as $item) {
                    $tool = $tools->get($item->tool_id);

                    if (! $tool || $tool->condition !== 'baik') {
                        throw new RuntimeException('Alat '.($tool?->name ?? '').' tidak dalam kondisi baik.');
                    }

                    if ($tool->quantity_available < $item->quantity) {
                        throw new RuntimeException('Stok '.$tool->name.' tidak mencukupi (tersedia '.$tool->quantity_available.', diminta '.$item->quantity.').');
                    }
                }

                foreach ($borrowing->items as $item) {
                    Tool::whereKey($item->tool_id)->decrement('quantity_available', $item->quantity);
                }

                $borrowing->update([
                    'status' => 'disetujui',
                    'borrowed_at' => now(),
                ]);
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $borrowing->user?->notify(new BorrowingStatusNotification($borrowing, 'disetujui'));

        return back()->with('status', 'Peminjaman disetujui. Stok sudah dikurangi.');
    }

    public function reject(Borrowing $borrowing): RedirectResponse
    {
        if ($borrowing->status !== 'diajukan') {
            return back()->with('error', 'Hanya pengajuan yang masih menunggu persetujuan yang bisa ditolak.');
        }

        $borrowing->load('items.tool');
        $borrowing->update(['status' => 'ditolak']);
        $borrowing->user?->notify(new BorrowingStatusNotification($borrowing, 'ditolak'));

        return back()->with('status', 'Peminjaman ditolak.');
    }

    /** Kembalikan semua alat + kembalikan stok (transaksi). */
    public function returnTool(Borrowing $borrowing): RedirectResponse
    {
        if ($borrowing->status === 'dikembalikan') {
            return back()->with('status', 'Alat sudah dikembalikan.');
        }

        if (! in_array($borrowing->status, ['disetujui', 'dipinjam'], true)) {
            return back()->with('error', 'Peminjaman ini belum disetujui, jadi belum bisa dikembalikan.');
        }

        $borrowing->load('items');

        DB::transaction(function () use ($borrowing) {
            foreach ($borrowing->items as $item) {
                $tool = Tool::whereKey($item->tool_id)->lockForUpdate()->first();

                if ($tool) {
                    $tool->update([
                        'quantity_available' => min($tool->quantity, $tool->quantity_available + $item->quantity),
                    ]);
                }
            }

            $borrowing->update([
                'status' => 'dikembalikan',
                'returned_at' => now(),
            ]);
        });

        return back()->with('status', 'Alat dikembalikan. Stok sudah diperbarui.');
    }

    public function destroy(Borrowing $borrowing): RedirectResponse
    {
        $borrowing->load('items');

        DB::transaction(function () use ($borrowing) {
            // Kalau alat sedang dipinjam, kembalikan stoknya dulu sebelum catatan dihapus.
            if (in_array($borrowing->status, ['disetujui', 'dipinjam'], true)) {
                foreach ($borrowing->items as $item) {
                    $tool = Tool::whereKey($item->tool_id)->lockForUpdate()->first();

                    if ($tool) {
                        $tool->update([
                            'quantity_available' => min($tool->quantity, $tool->quantity_available + $item->quantity),
                        ]);
                    }
                }
            }

            $borrowing->delete();
        });

        return back()->with('status', 'Catatan peminjaman dihapus.');
    }

    private function notifyAdmins(Borrowing $borrowing): void
    {
        User::where('role', 'admin')->get()->each(function (User $admin) use ($borrowing) {
            $admin->notify(new BorrowingStatusNotification($borrowing, 'diajukan'));
        });
    }
}
