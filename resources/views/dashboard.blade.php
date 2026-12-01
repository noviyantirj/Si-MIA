@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h1 class="text-3xl md:text-5xl uppercase mb-8">DASHBOARD</h1>

<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-10">
    <div class="nb bg-sage shadow-nb p-4"><div class="text-3xl heading">{{ $totalTools }}</div><div class="text-xs uppercase">TOTAL ALAT</div></div>
    <div class="nb bg-paper shadow-nb p-4"><div class="text-3xl heading">{{ $totalUnits }}</div><div class="text-xs uppercase">TOTAL UNIT</div></div>
    <div class="nb bg-pink shadow-nb p-4"><div class="text-3xl heading">{{ $availableUnits }}</div><div class="text-xs uppercase">TERSEDIA</div></div>
    <div class="nb bg-dark text-paper shadow-nb p-4"><div class="text-3xl heading">{{ $borrowedUnits }}</div><div class="text-xs uppercase">DIPINJAM</div></div>
    <div class="nb bg-paper shadow-nb p-4"><div class="text-3xl heading">{{ $overdue }}</div><div class="text-xs uppercase">JATUH TEMPO</div></div>
</div>

<div class="flex flex-wrap gap-4 mb-8">
    @if (auth()->user()->canManage())
        <a href="{{ route('tools.create') }}" class="nb-btn bg-pink text-ink"><span class="iconify" data-icon="lucide:plus"></span> TAMBAH ALAT</a>
    @endif
    <a href="{{ route('borrowings.create') }}" class="nb-btn bg-paper text-ink"><span class="iconify" data-icon="lucide:arrow-left-right"></span> AJUKAN PEMINJAMAN</a>
    <a href="{{ route('tools.index') }}" class="nb-btn bg-sage text-ink"><span class="iconify" data-icon="lucide:package"></span> LIHAT INVENTARIS</a>
</div>

<div class="grid md:grid-cols-2 gap-8">
    <div>
        <h2 class="text-2xl uppercase mb-4">PEMINJAMAN AKTIF</h2>
        @if($activeBorrowings->isEmpty())
            <p class="text-sm">Tidak ada peminjaman aktif.</p>
        @else
            <ul class="space-y-3">
                @foreach($activeBorrowings as $b)
                    <li class="nb bg-paper shadow-nb p-3 text-sm">
                        <div class="font-extrabold">{{ $b->tool?->name ?? 'Alat terhapus' }}</div>
                        <div>{{ $b->borrower_name }} · {{ $b->status }}@if($b->due_at) · tenggat {{ $b->due_at->format('d/m/Y') }}@endif</div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
    <div>
        <h2 class="text-2xl uppercase mb-4">RIWAYAT TERBARU</h2>
        @if($recentBorrowings->isEmpty())
            <p class="text-sm">Belum ada riwayat.</p>
        @else
            <ul class="space-y-3">
                @foreach($recentBorrowings as $b)
                    <li class="nb bg-paper shadow-nb p-3 text-sm">
                        <div class="font-extrabold">{{ $b->tool?->name ?? 'Alat terhapus' }}</div>
                        <div>{{ $b->borrower_name }} · {{ $b->status }} · {{ $b->created_at->format('d/m/Y H:i') }}</div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
@endsection
