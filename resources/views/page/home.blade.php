@extends('layouts.app')

@section('title', 'Home - NexaTech Solutions')

@section('content')
<div class="container flex-grow-1">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="p-5 mb-4 bg-white rounded-3 shadow-sm border mt-3">
                <div class="container-fluid py-3">
                    <h1 class="display-5 fw-bold text-primary">Selamat Datang di NexaTech Solutions</h1>
                    <p class="col-md-10 fs-5 text-secondary mb-0">
                        Mitra terpercaya rekayasa perangkat lunak, infrastruktur cloud, dan transformasi digital enterprise.
                    </p>
                </div>
            </div>

            <!-- Layanan Unggulan Singkat -->
            <div class="mt-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fw-bold text-dark mb-0">Layanan Unggulan</h3>
                    <a href="{{ route('services.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua Layanan &rarr;</a>
                </div>
                <div class="row g-4">
                    @foreach($featuredServices->take(3) as $service)
                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="text-center p-3 bg-light">
                                    <img src="{{ asset($service->image) }}" class="rounded shadow-sm"
                                        style="width: 100%; height: 140px; object-fit: contain;" alt="{{ $service->title }}">
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <span class="badge bg-primary mb-2 align-self-start">{{ $service->category }}</span>
                                    <h5 class="card-title fw-bold">{{ $service->title }}</h5>
                                    <p class="text-muted card-text small flex-grow-1">{{ Str::limit($service->description, 75) }}</p>
                                    <div class="card-footer bg-white border-0 p-0 pt-3 mt-auto">
                                        <a href="{{ route('services.show', $service->slug) }}" class="btn btn-primary w-100">Detail Layanan</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

