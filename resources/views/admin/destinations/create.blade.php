@extends('layouts.admin')
@section('page_title', 'Tambah Objek Wisata')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5 class="mb-1">Tambah Objek Wisata</h5>
            <p class="text-muted mb-0">Masukkan informasi objek wisata baru.</p>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.destinations.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <x-form.input name="name" label="Nama Wisata" placeholder="Masukkan nama wisata" required />
                    </div>

                    <div class="col-md-6">
                        <x-form.select name="category_id" label="Kategori Wisata" placeholder="-- Pilih Kategori --"
                            :options="$categories->pluck('name', 'id')" required />
                    </div>

                    <div class="col-md-6">
                        <x-form.select name="type" label="Jenis Wisata" placeholder="-- Pilih Jenis --"
                            :options="['tempat' => 'Objek Wisata Tempat', 'seni' => 'Wisata Seni']" required />
                    </div>

                    <div class="col-md-6">
                        <x-form.input name="ticket_price" type="number" min="0" label="Harga Tiket (Rp)"
                            value="0" placeholder="Contoh: 15000" required />
                    </div>

                    <div class="col-12">
                        <x-form.input name="location" label="Lokasi Wisata"
                            placeholder="Masukkan alamat atau lokasi wisata" required />
                    </div>

                    <div class="col-12">
                        <x-form.input name="image" type="file" label="Foto Wisata"
                            accept="image/png,image/jpeg,image/webp"
                            help="Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB." />
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label" for="description">Deskripsi Wisata</label>
                        <textarea id="description" name="description" rows="4"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Tuliskan deskripsi objek wisata">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i> Simpan Wisata
                    </button>
                    <a href="{{ route('admin.destinations.index') }}" class="btn btn-outline-secondary">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
