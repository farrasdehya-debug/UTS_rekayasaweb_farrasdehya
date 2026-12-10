@extends('layouts.app')

@section('title', 'Produk & Layanan - Lensa Alam Indonesia')

@section('content')
<section class="hero-banner py-5">
    <div class="container text-center">
        <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(82, 183, 136, 0.25); color: #d8f3dc;">
            <i class="bi bi-bag-check me-1"></i> LAYANAN KREATIF &amp; EKSPEDISI
        </span>
        <h1 class="display-5 font-serif fw-bold mb-2">Produk &amp; Layanan Kami</h1>
        <p class="lead mx-auto mb-0" style="max-width: 640px; color: #d8f3dc;">
            Dukung karya fotografi alam melalui program ekspedisi lapangan, workshop profesional, cetak fine art kanvas, hingga lisensi komersial.
        </p>
    </div>
</section>

<section class="container pb-5">
    <div class="row g-4">
        @forelse($services as $service)
            <div class="col-12 col-md-6">
                <div class="card photo-card h-100">
                    @if($service->image)
                        <div class="photo-card-img-wrapper" style="height: 240px;">
                            <img src="{{ asset('assets/images/' . $service->image) }}" alt="{{ $service->name }}" loading="lazy">
                            <span class="category-badge">{{ $service->category }}</span>
                            @if($service->is_featured)
                                <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-3 rounded-pill px-3 py-2">
                                    <i class="bi bi-star-fill me-1"></i> Unggulan
                                </span>
                            @endif
                        </div>
                    @endif
                    <div class="card-body p-4 d-flex flex-column">
                        <h4 class="font-serif fw-bold text-dark mb-2">{{ $service->name }}</h4>
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                            <span class="fs-5 fw-bold text-success">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                            @if($service->duration)
                                <span class="small text-muted"><i class="bi bi-clock me-1"></i> {{ $service->duration }}</span>
                            @endif
                        </div>
                        <p class="text-secondary small flex-grow-1 mb-0" style="line-height: 1.7;">
                            {{ $service->description }}
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Belum ada produk atau layanan yang tersedia.</p>
            </div>
        @endforelse
    </div>
</section>
@endsection
