@extends('layouts.app')

@section('content')
    <style>
        .card-stat {
            border-radius: 20px;
            transition: transform 0.3s;
            border: none;
        }

        .card-stat:hover {
            transform: translateY(-5px);
        }

        .text-pink-dark {
            color: #d63384;
        }

        .bg-pink-gradient {
            background: linear-gradient(45deg, #ff69b4, #ff1493);
        }

        .bg-soft-pink {
            background-color: #fce4ec;
            color: #d81b60;
        }

        .btn-outline-pink {
            color: #ff69b4;
            border-color: #ff69b4;
            border-radius: 12px;
            font-weight: 600;
        }

        .btn-outline-pink:hover {
            background-color: #ff69b4;
            color: white;
        }

        .navbar-photography {
            background-color: white;
            box-shadow: 0 4px 15px rgba(255, 105, 180, 0.1);
            border-bottom: 2px solid #fce4ec;
        }

        .navbar-brand .brand-text {
            font-weight: 800;
            background: linear-gradient(45deg, #ff69b4, #ff1493);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 1px;
        }

        .nav-link-pink {
            color: #555 !important;
            font-weight: 600;
            transition: 0.3s;
            padding: 0.5rem 1rem;
            border-radius: 10px;
        }

        .nav-link-pink:hover {
            color: #ff1493 !important;
            background-color: #fce4ec;
        }

        .nav-link-pink.active {
            color: #ff1493 !important;
            background-color: #fce4ec;
        }

        .dropdown-menu-admin {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            padding: 10px;
        }

        .btn-logout-pink {
            background-color: #fce4ec;
            color: #d81b60;
            border-radius: 10px;
            font-weight: bold;
        }

        .btn-logout-pink:hover {
            background-color: #d81b60;
            color: white;
        }
    </style>

    <div class="container py-4">
        <div class="row mb-4 align-items-center">
            <div class="col-md-8">
                <h2 class="fw-bold text-pink-dark">Dashboard Admin </h2>
                <p class="text-muted">Pantau pendapatan dan portofolio Anda secara real-time.</p>
            </div>
            <div class="col-md-4 text-md-end">
                <span class="badge bg-soft-pink p-2 px-3 rounded-pill shadow-sm">
                    <i class="fa-solid fa-calendar-day me-1"></i> {{ date('d F Y') }}
                </span>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card shadow-sm bg-pink-gradient text-white p-3 card-stat">
                    <div class="card-body">
                        <div class="d-flex justify-content-between text-white-50">
                            <h6>Total Pendapatan</h6>
                            <i class="fa-solid fa-wallet"></i>
                        </div>
                        <h3 class="fw-bold mb-0">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm bg-white p-3 card-stat border-start border-pink border-5"
                    style="border-left: 5px solid #ff69b4 !important;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between text-muted">
                            <h6>Pesanan Selesai</h6>
                            <i class="fa-solid fa-check-double text-pink"></i>
                        </div>
                        <h3 class="fw-bold mb-0 text-pink">{{ $totalPesanan }} Pesanan</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm bg-soft-pink p-3 card-stat">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h6>Total Portofolio</h6>
                            <i class="fa-solid fa-camera-retro"></i>
                        </div>
                        <h3 class="fw-bold mb-0 text-pink-dark">{{ \App\Models\Gallery::count() }} Foto</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm h-100 rounded-4">
                    <div
                        class="card-header bg-white fw-bold py-3 border-0 d-flex justify-content-between align-items-center">
                        <span><i class="fa-solid fa-chart-line me-2 text-pink"></i>Grafik Pertumbuhan</span>
                    </div>
                    <div class="card-body">
                        <canvas id="revenueChart" style="max-height: 300px;"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 rounded-4">
                    <div class="card-header bg-white fw-bold py-3 border-0">Aksi Cepat</div>
                    <div class="card-body d-grid gap-3">
                        <a href="{{ route('gallery.create') }}" class="btn btn-outline-pink py-3">
                            <i class="fa-solid fa-plus me-2"></i> Tambah Foto
                        </a>
                        <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-dark py-3">
                            <i class="fa-solid fa-list me-2"></i> Kelola Pesanan
                        </a>
                        <div class="mt-auto bg-light p-3 rounded-3 text-center">
                            <p class="small text-muted mb-0">Update status pesanan ke <b>Selesai</b> untuk menambah
                                statistik.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('revenueChart');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($labelMinggu) !!},
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: {!! json_encode($grafikPendapatan) !!},
                    backgroundColor: 'rgba(255, 105, 180, 0.1)',
                    borderColor: '#ff69b4',
                    borderWidth: 3,
                    pointBackgroundColor: '#ff1493',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            display: false
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
@endsection
