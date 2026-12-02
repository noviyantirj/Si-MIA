@extends('layouts.app')
@section('title', 'Ajukan Peminjaman')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-6">
        <div>
            <p class="text-xs font-extrabold uppercase text-[#0284c7] mb-1">Peminjaman</p>
            <h1 class="text-3xl md:text-4xl uppercase">Ajukan Peminjaman</h1>
        </div>
        <a href="{{ route('borrowings.index') }}" class="nb-btn bg-paper text-ink text-sm self-start sm:self-auto">
            <span class="iconify" data-icon="lucide:arrow-left"></span> Kembali
        </a>
    </div>

    <div class="grid lg:grid-cols-3 gap-6 items-start">
        {{-- Form --}}
        <form method="POST" action="{{ route('borrowings.store') }}" class="lg:col-span-2 nb bg-paper shadow-nb-lg p-6 md:p-8 space-y-5">
            @csrf

            <div>
                <label class="block font-extrabold uppercase text-sm mb-1">Alat *</label>
                <select name="tool_id" class="nb-input" required>
                    <option value="">Pilih alat tersedia</option>
                    @foreach($tools as $tool)
                        <option value="{{ $tool->id }}" @selected((string) request('tool_id')===(string) $tool->id || old('tool_id')==$tool->id)>
                            {{ $tool->name }} ({{ $tool->code }}) — tersedia {{ $tool->quantity_available }}
                        </option>
                    @endforeach
                </select>
                @error('tool_id')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="block font-extrabold uppercase text-sm mb-1">Nama Peminjam *</label>
                    <input type="text" name="borrower_name" value="{{ old('borrower_name') }}" class="nb-input" required placeholder="Nama guru / siswa / warga">
                    @error('borrower_name')<div class="field-error">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label class="block font-extrabold uppercase text-sm mb-1">Tenggat Kembali</label>
                    <input type="date" name="due_at" value="{{ old('due_at') }}" class="nb-input" min="{{ now()->toDateString() }}">
                    @error('due_at')<div class="field-error">{{ $message }}</div>@enderror
                </div>
            </div>

            <div>
                <label class="block font-extrabold uppercase text-sm mb-1">Catatan</label>
                <textarea name="notes" rows="4" class="nb-input" placeholder="Keperluan peminjaman, kondisi alat, dll. (opsional)">{{ old('notes') }}</textarea>
                @error('notes')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="flex flex-wrap gap-3 pt-2 border-t border-[#e2e8f0]">
                <button type="submit" class="nb-btn bg-pink text-ink">
                    <span class="iconify" data-icon="lucide:send"></span> Ajukan
                </button>
                <a href="{{ route('borrowings.index') }}" class="nb-btn bg-paper text-ink">Batal</a>
            </div>
        </form>

        {{-- Sidebar --}}
        <aside class="space-y-5">
            <div class="nb bg-gradient-to-br from-[#e0f2fe] via-[#eaf8ff] to-[#c9e9f6] p-6 shadow-nb">
                <div class="flex items-center gap-2 mb-4">
                    <span class="w-8 h-8 nb bg-paper rounded-lg flex items-center justify-center shadow-nb">
                        <span class="iconify" data-icon="lucide:list-checks" style="font-size:0.85rem;"></span>
                    </span>
                    <h2 class="text-base font-extrabold uppercase tracking-tight">Langkah Pengajuan</h2>
                </div>
                <ol class="space-y-3 text-sm">
                    <li class="flex gap-3">
                        <span class="w-5 h-5 shrink-0 nb bg-paper rounded-md flex items-center justify-center text-[10px] font-extrabold">1</span>
                        <span>Pilih alat yang masih <strong>tersedia</strong>.</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="w-5 h-5 shrink-0 nb bg-paper rounded-md flex items-center justify-center text-[10px] font-extrabold">2</span>
                        <span>Isi nama peminjam dan tenggat kembali.</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="w-5 h-5 shrink-0 nb bg-paper rounded-md flex items-center justify-center text-[10px] font-extrabold">3</span>
                        <span>Ajukan, lalu tunggu persetujuan petugas.</span>
                    </li>
                </ol>
            </div>

            <div class="nb bg-paper p-6 shadow-nb">
                <div class="flex items-center gap-2 mb-3">
                    <span class="w-8 h-8 nb bg-[#fef3c7] text-[#b45309] rounded-lg flex items-center justify-center shadow-nb">
                        <span class="iconify" data-icon="lucide:info" style="font-size:0.85rem;"></span>
                    </span>
                    <h2 class="text-base font-extrabold uppercase tracking-tight">Ketentuan</h2>
                </div>
                <ul class="space-y-2 text-sm text-[#475569]">
                    <li class="flex gap-2"><span class="text-[#0284c7]">•</span> Alat dikembalikan sesuai tenggat.</li>
                    <li class="flex gap-2"><span class="text-[#0284c7]">•</span> Stok berkurang otomatis saat disetujui.</li>
                    <li class="flex gap-2"><span class="text-[#0284c7]">•</span> Keterlambatan ditandai pada daftar peminjaman.</li>
                </ul>
            </div>
        </aside>
    </div>
</div>
@endsection
