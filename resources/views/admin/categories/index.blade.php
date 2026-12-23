@extends('layouts.admin')
@section('page_title', 'Kategori')

@section('content')
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1">Data Kategori</h5>
                <p class="text-muted mb-0">Kelola kategori objek wisata dan event pariwisata.</p>
            </div>

            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                <i class="bx bx-plus me-1"></i> Tambah Kategori
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Objek Wisata</th>
                        <th>Event dan Kesenian</th>
                        <th>Dibuat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $categories->firstItem() + $loop->index }}</td>
                            <td class="fw-medium">{{ $category->name }}</td>
                            <td>
                                <x-badge color="primary">{{ $category->destinations_count }} Wisata</x-badge>
                            </td>
                            <td>
                                <x-badge color="success">{{ $category->cultural_events_count }} Event</x-badge>
                            </td>
                            <td>{{ $category->created_at?->format('d M Y') ?? '-' }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bx bx-edit"></i>
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.categories.destroy', $category) }}"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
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
                            <td colspan="6">
                                <x-empty-state icon="bx-category" message="Belum ada kategori." class="py-4" />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $categories->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
