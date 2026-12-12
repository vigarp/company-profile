@csrf
<div class="row g-3">
    <div class="col-md-8">
        <label for="title" class="form-label">Judul Artikel</label>
        <input type="text" id="title" name="title" value="{{ old('title', $article->title ?? '') }}" class="form-control @error('title') is-invalid @enderror">
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach (['Terbit', 'Draft'] as $status)
                <option value="{{ $status }}" @selected(old('status', $article->status ?? 'Terbit') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="author" class="form-label">Penulis</label>
        <input type="text" id="author" name="author" value="{{ old('author', $article->author ?? auth()->user()->name) }}" class="form-control @error('author') is-invalid @enderror">
        @error('author')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="image" class="form-label">Gambar Sampul (opsional)</label>
        <input type="file" id="image" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if (! empty($article?->image))
            <div class="mt-2">
                <img src="{{ asset(ltrim($article->image, '/')) }}" alt="{{ $article->title }}" style="height: 80px;" class="rounded border bg-white p-1">
            </div>
        @endif
    </div>

    <div class="col-12">
        <label for="content" class="form-label">Isi Artikel</label>
        <textarea id="content" name="content" rows="7" class="form-control @error('content') is-invalid @enderror">{{ old('content', $article->content ?? '') }}</textarea>
        @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">Batal</a>
</div>
