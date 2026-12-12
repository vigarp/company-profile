@extends('layouts.app')

@section('title', 'Galeri - NexaTech Solutions')

@section('content')
<div class="container py-2">
    <div class="mb-4">
        <h2 class="fw-bold text-primary mb-1">Galeri Kegiatan &amp; Portofolio</h2>
        <p class="text-muted mb-0">Dokumentasi proyek, kolaborasi tim, dan kegiatan NexaTech Solutions.</p>
    </div>

    <div class="row g-4">
        @forelse ($galleries as $gallery)
            <div class="col-md-4 col-sm-6">
                <div class="card h-100 shadow-sm border-0">
                    <img src="{{ asset(ltrim($gallery->image, '/')) }}" class="card-img-top bg-white p-2" alt="{{ $gallery->title }}" style="height: 210px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-1">{{ $gallery->title }}</h5>
                        @if ($gallery->description)
                            <p class="card-text text-muted small mb-0">{{ $gallery->description }}</p>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">Belum ada foto di galeri.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection
