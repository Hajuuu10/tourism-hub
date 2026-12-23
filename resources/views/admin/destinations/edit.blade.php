@extends('layouts.admin')
@section('page_title', 'Edit Objek Wisata')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5 class="mb-1">Edit Objek Wisata</h5>
            <p class="text-muted mb-0">Perbarui informasi objek wisata.</p>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.destinations.update', $destination) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <x-form.input name="name" label="Nama Wisata" :value="$destination->name" required />
                    </div>

                    <div class="col-md-6">
                        <x-form.select name="category_id" label="Kategori Wisata"
                            :options="$categories->pluck('name', 'id')" :selected="$destination->category_id" required />
                    </div>

                    <div class="col-md-6">
                        <x-form.select name="type" label="Jenis Wisata"
                            :options="['tempat' => 'Objek Wisata Tempat', 'seni' => 'Wisata Seni']"
                            :selected="$destination->type" required />
                    </div>

                    <div class="col-md-6">
                        <x-form.input name="ticket_price" type="number" min="0" label="Harga Tiket (Rp)"
                            :value="$destination->ticket_price" required />
                    </div>

                    <div class="col-12">
                        <x-form.input name="location" label="Lokasi Wisata" :value="$destination->location" required />
                    </div>

                    <div class="col-12">
                        @if ($destination->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $destination->image) }}"
                                     alt="{{ $destination->name }}"
                                     class="rounded"
                                     style="max-width:200px;object-fit:cover">
                            </div>
                        @endif

                        <x-form.input name="image" type="file" label="Foto Wisata"
                            accept="image/png,image/jpeg,image/webp"
                            help="Kosongkan jika tidak ingin mengganti foto. Format JPG, JPEG, PNG, atau WEBP (maks. 2 MB)." />
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label" for="description">Deskripsi Wisata</label>
                        <textarea id="description" name="description" rows="4"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $destination->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i> Perbarui Wisata
                    </button>
                    <a href="{{ route('admin.destinations.index') }}" class="btn btn-outline-secondary">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
