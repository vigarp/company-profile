@extends('admin.template')
@section('title', 'Profil Perusahaan - Admin NexaTech')
@section('content')
<div class="container-fluid">
    <h3 class="fw-bold mb-3">Profil Perusahaan</h3>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Nama Perusahaan</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $profile->name) }}" class="form-control @error('name') is-invalid @enderror">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="tagline" class="form-label">Tagline</label>
                        <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $profile->tagline) }}" class="form-control @error('tagline') is-invalid @enderror">
                        @error('tagline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="about" class="form-label">Tentang Perusahaan</label>
                        <textarea id="about" name="about" rows="4" class="form-control @error('about') is-invalid @enderror">{{ old('about', $profile->about) }}</textarea>
                        @error('about')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="vision" class="form-label">Visi</label>
                        <textarea id="vision" name="vision" rows="4" class="form-control @error('vision') is-invalid @enderror">{{ old('vision', $profile->vision) }}</textarea>
                        @error('vision')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="mission" class="form-label">Misi (satu poin per baris)</label>
                        <textarea id="mission" name="mission" rows="4" class="form-control @error('mission') is-invalid @enderror">{{ old('mission', $profile->mission) }}</textarea>
                        @error('mission')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="address" class="form-label">Alamat</label>
                        <input type="text" id="address" name="address" value="{{ old('address', $profile->address) }}" class="form-control @error('address') is-invalid @enderror">
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label for="phone" class="form-label">Telepon</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $profile->phone) }}" class="form-control @error('phone') is-invalid @enderror">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $profile->email) }}" class="form-control @error('email') is-invalid @enderror">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="image" class="form-label">Gambar / Banner Profil (opsional)</label>
                        <input type="file" id="image" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
                        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        @if ($profile->image)
                            <div class="mt-2">
                                <img src="{{ asset(ltrim($profile->image, '/')) }}" alt="{{ $profile->name }}" style="height: 80px;" class="rounded border bg-white p-1">
                            </div>
                        @endif
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
