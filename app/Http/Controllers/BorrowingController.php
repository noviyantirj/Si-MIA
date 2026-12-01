<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Tool;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->value();

        $borrowings = Borrowing::with('tool')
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
        return view('borrowings.create', ['tools' => Tool::available()->orderBy('name')->get()]);
    }

    /** Ajukan peminjaman (status: diajukan). */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tool_id' => ['required', 'exists:tools,id'],
            'borrower_name' => ['required', 'string', 'max:255'],
            'due_at' => ['nullable', 'date', 'after_or_equal:today'],
            'notes' => ['nullable', 'string'],
        ]);

        $borrowing = Borrowing::create([
            'tool_id' => $data['tool_id'],
            'user_id' => Auth::id(),
            'borrower_name' => $data['borrower_name'],
            'borrowed_at' => now(),
            'due_at' => $data['due_at'] ?? null,
            'notes' => $data['notes'] ?? null,
            'status' => 'diajukan',
        ]);

        return redirect()->route('borrowings.index')->with('status', 'Permintaan peminjaman diajukan.');
    }

    /** Setujui + tandai dipinjam + kurangi stok (transaksi). */
    public function approve(Borrowing $borrowing): RedirectResponse
    {
        DB::transaction(function () use ($borrowing) {
            $tool = $borrowing->tool()->lockForUpdate()->first();

            if ($borrowing->status === 'dipinjam' || $borrowing->status === 'dikembalikan') {
                return;
            }

            if ($tool && $tool->quantity_available <= 0) {
                $borrowing->update(['status' => 'ditolak', 'notes' => trim(($borrowing->notes ?? '') . ' Stok habis.')]);
                return;
            }

            $borrowing->update(['status' => 'dipinjam', 'borrowed_at' => $borrowing->borrowed_at ?? now()]);
            $tool?->decrement('quantity_available');
        });

        return back()->with('status', 'Peminjaman disetujui & ditandai dipinjam.');
    }

    public function reject(Borrowing $borrowing): RedirectResponse
    {
        $borrowing->update(['status' => 'ditolak']);

        return back()->with('status', 'Peminjaman ditolak.');
    }

    /** Kembalikan alat + kembalikan stok (transaksi). */
    public function returnTool(Borrowing $borrowing): RedirectResponse
    {
        DB::transaction(function () use ($borrowing) {
            if ($borrowing->status === 'dikembalikan') {
                return;
            }

            $wasBorrowed = $borrowing->status === 'dipinjam' || $borrowing->status === 'disetujui';

            $borrowing->update(['status' => 'dikembalikan', 'returned_at' => now()]);

            if ($wasBorrowed) {
                $borrowing->tool()->lockForUpdate()->first()?->increment('quantity_available');
            }
        });

        return back()->with('status', 'Alat dikembalikan, stok diperbarui.');
    }

    public function destroy(Borrowing $borrowing): RedirectResponse
    {
        $borrowing->delete();

        return back()->with('status', 'Catatan peminjaman dihapus.');
    }
}
