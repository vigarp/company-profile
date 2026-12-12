@extends('admin.template')
@section('title', 'Tambah Artikel - Admin NexaTech')
@section('content')
<div class="container-fluid">
    <h3 class="fw-bold mb-3">Tambah Artikel &amp; Berita</h3>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
                @include('admin.articles._form')
            </form>
        </div>
    </div>
</div>
@endsection
