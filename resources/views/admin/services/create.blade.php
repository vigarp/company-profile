@extends('admin.template')
@section('title', 'Tambah Layanan - Admin NexaTech')
@section('content')
<div class="container-fluid">
    <h3 class="fw-bold mb-3">Tambah Produk &amp; Layanan</h3>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
                @include('admin.services._form')
            </form>
        </div>
    </div>
</div>
@endsection
