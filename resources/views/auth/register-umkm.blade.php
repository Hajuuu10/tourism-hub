@extends('layouts.auth')
@section('title', 'Daftar Tenant UMKM')

@section('content')
    <h4 class="mb-1">Daftar Tenant UMKM</h4>
    <p class="text-muted">Daftarkan usaha Anda untuk mengajukan booth pada event Dinas.</p>

    <form method="POST" action="{{ route('umkm.register') }}">
        @csrf
        @foreach ([
            ['name', 'Nama Pemilik', 'text'],
            ['business_name', 'Nama Usaha', 'text'],
        ] as [$field, $label, $type])
            <div class="mb-3">
                <label class="form-label">{{ $label }}</label>
                <input type="{{ $type }}" name="{{ $field }}" value="{{ old($field) }}"
                       class="form-control @error($field) is-invalid @enderror" required>
                @error($field) <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        @endforeach

        <div class="mb-3">
            <label class="form-label">Kategori Usaha</label>
            <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                <option value="">-- Pilih --</option>
                @foreach (['kuliner' => 'Kuliner', 'kriya' => 'Kriya', 'penginapan' => 'Penginapan', 'rest_area' => 'Rest Area', 'sewa_motor' => 'Sewa Motor'] as $val => $text)
                    <option value="{{ $val }}" @selected(old('category') === $val)>{{ $text }}</option>
                @endforeach
            </select>
            @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        @foreach ([
            ['phone', 'No. HP / WhatsApp', 'text'],
            ['email', 'Email', 'email'],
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

    <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="{{ route('umkm.login') }}">Masuk</a></p>
@endsection