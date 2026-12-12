@extends('layouts.app')

@section('title', 'Tentang Kami - NexaTech Solutions')

@section('content')
<div class="container flex-grow-1">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm border-0 mt-3">
                <div class="card-header bg-primary text-white py-3">
                    <h3 class="mb-0 fw-bold">Tentang NexaTech Solutions</h3>
                </div>
                <div class="card-body p-4">
                    <h5 class="fw-bold text-primary">Profil Perusahaan</h5>
                    <p class="text-secondary leading-relaxed">
                        NexaTech Solutions adalah perusahaan konsultan teknologi informasi dan software house yang berfokus pada rekayasa perangkat lunak, sistem enterprise, arsitektur cloud, dan transformasi digital. Kami berdedikasi menghadirkan solusi teknologi handal, efisien, dan berskala tinggi untuk mendukung pertumbuhan bisnis mitra kami.
                    </p>

                    <hr class="my-4">

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded border h-100">
                                <h5 class="fw-bold text-dark">Visi</h5>
                                <p class="text-muted mb-0">
                                    Menjadi sentra inovasi rekayasa perangkat lunak dan arsitektur digital paling terpercaya yang mendorong keunggulan kompetitif mitra bisnis melalui teknologi modern dan berdaya saing tinggi.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded border h-100">
                                <h5 class="fw-bold text-dark">Misi</h5>
                                <ul class="text-muted ps-3 mb-0">
                                    <li>Mengembangkan software berstandar kualitas dan keamanan tinggi.</li>
                                    <li>Memberikan konsultasi arsitektur sistem yang transparan dan solutif.</li>
                                    <li>Mendukung pemeliharaan sistem jangka panjang dengan dedikasi penuh.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5 class="fw-bold text-primary mb-3">Informasi Tambahan</h5>
                    <div class="row g-3 text-secondary">
                        <div class="col-sm-6">
                            <strong>Alamat:</strong> Menara Cyber Lt. 18, Jl. H.R. Rasuna Said, Jakarta Selatan
                        </div>
                        <div class="col-sm-6">
                            <strong>Email:</strong> contact@nexatech.id
                        </div>
                        <div class="col-sm-6">
                            <strong>Bidang:</strong> Software House & IT Agency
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

