@extends('layouts.app')
@section('title', 'Edit Alat')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-6">
        <div>
            <p class="text-xs font-extrabold uppercase text-[#0284c7] mb-1">Inventaris</p>
            <h1 class="text-3xl md:text-4xl uppercase">Edit Alat</h1>
        </div>
        <a href="{{ route('tools.index') }}" class="nb-btn bg-paper text-ink text-sm self-start sm:self-auto">
            <span class="iconify" data-icon="lucide:arrow-left"></span> Kembali
        </a>
    </div>

    <div class="grid lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2">
            @include('tools._form', ['tool' => $tool, 'route' => route('tools.update', $tool), 'method' => 'PUT', 'submit' => 'Perbarui Alat'])
        </div>

        <aside class="space-y-5">
            <div class="nb bg-gradient-to-br from-[#e0f2fe] via-[#eaf8ff] to-[#c9e9f6] p-6 shadow-nb">
                <div class="flex items-center gap-2 mb-4">
                    <span class="w-8 h-8 nb bg-paper rounded-lg flex items-center justify-center shadow-nb">
                        <span class="iconify" data-icon="lucide:info" style="font-size:0.85rem;"></span>
                    </span>
                    <h2 class="text-base font-extrabold uppercase tracking-tight">Sedang Diedit</h2>
                </div>
                <div class="space-y-1 text-sm">
                    <div class="font-extrabold uppercase text-ink">{{ $tool->name }}</div>
                    <div class="text-[#64748b]">{{ $tool->code }}</div>
                    <div class="text-[#64748b]">{{ $tool->location ?? 'Lokasi belum diisi' }}</div>
                </div>
            </div>

            <div class="nb bg-paper p-6 shadow-nb">
                <div class="flex items-center gap-2 mb-3">
                    <span class="w-8 h-8 nb bg-[#fef3c7] text-[#b45309] rounded-lg flex items-center justify-center shadow-nb">
                        <span class="iconify" data-icon="lucide:history" style="font-size:0.85rem;"></span>
                    </span>
                    <h2 class="text-base font-extrabold uppercase tracking-tight">Catatan</h2>
                </div>
                <p class="text-sm text-[#475569]">Perubahan stok dan kondisi langsung memengaruhi ketersediaan alat di halaman peminjaman.</p>
            </div>
        </aside>
    </div>
</div>
@endsection
