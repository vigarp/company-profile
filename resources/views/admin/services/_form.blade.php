@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label for="title" class="form-label">Judul Layanan</label>
        <input type="text" id="title" name="title" value="{{ old('title', $service->title ?? '') }}" class="form-control @error('title') is-invalid @enderror">
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="category" class="form-label">Kategori</label>
        <select id="category" name="category" class="form-select @error('category') is-invalid @enderror">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" @selected(old('category', $service->category ?? '') === $category)>{{ $category }}</option>
            @endforeach
        </select>
        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="technologies" class="form-label">Teknologi (opsional)</label>
        <input type="text" id="technologies" name="technologies" value="{{ old('technologies', $service->technologies ?? '') }}" placeholder="Contoh: Laravel, Vue.js, MySQL" class="form-control @error('technologies') is-invalid @enderror">
        @error('technologies')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-3">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(old('status', $service->status ?? 'Tersedia') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-3 d-flex align-items-end">
        <div class="form-check mb-2">
            <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input" @checked(old('is_active', $service->is_active ?? true))>
            <label for="is_active" class="form-check-label">Tampilkan di Website</label>
        </div>
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Deskripsi</label>
        <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $service->description ?? '') }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="features_text" class="form-label">Fitur Utama (satu fitur per baris, opsional)</label>
        <textarea id="features_text" name="features_text" rows="4" class="form-control @error('features_text') is-invalid @enderror">{{ old('features_text', isset($service) && is_array($service->features) ? implode("\n", $service->features) : '') }}</textarea>
        @error('features_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="image" class="form-label">Gambar {{ isset($service) ? '(kosongkan jika tidak diganti)' : '' }}</label>
        <input type="file" id="image" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if (! empty($service?->image))
            <div class="mt-2">
                <img src="{{ asset(ltrim($service->image, '/')) }}" alt="{{ $service->title }}" style="height: 80px;" class="rounded border bg-white p-1">
            </div>
        @endif
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Batal</a>
</div>
