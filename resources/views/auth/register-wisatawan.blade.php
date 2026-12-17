@extends('layouts.auth')
@section('title', 'Daftar Wisatawan')

@section('content')
    <h4 class="mb-1">Daftar Wisatawan</h4>
    <p class="text-muted">Buat akun untuk membeli tiket dan menyusun itinerary.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        @foreach ([
            ['name', 'Nama Lengkap', 'text'],
            ['email', 'Email', 'email'],
            ['phone', 'No. HP', 'text'],
            ['origin_city', 'Asal Kota', 'text'],
        ] as [$field, $label, $type])
            <div class="mb-3">
                <label class="form-label">{{ $label }}</label>
                <input type="{{ $type }}" name="{{ $field }}" value="{{ old($field) }}"
                       class="form-control @error($field) is-invalid @enderror" required>
                @error($field) <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        @endforeach
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror" required>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
        <button class="btn btn-primary w-100">Daftar</button>
    </form>

    <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection