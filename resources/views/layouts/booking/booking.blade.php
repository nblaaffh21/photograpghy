@extends('layouts.app')

@section('content')
    <style>
        body {
            background-color: #fff0f5;
        }

        .order-card {
            border-radius: 25px;
            border: none;
            box-shadow: 0 15px 35px rgba(255, 105, 180, 0.15);
        }

        .header-order {
            background: linear-gradient(45deg, #ff69b4, #ff1493);
            color: white;
            border-radius: 25px 25px 0 0;
            padding: 30px;
        }

        .btn-confirm {
            background-color: #ff69b4;
            color: white;
            border-radius: 50px;
            font-weight: bold;
            padding: 12px;
            border: none;
            transition: 0.3s;
        }

        .btn-confirm:hover {
            background-color: #ff1493;
            transform: scale(1.02);
            color: white;
        }

        .price-badge {
            background-color: #fff9fa;
            border: 2px dashed #ff69b4;
            border-radius: 15px;
        }

        .form-control:focus {
            border-color: #ff69b4;
            box-shadow: 0 0 0 0.25 r em rgba(255, 105, 180, 0.25);
        }

        .text-pink {
            color: #ff69b4 !important;
        }
    </style>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card order-card">
                    <div class="header-order text-center">
                        <h3 class="fw-bold mb-0">Form Pemesanan</h3>
                        <p class="mb-0 opacity-75">Detail paket: {{ $packageName }}</p>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('booking.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="package_name" value="{{ $packageName }}">
                            <input type="hidden" name="price" value="{{ $packagePrice }}">
                            <input type="hidden" name="status" value="Pending">

                            <div class="mb-4 p-3 text-center price-badge">
                                <span class="text-muted small d-block">Harga Paket:</span>
                                <h2 class="text-pink fw-bold mb-0">Rp {{ number_format($packagePrice, 0, ',', '.') }}</h2>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small">NAMA LENGKAP</label>
                                <input type="text" name="name" class="form-control form-control-lg shadow-none"
                                    placeholder="Masukkan nama lengkap" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small">EMAIL</label>
                                <input type="email" name="email" class="form-control form-control-lg shadow-none"
                                    placeholder="@gmail.com" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small">NOMOR TELEPON (WA)</label>
                                <input type="text" name="phone" class="form-control form-control-lg shadow-none"
                                    placeholder="0812xxxxxxx" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold small">TANGGAL ACARA</label>
                                <input type="date" name="booking_date" class="form-control form-control-lg shadow-none"
                                    required>
                            </div>

                            <button type="submit" class="btn btn-confirm w-100 shadow-sm">
                                KONFIRMASI BOOKING SEKARANG
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
