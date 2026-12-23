@extends('layouts.admin')
@section('page_title', 'Kurasi Tenant UMKM')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5 class="mb-1">Kurasi Tenant UMKM</h5>
            <p class="text-muted mb-0">Kelola dan verifikasi pendaftaran tenant UMKM.</p>
        </div>

        <div class="card-body pt-0">
            <form method="GET" action="{{ route('admin.tenants.index') }}" class="row g-2">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control"
                           placeholder="Cari nama usaha atau pemilik..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" @selected(request('status') === 'pending')>Menunggu</option>
                        <option value="approved" @selected(request('status') === 'approved')>Disetujui</option>
                        <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
                    </select>
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button class="btn btn-outline-primary"><i class="bx bx-search me-1"></i> Filter</button>
                    <a href="{{ route('admin.tenants.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Usaha</th>
                        <th>Pemilik</th>
                        <th>Kategori</th>
                        <th>Telepon</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tenants as $tenant)
                        <tr>
                            <td>{{ $tenants->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="fw-medium">{{ $tenant->name }}</div>
                                <div class="small text-muted">{{ $tenant->user->email ?? '-' }}</div>
                            </td>
                            <td>{{ $tenant->user->name ?? '-' }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $tenant->category)) }}</td>
                            <td>{{ $tenant->phone ?? '-' }}</td>
                            <td>
                                @if ($tenant->status === 'approved')
                                    <x-badge color="success">Disetujui</x-badge>
                                @elseif ($tenant->status === 'rejected')
                                    <x-badge color="danger">Ditolak</x-badge>
                                @else
                                    <x-badge color="warning">Menunggu</x-badge>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.tenants.show', $tenant) }}"
                                   class="btn btn-sm btn-outline-info" title="Detail">
                                    <i class="bx bx-show"></i>
                                </a>

                                @if ($tenant->status !== 'approved')
                                    <form method="POST"
                                          action="{{ route('admin.tenants.approve', $tenant) }}"
                                          class="d-inline"
                                          onsubmit="return confirm('Setujui tenant ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-success" title="Setujui">
                                            <i class="bx bx-check"></i>
                                        </button>
                                    </form>
                                @endif

                                @if ($tenant->status !== 'rejected')
                                    <form method="POST"
                                          action="{{ route('admin.tenants.reject', $tenant) }}"
                                          class="d-inline"
                                          onsubmit="return confirm('Tolak tenant ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Tolak">
                                            <i class="bx bx-x"></i>
                                        </button>
                                    </form>
                                @else
                                    <form method="POST"
                                          action="{{ route('admin.tenants.destroy', $tenant) }}"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus pengajuan tenant yang ditolak ini? Data booth event terkait juga akan terhapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <x-empty-state icon="bx-store" message="Belum ada data tenant UMKM." class="py-4" />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $tenants->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
