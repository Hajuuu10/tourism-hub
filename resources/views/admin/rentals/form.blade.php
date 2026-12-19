@extends('layouts.admin')
@php $isEdit = $rental->exists; @endphp
@section('page_title', $isEdit ? 'Edit Barang Sewa' : 'Tambah Barang Sewa')

@section('content')
    <form method="POST" enctype="multipart/form-data"
          action="{{ $isEdit ? route('admin.rentals.update', $rental) : route('admin.rentals.store') }}">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header"><h5 class="mb-0">Informasi Barang</h5></div>
                    <div class="card-body">
                        <x-form.input name="name" label="Nama Barang / Kendaraan" :value="$rental->name" required
                                      placeholder="Contoh: Motor Matic 125cc" />

                        <div class="row">
                            <div class="col-md-6">
                                <x-form.select name="rental_type" label="Jenis" required
                                    :options="collect($types)->map(fn ($t) => $t['label'])->all()"
                                    :selected="$rental->rental_type ?? 'motor'" />
                            </div>
                            <div class="col-md-6">
                                <x-form.input name="stock" type="number" min="0" label="Stok Unit" :value="$rental->stock ?? 1" required
                                              help="Jumlah unit yang tersedia untuk disewa." />
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input name="price" type="number" min="0" label="Harga Sewa (Rp)" :value="$rental->price ?? 0" required />
                            </div>
                            <div class="col-md-6">
                                <x-form.select name="price_unit" label="Satuan Harga" required
                                    :options="['hari' => 'Per Hari', 'jam' => 'Per Jam']"
                                    :selected="$rental->price_unit ?? 'hari'" />
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="description">Deskripsi / Ketentuan Sewa</label>
                            <textarea name="description" id="description" rows="4"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Kondisi barang, kelengkapan (helm, jas hujan), jaminan KTP, dsb.">{{ old('description', $rental->description) }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><h5 class="mb-0">Tempat & Lokasi Pengambilan</h5></div>
                    <div class="card-body">
                        <p class="text-muted small">Pilih <strong>salah satu</strong>: objek wisata atau event tempat barang ini disewakan.</p>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.select name="destination_id" label="Objek Wisata" placeholder="— Tidak dipilih —"
                                    :options="$destinations" :selected="$rental->destination_id" />
                            </div>
                            <div class="col-md-6">
                                <x-form.select name="cultural_event_id" label="Event Seni Budaya" placeholder="— Tidak dipilih —"
                                    :options="$events" :selected="$rental->cultural_event_id" />
                            </div>
                        </div>

                        <x-form.input name="pickup_location" label="Lokasi Pengambilan" :value="$rental->pickup_location" required
                                      placeholder="Contoh: Pos Penyewaan, samping loket tiket" />

                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input name="latitude" type="number" step="any" label="Latitude (opsional)"
                                              :value="$rental->latitude" placeholder="-3.595196" />
                            </div>
                            <div class="col-md-6">
                                <x-form.input name="longitude" type="number" step="any" label="Longitude (opsional)"
                                              :value="$rental->longitude" placeholder="98.672223" />
                            </div>
                        </div>
                        <div class="form-text">
                            Koordinat dipakai untuk menampilkan peta. Cara cepat: buka Google Maps, klik kanan titik lokasi,
                            lalu salin angka koordinatnya. Jika dikosongkan, peta dicari dari nama lokasi.
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header"><h5 class="mb-0">Foto</h5></div>
                    <div class="card-body">
                        <div class="mb-3 text-center">
                            <img id="photoPreview" src="{{ $rental->photo_url }}" alt="Pratinjau foto"
                                 class="img-fluid rounded {{ $rental->photo_url ? '' : 'd-none' }}"
                                 style="max-height:220px;object-fit:cover">
                            @unless ($rental->photo_url)
                                <div id="photoPlaceholder" class="rounded bg-label-secondary d-flex align-items-center justify-content-center"
                                     style="height:160px"><i class="bx bx-image fs-1"></i></div>
                            @endunless
                        </div>

                        <input type="file" name="photo" id="photo" accept="image/png,image/jpeg,image/webp"
                               class="form-control @error('photo') is-invalid @enderror">
                        @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text">JPG, PNG, atau WEBP. Maksimal 2 MB.</div>

                        @if ($rental->photo)
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" name="remove_photo" value="1" id="remove_photo">
                                <label class="form-check-label" for="remove_photo">Hapus foto saat ini</label>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1" id="is_active"
                                   @checked(old('is_active', $rental->is_active))>
                            <label class="form-check-label" for="is_active">Tampilkan ke wisatawan</label>
                        </div>
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary"><i class="bx bx-save me-1"></i> Simpan</button>
                            <a href="{{ route('admin.rentals.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    // Pratinjau foto sebelum diunggah
    document.getElementById('photo').addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        const img = document.getElementById('photoPreview');
        img.src = URL.createObjectURL(file);
        img.classList.remove('d-none');
        document.getElementById('photoPlaceholder')?.classList.add('d-none');
    });

    // Hanya satu tempat yang boleh dipilih (wisata ATAU event)
    const dest = document.getElementById('destination_id');
    const evt = document.getElementById('cultural_event_id');
    dest.addEventListener('change', () => { if (dest.value) evt.value = ''; });
    evt.addEventListener('change', () => { if (evt.value) dest.value = ''; });
</script>
@endpush
