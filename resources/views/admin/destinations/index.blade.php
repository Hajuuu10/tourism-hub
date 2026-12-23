@extends('layouts.admin')
@section('page_title', 'Objek Wisata')

@section('content')
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1">Data Objek Wisata</h5>
                <p class="text-muted mb-0">Kelola seluruh objek wisata dan kesenian daerah.</p>
            </div>

            <a href="{{ route('admin.destinations.create') }}" class="btn btn-primary">
                <i class="bx bx-plus me-1"></i> Tambah Wisata
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Wisata</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Harga Tiket</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($destinations as $destination)
                        <tr>
                            <td>{{ $destinations->firstItem() + $loop->index }}</td>
                            <td>
                                @if ($destination->image)
                                    <img src="{{ asset('storage/' . $destination->image) }}"
                                         alt="{{ $destination->name }}"
                                         class="rounded"
                                         style="width:64px;height:48px;object-fit:cover">
                                @else
                                    <div class="rounded bg-label-secondary d-flex align-items-center justify-content-center"
                                         style="width:64px;height:48px">
                                        <i class="bx bx-image fs-4"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-medium">{{ $destination->name }}</div>
                                <x-badge :color="$destination->type === 'seni' ? 'warning' : 'success'">
                                    {{ $destination->type === 'seni' ? 'Wisata Seni' : 'Wisata Tempat' }}
                                </x-badge>
                            </td>
                            <td>{{ $destination->category->name ?? '-' }}</td>
                            <td>{{ $destination->location }}</td>
                            <td>
                                <x-price :amount="$destination->ticket_price" />
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.destinations.edit', $destination) }}"
                                   class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bx bx-edit"></i>
                                </a>

                                <form action="{{ route('admin.destinations.destroy', $destination) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus wisata ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <x-empty-state icon="bx-map" message="Belum ada data objek wisata." class="py-4" />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $destinations->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
