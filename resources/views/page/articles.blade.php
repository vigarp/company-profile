@extends('layouts.app')

@section('title', 'Artikel & Berita - NexaTech Solutions')

@section('content')
<div class="container py-2">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-primary mb-1">Artikel &amp; Berita</h2>
            <p class="text-muted mb-0">Wawasan terbaru seputar teknologi, rekayasa perangkat lunak, dan transformasi digital.</p>
        </div>
    </div>

    <div class="row g-4">
        @forelse ($articles as $article)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    @if ($article->image)
                        <img src="{{ asset(ltrim($article->image, '/')) }}" class="card-img-top bg-white p-2" alt="{{ $article->title }}" style="height: 190px; object-fit: cover;">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <small class="text-muted mb-1">{{ $article->author }} &middot; {{ $article->created_at?->format('d M Y') }}</small>
                        <h5 class="card-title fw-bold">{{ $article->title }}</h5>
                        <p class="card-text text-secondary small flex-grow-1">{{ \Illuminate\Support\Str::limit($article->content, 130) }}</p>
                        <a href="{{ route('articles.show', $article->slug) }}" class="btn btn-outline-primary btn-sm mt-2 align-self-start">Baca Selengkapnya &rarr;</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">Belum ada artikel yang diterbitkan.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection
