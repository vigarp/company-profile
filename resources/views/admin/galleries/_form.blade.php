@csrf
<div class="mb-3">
    <label for="title" class="form-label">Judul Foto</label>
    <input type="text" id="title" name="title" value="{{ old('title', $gallery->title ?? '') }}" class="form-control @error('title') is-invalid @enderror">
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Deskripsi (opsional)</label>
    <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $gallery->description ?? '') }}</textarea>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="image" class="form-label">Gambar {{ isset($gallery) ? '(kosongkan jika tidak diganti)' : '' }}</label>
    <input type="file" id="image" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
    @if (! empty($gallery?->image))
        <div class="mt-2">
            <img src="{{ asset(ltrim($gallery->image, '/')) }}" alt="{{ $gallery->title }}" style="height: 80px;" class="rounded border bg-white p-1">
        </div>
    @endif
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">Batal</a>
</div>
