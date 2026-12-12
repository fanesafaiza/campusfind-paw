@csrf

<div class="mb-3">
    <label class="form-label">Jenis Laporan</label>
    <select name="type" class="form-select @error('type') is-invalid @enderror">
        <option value="hilang" @selected(old('type', $item->type ?? '') === 'hilang')>Barang Hilang</option>
        <option value="temuan" @selected(old('type', $item->type ?? '') === 'temuan')>Barang Temuan</option>
    </select>
    @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Kategori</label>
    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
        <option value="">-- Pilih kategori --</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $item->category_id ?? '') == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Nama Barang</label>
    <input type="text" name="title" value="{{ old('title', $item->title ?? '') }}" class="form-control @error('title') is-invalid @enderror">
    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi / Ciri-ciri</label>
    <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $item->description ?? '') }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Lokasi</label>
    <input type="text" name="location" value="{{ old('location', $item->location ?? '') }}" class="form-control @error('location') is-invalid @enderror">
    @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Tanggal Kejadian</label>
    <input type="date" name="date_occurred" value="{{ old('date_occurred', isset($item) ? \Carbon\Carbon::parse($item->date_occurred)->format('Y-m-d') : '') }}" class="form-control @error('date_occurred') is-invalid @enderror">
    @error('date_occurred') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Foto Barang (maks 2 MB)</label>
    @if (isset($item) && $item->image_path)
        <div class="mb-2">
            <img src="{{ asset('storage/' . $item->image_path) }}" style="height:120px" class="rounded">
            <small class="d-block text-muted">Pilih file baru untuk mengganti foto.</small>
        </div>
    @endif
    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>