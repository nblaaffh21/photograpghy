@extends('layouts.app')

@section('content')
    <style>
        body {
            background-color: #fffafa;
        }

        .text-pink-dark {
            color: #d63384;
        }

        .bg-soft-pink {
            background-color: #fce4ec;
            color: #d81b60;
            font-weight: bold;
        }

        .badge-selesai {
            background-color: #28a745;
            color: white;
        }

        .badge-pending {
            background-color: #ffc107;
            color: #212529;
        }

        .badge-verifikasi {
            background-color: #0d6efd;
            color: white;
        }

        /* Badge baru */
        .badge-batal {
            background-color: #dc3545;
            color: white;
        }

        .table-card {
            border-radius: 20px;
            overflow: hidden;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .btn-whatsapp {
            color: #25d366;
            transition: 0.3s;
        }

        .btn-whatsapp:hover {
            color: #128c7e;
            transform: scale(1.1);
        }

        .img-proof {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        .img-proof:hover {
            transform: scale(1.2);
        }
    </style>

    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-pink-dark mb-0">📦 Pesanan Masuk</h3>
                <p class="text-muted small">Kelola dan pantau pesanan pelanggan Anda dalam satu tempat.</p>
            </div>
            <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 shadow-sm">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Dashboard
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fa-solid fa-circle-check fs-4 me-3"></i>
                    <div>{{ session('success') }}</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card table-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-soft-pink">
                        <tr>
                            <th class="ps-4 py-3">PELANGGAN</th>
                            <th class="py-3">PAKET</th>
                            <th class="py-3">BUKTI BAYAR</th> {{-- Kolom Baru --}}
                            <th class="py-3">TOTAL</th>
                            <th class="py-3">STATUS</th>
                            <th class="py-3 text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bookings as $book)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <div class="bg-soft-pink rounded-circle d-flex align-items-center justify-content-center"
                                                style="width: 40px; height: 40px;">
                                                <i class="fa-solid fa-user"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $book->name }}</div>
                                            <div class="text-muted small">
                                                <i class="fa-solid fa-calendar-day me-1"></i>
                                                {{ \Carbon\Carbon::parse($book->booking_date)->format('d M Y') }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge rounded-pill bg-light text-pink-dark border border-pink px-3">
                                        {{ $book->package_name }}
                                    </span>
                                </td>
                                <td>
                                    @if ($book->proof_image)
                                        <a href="{{ asset('storage/' . $book->proof_image) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $book->proof_image) }}" class="img-thumbnail"
                                                style="width: 80px; height: 50px; object-fit: cover;" alt="Bukti Bayar">
                                        </a>
                                    @else
                                        <span class="text-muted small italic">Belum ada bukti</span>
                                    @endif
                                </td>
                                <td class="fw-bold text-pink-dark">
                                    Rp {{ number_format($book->price, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if ($book->status == 'Selesai')
                                        <span class="badge badge-selesai px-3 rounded-pill"><i
                                                class="fa-solid fa-check-double me-1"></i> Selesai</span>
                                    @elseif($book->status == 'Menunggu Verifikasi')
                                        <span class="badge badge-verifikasi px-3 rounded-pill"><i
                                                class="fa-solid fa-clock me-1"></i> Perlu Dicek</span>
                                    @elseif($book->status == 'Batal')
                                        <span class="badge badge-batal px-3 rounded-pill"><i
                                                class="fa-solid fa-xmark me-1"></i> Batal</span>
                                    @else
                                        <span class="badge badge-pending px-3 rounded-pill"><i
                                                class="fa-solid fa-spinner fa-spin me-1"></i> Pending</span>
                                    @endif
                                </td>
                                <td class="text-center pe-3">
                                    <div class="d-flex justify-content-center align-items-center gap-2">
                                        {{-- Dropdown Update Status --}}
                                        <form action="{{ route('admin.bookings.updateStatus', $book->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" onchange="this.form.submit()"
                                                class="form-select form-select-sm rounded-pill shadow-sm {{ $book->status == 'Selesai' ? 'bg-light text-muted' : '' }}"
                                                style="width: 135px; border-color: #fce4ec;"
                                                {{ $book->status == 'Selesai' ? 'disabled' : '' }}>
                                                <option value="Pending" {{ $book->status == 'Pending' ? 'selected' : '' }}>
                                                    Pending</option>
                                                <option value="Menunggu Verifikasi"
                                                    {{ $book->status == 'Menunggu Verifikasi' ? 'selected' : '' }}>
                                                    Verifikasi</option>
                                                <option value="Selesai" {{ $book->status == 'Selesai' ? 'selected' : '' }}>
                                                    Selesai/Lunas</option>
                                                <option value="Batal" {{ $book->status == 'Batal' ? 'selected' : '' }}>
                                                    Batal</option>
                                            </select>
                                        </form>

                                        {{-- WhatsApp --}}
                                        @if ($book->phone)
                                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $book->phone) }}"
                                                target="_blank" class="btn-whatsapp fs-5" title="Hubungi WhatsApp">
                                                <i class="fa-brands fa-whatsapp"></i>
                                            </a>
                                        @endif

                                        {{-- Delete --}}
                                        <form action="{{ route('admin.bookings.destroy', $book->id) }}" method="POST"
                                            onsubmit="return confirm('Hapus data pesanan ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn text-danger btn-sm p-0">
                                                <i class="fa-solid fa-trash-can fs-6"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">Belum ada pesanan masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
