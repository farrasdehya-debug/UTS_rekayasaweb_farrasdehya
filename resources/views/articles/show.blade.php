@extends('layouts.app')

@section('title', $article->title . ' - Lensa Alam Indonesia')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb py-2 px-3 bg-white rounded-3 shadow-sm border">
            <li class="breadcrumb-item"><a href="{{ route('photos.index') }}" class="text-decoration-none text-success">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('articles.index') }}" class="text-decoration-none text-success">Artikel</a></li>
            <li class="breadcrumb-item active text-truncate" style="max-width: 280px;">{{ $article->title }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <article class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden">
                @if($article->image)
                    <img src="{{ asset('assets/images/' . $article->image) }}" alt="{{ $article->title }}" class="img-fluid w-100" style="max-height: 430px; object-fit: cover;">
                @endif
                <div class="p-4 p-md-5">
                    <span class="badge text-bg-success rounded-pill px-3 py-2 mb-3" style="background-color: var(--primary-forest) !important;">
                        {{ $article->category }}
                    </span>
                    <h1 class="font-serif fw-bold text-dark mb-3">{{ $article->title }}</h1>
                    <div class="d-flex flex-wrap gap-3 text-muted small pb-3 mb-4 border-bottom">
                        <span><i class="bi bi-person-fill text-success me-1"></i> {{ $article->author }}</span>
                        <span><i class="bi bi-calendar3 text-success me-1"></i> {{ $article->published_at ? $article->published_at->format('d M Y') : '-' }}</span>
                    </div>

                    <div class="text-dark" style="line-height: 1.85; white-space: pre-line; font-size: 1.02rem;">
                        {{ $article->content }}
                    </div>

                    <div class="mt-5 pt-4 border-top">
                        <a href="{{ route('articles.index') }}" class="btn btn-outline-forest">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Artikel
                        </a>
                    </div>
                </div>
            </article>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 rounded-4 shadow-sm bg-white p-4">
                <h5 class="font-serif fw-bold text-dark mb-3 pb-2 border-bottom">Artikel Lainnya</h5>
                @forelse($recentArticles as $recent)
                    <div class="mb-3 pb-3 border-bottom">
                        <span class="badge text-bg-light border small mb-1">{{ $recent->category }}</span>
                        <h6 class="fw-bold mb-1">
                            <a href="{{ route('articles.show', $recent->slug) }}" class="text-decoration-none text-dark">
                                {{ $recent->title }}
                            </a>
                        </h6>
                        <small class="text-muted">{{ $recent->published_at ? $recent->published_at->format('d M Y') : '-' }}</small>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Belum ada artikel lainnya.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
