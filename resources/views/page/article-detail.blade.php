@extends('layouts.app')

@section('title', $article->title.' - NexaTech Solutions')

@section('content')
<div class="container py-2">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary btn-sm mb-3">&larr; Kembali ke Artikel</a>

            <article class="card shadow-sm border-0">
                @if ($article->image)
                    <img src="{{ asset(ltrim($article->image, '/')) }}" class="card-img-top bg-white p-3" alt="{{ $article->title }}" style="max-height: 360px; object-fit: contain;">
                @endif
                <div class="card-body p-4">
                    <h2 class="fw-bold mb-2">{{ $article->title }}</h2>
                    <p class="text-muted small mb-4">
                        Oleh <strong>{{ $article->author }}</strong> &middot; {{ $article->created_at?->format('d M Y') }}
                    </p>
                    <div class="text-secondary" style="line-height: 1.8;">
                        {!! nl2br(e($article->content)) !!}
                    </div>
                </div>
            </article>
        </div>
    </div>
</div>
@endsection
