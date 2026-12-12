@extends('admin.template')
@section('title', 'Tambah Foto Galeri - Admin NexaTech')
@section('content')
<div class="container-fluid">
    <h3 class="fw-bold mb-3">Tambah Foto Galeri</h3>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
                @include('admin.galleries._form')
            </form>
        </div>
    </div>
</div>
@endsection
