@extends('layouts.app')
@section('title', $tool->name)

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <p class="text-xs font-extrabold uppercase">KODE {{ $tool->code }}</p>
        <h1 class="text-3xl md:text-5xl uppercase">{{ $tool->name }}</h1>
    </div>
    <div class="flex gap-3">
        @if (auth()->user()->canManage())
            <a href="{{ route('tools.edit', $tool) }}" class="nb-btn bg-sage text-ink">EDIT</a>
        @endif
        <a href="{{ route('tools.index') }}" class="nb-btn bg-paper text-ink">KEMBALI</a>
    </div>
</div>

<div class="grid md:grid-cols-2 gap-6 mb-8">
    <div class="nb bg-paper shadow-nb p-6 space-y-2 text-sm">
        <div><strong>Kategori:</strong> {{ $tool->category ?? '-' }}</div>
        <div><strong>Kondisi:</strong> {{ ucfirst($tool->condition) }}</div>
        <div><strong>Lokasi:</strong> {{ $tool->location ?? '-' }}</div>
        <div><strong>Stok:</strong> {{ $tool->quantity_available }} tersedia / {{ $tool->quantity }} total</div>
        @if($tool->description)<div><strong>Deskripsi:</strong> {{ $tool->description }}</div>@endif
    </div>
    <div class="nb bg-pink shadow-nb p-6 flex flex-col justify-center items-start">
        <h2 class="text-xl uppercase mb-3">AJUKAN PEMINJAMAN</h2>
        @if($tool->isAvailable())
            <p class="text-sm mb-4">Ajukan alat ini sekarang, lalu tunggu persetujuan admin.</p>
            <a href="{{ route('borrowings.create', ['tool_id' => $tool->id]) }}" class="nb-btn bg-dark text-paper">AJUKAN PEMINJAMAN</a>
        @else
            <p class="text-sm">Stok habis atau alat tidak dalam kondisi baik, jadi belum bisa diajukan.</p>
        @endif
    </div>
</div>

<h2 class="text-2xl uppercase mb-4">{{ auth()->user()->canManage() ? 'RIWAYAT PEMINJAMAN' : 'RIWAYAT PEMINJAMAN SAYA' }}</h2>
@if($items->isEmpty())
    <p class="text-sm">Belum ada riwayat peminjaman.</p>
@else
    <div class="overflow-x-auto">
        <table class="nb-table bg-paper">
            <thead>
                <tr>
                    <th>PEMINJAM</th>
                    <th>JUMLAH</th>
                    <th>STATUS</th>
                    <th>PINJAM (WIB)</th>
                    <th>TENGGAT</th>
                    <th>KEMBALI (WIB)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    <tr>
                        <td>{{ $item->borrowing?->borrower_name ?? '-' }}</td>
                        <td>{{ $item->quantity }}x</td>
                        <td>
                            {{ $item->borrowing?->statusLabel() ?? '-' }}
                            @if($item->borrowing?->isOverdue())
                                <span class="nb bg-pink px-2 py-0.5 text-xs uppercase">TERLAMBAT</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap">{{ $item->borrowing?->borrowedAtWib()?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td class="whitespace-nowrap">{{ $item->borrowing?->dueAtWib()?->format('d/m/Y') ?? '-' }}</td>
                        <td class="whitespace-nowrap">{{ $item->borrowing?->returnedAtWib()?->format('d/m/Y H:i') ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
