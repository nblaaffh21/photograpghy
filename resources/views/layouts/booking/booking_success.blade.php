    @extends('layouts.app')

    @section('content')
        <style>
            .success-card {
                max-width: 600px;
                border-radius: 30px;
                border: none;
                transition: transform 0.3s ease;
            }

            .icon-box {
                width: 100px;
                height: 100px;
                background: #f0fff4;
                color: #28a745;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 25px;
                font-size: 50px;
            }

            .btn-invoice {
                background-color: white;
                border: 2px solid var(--hot-pink);
                color: var(--hot-pink);
                font-weight: 700;
            }

            .btn-invoice:hover {
                background-color: var(--soft-pink);
                color: var(--deep-pink);
            }
        </style>

        <div class="container py-5 mt-4">
            <div class="row justify-content-center">
                <div class="col-md-8 text-center">
                    <div class="card success-card shadow-lg p-4 p-md-5 mx-auto">
                        <div class="icon-box shadow-sm">
                            <i class="fa-solid fa-check-double"></i>
                        </div>

                        <h2 class="fw-bold text-pink mb-3">Pemesanan Berhasil!</h2>
                        <p class="text-muted px-md-4">
                            Terima kasih **{{ $booking->name }}**, pesanan Anda untuk paket **{{ $booking->package_name }}**
                            telah kami terima.
                            Admin kami akan segera menghubungi Anda melalui WhatsApp/Email untuk konfirmasi jadwal.
                        </p>

                        <hr class="my-4 opacity-25">

                        <div class="row text-start mb-4 bg-light p-3 rounded-4">
                            <div class="col-6 mb-2">
                                <small class="text-muted d-block">ID Pesanan</small>
                                <span class="fw-bold text-dark">#ORD-{{ $booking->id }}</span>
                            </div>
                            <div class="col-6 mb-2 text-end">
                                <small class="text-muted d-block">Total Bayar</small>
                                <span class="fw-bold text-pink">Rp {{ number_format($booking->price, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="text-start mb-4 p-3 border rounded-4"
                            style="border-style: dashed !important; border-color: var(--hot-pink) !important; background-color: #fffafb;">
                            <h6 class="fw-bold text-pink mb-3"><i class="fa-solid fa-credit-card me-2"></i>Instruksi
                                Pembayaran:</h6>
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-white p-2 rounded shadow-sm me-3">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5c/Bank_Central_Asia.svg/1200px-Bank_Central_Asia.svg.png"
                                        alt="BCA" width="50">
                                </div>
                                <div>
                                    <small class="text-muted d-block">Transfer Bank BCA</small>
                                    <span class="fw-bold">123-456-7890</span>
                                    <small class="d-block text-muted">a.n. Photography Service</small>
                                </div>
                            </div>
                            <p class="small text-muted mb-0">
                                <i class="fa-solid fa-circle-info me-1"></i> Sertakan kode
                                <strong>#ORD-{{ $booking->id }}</strong> pada berita transfer atau kirim bukti bayar
                                melalui WhatsApp.
                            </p>
                        </div>

                        <div class="d-grid gap-3">
                            <a href="{{ route('user.checkout', $booking->id) }}"
                                class="btn btn-pink rounded-pill py-3 shadow-sm fw-bold">
                                <i class="fa-solid fa-upload me-2"></i> UPLOAD BUKTI PEMBAYARAN
                            </a>

                            <a href="{{ route('user.invoice', $booking->id) }}" class="btn btn-invoice rounded-pill py-3">
                                <i class="fa-solid fa-file-invoice me-2"></i> LIHAT INVOICE & DETAIL
                            </a>

                            <a href="{{ url('/') }}" class="btn btn-light rounded-pill py-2 text-muted">
                                <i class="fa-solid fa-house me-2"></i> Kembali ke Beranda
                            </a>
                        </div>

                        <p class="small text-muted mt-4">
                            Butuh bantuan? <a href="https://wa.me/62812345678" class="text-pink fw-bold">Hubungi WhatsApp
                                Kami</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @endsection
