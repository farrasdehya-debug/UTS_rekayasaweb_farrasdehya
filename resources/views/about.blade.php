@extends('layouts.app')

@section('title', 'Tentang Kami - ' . ($company->company_name ?? 'Lensa Alam Indonesia'))

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <!-- Header Card -->
            <div class="card border-0 rounded-4 shadow-sm bg-white p-4 p-md-5 mb-4 text-center">
                <span class="badge rounded-pill px-3 py-2 mx-auto mb-3" style="background-color: var(--primary-light); color: var(--primary-forest); font-weight: 600;">
                    PROFIL PERUSAHAAN &amp; GALERI FOTOGRAFI ALAM
                </span>
                <h1 class="font-serif fw-bold text-dark display-6 mb-2">
                    {{ $company->company_name ?? 'Lensa Alam Indonesia' }}
                </h1>
                @if($company && $company->tagline)
                    <p class="text-success fw-semibold mb-3">{{ $company->tagline }}</p>
                @endif
                <p class="lead text-secondary mx-auto mb-4" style="max-width: 650px;">
                    {{ $company->description ?? 'Aplikasi web kurasi karya fotografi lanskap nusantara, keindahan bahari, pesona pegunungan, dan keanekaragaman hayati Indonesia.' }}
                </p>

                <!-- Stats Counters -->
                <div class="row g-3 text-center pt-3 border-top">
                    <div class="col-4">
                        <div class="p-3 rounded-3 bg-light">
                            <h3 class="fw-bold text-success mb-0">{{ $totalPhotos }}</h3>
                            <small class="text-muted">Foto Terkurasi</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 rounded-3 bg-light">
                            <h3 class="fw-bold text-success mb-0">{{ $categoriesCount }}</h3>
                            <small class="text-muted">Kategori Alam</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 rounded-3 bg-light">
                            <h3 class="fw-bold text-success mb-0">{{ $photographersCount }}</h3>
                            <small class="text-muted">Fotografer</small>
                        </div>
                    </div>
                </div>
            </div>

            @if($company)
                <div class="row g-4 mb-4">
                    @if($company->vision)
                        <div class="col-md-6">
                            <div class="card border-0 rounded-4 shadow-sm bg-white p-4 h-100">
                                <h5 class="font-serif fw-bold text-dark mb-3">
                                    <i class="bi bi-eye text-success me-2"></i> Visi Kami
                                </h5>
                                <p class="text-secondary mb-0" style="line-height: 1.7;">{{ $company->vision }}</p>
                            </div>
                        </div>
                    @endif

                    @if($company->mission)
                        <div class="col-md-6">
                            <div class="card border-0 rounded-4 shadow-sm bg-white p-4 h-100">
                                <h5 class="font-serif fw-bold text-dark mb-3">
                                    <i class="bi bi-bullseye text-success me-2"></i> Misi Kami
                                </h5>
                                <p class="text-secondary mb-0" style="line-height: 1.7; white-space: pre-line;">{{ $company->mission }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="card border-0 rounded-4 shadow-sm bg-white p-4 mb-4">
                    <h5 class="font-serif fw-bold text-dark mb-3">
                        <i class="bi bi-geo-alt-fill text-danger me-2"></i> Informasi Kontak
                    </h5>
                    <div class="row g-3 small text-secondary">
                        <div class="col-md-4">
                            <div class="fw-semibold text-dark">Email</div>
                            <div>{{ $company->email }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="fw-semibold text-dark">Telepon</div>
                            <div>{{ $company->phone }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="fw-semibold text-dark">Alamat</div>
                            <div>{{ $company->address }}</div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="text-center">
                <a href="{{ route('photos.index') }}" class="btn btn-forest px-4 py-2">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Galeri Foto
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
