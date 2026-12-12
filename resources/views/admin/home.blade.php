@extends('admin.template')
@section('title', 'Dashboard - Admin NexaTech Solutions')
@section('content')
<div class="container-fluid">
    <h3 class="mb-1 fw-bold">Dashboard</h3>
    <p class="text-muted">Selamat datang, {{ auth()->user()->name }}.</p>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card text-bg-primary shadow-sm border-0">
                <div class="card-body">
                    <div class="small">Total Produk &amp; Layanan</div>
                    <div class="display-6 fw-bold">{{ $totalServices }}</div>
                    <a href="{{ route('admin.services.index') }}" class="text-white small">Kelola layanan &rarr;</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-bg-success shadow-sm border-0">
                <div class="card-body">
                    <div class="small">Total Artikel &amp; Berita</div>
                    <div class="display-6 fw-bold">{{ $totalArticles }}</div>
                    <a href="{{ route('admin.articles.index') }}" class="text-white small">Kelola artikel &rarr;</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-bg-warning shadow-sm border-0">
                <div class="card-body">
                    <div class="small">Total Foto Galeri</div>
                    <div class="display-6 fw-bold">{{ $totalGalleries }}</div>
                    <a href="{{ route('admin.galleries.index') }}" class="text-dark small">Kelola galeri &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-semibold">Layanan Terbaru</div>
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Judul Layanan</th>
                                <th>Kategori</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($latestServices as $service)
                                <tr>
                                    <td>{{ $service->title }}</td>
                                    <td>{{ $service->category }}</td>
                                    <td>
                                        <span class="badge {{ $service->status === 'Tersedia' ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $service->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted">Belum ada data layanan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-semibold">Menu Pengelolaan</div>
                <div class="list-group list-group-flush">
                    <a class="list-group-item list-group-item-action" href="{{ route('admin.services.index') }}"><i class="bi bi-briefcase me-2"></i>Produk &amp; Layanan</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('admin.articles.index') }}"><i class="bi bi-newspaper me-2"></i>Artikel &amp; Berita</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('admin.galleries.index') }}"><i class="bi bi-images me-2"></i>Galeri</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('admin.profile.edit') }}"><i class="bi bi-building me-2"></i>Profil Perusahaan</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('admin.services.pdf') }}" target="_blank"><i class="bi bi-file-earmark-pdf me-2 text-danger"></i>Laporan PDF Layanan</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
