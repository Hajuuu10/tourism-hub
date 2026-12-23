@extends('layouts.admin')
@section('page_title', 'Detail Tenant UMKM')

@section('content')
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1">Detail Tenant UMKM</h5>
                <p class="text-muted mb-0">Informasi lengkap pendaftaran usaha.</p>
            </div>

            <a href="{{ route('admin.tenants.index') }}" class="btn btn-outline-secondary">
                <i class="bx bx-arrow-back me-1"></i> Kembali
            </a>
        </div>

        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label text-muted">Nama Usaha</label>
                    <h6>{{ $tenant->name }}</h6>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-muted">Nama Pemilik</label>
                    <h6>{{ $tenant->user->name ?? '-' }}</h6>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-muted">Email</label>
                    <h6>{{ $tenant->user->email ?? '-' }}</h6>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-muted">Nomor Telepon</label>
                    <h6>{{ $tenant->phone ?? '-' }}</h6>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-muted">Kategori Usaha</label>
                    <h6>{{ ucfirst(str_replace('_', ' ', $tenant->category)) }}</h6>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-muted">Jenis Produk</label>
                    <h6>{{ $tenant->product_type ?? '-' }}</h6>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-muted">Kisaran Harga</label>
                    <h6>{{ $tenant->price_range ?? '-' }}</h6>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-muted">Status Kurasi</label>
                    <div>
                        @if ($tenant->status === 'approved')
                            <x-badge color="success">Disetujui</x-badge>
                        @elseif ($tenant->status === 'rejected')
                            <x-badge color="danger">Ditolak</x-badge>
                        @else
                            <x-badge color="warning">Menunggu</x-badge>
                        @endif
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label text-muted">Alamat Usaha</label>
                    <p class="mb-0">{{ $tenant->address ?? '-' }}</p>
                </div>
            </div>

            <hr>

            <h6 class="mb-3">Keputusan Admin</h6>

            <div class="d-flex gap-2">
                @if ($tenant->status !== 'approved')
                    <form method="POST"
                          action="{{ route('admin.tenants.approve', $tenant) }}"
                          onsubmit="return confirm('Setujui tenant ini?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success">
                            <i class="bx bx-check me-1"></i> Setujui Tenant
                        </button>
                    </form>
                @endif

                @if ($tenant->status !== 'rejected')
                    <form method="POST"
                          action="{{ route('admin.tenants.reject', $tenant) }}"
                          onsubmit="return confirm('Tolak tenant ini?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-danger">
                            <i class="bx bx-x me-1"></i> Tolak Tenant
                        </button>
                    </form>
                @else
                    <form method="POST"
                          action="{{ route('admin.tenants.destroy', $tenant) }}"
                          onsubmit="return confirm('Yakin ingin menghapus pengajuan tenant yang ditolak ini? Data booth event terkait juga akan terhapus.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bx bx-trash me-1"></i> Hapus Pengajuan
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection
