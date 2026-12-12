@extends('layouts.app')

@section('title', 'Kontak Kami - NexaTech Solutions')

@section('content')
<div class="container flex-grow-1">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm border-0 mt-3">
                <div class="card-header bg-primary text-white py-3">
                    <h3 class="mb-0 fw-bold">Kontak Kami</h3>
                </div>
                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="row g-4">
                        <!-- Formulir Kontak -->
                        <div class="col-md-7">
                            <h5 class="fw-bold text-dark mb-3">Kirim Pesan atau Konsultasi</h5>
                            <form action="{{ route('contact.send') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nama Lengkap *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col-sm-6">
                                        <label for="email" class="form-label">Email *</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="phone" class="form-label">No. Telepon / HP</label>
                                        <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}">
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="subject" class="form-label">Subjek / Layanan *</label>
                                    <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" value="{{ old('subject', request('layanan') ? 'Pemesanan Layanan: ' . request('layanan') : '') }}" required>
                                    @error('subject')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="message" class="form-label">Pesan / Kebutuhan *</label>
                                    <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="4" required>{{ old('message') }}</textarea>
                                    @error('message')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary px-4">Kirim Pesan</button>
                            </form>
                        </div>

                        <!-- Info Kontak & Lokasi -->
                        <div class="col-md-5">
                            <div class="p-3 bg-light rounded border h-100">
                                <h5 class="fw-bold text-dark mb-3">Informasi Kantor</h5>
                                <p class="mb-2"><strong>Alamat:</strong><br> Menara Cyber Lt. 18, Jl. H.R. Rasuna Said, Jakarta Selatan 12950</p>
                                <p class="mb-2"><strong>Email:</strong><br> contact@nexatech.id</p>
                                <p class="mb-2"><strong>Telepon:</strong><br> +62 (21) 8089-2026</p>
                                <p class="mb-2"><strong>WhatsApp:</strong><br> +62 812-3456-7890</p>
                                <p class="mb-0"><strong>Jam Operasional:</strong><br> Senin &ndash; Jumat: 09.00 &ndash; 18.00 WIB</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

