@extends('layouts.admin')
@section('page_title', 'Edit Event Seni Budaya')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5 class="mb-1">Edit Event Seni Budaya</h5>
            <p class="text-muted mb-0">Perbarui informasi event yang sudah terdaftar.</p>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.events.update', $event) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <x-form.input name="title" label="Nama Event" :value="$event->title" required />
                    </div>

                    <div class="col-md-6">
                        <x-form.select name="category_id" label="Kategori Event"
                            :options="$categories->pluck('name', 'id')" :selected="$event->category_id" required />
                    </div>

                    <div class="col-md-6">
                        <x-form.input name="event_date" type="date" label="Tanggal Event"
                            :value="$event->event_date->format('Y-m-d')" required />
                    </div>

                    <div class="col-md-6">
                        <x-form.input name="venue" label="Lokasi / Venue" :value="$event->venue" required />
                    </div>

                    <div class="col-md-4">
                        <x-form.input name="ticket_price" type="number" min="0" label="Harga Tiket (Rp)"
                            :value="$event->ticket_price" required />
                    </div>

                    <div class="col-md-4">
                        <x-form.input name="ticket_quota" type="number" min="1" label="Kuota Tiket"
                            :value="$event->ticket_quota" required />
                    </div>

                    <div class="col-md-4">
                        <x-form.input name="tenant_quota" type="number" min="0" label="Kuota Tenant / Booth"
                            :value="$event->tenant_quota" required />
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label" for="description">Deskripsi Event</label>
                        <textarea id="description" name="description" rows="5"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $event->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i> Perbarui Event
                    </button>
                    <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
