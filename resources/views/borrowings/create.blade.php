@extends('layouts.app')
@section('title', 'Ajukan Peminjaman')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-6">
        <div>
            <p class="text-xs font-extrabold uppercase text-[#0284c7] mb-1">Peminjaman</p>
            <h1 class="text-3xl md:text-4xl uppercase">Ajukan Peminjaman</h1>
            <p class="text-sm text-[#64748b] mt-2">Pilih satu atau beberapa alat. Pengajuan akan menunggu persetujuan admin.</p>
        </div>
        <a href="{{ route('borrowings.index') }}" class="nb-btn bg-paper text-ink text-sm self-start sm:self-auto">
            <span class="iconify" data-icon="lucide:arrow-left"></span> Kembali
        </a>
    </div>

    <div class="grid lg:grid-cols-3 gap-6 items-start">
        {{-- Form --}}
        <form method="POST" action="{{ route('borrowings.store') }}" class="lg:col-span-2 nb bg-paper shadow-nb-lg p-6 md:p-8 space-y-5" id="borrow-form">
            @csrf

            @if ($errors->any())
                <div class="nb bg-[#fecaca] p-3 text-sm font-extrabold" role="alert">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-3">
                    <div>
                        <label class="block font-extrabold uppercase text-sm">Daftar Alat *</label>
                        <p class="text-xs text-[#64748b] mt-1">Hanya alat yang tersedia dan kondisinya baik yang bisa diajukan.</p>
                    </div>
                    <button type="button" id="add-item" class="nb-btn bg-sage text-ink text-xs !py-2 !px-3 self-start">
                        <span class="iconify" data-icon="lucide:plus"></span> Tambah Alat
                    </button>
                </div>

                @php
                    $oldItems = old('items', [['tool_id' => request('tool_id'), 'quantity' => 1]]);

                    if (! is_array($oldItems) || count($oldItems) === 0) {
                        $oldItems = [['tool_id' => '', 'quantity' => 1]];
                    }

                    $nextIndex = 0;
                    foreach (array_keys($oldItems) as $key) {
                        if (is_numeric($key)) {
                            $nextIndex = max($nextIndex, (int) $key + 1);
                        }
                    }
                @endphp

                <div id="items" class="space-y-3">
                    @foreach($oldItems as $index => $row)
                        <div class="item-row nb border-[#e2e8f0] bg-[#f8fafc] p-3" data-item-row>
                            <div class="grid sm:grid-cols-[1fr_7rem_auto] gap-3 items-end">
                                <div>
                                    <label class="block text-xs font-extrabold uppercase mb-1">Alat</label>
                                    <select name="items[{{ $index }}][tool_id]" class="nb-input" required data-tool-select>
                                        <option value="">Pilih alat tersedia</option>
                                        @foreach($tools as $tool)
                                            <option value="{{ $tool->id }}" data-stock="{{ $tool->quantity_available }}" @selected((string) ($row['tool_id'] ?? '') === (string) $tool->id)>
                                                {{ $tool->name }} ({{ $tool->code }}) &mdash; tersedia {{ $tool->quantity_available }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-extrabold uppercase mb-1">Jumlah</label>
                                    <input type="number" name="items[{{ $index }}][quantity]" value="{{ $row['quantity'] ?? 1 }}" min="1" max="99" class="nb-input" required data-qty-input>
                                    <p class="text-[10px] text-[#64748b] mt-1">Maks. <span data-stock-label>-</span></p>
                                </div>
                                <button type="button" class="nb-btn bg-paper text-ink text-xs !py-2 !px-3" data-remove-item>
                                    <span class="iconify" data-icon="lucide:trash-2"></span> Hapus
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="block font-extrabold uppercase text-sm mb-1">Nama Peminjam *</label>
                    <input type="text" name="borrower_name" value="{{ old('borrower_name', auth()->user()->displayName()) }}" class="nb-input" required placeholder="Nama guru / siswa / warga">
                </div>

                <div>
                    <label class="block font-extrabold uppercase text-sm mb-1">Tenggat Kembali</label>
                    <input type="date" name="due_at" value="{{ old('due_at') }}" class="nb-input" min="{{ now()->timezone('Asia/Jakarta')->toDateString() }}">
                </div>
            </div>

            <div>
                <label class="block font-extrabold uppercase text-sm mb-1">Catatan</label>
                <textarea name="notes" rows="4" class="nb-input" placeholder="Keperluan peminjaman, kondisi alat, dll. (opsional)">{{ old('notes') }}</textarea>
            </div>

            <div class="flex flex-wrap items-center gap-3 pt-2 border-t border-[#e2e8f0]">
                <button type="submit" class="nb-btn bg-pink text-ink">
                    <span class="iconify" data-icon="lucide:send"></span> Ajukan Peminjaman
                </button>
                <a href="{{ route('borrowings.index') }}" class="nb-btn bg-paper text-ink">Batal</a>
                <span class="text-xs text-[#64748b]">Status awal: menunggu persetujuan admin.</span>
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
                        <span>Pilih satu atau beberapa alat yang masih <strong>tersedia</strong>.</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="w-5 h-5 shrink-0 nb bg-paper rounded-md flex items-center justify-center text-[10px] font-extrabold">2</span>
                        <span>Isi jumlah, nama peminjam, dan tenggat kembali.</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="w-5 h-5 shrink-0 nb bg-paper rounded-md flex items-center justify-center text-[10px] font-extrabold">3</span>
                        <span>Ajukan, lalu tunggu persetujuan admin. Kamu akan mendapat notifikasi.</span>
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
                    <li class="flex gap-2"><span class="text-[#0284c7]">&bull;</span> Hanya alat tersedia yang bisa diajukan.</li>
                    <li class="flex gap-2"><span class="text-[#0284c7]">&bull;</span> Stok berkurang saat disetujui admin.</li>
                    <li class="flex gap-2"><span class="text-[#0284c7]">&bull;</span> Alat dikembalikan sesuai tenggat.</li>
                    <li class="flex gap-2"><span class="text-[#0284c7]">&bull;</span> Pengguna tidak bisa menyetujui sendiri.</li>
                </ul>
            </div>
        </aside>
    </div>
</div>

<template id="item-template">
    <div class="item-row nb border-[#e2e8f0] bg-[#f8fafc] p-3" data-item-row>
        <div class="grid sm:grid-cols-[1fr_7rem_auto] gap-3 items-end">
            <div>
                <label class="block text-xs font-extrabold uppercase mb-1">Alat</label>
                <select name="items[__INDEX__][tool_id]" class="nb-input" required data-tool-select>
                    <option value="">Pilih alat tersedia</option>
                    @foreach($tools as $tool)
                        <option value="{{ $tool->id }}" data-stock="{{ $tool->quantity_available }}">
                            {{ $tool->name }} ({{ $tool->code }}) &mdash; tersedia {{ $tool->quantity_available }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-extrabold uppercase mb-1">Jumlah</label>
                <input type="number" name="items[__INDEX__][quantity]" value="1" min="1" max="99" class="nb-input" required data-qty-input>
                <p class="text-[10px] text-[#64748b] mt-1">Maks. <span data-stock-label>-</span></p>
            </div>
            <button type="button" class="nb-btn bg-paper text-ink text-xs !py-2 !px-3" data-remove-item>
                <span class="iconify" data-icon="lucide:trash-2"></span> Hapus
            </button>
        </div>
    </div>
</template>

<script>
(function () {
    var items = document.getElementById('items');
    var template = document.getElementById('item-template');
    var addButton = document.getElementById('add-item');

    if (!items || !template || !addButton) return;

    var nextIndex = {{ $nextIndex }};

    function updateStock(row) {
        var select = row.querySelector('[data-tool-select]');
        var qty = row.querySelector('[data-qty-input]');
        var label = row.querySelector('[data-stock-label]');
        if (!select || !qty) return;

        var option = select.options[select.selectedIndex];
        var stock = option ? parseInt(option.getAttribute('data-stock') || '0', 10) : 0;

        if (stock > 0) {
            qty.max = String(stock);
            if (parseInt(qty.value || '1', 10) > stock) qty.value = String(stock);
            if (label) label.textContent = stock + ' unit';
        } else {
            qty.max = '99';
            if (label) label.textContent = '-';
        }
    }

    function bind(row) {
        var select = row.querySelector('[data-tool-select]');
        if (select) select.addEventListener('change', function () { updateStock(row); });

        var remove = row.querySelector('[data-remove-item]');
        if (remove) {
            remove.addEventListener('click', function () {
                var rows = items.querySelectorAll('[data-item-row]');
                if (rows.length > 1) {
                    row.remove();
                } else {
                    var s = row.querySelector('[data-tool-select]');
                    var q = row.querySelector('[data-qty-input]');
                    if (s) s.value = '';
                    if (q) q.value = '1';
                    updateStock(row);
                }
            });
        }

        updateStock(row);
    }

    items.querySelectorAll('[data-item-row]').forEach(bind);

    addButton.addEventListener('click', function () {
        var html = template.innerHTML.replace(/__INDEX__/g, String(nextIndex++));
        var wrapper = document.createElement('div');
        wrapper.innerHTML = html.trim();

        var row = wrapper.firstElementChild;
        if (!row) return;

        items.appendChild(row);
        bind(row);

        var select = row.querySelector('[data-tool-select]');
        if (select) select.focus();
    });
})();
</script>
@endsection
