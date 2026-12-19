@extends('layouts.admin')
@section('page_title', 'Sewa Alat & Kendaraan')

@section('content')
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0">Daftar Barang Sewa</h5>
            <a href="{{ route('admin.rentals.create') }}" class="btn btn-primary">
                <i class="bx bx-plus me-1"></i> Tambah Barang Sewa
            </a>
        </div>

        <div class="card-body pt-0">
            <form method="GET" class="row g-2">
                <div class="col-md-5">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                           placeholder="Cari nama barang atau lokasi pengambilan...">
                </div>
                <div class="col-md-3">
                    <select name="type" class="form-select">
                        <option value="">Semua Jenis</option>
                        @foreach ($types as $key => $type)
                            <option value="{{ $key }}" @selected(request('type') === $key)>{{ $type['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button class="btn btn-outline-primary">Filter</button>
                    <a href="{{ route('admin.rentals.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Barang</th>
                        <th>Disewakan di</th>
                        <th>Lokasi Pengambilan</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>
                                @if ($item->photo_url)
                                    <img src="{{ $item->photo_url }}" alt="{{ $item->name }}" class="rounded"
                                         style="width:64px;height:48px;object-fit:cover">
                                @else
                                    <div class="rounded bg-label-secondary d-flex align-items-center justify-content-center"
                                         style="width:64px;height:48px"><i class="bx {{ $item->type_icon }} fs-3"></i></div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-medium">{{ $item->name }}</div>
                                <span class="badge bg-label-primary">{{ $item->type_label }}</span>
                            </td>
                            <td>
                                {{ $item->place_name }}
                                <div class="small text-muted">{{ $item->place_kind }}</div>
                            </td>
                            <td>
                                {{ $item->pickup_location }}
                                <div><a href="{{ $item->map_url }}" target="_blank" rel="noopener" class="small">
                                    <i class="bx bx-map-pin"></i> Lihat peta</a></div>
                            </td>
                            <td>Rp {{ number_format($item->price, 0, ',', '.') }} <span class="text-muted">/ {{ $item->price_unit }}</span></td>
                            <td>{{ $item->stock }}</td>
                            <td>
                                <span class="badge bg-label-{{ $item->is_active ? 'success' : 'secondary' }}">
                                    {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.rentals.edit', $item) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bx bx-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.rentals.destroy', $item) }}" class="d-inline"
                                      onsubmit="return confirm('Hapus barang sewa ini? Riwayat pesanannya ikut terhapus.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bx bx-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-5">Belum ada barang sewa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">{{ $items->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
