@extends('admin.layouts.app')

@section('title', 'Laporan Galeri Foto (PDF) - Admin')
@section('page_title', 'Laporan Data Galeri Foto')

@section('content')
<div class="card card-clean mb-4">
    <div class="card-body d-flex flex-wrap gap-3 justify-content-between align-items-center">
        <form action="{{ route('admin.reports.index') }}" method="GET" class="d-flex flex-wrap gap-2 align-items-center">
            <label for="category" class="small fw-semibold text-muted me-1">Filter Kategori:</label>
            <select name="category" id="category" class="form-select form-select-sm" style="width: 220px;" onchange="this.form.submit()">
                <option value="all" {{ empty($category) || $category === 'all' ? 'selected' : '' }}>Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ $category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
        </form>

        <a href="{{ route('admin.reports.pdf', ['category' => $category]) }}" class="btn btn-danger btn-sm px-3 fw-semibold">
            <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export / Download PDF
        </a>
    </div>
</div>

<div class="card card-clean">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Pratinjau Laporan Galeri Foto</h6>
        <span class="badge text-bg-success">Total: {{ $photos->count() }} Data</span>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="text-center" style="width: 50px;">No</th>
                    <th>Judul Foto</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Fotografer</th>
                    <th>File Gambar</th>
                    <th>Tanggal Kurasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($photos as $index => $photo)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="fw-semibold text-dark">{{ $photo->title }}</td>
                        <td>{{ $photo->category }}</td>
                        <td>{{ $photo->location }}</td>
                        <td>{{ $photo->photographer }}</td>
                        <td><code>{{ $photo->image }}</code></td>
                        <td class="text-muted">{{ $photo->created_at ? $photo->created_at->format('d M Y') : '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Tidak ada data untuk laporan ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
