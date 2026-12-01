@extends('layouts.app')
@section('title', 'Inventaris Alat')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <h1 class="text-3xl md:text-5xl uppercase">INVENTARIS ALAT</h1>
    @if (auth()->user()->canManage())
        <a href="{{ route('tools.create') }}" class="nb-btn bg-pink text-ink"><span class="iconify" data-icon="lucide:plus"></span> TAMBAH ALAT</a>
    @endif
</div>

<form method="GET" action="{{ route('tools.index') }}" class="mb-6 flex gap-3">
    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama / kode / kategori / lokasi" class="nb-input max-w-md">
    <button class="nb-btn bg-sage text-ink" type="submit">CARI</button>
    @if($search !== '')<a href="{{ route('tools.index') }}" class="nb-btn bg-paper text-ink">RESET</a>@endif
</form>

<div class="overflow-x-auto">
    <table class="nb-table bg-paper">
        <thead><tr><th>KODE</th><th>NAMA</th><th>KATEGORI</th><th>KONDISI</th><th>LOKASI</th><th>STOK</th><th>AKSI</th></tr></thead>
        <tbody>
            @forelse($tools as $tool)
                <tr>
                    <td class="font-extrabold">{{ $tool->code }}</td>
                    <td>{{ $tool->name }}</td>
                    <td>{{ $tool->category ?? '-' }}</td>
                    <td><span class="nb px-2 py-0.5 text-xs uppercase {{ $tool->condition==='baik' ? 'bg-sage' : 'bg-pink' }}">{{ $tool->condition }}</span></td>
                    <td>{{ $tool->location ?? '-' }}</td>
                    <td>{{ $tool->quantity_available }} / {{ $tool->quantity }}</td>
                    <td>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('tools.show', $tool) }}" class="nb-btn !py-1 !px-2 bg-paper text-ink text-xs">DETAIL</a>
                            @if (auth()->user()->canManage())
                                <a href="{{ route('tools.edit', $tool) }}" class="nb-btn !py-1 !px-2 bg-sage text-ink text-xs">EDIT</a>
                                <form method="POST" action="{{ route('tools.destroy', $tool) }}" onsubmit="return confirm('Hapus alat ini?')">
                                    @csrf @method('DELETE')
                                    <button class="nb-btn !py-1 !px-2 bg-dark text-paper text-xs" type="submit">HAPUS</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">Belum ada data alat.@if (auth()->user()->canManage()) <a href="{{ route('tools.create') }}" class="underline">Tambah alat</a>.@endif</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $tools->links() }}</div>
@endsection
