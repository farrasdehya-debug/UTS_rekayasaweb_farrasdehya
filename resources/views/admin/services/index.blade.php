@extends('admin.layouts.app')

@section('title', 'Kelola Produk & Layanan - Admin')
@section('page_title', 'Kelola Produk & Layanan')

@section('content')
<div class="card card-clean">
    <div class="card-header bg-white py-3 d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <form action="{{ route('admin.services.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Cari layanan atau kategori..." style="min-width: 240px;">
            <button type="submit" class="btn btn-sm btn-outline-secondary">Cari</button>
            @if($search)
                <a href="{{ route('admin.services.index') }}" class="btn btn-sm btn-link text-decoration-none">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.services.create') }}" class="btn btn-forest btn-sm px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Layanan
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px;">#</th>
                    <th style="width: 90px;">Gambar</th>
                    <th>Nama Produk / Layanan</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Unggulan</th>
                    <th class="text-end" style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $index => $service)
                    <tr>
                        <td class="text-muted">{{ $services->firstItem() + $index }}</td>
                        <td>
                            @if($service->image)
                                <img src="{{ asset('assets/images/' . $service->image) }}" alt="{{ $service->name }}" class="thumb-preview">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $service->name }}</div>
                            <div class="text-muted" style="font-size: 0.78rem;">{{ $service->duration ?: '-' }}</div>
                        </td>
                        <td><span class="badge text-bg-light border">{{ $service->category }}</span></td>
                        <td class="fw-semibold text-success">Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                        <td>
                            @if($service->is_featured)
                                <span class="badge text-bg-success">Unggulan</span>
                            @else
                                <span class="badge text-bg-secondary">Standar</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">Belum ada data produk atau layanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($services->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $services->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
