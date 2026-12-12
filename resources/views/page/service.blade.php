@extends('layouts.app')

@section('title', 'Katalog Layanan - NexaTech Solutions')

@section('content')
    <div class="container flex-grow-1">
        <div class="mb-4 text-center">
            <h2 class="fw-bold text-primary">Katalog Layanan Kami</h2>
            <p class="text-muted">Daftar solusi teknologi dan rekayasa perangkat lunak NexaTech Solutions (Studi Kasus Tempat Kerja)</p>
        </div>

        <!-- Daftar Card Layanan (10 Data) -->
        <div class="row g-4">
            @forelse ($services as $service)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="text-center p-3 bg-light border-bottom">
                            <img src="{{ asset($service->image) }}" class="rounded shadow-sm"
                                style="width: 100%; height: 160px; object-fit: contain;" alt="{{ $service->title }}">
                        </div>

                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge bg-primary">{{ $service->category }}</span>
                            </div>

                            <h5 class="card-title fw-bold text-dark">{{ $service->title }}</h5>
                            <p class="text-muted card-text small flex-grow-1">{{ Str::limit($service->description, 85) }}</p>

                            <div class="card-footer bg-white border-0 p-0 pt-3 mt-auto">
                                <a href="{{ route('services.show', $service->slug) }}" class="btn btn-primary w-100">
                                    Detail Layanan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted fs-5">Layanan tidak ditemukan.</p>
                    <a href="{{ route('services.index') }}" class="btn btn-primary">Lihat Semua Layanan</a>
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $services->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection

