@extends('layouts.app')

@section('title', 'Artikel & Berita - Lensa Alam Indonesia')

@section('content')
<section class="hero-banner py-5">
    <div class="container text-center">
        <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(82, 183, 136, 0.25); color: #d8f3dc;">
            <i class="bi bi-newspaper me-1"></i> JURNAL &amp; CERITA ALAM
        </span>
        <h1 class="display-5 font-serif fw-bold mb-3">Artikel &amp; Berita</h1>

        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <form action="{{ route('articles.index') }}" method="GET" class="d-flex shadow rounded-pill bg-white p-2">
                    <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control border-0 shadow-none ps-3" placeholder="Cari artikel, topik, atau penulis...">
                    <button type="submit" class="btn btn-forest rounded-pill px-4">Cari</button>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="container pb-5">
    <div class="row g-4">
        @forelse($articles as $article)
            <div class="col-12 col-md-6">
                <div class="card photo-card h-100">
                    @if($article->image)
                        <div class="photo-card-img-wrapper" style="height: 230px;">
                            <img src="{{ asset('assets/images/' . $article->image) }}" alt="{{ $article->title }}" loading="lazy">
                            <span class="category-badge">{{ $article->category }}</span>
                        </div>
                    @endif
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="small text-muted mb-2">
                            <i class="bi bi-person me-1"></i> {{ $article->author }}
                            &bull;
                            <i class="bi bi-calendar3 ms-1 me-1"></i> {{ $article->published_at ? $article->published_at->format('d M Y') : '-' }}
                        </div>
                        <h4 class="font-serif fw-bold text-dark mb-2">
                            <a href="{{ route('articles.show', $article->slug) }}" class="text-decoration-none text-dark stretched-link">
                                {{ $article->title }}
                            </a>
                        </h4>
                        <p class="text-secondary small flex-grow-1 mb-3" style="line-height: 1.65;">
                            {{ Str::limit(strip_tags($article->content), 150) }}
                        </p>
                        <div class="pt-2 border-top text-success small fw-semibold">
                            Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Tidak ada artikel yang ditemukan.</p>
                <a href="{{ route('articles.index') }}" class="btn btn-forest">Tampilkan Semua Artikel</a>
            </div>
        @endforelse
    </div>
</section>
@endsection
