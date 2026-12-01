@extends('layouts.app')
@section('title', 'Peminjaman')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <h1 class="text-3xl md:text-5xl uppercase">PEMINJAMAN</h1>
    <a href="{{ route('borrowings.create') }}" class="nb-btn bg-pink text-ink"><span class="iconify" data-icon="lucide:arrow-left-right"></span> AJUKAN PEMINJAMAN</a>
</div>

<form method="GET" action="{{ route('borrowings.index') }}" class="mb-6">
    <select name="status" class="nb-input max-w-xs" onchange="this.form.submit()">
        <option value="">SEMUA STATUS</option>
        @foreach($statuses as $s)
            <option value="{{ $s }}" @selected($status===$s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
</form>

<div class="overflow-x-auto">
    <table class="nb-table bg-paper">
        <thead><tr><th>ALAT</th><th>PEMINJAM</th><th>STATUS</th><th>TENGGAT</th><th>KEMBALI</th><th>AKSI</th></tr></thead>
        <tbody>
            @forelse($borrowings as $b)
                <tr>
                    <td class="font-extrabold">{{ $b->tool?->name ?? 'Alat terhapus' }}</td>
                    <td>{{ $b->borrower_name }}</td>
                    <td><span class="nb px-2 py-0.5 text-xs uppercase bg-sage">{{ $b->status }}</span>@if($b->isOverdue()) <span class="nb bg-pink px-2 py-0.5 text-xs uppercase">TERLAMBAT</span>@endif</td>
                    <td>{{ $b->due_at?->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ $b->returned_at?->format('d/m/Y') ?? '-' }}</td>
                    <td>
                        @if (auth()->user()->canManage())
                            <div class="flex flex-wrap gap-2">
                                @if(in_array($b->status, ['diajukan','disetujui']))
                                    <form method="POST" action="{{ route('borrowings.approve', $b) }}">@csrf @method('PATCH')<button class="nb-btn !py-1 !px-2 bg-pink text-ink text-xs" type="submit">SETUJUI &amp; PINJAM</button></form>
                                    <form method="POST" action="{{ route('borrowings.reject', $b) }}">@csrf @method('PATCH')<button class="nb-btn !py-1 !px-2 bg-paper text-ink text-xs" type="submit">TOLAK</button></form>
                                @endif
                                @if(in_array($b->status, ['dipinjam','disetujui']))
                                    <form method="POST" action="{{ route('borrowings.return', $b) }}">@csrf @method('PATCH')<button class="nb-btn !py-1 !px-2 bg-sage text-ink text-xs" type="submit">KEMBALIKAN</button></form>
                                @endif
                                <form method="POST" action="{{ route('borrowings.destroy', $b) }}" onsubmit="return confirm('Hapus catatan ini?')">@csrf @method('DELETE')<button class="nb-btn !py-1 !px-2 bg-dark text-paper text-xs" type="submit">HAPUS</button></form>
                            </div>
                        @else
                            <span class="text-xs text-ink/60">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Belum ada catatan peminjaman.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $borrowings->links() }}</div>
@endsection
