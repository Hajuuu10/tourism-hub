@extends('layouts.auth')
@section('title', 'Daftar Wisatawan')

@section('content')
    <h4 class="mb-1">Daftar Wisatawan</h4>
    <p class="text-muted">Buat akun untuk membeli tiket dan menyusun itinerary.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <x-form.input name="name" label="Nama Lengkap" required autofocus />
        <x-form.input name="email" label="Email" type="email" required />
        <x-form.input name="phone" label="No. HP" type="tel" required help="Dipakai untuk notifikasi E-Ticket." />
        <x-form.input name="origin_city" label="Asal Kota" required />
        <x-form.input name="password" label="Password" type="password" required help="Minimal 8 karakter." />
        <x-form.input name="password_confirmation" label="Konfirmasi Password" type="password" required />

        <button class="btn btn-primary w-100">Daftar</button>
    </form>

    <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection