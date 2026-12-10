@extends('admin.layouts.app')

@section('title', 'Kelola Profil Perusahaan - Admin')
@section('page_title', 'Kelola Profil Perusahaan')

@section('content')
<div class="card card-clean">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div class="small text-muted">Data identitas, visi, misi, dan kontak perusahaan yang tampil di halaman publik.</div>
        <a href="{{ route('admin.company-profiles.create') }}" class="btn btn-forest btn-sm px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Profil
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px;">#</th>
                    <th style="width: 90px;">Logo</th>
                    <th>Nama Perusahaan &amp; Tagline</th>
                    <th>Kontak</th>
                    <th>Tahun Berdiri</th>
                    <th class="text-end" style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($profiles as $index => $profile)
                    <tr>
                        <td class="text-muted">{{ $profiles->firstItem() + $index }}</td>
                        <td>
                            @if($profile->logo)
                                <img src="{{ asset('assets/images/' . $profile->logo) }}" alt="{{ $profile->company_name }}" class="thumb-preview">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $profile->company_name }}</div>
                            <div class="text-muted" style="font-size: 0.78rem;">{{ $profile->tagline }}</div>
                        </td>
                        <td>
                            <div>{{ $profile->email }}</div>
                            <div class="text-muted" style="font-size: 0.78rem;">{{ $profile->phone }}</div>
                        </td>
                        <td>{{ $profile->founded_year ?: '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.company-profiles.edit', $profile) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.company-profiles.destroy', $profile) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus profil ini?')">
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
                        <td colspan="6" class="text-center text-muted py-5">Belum ada data profil perusahaan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($profiles->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $profiles->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
