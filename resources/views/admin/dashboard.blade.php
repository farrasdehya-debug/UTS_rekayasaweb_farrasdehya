@extends('admin.layouts.app')

@section('title', 'Dashboard Admin - Lensa Alam')
@section('page_title', 'Dashboard Administrator')

@section('content')
<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card card-clean p-3 h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-medium">Total Galeri Foto</div>
                    <h2 class="fw-bold mb-0 mt-1 text-dark">{{ $stats['photos'] }}</h2>
                </div>
                <div class="rounded-3 p-3 bg-success-subtle text-success">
                    <i class="bi bi-images fs-4"></i>
                </div>
            </div>
            <div class="mt-3 pt-2 border-top">
                <a href="{{ route('admin.photos.index') }}" class="text-decoration-none small fw-semibold text-success">
                    Kelola Galeri <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card card-clean p-3 h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-medium">Artikel &amp; Berita</div>
                    <h2 class="fw-bold mb-0 mt-1 text-dark">{{ $stats['articles'] }}</h2>
                </div>
                <div class="rounded-3 p-3 bg-primary-subtle text-primary">
                    <i class="bi bi-newspaper fs-4"></i>
                </div>
            </div>
            <div class="mt-3 pt-2 border-top">
                <a href="{{ route('admin.articles.index') }}" class="text-decoration-none small fw-semibold text-primary">
                    Kelola Artikel <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card card-clean p-3 h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-medium">Produk &amp; Layanan</div>
                    <h2 class="fw-bold mb-0 mt-1 text-dark">{{ $stats['services'] }}</h2>
                </div>
                <div class="rounded-3 p-3 bg-warning-subtle text-warning">
                    <i class="bi bi-bag-check fs-4"></i>
                </div>
            </div>
            <div class="mt-3 pt-2 border-top">
                <a href="{{ route('admin.services.index') }}" class="text-decoration-none small fw-semibold text-warning-emphasis">
                    Kelola Layanan <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card card-clean p-3 h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-medium">Profil Perusahaan</div>
                    <h2 class="fw-bold mb-0 mt-1 text-dark">{{ $stats['profiles'] }}</h2>
                </div>
                <div class="rounded-3 p-3 bg-info-subtle text-info">
                    <i class="bi bi-building fs-4"></i>
                </div>
            </div>
            <div class="mt-3 pt-2 border-top">
                <a href="{{ route('admin.company-profiles.index') }}" class="text-decoration-none small fw-semibold text-info-emphasis">
                    Kelola Profil <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions Menu -->
<div class="card card-clean p-4 mb-4">
    <h6 class="fw-bold text-dark mb-3">
        <i class="bi bi-grid-fill text-success me-2"></i> Menu Pengelolaan Sistem
    </h6>
    <div class="row g-2">
        <div class="col-sm-6 col-lg-2">
            <a href="{{ route('admin.photos.create') }}" class="btn btn-outline-success w-100 py-2 small fw-semibold">
                <i class="bi bi-plus-circle me-1"></i> Tambah Foto
            </a>
        </div>
        <div class="col-sm-6 col-lg-2">
            <a href="{{ route('admin.articles.create') }}" class="btn btn-outline-primary w-100 py-2 small fw-semibold">
                <i class="bi bi-plus-circle me-1"></i> Tulis Artikel
            </a>
        </div>
        <div class="col-sm-6 col-lg-2">
            <a href="{{ route('admin.services.create') }}" class="btn btn-outline-warning w-100 py-2 small fw-semibold text-dark">
                <i class="bi bi-plus-circle me-1"></i> Tambah Layanan
            </a>
        </div>
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.company-profiles.index') }}" class="btn btn-outline-secondary w-100 py-2 small fw-semibold">
                <i class="bi bi-building-gear me-1"></i> Pengaturan Profil
            </a>
        </div>
        <div class="col-sm-12 col-lg-3">
            <a href="{{ route('admin.reports.index') }}" class="btn btn-forest w-100 py-2 small fw-semibold">
                <i class="bi bi-file-earmark-pdf me-1"></i> Cetak Laporan PDF
            </a>
        </div>
    </div>
</div>

<!-- Recent Data Tables -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card card-clean h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Foto Galeri Terbaru</h6>
                <a href="{{ route('admin.photos.index') }}" class="small text-decoration-none text-success fw-semibold">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Foto</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentPhotos as $photo)
                            <tr>
                                <td>
                                    <img src="{{ asset('assets/images/' . $photo->image) }}" alt="{{ $photo->title }}" class="thumb-preview">
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $photo->title }}</div>
                                    <div class="text-muted" style="font-size: 0.78rem;">{{ $photo->photographer }}</div>
                                </td>
                                <td><span class="badge text-bg-light border">{{ $photo->category }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Belum ada data foto.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card card-clean h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Artikel Terbaru</h6>
                <a href="{{ route('admin.articles.index') }}" class="small text-decoration-none text-success fw-semibold">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Judul Artikel</th>
                            <th>Penulis</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentArticles as $article)
                            <tr>
                                <td>
                                    <div class="fw-semibold text-dark">{{ Str::limit($article->title, 42) }}</div>
                                    <span class="badge text-bg-light border">{{ $article->category }}</span>
                                </td>
                                <td>{{ $article->author }}</td>
                                <td class="text-muted">{{ $article->published_at ? $article->published_at->format('d M Y') : '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Belum ada data artikel.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
