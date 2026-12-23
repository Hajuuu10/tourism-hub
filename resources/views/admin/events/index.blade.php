@extends('layouts.admin')
@section('page_title', 'Event Seni Budaya')

@section('content')
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1">Event dan Kesenian</h5>
                <p class="text-muted mb-0">Kelola kalender event pariwisata dan budaya daerah.</p>
            </div>

            <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
                <i class="bx bx-plus me-1"></i> Tambah Event
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Event</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Harga Tiket</th>
                        <th>Kuota Tiket</th>
                        <th>Kuota Tenant</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $event)
                        <tr>
                            <td>{{ $events->firstItem() + $loop->index }}</td>
                            <td class="fw-medium">{{ $event->title }}</td>
                            <td>{{ $event->category->name ?? '-' }}</td>
                            <td>{{ $event->event_date->format('d M Y') }}</td>
                            <td>{{ $event->venue }}</td>
                            <td><x-price :amount="$event->ticket_price" /></td>
                            <td><x-badge color="primary">{{ $event->ticket_quota }} Tiket</x-badge></td>
                            <td><x-badge color="success">{{ $event->tenant_quota }} Booth</x-badge></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.events.edit', $event) }}"
                                   class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bx bx-edit"></i>
                                </a>

                                <form action="{{ route('admin.events.destroy', $event) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus event ini?')">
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
                            <td colspan="9">
                                <x-empty-state icon="bx-calendar-event" message="Belum ada event yang terdaftar." class="py-4" />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $events->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
