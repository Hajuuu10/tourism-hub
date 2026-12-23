@extends('layouts.admin')
@section('page_title', 'Edit Kategori')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5 class="mb-1">Edit Kategori</h5>
            <p class="text-muted mb-0">Perbarui informasi kategori pariwisata.</p>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')

                <x-form.input name="name" label="Nama Kategori" :value="$category->name" required />

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
