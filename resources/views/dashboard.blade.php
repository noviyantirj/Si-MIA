@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 mb-6">
    <div>
        <p class="text-xs font-extrabold uppercase text-[#0284c7] mb-1">Dashboard</p>
        <h1 class="text-3xl md:text-5xl uppercase">Selamat Datang, {{ auth()->user()->displayName() }}</h1>
        <p class="text-sm text-[#64748b] mt-2">Mau meminjam alat apa hari ini?</p>
    </div>
    <div class="flex flex-wrap items-center gap-3">
        @if (auth()->user()->canManage())
            <a href="{{ route('tools.create') }}" class="nb-btn bg-pink text-ink"><span class="iconify" data-icon="lucide:plus"></span> TAMBAH ALAT</a>
        @endif
        <a href="{{ route('borrowings.create') }}" class="nb-btn bg-paper text-ink"><span class="iconify" data-icon="lucide:arrow-left-right"></span> AJUKAN PEMINJAMAN</a>
        <a href="{{ route('tools.index') }}" class="nb-btn bg-sage text-ink"><span class="iconify" data-icon="lucide:package"></span> LIHAT INVENTARIS</a>
    </div>
</div>

<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
    <div class="nb bg-sage shadow-nb p-4"><div class="text-3xl heading">{{ $totalTools }}</div><div class="text-xs uppercase">TOTAL ALAT</div></div>
    <div class="nb bg-paper shadow-nb p-4"><div class="text-3xl heading">{{ $totalUnits }}</div><div class="text-xs uppercase">TOTAL UNIT</div></div>
    <div class="nb bg-pink shadow-nb p-4"><div class="text-3xl heading">{{ $availableUnits }}</div><div class="text-xs uppercase">TERSEDIA</div></div>
    <div class="nb bg-dark text-paper shadow-nb p-4"><div class="text-3xl heading">{{ $borrowedUnits }}</div><div class="text-xs uppercase">DIPINJAM</div></div>
    <div class="nb bg-paper shadow-nb p-4"><div class="text-3xl heading">{{ $overdue }}</div><div class="text-xs uppercase">JATUH TEMPO</div></div>
</div>

<div class="grid md:grid-cols-2 gap-6 items-stretch">
    <section class="nb bg-paper shadow-nb p-5 md:p-6 h-full flex flex-col">
        <div class="flex items-center justify-between gap-3 mb-4 pb-3 border-b border-[#eef2f7]">
            <h2 class="text-xl uppercase">Peminjaman Aktif</h2>
            <span class="nb bg-[#e0f2fe] text-[#0284c7] px-2.5 py-0.5 text-xs font-extrabold">{{ $activeBorrowings->count() }}</span>
        </div>
        @if($activeBorrowings->isEmpty())
            <div class="flex-1 flex items-center justify-center text-sm text-[#64748b] nb border-dashed border-[#dbe3ec] bg-[#f8fafc] p-4 text-center">
                Tidak ada peminjaman aktif.
            </div>
        @else
            <ul class="space-y-3">
                @foreach($activeBorrowings as $b)
                    <li class="nb bg-[#f8fafc] border-[#eef2f7] p-3 text-sm">
                        <div class="font-extrabold">{{ $b->itemsLabel() }}</div>
                        <div class="text-[#64748b]">
                            @if(auth()->user()->canManage()){{ $b->borrower_name }} &middot; @endif
                            {{ $b->statusLabel() }}
                            @if($b->due_at) &middot; tenggat {{ $b->dueAtWib()?->format('d/m/Y') }} WIB @endif
                        </div>
                        <div class="text-[11px] text-[#64748b] mt-1">
                            Pinjam: {{ $b->borrowedAtWib()?->format('d/m/Y H:i') ?? '-' }} WIB
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <section class="nb bg-paper shadow-nb p-5 md:p-6 h-full flex flex-col">
        <div class="flex items-center justify-between gap-3 mb-4 pb-3 border-b border-[#eef2f7]">
            <h2 class="text-xl uppercase">Riwayat Terbaru</h2>
            <span class="nb bg-[#d1fae5] text-[#047857] px-2.5 py-0.5 text-xs font-extrabold">{{ $recentBorrowings->count() }}</span>
        </div>
        @if($recentBorrowings->isEmpty())
            <div class="flex-1 flex items-center justify-center text-sm text-[#64748b] nb border-dashed border-[#dbe3ec] bg-[#f8fafc] p-4 text-center">
                Belum ada riwayat.
            </div>
        @else
            <ul class="space-y-3">
                @foreach($recentBorrowings as $b)
                    <li class="nb bg-[#f8fafc] border-[#eef2f7] p-3 text-sm">
                        <div class="font-extrabold">{{ $b->itemsLabel() }}</div>
                        <div class="text-[#64748b]">
                            @if(auth()->user()->canManage()){{ $b->borrower_name }} &middot; @endif
                            {{ $b->statusLabel() }}
                        </div>
                        <div class="text-[11px] text-[#64748b] mt-1">
                            @if(in_array($b->status, ['disetujui', 'dipinjam', 'dikembalikan'], true))
                                Pinjam: {{ $b->borrowedAtWib()?->format('d/m/Y H:i') ?? '-' }} WIB
                            @else
                                Diajukan: {{ $b->createdAtWib()?->format('d/m/Y H:i') ?? '-' }} WIB
                            @endif
                            &middot;
                            Kembali: {{ $b->returnedAtWib()?->format('d/m/Y H:i') ?? '-' }} WIB
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</div>

@endsection
