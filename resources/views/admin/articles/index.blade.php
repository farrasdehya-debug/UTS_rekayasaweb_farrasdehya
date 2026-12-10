@extends('admin.layouts.app')

@section('title', 'Kelola Artikel & Berita - Admin')
@section('page_title', 'Kelola Artikel & Berita')

@section('content')
<div class="card card-clean">
    <div class="card-header bg-white py-3 d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <form action="{{ route('admin.articles.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Cari judul, penulis, kategori..." style="min-width: 240px;">
            <button type="submit" class="btn btn-sm btn-outline-secondary">Cari</button>
            @if($search)
                <a href="{{ route('admin.articles.index') }}" class="btn btn-sm btn-link text-decoration-none">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.articles.create') }}" class="btn btn-forest btn-sm px-3">
            <i class="bi bi-plus-lg me-1"></i> Tulis Artikel
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px;">#</th>
                    <th style="width: 90px;">Gambar</th>
                    <th>Judul Artikel</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Terbit</th>
                    <th class="text-end" style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($articles as $index => $article)
                    <tr>
                        <td class="text-muted">{{ $articles->firstItem() + $index }}</td>
                        <td>
                            @if($article->image)
                                <img src="{{ asset('assets/images/' . $article->image) }}" alt="{{ $article->title }}" class="thumb-preview">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $article->title }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ Str::limit($article->content, 65) }}</div>
                        </td>
                        <td>{{ $article->author }}</td>
                        <td><span class="badge text-bg-light border">{{ $article->category }}</span></td>
                        <td class="text-muted">{{ $article->published_at ? $article->published_at->format('d M Y') : '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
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
                        <td colspan="7" class="text-center text-muted py-5">Belum ada data artikel.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($articles->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $articles->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
