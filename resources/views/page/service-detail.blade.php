@extends('layouts.app')

@section('title', 'Detail Layanan - ' . $service->title)

@section('content')
    <div class="container py-4">
        <div class="mb-4">
            <a href="{{ route('services.index') }}" class="btn btn-secondary">&larr; Kembali ke Daftar Layanan</a>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card shadow-sm border-0 p-3 bg-white text-center h-100 d-flex justify-content-center">
                    <img src="{{ asset($service->image) }}" 
                         class="img-fluid rounded" 
                         style="max-height: 320px; object-fit: contain;" 
                         alt="{{ $service->title }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm border-0 p-4 bg-white h-100">
                    <div class="mb-2">
                        <span class="badge bg-primary fs-6">{{ $service->category }}</span>
                    </div>

                    <h3 class="card-title fw-bold text-dark mt-2">{{ $service->title }}</h3>
                    <p class="text-secondary mt-2 leading-relaxed">{{ $service->description }}</p>

                    @if($service->technologies)
                        <hr class="my-3">
                        <div class="mb-3">
                            <small class="text-muted">Teknologi / Tools:</small>
                            <div class="fw-semibold text-dark">{{ $service->technologies }}</div>
                        </div>
                    @endif

                    @if(!empty($service->features))
                        <hr class="my-3">
                        <h6 class="fw-bold text-dark mb-2">Fitur &amp; Ruang Lingkup:</h6>
                        <ul class="text-secondary ps-3 mb-4">
                            @foreach($service->features as $feature)
                                <li>{{ $feature }}</li>
                            @endforeach
                        </ul>
                    @endif

                    <div class="mt-auto pt-2">
                        <a href="{{ route('contact', ['layanan' => $service->title]) }}" class="btn btn-success btn-lg w-100">
                            Pesan / Konsultasi Layanan Ini
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

