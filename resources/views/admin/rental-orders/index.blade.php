@extends('layouts.admin')
@section('page_title', 'Pesanan Sewa')

@section('content')
    <div class="card">
        <div class="card-header"><h5 class="mb-0">Pesanan Sewa Wisatawan</h5></div>

        <div class="card-body pt-0">
            <form method="GET" class="row g-2">
                <div class="col-md-3">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kode sewa (RNT-...)">
                </div>
                <div class="col-md-3">
                    <select name="payment" class="form-select">
                        <option value="">Semua Pembayaran</option>
                        @foreach ($paymentStatuses as $key => $s)
                            <option value="{{ $key }}" @selected(request('payment') === $key)>{{ $s['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $key => $s)
                            <option value="{{ $key }}" @selected(request('status') === $key)>{{ $s['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-outline-primary">Filter</button>
                    <a href="{{ route('admin.rental-orders.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Penyewa</th>
                        <th>Barang</th>
                        <th>Tanggal & Durasi</th>
                        <th>Qty</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td class="fw-medium">{{ $order->rental_code }}</td>
                            <td>
                                {{ $order->tourist?->name ?? '-' }}
                                <div class="small text-muted">{{ $order->tourist?->phone }}</div>
                            </td>
                            <td>
                                {{ $order->rentalItem->name }}
                                <div class="small text-muted">{{ $order->rentalItem->place_name }}</div>
                            </td>
                            <td>
                                {{ $order->rental_date->format('d M Y') }}
                                <div class="small text-muted">{{ $order->duration }} {{ $order->rentalItem->price_unit }}</div>
                            </td>
                            <td>{{ $order->qty }}</td>
                            <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td>
                                <div class="small">{{ $order->payment_method_label }}</div>
                                <span class="badge bg-label-{{ $order->payment_status_color }}">{{ $order->payment_status_label }}</span>
                            </td>
                            <td><span class="badge bg-label-{{ $order->status_color }}">{{ $order->status_label }}</span></td>
                            <td class="text-end text-nowrap">
                                @if ($order->status !== 'cancelled' && $order->payment_status !== 'paid' && $order->payment_method !== 'cash')
                                    <form method="POST" action="{{ route('admin.rental-orders.payment', $order) }}" class="d-inline"
                                          onsubmit="return confirm('Konfirmasi pembayaran {{ $order->rental_code }} sudah diterima?')">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-success">Konfirmasi Bayar</button>
                                    </form>
                                @endif
                                @if ($order->status === 'booked')
                                    <form method="POST" action="{{ route('admin.rental-orders.status', $order) }}" class="d-inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="picked_up">
                                        <button class="btn btn-sm btn-primary">Serahkan</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.rental-orders.status', $order) }}" class="d-inline"
                                          onsubmit="return confirm('Batalkan pesanan ini? Stok akan dikembalikan.')">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="cancelled">
                                        <button class="btn btn-sm btn-outline-danger">Batalkan</button>
                                    </form>
                                @elseif ($order->status === 'picked_up')
                                    <form method="POST" action="{{ route('admin.rental-orders.status', $order) }}" class="d-inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="returned">
                                        <button class="btn btn-sm btn-success">Tandai Dikembalikan</button>
                                    </form>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted py-5">Belum ada pesanan sewa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">{{ $orders->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
