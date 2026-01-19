@extends('layouts.app')

@section('content')
    <style>
        .history-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(255, 105, 180, 0.1);
        }

        .table-pink thead {
            background: linear-gradient(45deg, #ff69b4, #ff1493);
            color: white;
        }

        .badge-status {
            border-radius: 50px;
            padding: 5px 15px;
            font-size: 12px;
        }

        .bg-soft-pink {
            background-color: #fce4ec;
            color: #ff1493;
        }
    </style>

    <div class="container py-5">
        <div class="row mb-4">
            <div class="col">
                <h2 class="fw-bold"><i class="fa-solid fa-clock-rotate-left text-pink me-2"></i>Riwayat Pesanan Saya</h2>
                <p class="text-muted">Pantau status pesanan fotografi Anda di sini.</p>
            </div>
        </div>

        <div class="card history-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-pink">
                            <tr>
                                <th class="ps-4">Tgl Pesan</th>
                                <th>Paket</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $item)
                                <tr>
                                    <td class="ps-4">
                                        <span
                                            class="fw-bold">{{ \Carbon\Carbon::parse($item->booking_date)->format('d M Y') }}</span>
                                    </td>
                                    <td>{{ $item->package_name }}</td>
                                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td>
                                        @if ($item->status == 'Pending')
                                            <span class="badge bg-warning badge-status">Menunggu Konfirmasi</span>
                                        @elseif($item->status == 'Selesai')
                                            <span class="badge bg-success badge-status">Selesai</span>
                                        @else
                                            <span class="badge bg-soft-pink badge-status">{{ $item->status }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('user.invoice', $item->id) }}"
                                            class="btn btn-sm btn-pink rounded-pill px-3">
                                            <i class="fa-solid fa-file-invoice me-1"></i> Invoice
                                        </a>

                                        @if ($item->status == 'Pending')
                                            <a href="{{ route('user.checkout', $item->id) }}"
                                                class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                <i class="fa-solid fa-credit-card me-1"></i> Bayar
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <img src="https://illustrations.popsy.co/pink/no-messages.svg" alt="Empty"
                                            style="width: 150px;">
                                        <p class="mt-3 text-muted">Belum ada riwayat pesanan.</p>
                                        <a href="{{ url('/') }}#pricing" class="btn btn-pink rounded-pill px-4">Pesan
                                            Sekarang</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
