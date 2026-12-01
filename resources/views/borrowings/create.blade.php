@extends('layouts.app')
@section('title', 'Ajukan Peminjaman')

@section('content')
<h1 class="text-3xl md:text-5xl uppercase mb-8">AJUKAN PEMINJAMAN</h1>

<form method="POST" action="{{ route('borrowings.store') }}" class="nb bg-paper shadow-nb-lg p-6 md:p-8 max-w-2xl space-y-5">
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

    <div>
        <label class="block font-extrabold uppercase text-sm mb-1">Catatan</label>
        <textarea name="notes" rows="3" class="nb-input">{{ old('notes') }}</textarea>
        @error('notes')<div class="field-error">{{ $message }}</div>@enderror
    </div>

    <div class="flex gap-4">
        <button type="submit" class="nb-btn bg-pink text-ink">AJUKAN</button>
        <a href="{{ route('borrowings.index') }}" class="nb-btn bg-paper text-ink">BATAL</a>
    </div>
</form>
@endsection
