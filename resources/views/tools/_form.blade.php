<form method="POST" action="{{ $route }}" class="nb bg-paper shadow-nb-lg p-6 md:p-8 max-w-2xl space-y-5">
    @csrf
    @if($method !== 'POST') @method($method) @endif

    <div>
        <label class="block font-extrabold uppercase text-sm mb-1">Nama Alat *</label>
        <input type="text" name="name" value="{{ old('name', $tool->name) }}" class="nb-input" required>
        @error('name')<div class="field-error">{{ $message }}</div>@enderror
    </div>

    <div>
        <label class="block font-extrabold uppercase text-sm mb-1">Kode Unik *</label>
        <input type="text" name="code" value="{{ old('code', $tool->code) }}" class="nb-input" required>
        @error('code')<div class="field-error">{{ $message }}</div>@enderror
    </div>

    <div class="grid md:grid-cols-2 gap-5">
        <div>
            <label class="block font-extrabold uppercase text-sm mb-1">Kategori</label>
            <input type="text" name="category" value="{{ old('category', $tool->category) }}" class="nb-input" placeholder="mis. Mikroskop / Kursi">
            @error('category')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="block font-extrabold uppercase text-sm mb-1">Lokasi</label>
            <input type="text" name="location" value="{{ old('location', $tool->location) }}" class="nb-input" placeholder="mis. Lab Fisika / Gudang RT">
            @error('location')<div class="field-error">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="grid md:grid-cols-3 gap-5">
        <div>
            <label class="block font-extrabold uppercase text-sm mb-1">Kondisi *</label>
            <select name="condition" class="nb-input">
                @foreach(['baik','rusak','perbaikan'] as $c)
                    <option value="{{ $c }}" @selected(old('condition', $tool->condition ?? 'baik')===$c)>{{ ucfirst($c) }}</option>
                @endforeach
            </select>
            @error('condition')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="block font-extrabold uppercase text-sm mb-1">Jumlah Total *</label>
            <input type="number" min="0" name="quantity" value="{{ old('quantity', $tool->quantity ?? 1) }}" class="nb-input" required>
            @error('quantity')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="block font-extrabold uppercase text-sm mb-1">Jumlah Tersedia</label>
            <input type="number" min="0" name="quantity_available" value="{{ old('quantity_available', $tool->quantity_available ?? 1) }}" class="nb-input">
            @error('quantity_available')<div class="field-error">{{ $message }}</div>@enderror
        </div>
    </div>

    <div>
        <label class="block font-extrabold uppercase text-sm mb-1">Deskripsi</label>
        <textarea name="description" rows="3" class="nb-input">{{ old('description', $tool->description) }}</textarea>
        @error('description')<div class="field-error">{{ $message }}</div>@enderror
    </div>

    <div class="flex gap-4">
        <button type="submit" class="nb-btn bg-pink text-ink">{{ $submit }}</button>
        <a href="{{ route('tools.index') }}" class="nb-btn bg-paper text-ink">BATAL</a>
    </div>
</form>
