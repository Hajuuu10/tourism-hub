@extends('layouts.app')
@section('title', 'Beranda - Tourism Hub')

@section('content')
    <h2>Selamat datang di Tourism Hub</h2>
    <p class="text-muted">Portal Dinas Pariwisata: wisata, seni budaya, dan tenant UMKM.</p>

    <div class="d-flex gap-2">
        <a href="{{ route('umkm.login') }}" class="btn btn-outline-primary">Portal UMKM</a>
        <a href="{{ route('admin.login') }}" class="btn btn-outline-secondary">Portal Admin</a>
    </div>
@endsection