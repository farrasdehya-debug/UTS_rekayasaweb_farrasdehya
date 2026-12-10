@extends('admin.layouts.app')

@section('title', 'Tambah Produk & Layanan - Admin')
@section('page_title', 'Tambah Produk & Layanan')

@section('content')
<div class="card card-clean p-4">
    <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.services._form')

        <div class="d-flex gap-2 mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-forest px-4">
                <i class="bi bi-save me-1"></i> Simpan Layanan
            </button>
            <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
        </div>
    </form>
</div>
@endsection
