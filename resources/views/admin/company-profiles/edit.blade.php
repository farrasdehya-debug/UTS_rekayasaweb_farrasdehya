@extends('admin.layouts.app')

@section('title', 'Edit Profil Perusahaan - Admin')
@section('page_title', 'Edit Profil Perusahaan')

@section('content')
<div class="card card-clean p-4">
    <form action="{{ route('admin.company-profiles.update', $companyProfile) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.company-profiles._form')

        <div class="d-flex gap-2 mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-forest px-4">
                <i class="bi bi-save me-1"></i> Perbarui Profil
            </button>
            <a href="{{ route('admin.company-profiles.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
        </div>
    </form>
</div>
@endsection
