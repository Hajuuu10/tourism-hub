@guest
    <a href="{{ route('login') }}" class="btn btn-primary w-100">
        <i class="bx bx-cart me-1"></i> Masuk untuk Beli Tiket
    </a>
@else
    @if (auth()->user()->role === 'wisatawan')
        <button class="btn btn-primary w-100" disabled>
            <i class="bx bx-cart me-1"></i> Tambah ke Keranjang (segera hadir)
        </button>
    @else
        <div class="alert alert-info mb-0 small">
            Anda masuk sebagai <strong>{{ auth()->user()->role }}</strong>. Pembelian tiket khusus akun wisatawan.
        </div>
    @endif
@endguest