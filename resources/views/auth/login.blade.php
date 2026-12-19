@extends('layouts.auth')
@section('title', $config['title'])

@section('content')
    <h4 class="mb-1">{{ $config['title'] }}</h4>
    <p class="text-muted">{{ $config['subtitle'] }}</p>

    <form method="POST" action="{{ route($config['action']) }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror" required autofocus>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror" required>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="form-check mb-3">
            <input type="checkbox" name="remember" class="form-check-input" id="remember">
            <label class="form-check-label" for="remember">Ingat saya</label>
        </div>
        <button class="btn btn-primary w-100">Masuk</button>
    </form>

    @if ($config['register'])
        <p class="text-center mt-3 mb-0">
            Belum punya akun? <a href="{{ route($config['register']) }}">Daftar</a>
        </p>
    @endif

    @php
        $portals = ['login' => 'Wisatawan', 'umkm.login' => 'UMKM', 'admin.login' => 'Admin Dinas'];
    @endphp
    <hr class="my-4">
    <div class="text-center small">
        <span class="text-muted">Masuk sebagai:</span>
        @foreach ($portals as $name => $label)
            @if (request()->routeIs($name))
                <strong>{{ $label }}</strong>
            @else
                <a href="{{ route($name) }}">{{ $label }}</a>
            @endif
            @if (! $loop->last) &middot; @endif
        @endforeach
    </div>
@endsection