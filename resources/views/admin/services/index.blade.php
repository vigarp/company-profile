@extends('admin.template')
@section('title', 'Kelola Produk & Layanan - Admin NexaTech')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h3 class="fw-bold mb-0">Kelola Produk &amp; Layanan</h3>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.services.pdf') }}" target="_blank" class="btn btn-outline-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i>Cetak PDF
            </a>
            <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Tambah Layanan
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Gambar</th>
                        <th>Judul Layanan</th>
                        <th>Kategori</th>
                        <th>Teknologi</th>
                        <th>Status</th>
                        <th>Aktif</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $service)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <img src="{{ asset(ltrim($service->image, '/')) }}" alt="{{ $service->title }}" style="width: 60px; height: 42px; object-fit: cover;" class="rounded border bg-white">
                            </td>
                            <td class="fw-semibold">{{ $service->title }}</td>
                            <td>{{ $service->category }}</td>
                            <td class="small text-muted">{{ $service->technologies ?: '-' }}</td>
                            <td>
                                <span class="badge {{ $service->status === 'Tersedia' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $service->status }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $service->is_active ? 'bg-primary' : 'bg-light text-dark border' }}">
                                    {{ $service->is_active ? 'Ya' : 'Tidak' }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus layanan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data layanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
