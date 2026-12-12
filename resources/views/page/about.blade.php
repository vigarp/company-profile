@extends('layouts.app')

@section('title', 'Tentang Kami - '.$profile->name)

@section('content')
<div class="container flex-grow-1">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm border-0 mt-3">
                <div class="card-header bg-primary text-white py-3">
                    <h3 class="mb-0 fw-bold">Tentang {{ $profile->name }}</h3>
                    @if ($profile->tagline)
                        <p class="mb-0 small opacity-75">{{ $profile->tagline }}</p>
                    @endif
                </div>
                <div class="card-body p-4">
                    @if ($profile->image)
                        <div class="text-center mb-4">
                            <img src="{{ asset(ltrim($profile->image, '/')) }}" alt="{{ $profile->name }}" class="img-fluid rounded border bg-white p-2" style="max-height: 240px;">
                        </div>
                    @endif

                    <h5 class="fw-bold text-primary">Profil Perusahaan</h5>
                    <p class="text-secondary leading-relaxed">
                        {!! nl2br(e($profile->about)) !!}
                    </p>

                    <hr class="my-4">

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded border h-100">
                                <h5 class="fw-bold text-dark">Visi</h5>
                                <p class="text-muted mb-0">
                                    {{ $profile->vision ?: 'Visi perusahaan belum diisi.' }}
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded border h-100">
                                <h5 class="fw-bold text-dark">Misi</h5>
                                @php
                                    $missions = array_values(array_filter(
                                        array_map('trim', preg_split('/\r\n|\r|\n/', (string) $profile->mission) ?: []),
                                        fn (string $line): bool => $line !== '',
                                    ));
                                @endphp
                                @if (count($missions) > 0)
                                    <ul class="text-muted ps-3 mb-0">
                                        @foreach ($missions as $mission)
                                            <li>{{ $mission }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-muted mb-0">Misi perusahaan belum diisi.</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5 class="fw-bold text-primary mb-3">Informasi Tambahan</h5>
                    <div class="row g-3 text-secondary">
                        <div class="col-sm-6">
                            <strong>Alamat:</strong> {{ $profile->address ?: '-' }}
                        </div>
                        <div class="col-sm-6">
                            <strong>Email:</strong> {{ $profile->email ?: '-' }}
                        </div>
                        <div class="col-sm-6">
                            <strong>Telepon:</strong> {{ $profile->phone ?: '-' }}
                        </div>
                        <div class="col-sm-6">
                            <strong>Metodologi:</strong> Agile, Clean Architecture, CI/CD
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top text-center">
                        <a href="{{ route('services.index') }}" class="btn btn-primary">Lihat Daftar Layanan</a>
                        <a href="{{ route('contact') }}" class="btn btn-outline-secondary ms-2">Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
