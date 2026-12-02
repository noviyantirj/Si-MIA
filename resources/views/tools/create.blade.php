@extends('layouts.app')
@section('title', 'Tambah Alat')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-6">
        <div>
            <p class="text-xs font-extrabold uppercase text-[#0284c7] mb-1">Inventaris</p>
            <h1 class="text-3xl md:text-4xl uppercase">Tambah Alat</h1>
        </div>
        <a href="{{ route('tools.index') }}" class="nb-btn bg-paper text-ink text-sm self-start sm:self-auto">
            <span class="iconify" data-icon="lucide:arrow-left"></span> Kembali
        </a>
    </div>

    <div class="grid lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2">
            @include('tools._form', ['tool' => $tool, 'route' => route('tools.store'), 'method' => 'POST', 'submit' => 'Simpan Alat'])
        </div>

        <aside class="space-y-5">
            <div class="nb bg-gradient-to-br from-[#e0f2fe] via-[#eaf8ff] to-[#c9e9f6] p-6 shadow-nb">
                <div class="flex items-center gap-2 mb-4">
                    <span class="w-8 h-8 nb bg-paper rounded-lg flex items-center justify-center shadow-nb">
                        <span class="iconify" data-icon="lucide:lightbulb" style="font-size:0.85rem;"></span>
                    </span>
                    <h2 class="text-base font-extrabold uppercase tracking-tight">Tips Pengisian</h2>
                </div>
                <ul class="space-y-2 text-sm text-[#334155]">
                    <li class="flex gap-2"><span class="text-[#0284c7]">•</span> Kode unik tidak boleh sama dengan alat lain.</li>
                    <li class="flex gap-2"><span class="text-[#0284c7]">•</span> Jumlah tersedia tidak boleh melebihi jumlah total.</li>
                    <li class="flex gap-2"><span class="text-[#0284c7]">•</span> Gunakan nama lokasi yang konsisten (mis. Lab Fisika).</li>
                    <li class="flex gap-2"><span class="text-[#0284c7]">•</span> Isi deskripsi singkat agar mudah dicari.</li>
                </ul>
            </div>

            <div class="nb bg-paper p-6 shadow-nb">
                <div class="flex items-center gap-2 mb-3">
                    <span class="w-8 h-8 nb bg-[#fef3c7] text-[#b45309] rounded-lg flex items-center justify-center shadow-nb">
                        <span class="iconify" data-icon="lucide:wrench" style="font-size:0.85rem;"></span>
                    </span>
                    <h2 class="text-base font-extrabold uppercase tracking-tight">Kondisi Alat</h2>
                </div>
                <ul class="space-y-2 text-sm text-[#475569]">
                    <li><span class="nb bg-[#d1fae5] text-[#047857] px-2 py-0.5 text-[10px] uppercase font-bold mr-2">Baik</span> Siap dipinjam.</li>
                    <li><span class="nb bg-[#fef3c7] text-[#b45309] px-2 py-0.5 text-[10px] uppercase font-bold mr-2">Perbaikan</span> Sedang diperbaiki.</li>
                    <li><span class="nb bg-[#fee2e2] text-[#b91c1c] px-2 py-0.5 text-[10px] uppercase font-bold mr-2">Rusak</span> Tidak dapat dipinjam.</li>
                </ul>
            </div>
        </aside>
    </div>
</div>
@endsection
