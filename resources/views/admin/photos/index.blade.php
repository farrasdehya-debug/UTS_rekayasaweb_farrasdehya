@extends('admin.layouts.app')

@section('title', 'Kelola Galeri Foto - Admin')
@section('page_title', 'Kelola Galeri Foto')

@section('content')
<div class="card card-clean">
    <div class="card-header bg-white py-3 d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <form action="{{ route('admin.photos.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Cari judul, lokasi, fotografer..." style="min-width: 240px;">
            <button type="submit" class="btn btn-sm btn-outline-secondary">Cari</button>
            @if($search)
                <a href="{{ route('admin.photos.index') }}" class="btn btn-sm btn-link text-decoration-none">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.photos.create') }}" class="btn btn-forest btn-sm px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Foto
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px;">#</th>
                    <th style="width: 90px;">Gambar</th>
                    <th>Judul &amp; Lokasi</th>
                    <th>Fotografer</th>
                    <th>Kategori</th>
                    <th class="text-end" style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($photos as $index => $photo)
                    <tr>
                        <td class="text-muted">{{ $photos->firstItem() + $index }}</td>
                        <td>
                            <img src="{{ asset('assets/images/' . $photo->image) }}" alt="{{ $photo->title }}" class="thumb-preview">
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $photo->title }}</div>
                            <div class="text-muted" style="font-size: 0.78rem;"><i class="bi bi-geo-alt me-1"></i>{{ $photo->location }}</div>
                        </td>
                        <td>{{ $photo->photographer }}</td>
                        <td><span class="badge text-bg-light border">{{ $photo->category }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.photos.edit', $photo) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.photos.destroy', $photo) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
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
                        <td colspan="6" class="text-center text-muted py-5">Belum ada data foto.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($photos->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $photos->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
