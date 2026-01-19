@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white border-0 p-4">
            <div class="row align-items-center">
                <div class="col-6">
                    <h3 class="brand-text mb-0">PHOTOSERVICE</h3>
                    <p class="text-muted small mb-0">Invoice #ORD-{{ $booking->id }}</p>
                </div>
                <div class="col-6 text-end">
                    <span class="badge {{ $booking->status == 'Selesai' ? 'bg-success' : 'bg-warning' }} rounded-pill px-3">
                        {{ strtoupper($booking->status) }}
                    </span>
                </div>
            </div>
        </div>
        <div class="card-body p-4">
            <div class="row mb-4">
                <div class="col-sm-6">
                    <h6 class="fw-bold text-muted">Ditagihkan kepada:</h6>
                    <p class="mb-0 fw-bold">{{ $booking->name }}</p>
                    <p class="text-muted small">{{ $booking->email }}<br>{{ $booking->phone }}</p>
                </div>
                <div class="col-sm-6 text-sm-end">
                    <h6 class="fw-bold text-muted">Tanggal Pesanan:</h6>
                    <p>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d F Y') }}</p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table">
                    <thead class="bg-light">
                        <tr>
                            <th>Layanan/Paket</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $booking->package_name }}</td>
                            <td class="text-end fw-bold">Rp {{ number_format($booking->price, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="row justify-content-end mt-4">
                <div class="col-md-4 text-end">
                    <p class="mb-1">Subtotal: Rp {{ number_format($booking->price, 0, ',', '.') }}</p>
                    <h4 class="text-pink fw-bold">Total: Rp {{ number_format($booking->price, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="card-footer bg-light border-0 p-4 text-center">
            <button onclick="window.print()" class="btn btn-outline-dark rounded-pill px-4 me-2">
                <i class="fa-solid fa-print me-2"></i> Cetak Invoice
            </button>
            <a href="{{ route('user.history') }}" class="btn btn-pink rounded-pill px-4">Kembali</a>
        </div>
    </div>
</div>
@endsection