@extends('layouts.app')
@section('title', 'Peminjaman')

@section('content')
@php
    $isManager = auth()->user()->canManage();
@endphp

<div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-6">
    <div>
        <p class="text-xs font-extrabold uppercase text-[#0284c7] mb-1">Peminjaman</p>
        <h1 class="text-3xl md:text-5xl uppercase">{{ $isManager ? 'Kelola Peminjaman' : 'Peminjaman Saya' }}</h1>
        <p class="text-sm text-[#64748b] mt-2">
            {{ $isManager
                ? 'Setujui, tolak, atau tandai pengembalian alat.'
                : 'Ajukan peminjaman dan pantau status persetujuannya di sini.' }}
        </p>
    </div>
    <a href="{{ route('borrowings.create') }}" class="nb-btn bg-pink text-ink self-start md:self-auto">
        <span class="iconify" data-icon="lucide:arrow-left-right"></span> AJUKAN PEMINJAMAN
    </a>
</div>

<form method="GET" action="{{ route('borrowings.index') }}" class="mb-6">
    <select name="status" class="nb-input max-w-xs" onchange="this.form.submit()">
        <option value="">SEMUA STATUS</option>
        @foreach($statuses as $s)
            <option value="{{ $s }}" @selected($status === $s)>{{ \App\Models\Borrowing::STATUS_LABELS[$s] ?? ucfirst($s) }}</option>
        @endforeach
    </select>
</form>

<div class="overflow-x-auto">
    <table class="nb-table bg-paper">
        <thead>
            <tr>
                <th>ALAT</th>
                @if($isManager)<th>PEMINJAM</th>@endif
                <th>STATUS</th>
                <th>PINJAM (WIB)</th>
                <th>TENGGAT</th>
                <th>KEMBALI (WIB)</th>
                @if($isManager)<th>AKSI</th>@endif
            </tr>
        </thead>
        <tbody>
            @forelse($borrowings as $b)
                <tr>
                    <td class="font-extrabold min-w-[13rem]">
                        @forelse($b->items as $item)
                            <div>
                                {{ $item->tool?->name ?? 'Alat terhapus' }}
                                <span class="text-xs font-semibold text-[#64748b]">({{ $item->quantity }}x)</span>
                            </div>
                        @empty
                            {{ $b->tool?->name ?? 'Alat terhapus' }}
                        @endforelse
                    </td>
                    @if($isManager)<td>{{ $b->borrower_name }}</td>@endif
                    <td>
                        <span class="nb px-2 py-0.5 text-xs uppercase {{ $b->status === 'ditolak' ? 'bg-pink' : ($b->status === 'diajukan' ? 'bg-[#fef3c7]' : 'bg-sage') }}">
                            {{ $b->statusLabel() }}
                        </span>
                        @if($b->isOverdue())
                            <span class="nb bg-pink px-2 py-0.5 text-xs uppercase">TERLAMBAT</span>
                        @endif
                    </td>
                    <td class="whitespace-nowrap">
                        @if(in_array($b->status, ['disetujui', 'dipinjam', 'dikembalikan'], true))
                            {{ $b->borrowedAtWib()?->format('d/m/Y H:i') ?? '-' }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="whitespace-nowrap">{{ $b->dueAtWib()?->format('d/m/Y') ?? '-' }}</td>
                    <td class="whitespace-nowrap">{{ $b->returnedAtWib()?->format('d/m/Y H:i') ?? '-' }}</td>
                    @if($isManager)
                        <td>
                            <div class="flex flex-wrap gap-2">
                                @if($b->status === 'diajukan')
                                    <form method="POST" action="{{ route('borrowings.approve', $b) }}">
                                        @csrf @method('PATCH')
                                        <button class="nb-btn !py-1 !px-2 bg-pink text-ink text-xs" type="submit">SETUJUI</button>
                                    </form>
                                    <form method="POST" action="{{ route('borrowings.reject', $b) }}">
                                        @csrf @method('PATCH')
                                        <button class="nb-btn !py-1 !px-2 bg-paper text-ink text-xs" type="submit">TOLAK</button>
                                    </form>
                                @endif

                                @if(in_array($b->status, ['disetujui', 'dipinjam'], true))
                                    <form method="POST" action="{{ route('borrowings.return', $b) }}">
                                        @csrf @method('PATCH')
                                        <button class="nb-btn !py-1 !px-2 bg-sage text-ink text-xs" type="submit">KEMBALIKAN</button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('borrowings.destroy', $b) }}" onsubmit="return confirm('Hapus catatan ini?')">
                                    @csrf @method('DELETE')
                                    <button class="nb-btn !py-1 !px-2 bg-dark text-paper text-xs" type="submit">HAPUS</button>
                                </form>
                            </div>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $isManager ? 7 : 5 }}" class="text-center">
                        Belum ada catatan peminjaman.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $borrowings->links() }}</div>

@if(! $isManager)
    <p class="text-xs text-[#64748b] mt-4">
        Hanya admin yang dapat menyetujui atau mengubah status peminjaman. Kamu akan mendapat notifikasi saat pengajuan disetujui.
    </p>
@endif
@endsection
