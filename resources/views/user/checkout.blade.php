@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg rounded-4 p-4">
                <h4 class="fw-bold text-pink text-center mb-4">Metode Pembayaran</h4>
                
                <div class="alert bg-soft-pink border-0 text-center mb-4">
                    <p class="mb-1 small">Silakan transfer sesuai nominal:</p>
                    <h3 class="fw-bold text-pink">Rp {{ number_format($booking->price, 0, ',', '.') }}</h3>
                </div>

                <div class="mb-4">
                    <label class="fw-bold mb-2">Pilih Bank Transfer:</label>
                    <div class="border rounded-3 p-3 mb-2 d-flex align-items-center">
                        <i class="fa-solid fa-building-columns text-pink me-3 fs-4"></i>
                        <div>
                            <span class="d-block fw-bold">BANK BCA</span>
                            <small class="text-muted">123-456-7890 a/n Photoservice</small>
                        </div>
                    </div>
                </div>

                <form action="{{ route('user.payment.store', $booking->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Unggah Bukti Transfer</label>
                        <input type="file" name="proof_image" class="form-control" required>
                        <small class="text-muted">Format: JPG, PNG (Maks 2MB)</small>
                    </div>
                    
                    <button type="submit" class="btn btn-pink w-100 rounded-pill py-2 fw-bold">
                        Konfirmasi Pembayaran
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection