@extends('layouts.admin')
@section('page_title', 'Tambah Event Seni Budaya')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5 class="mb-1">Tambah Event Seni Budaya</h5>
            <p class="text-muted mb-0">Masukkan informasi event pariwisata dan kesenian daerah.</p>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.events.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <x-form.input name="title" label="Nama Event" placeholder="Contoh: Festival Tari Daerah" required />
                    </div>

                    <div class="col-md-6">
                        <x-form.select name="category_id" label="Kategori Event" placeholder="-- Pilih Kategori --"
                            :options="$categories->pluck('name', 'id')" required />
                    </div>

                    <div class="col-md-6">
                        <x-form.input name="event_date" type="date" label="Tanggal Event" required />
                    </div>

                    <div class="col-md-6">
                        <x-form.input name="venue" label="Lokasi / Venue" placeholder="Contoh: Lapangan Merdeka" required />
                    </div>

                    <div class="col-md-4">
                        <x-form.input name="ticket_price" type="number" min="0" label="Harga Tiket (Rp)"
                            value="0" required />
                    </div>

                    <div class="col-md-4">
                        <x-form.input name="ticket_quota" type="number" min="1" label="Kuota Tiket"
                            placeholder="Contoh: 500" required />
                    </div>

                    <div class="col-md-4">
                        <x-form.input name="tenant_quota" type="number" min="0" label="Kuota Tenant / Booth"
                            value="0" placeholder="Contoh: 20" required />
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label" for="description">Deskripsi Event</label>
                        <textarea id="description" name="description" rows="5"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Jelaskan informasi mengenai event...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i> Simpan Event
                    </button>
                    <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
