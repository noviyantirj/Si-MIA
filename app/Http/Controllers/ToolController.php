<?php

namespace App\Http\Controllers;

use App\Models\BorrowingItem;
use App\Models\Tool;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ToolController extends Controller
{
    /** CRUD index + pencarian. */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->value();

        $tools = Tool::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('tools.index', ['tools' => $tools, 'search' => $search]);
    }

    public function create(): View
    {
        return view('tools.create', ['tool' => new Tool(['condition' => 'baik', 'quantity' => 1, 'quantity_available' => 1])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $data['quantity'] = (int) $data['quantity'];
        $data['quantity_available'] = $request->has('quantity_available')
            ? (int) $request->input('quantity_available')
            : $data['quantity'];

        $tool = Tool::create($data);

        return redirect()->route('tools.show', $tool)->with('status', 'Alat berhasil ditambahkan.');
    }

    public function show(Tool $tool): View
    {
        $user = Auth::user();

        // Admin melihat semua riwayat; pengguna hanya riwayat miliknya sendiri.
        $items = BorrowingItem::with(['borrowing.user'])
            ->where('tool_id', $tool->id)
            ->when(! $user->canManage(), fn ($q) => $q->whereHas(
                'borrowing',
                fn ($sub) => $sub->where('user_id', $user->id)
            ))
            ->latest()
            ->take(20)
            ->get();

        return view('tools.show', [
            'tool' => $tool,
            'items' => $items,
        ]);
    }

    public function edit(Tool $tool): View
    {
        return view('tools.edit', ['tool' => $tool]);
    }

    public function update(Request $request, Tool $tool): RedirectResponse
    {
        $data = $this->validated($request, $tool->id);
        $data['quantity'] = (int) $data['quantity'];
        $data['quantity_available'] = (int) $request->input('quantity_available', $data['quantity']);

        $tool->update($data);

        return redirect()->route('tools.show', $tool)->with('status', 'Alat berhasil diperbarui.');
    }

    public function destroy(Tool $tool): RedirectResponse
    {
        if ($tool->borrowingItems()->exists()) {
            return back()->with('error', 'Alat tidak bisa dihapus karena sudah punya riwayat peminjaman. Ubah stok atau kondisinya saja.');
        }

        $tool->delete();

        return redirect()->route('tools.index')->with('status', 'Alat berhasil dihapus.');
    }

    /** Validasi input CRUD. */
    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:100', 'unique:tools,code'.($ignoreId ? ",{$ignoreId}" : '')],
            'category' => ['nullable', 'string', 'max:100'],
            'condition' => ['required', 'string', 'in:'.implode(',', Tool::CONDITIONS)],
            'location' => ['nullable', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:0'],
            'quantity_available' => ['nullable', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);
    }
}
