@extends('layouts.app')

@section('content')
    <style>
        html {
            scroll-behavior: smooth;
        }

        /* Tema Pink Global */
        body {
            background-color: #fff0f5;
            color: #4a4a4a;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        /* Hero Section - Full Screen */
        .hero-section {
            background: linear-gradient(rgba(255, 105, 180, 0.4), rgba(0, 0, 0, 0.7)),
                url('https://images.unsplash.com/photo-1452587925148-ce544e77e70d?q=80&w=1000');
            background-size: cover;
            background-position: center;
            height: 100vh;
            /* Memenuhi satu layar penuh */
            display: flex;
            align-items: center;
            border-bottom: 5px solid #ff69b4;
        }

        .section-padding {
            padding: 100px 0;
        }

        /* Pricing Cards */
        .pricing-card {
            background-color: #ffffff;
            border: 2px solid #ffdae0;
            border-radius: 20px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            min-height: 420px;
        }

        .pricing-card:hover {
            border-color: #ff69b4;
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(255, 105, 180, 0.2);
        }

        .pricing-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .text-pink {
            color: #ff69b4 !important;
        }

        .btn-pink {
            background-color: #ff69b4;
            color: white;
            border-radius: 50px;
            font-weight: bold;
            transition: 0.3s;
            border: none;
        }

        .btn-pink:hover {
            background-color: #ff1493;
            color: white;
            transform: scale(1.05);
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin-bottom: 20px;
        }

        .feature-list li {
            padding: 8px 0;
            border-bottom: 1px solid #fff0f5;
            font-size: 0.85rem;
            text-align: left;
        }

        .feature-list li i {
            color: #ff69b4;
            margin-right: 8px;
        }

        /* Gallery/Portfolio */
        .gallery-container {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            transition: transform 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .gallery-container:hover {
            transform: scale(1.03);
        }

        .gallery-img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 15px;
            transition: 0.3s;
        }

        .gallery-img:hover {
            transform: scale(1.05);
        }

        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 105, 180, 0.85);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
            color: white;
        }

        .gallery-container:hover .gallery-overlay {
            opacity: 1;
        }

        /* Floating WhatsApp */
        .btn-whatsapp {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: #25d366;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            transition: 0.3s;
            text-decoration: none;
        }

        .btn-whatsapp:hover {
            transform: scale(1.1);
            color: white;
        }

        /* Section Animations */
        .fade-in-section {
            opacity: 0;
            transform: translateY(30px);
            transition: 0.8s all ease-out;
        }

        .fade-in-section.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>

    <div class="hero-section text-white shadow" id="beranda">
        <div class="container text-center">
            <h1 class="display-3 fw-bold mb-3">Capture Your Best Moments</h1>
            <p class="lead mb-4 fs-4">Fotografi Profesional dengan Sentuhan Estetik & Kasih Sayang.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="#pricing" class="btn btn-pink btn-lg px-5 shadow">Lihat Paket</a>
                <a href="#gallery" class="btn btn-outline-light btn-lg px-5 rounded-pill">Portofolio</a>
            </div>
        </div>
    </div>

    <div class="container section-padding fade-in-section" id="pricing">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-pink">Pilihan Paket Fotografi</h2>
            <p class="text-muted">Klik "Pilih Paket" untuk langsung melakukan pemesanan</p>
        </div>

        <div class="row g-4 justify-content-center">
            @php
                $packages = [
                    [
                        'name' => 'FOTO WEDDING',
                        'slug' => 'foto-wedding',
                        'old' => '4.500.000',
                        'price' => '2.500.000',
                        'icon' => 'fa-ring',
                        'features' => [
                            '1 Professional Fotografer',
                            'Unlimited Foto',
                            'Flashdisk 16GB',
                            'Cetak 10R + Frame',
                        ],
                    ],
                    [
                        'name' => 'PAKET LITE',
                        'slug' => 'paket-lite',
                        'old' => '5.500.000',
                        'price' => '3.500.000',
                        'icon' => 'fa-bolt',
                        'features' => ['1 Fotografer', '1 Videografer', 'Video Teaser 1 Menit', 'Unlimited Foto'],
                    ],
                    [
                        'name' => 'PAKET SILVER',
                        'slug' => 'paket-silver',
                        'old' => '7.500.000',
                        'price' => '5.500.000',
                        'icon' => 'fa-star',
                        'features' => ['1 Fotografer', '1 Videografer', 'Video Clip 3 Menit', 'Album Kolase 10 Hal'],
                    ],
                    [
                        'name' => 'PAKET GOLD',
                        'slug' => 'paket-gold',
                        'old' => '9.000.000',
                        'price' => '7.000.000',
                        'icon' => 'fa-crown',
                        'features' => ['2 Fotografer', '1 Videografer', 'Video Cinematic', 'Drone Session'],
                    ],
                    [
                        'name' => 'PAKET DIAMOND',
                        'slug' => 'paket-diamond',
                        'old' => '12.000.000',
                        'price' => '10.000.000',
                        'icon' => 'fa-gem',
                        'features' => ['Full Crew', 'Video Dokumentasi', 'Same Day Edit', 'Exclusive Box'],
                    ],
                ];
            @endphp

            @foreach ($packages as $p)
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card pricing-card h-100 text-center py-4 px-3 d-flex flex-column shadow-sm">
                        <div class="mb-3 text-pink fs-1"><i class="fa-solid {{ $p['icon'] }}"></i></div>
                        <h5 class="fw-bold mb-1">{{ $p['name'] }}</h5>
                        <p class="text-muted text-decoration-line-through small mb-0">Rp{{ $p['old'] }}</p>
                        <h4 class="text-pink fw-bold mb-3">Rp{{ $p['price'] }}</h4>

                        <ul class="feature-list flex-grow-1">
                            @foreach ($p['features'] as $f)
                                <li><i class="fa-solid fa-check-circle"></i>{{ $f }}</li>
                            @endforeach
                        </ul>

                        <a href="{{ route('booking.order', $p['slug']) }}" class="btn btn-pink btn-md w-100 shadow-sm mt-2">
                            Pilih Paket
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="container section-padding fade-in-section" id="gallery">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-pink">Karya Terbaru Kami</h2>
            <div class="mx-auto" style="width: 60px; height: 4px; background: #ff69b4; border-radius: 2px;"></div>
        </div>

        <div class="row g-4">
            @forelse($galleries as $photo)
                <div class="col-md-4">
                    <div class="card h-100 border-0 gallery-container">
                        <img src="{{ asset('storage/' . $photo->image) }}" class="card-img-top"
                            style="height: 350px; object-fit: cover;">
                        <div class="gallery-overlay p-4 text-center">
                            <div>
                                <h5 class="fw-bold mb-1">{{ $photo->title }}</h5>
                                <span class="badge bg-white text-pink mb-3 px-3 rounded-pill">{{ $photo->category }}</span>
                                <br>
                                <button class="btn btn-light btn-sm rounded-pill fw-bold">Lihat Detail</button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/4076/4076549.png" width="80"
                        class="opacity-25 mb-3">
                    <p class="text-muted">Belum ada foto di galeri kami.</p>
                </div>
            @endforelse
        </div>
    </div>

    <a href="https://wa.me/6281234567890" class="btn-whatsapp" target="_blank">
        <i class="fa-brands fa-whatsapp"></i>
    </a>

    <footer class="bg-white py-5 border-top">
        <div class="container text-center">
            <h4 class="fw-bold text-pink">Photography Service</h4>
            <p class="text-muted small">© 2026 Photography. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Animasi Fade In saat scroll
        const observerOptions = {
            threshold: 0.1
        };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in-section').forEach(section => {
            observer.observe(section);
        });

        window.addEventListener('scroll', () => {
            const sections = document.querySelectorAll('div[id]'); // Mengambil semua div yang punya ID
            const scrollPos = window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop;

            sections.forEach(section => {
                // Jika posisi scroll berada di dalam area section (dengan offset 100px agar lebih responsif)
                if (scrollPos >= section.offsetTop - 100 && scrollPos < section.offsetTop + section
                    .offsetHeight - 100) {
                    const id = section.getAttribute('id');
                    // Update URL tanpa melakukan reload halaman
                    history.replaceState(null, null, `#${id}`);

                    // Opsional: Memberikan class 'active' pada menu navbar yang sesuai
                    document.querySelectorAll('.nav-link').forEach(link => {
                        link.classList.remove('text-pink', 'fw-bold');
                        if (link.getAttribute('href').includes(`#${id}`)) {
                            link.classList.add('text-pink', 'fw-bold');
                        }
                    });
                }
            });
        });
    </script>
@endsection
