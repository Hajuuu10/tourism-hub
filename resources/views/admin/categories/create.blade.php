@extends('layouts.admin')
@section('page_title', 'Tambah Kategori')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5 class="mb-1">Tambah Kategori</h5>
            <p class="text-muted mb-0">Masukkan nama kategori pariwisata baru.</p>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf

                <x-form.input name="name" label="Nama Kategori" placeholder="Contoh: Wisata Alam" required />

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i> Simpan Kategori
                    </button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
