@extends('landing.main')

@section('content')
    <section id="hero" class="hero-section">
        <div class="swiper heroSwiper hero-background-slider">
            <div class="swiper-wrapper">
                @if (isset($banners) && count($banners) > 0)
                    @foreach ($banners as $item)
                        <div class="swiper-slide">
                            <img src="{{ asset('storage/' . $item->picture) }}" alt="{{ $item->title }}">
                        </div>
                    @endforeach
                @else
                    <div class="swiper-slide">
                        <img src="{{ asset('img/pulau.jpg') }}" alt="Cityscape">
                        alt="Corporate Building">
                    </div>
                @endif
            </div>
            <div class="swiper-pagination"></div>
        </div>

        <div class="hero-overlay">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-10 col-xl-8">
                        <div class="hero-content" data-aos="fade-up" data-aos-duration="1500">
                            <div class="hero-tagline-wrapper">
                                <span class="hero-tagline">Leading Excellence & Innovation</span>
                            </div>
                            <h1 class="hero-title">
                                {{ $bannerContent?->title ?? 'Welcome to Our Company' }}<br>
                                <span class="text-accent-gradient">{{ $generalLanding?->company_name }}</span>
                            </h1>
                            <p class="hero-description">
                                {{ $bannerContent?->description ?? 'Berkomitmen memberikan nilai tambah melalui inovasi berkelanjutan dan integritas profesional. Kami hadir sebagai mitra strategis dalam mengakselerasi pertumbuhan bisnis Anda.' }}
                            </p>
                            <div class="hero-actions">
                                <a href="{{ $bannerContent?->button_1_url ?? '#' }}"
                                    class="btn-hero btn-hero-primary">{{ $bannerContent?->button_1_text ?? 'Layanan Kami' }}</a>
                                <a href="#kontak" class="btn-hero btn-hero-outline">Konsultasi Sekarang</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="about-section py-5">
        <div class="container py-lg-5">
            <div class="row align-items-center">
                <div class="col-lg-6 pr-lg-5" data-aos="fade-up">
                    <div class="about-content">
                        <div class="accent-line mb-4"></div>
                        <h6 class="text-overline">Profil Perusahaan</h6>
                        <h2 class="about-title">
                            {!! $aboutLanding->header ??
                                'Membangun Kepercayaan Melalui <span class="highlight">Inovasi Berkelanjutan</span>' !!}
                        </h2>

                        <div class="description-text">
                            {!! $aboutLanding->description ??
                                'Kami berdedikasi untuk memberikan solusi terintegrasi yang melampaui ekspektasi mitra. Dengan fokus pada kualitas dan integritas, kami terus bertransformasi menjadi pemimpin industri yang terpercaya.' !!}
                        </div>

                        <div class="quote-container">
                            <p class="corporate-quote">
                                {!! $aboutLanding->quote_text ??
                                    'Dedikasi kami adalah untuk memberikan dampak positif bagi pertumbuhan industri di masa depan.' !!}
                            </p>
                            <span class="quote-author">— {!! $aboutLanding->quote_author ?? 'Board of Directors' !!}</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mt-5 mt-lg-0">
                    <div class="image-experience-grid">
                        <div class="row g-3 align-items-end">
                            <div class="col-7">
                                <div class="img-wrapper main-img">
                                    <img src="{{ $aboutLanding?->picture_1 ? asset('storage/' . $aboutLanding->picture_1) : asset('img/pulau.jpg') }}"
                                        alt="Main Office">
                                    <div class="experience-card">
                                        <span class="exp-number">15+</span>
                                        <span class="exp-text">Years of<br>Excellence</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-5">
                                <div class="row gy-3">
                                    <div class="col-12">
                                        <div class="img-wrapper sub-img">
                                            <img src="{{ $aboutLanding?->picture_2 ? asset('storage/' . $aboutLanding->picture_2) : asset('img/pulau2.jpeg') }}"
                                                alt="Project">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="img-wrapper sub-img shadow-blue">
                                            <img src="{{ $aboutLanding?->picture_3 ? asset('storage/' . $aboutLanding->picture_3) : asset('img/pulau3.jpg') }}"
                                                alt="Team">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="feature" class="feature-section py-5">
        <div class="container py-lg-5">
            {{-- HEADER --}}
            <div class="text-center mb-5" data-aos="fade-up">
                <h6 class="text-primary fw-bold text-uppercase tracking-widest mb-2">Mengapa Memilih Kami</h6>
                <h2 class="display-5 fw-bold mb-3">Keunggulan Layanan</h2>
                <div class="mx-auto" style="width: 60px; height: 4px; background: #182957; border-radius: 2px;"></div>
            </div>

            {{-- GRID ITEMS --}}
            <div class="row g-4">
                @forelse ($features as $index => $item)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                        <div class="feature-box {{ $loop->iteration % 2 == 0 ? 'active' : '' }}">
                            <div class="feature-icon-wrapper">
                                <i class="{{ $item->icon }}"></i>
                            </div>
                            <h4 class="fw-bold mb-3">{{ $item->title }}</h4>
                            <p class="{{ $loop->iteration % 2 == 0 ? '' : 'text-muted' }}">
                                {{ $item->subtitle }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">Data feature belum tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="asset" class="asset-section py-5 bg-light-soft">
        <div class="container py-lg-5">
            <div class="d-flex flex-wrap justify-content-between align-items-end mb-5" data-aos="fade-up">
                <div>
                    <h6 class="text-primary fw-bold text-uppercase tracking-widest mb-2">Portofolio Kami</h6>
                    <h2 class="display-5 fw-bold mb-3">Produk & Layanan</h2>
                </div>
                <a href="{{ route('asset_page') }}" class="btn btn-link text-decoration-none fw-bold p-0 mb-2">Lihat Semua
                    Aset <i class="bi bi-arrow-right"></i></a>
            </div>

            <div class="row g-4">
                @forelse ($assets as $asset)
                    <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="{{ $loop->iteration * 100 }}">
                        @include('landing.component.card.asset_card_item', ['asset' => $asset])
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">Data Aset belum tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- <section id="lokasi" class="py-5 bg-white">
        <div class="container py-lg-4">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-4" data-aos="fade-up">
                    <div class="card border-0 bg-primary text-white h-100 rounded-4 shadow-sm">
                        <div class="card-body p-4 p-md-5 d-flex flex-column">
                            <div class="mb-4">
                                <i class="bi bi-geo-alt-fill fs-1 text-white-50"></i>
                                <h3 class="fw-bold mt-3">Lokasi Kami</h3>
                                <p class="text-white-50">Kunjungi sekretariat kami atau hubungi kami melalui alamat di
                                    bawah ini.</p>
                            </div>

                            <div class="mt-auto">
                                <div class="d-flex mb-3">
                                    <i class="bi bi-map me-3 fs-4"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1">Alamat Lengkap</h6>
                                        <p class="small mb-0 opacity-75">
                                            {{ $generalLanding?->address ?? 'Alamat belum diatur.' }}</p>
                                    </div>
                                </div>

                                <div class="d-flex mb-4">
                                    <i class="bi bi-compass me-3 fs-4"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1">Koordinat</h6>
                                        <p class="small mb-0 opacity-75">{{ $generalLanding?->latitude }},
                                            {{ $generalLanding?->longitude }}</p>
                                    </div>
                                </div>

                                <a href="https://www.google.com/maps/search/?api=1&query={{ $generalLanding?->latitude }},{{ $generalLanding?->longitude }}"
                                    target="_blank" class="btn btn-light rounded-pill w-100 fw-bold">
                                    <i class="bi bi-cursor-fill me-2"></i> Petunjuk Arah
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8" data-aos="fade-up" data-aos-delay="200">
                    <div class="map-container shadow-sm rounded-4 overflow-hidden h-100">
                        @if (!empty($generalLanding->latitude) && !empty($generalLanding->longitude))
                            <iframe width="100%" height="100%" style="border:0; min-height: 400px;"
                                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                                src="https://maps.google.com/maps?q={{ $generalLanding->latitude }},{{ $generalLanding->longitude }}&hl=es;z=14&output=embed">
                            </iframe>
                        @else
                            <div class="h-100 d-flex align-items-center justify-content-center bg-light">
                                <div class="text-center">
                                    <i class="bi bi-map-fill text-muted display-1"></i>
                                    <p class="text-muted mt-3">Koordinat peta belum tersedia.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

    <section id="event" class="event-section py-5" data-aos="fade-up">
        <div class="container py-lg-5">
            <div class="section-header text-center mb-5">
                <h6 class="text-primary fw-bold text-uppercase mb-2 tracking-widest">Agenda Kami</h6>
                <h2 class="display-5 fw-bold mb-3" style="color: #0f172a;">Agenda & Kegiatan Terbaru</h2>
                <div class="mx-auto" style="width: 60px; height: 4px; background: #182957; border-radius: 2px;"></div>
                <p class="text-secondary mt-4 mx-auto" style="max-width: 600px;">
                    Tetap terhubung dengan jadwal sosialisasi, workshop, dan pertemuan strategis bersama kami.
                </p>
            </div>

            <div class="row gy-4">
                @foreach ($events as $singleEvent)
                    <div class="col-lg-4 col-md-6">
                        @include('landing.component.card.event_card_item', ['singleEvent' => $singleEvent])
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('event_page') }}" class="btn-corporate-outline">
                    Lihat Seluruh Agenda <i class="bi bi-calendar-check ms-2"></i>
                </a>
            </div>
        </div>
    </section>

    <section id="mitra" class="mitra-section py-5" data-aos="fade-up">
        <div class="container py-lg-5">
            <div class="section-header text-center mb-5">
                <h6 class="text-primary fw-bold text-uppercase mb-2 tracking-widest">Mitra Kami</h6>
                <h2 class="display-5 fw-bold mb-3" style="color: #0f172a;">Bersama Membangun Masa Depan</h2>
                <div class="mx-auto" style="width: 60px; height: 4px; background: #182957; border-radius: 2px;"></div>
                <p class="text-secondary mt-4 mx-auto" style="max-width: 600px;">
                    Kami bangga bermitra dengan organisasi terkemuka untuk menciptakan solusi inovatif dan berdampak luas.
                </p>
            </div>

            <div class="swiper mitraSwiper py-4">
                <div class="swiper-wrapper">
                    @forelse ($mitras as $mitra)
                        <div class="swiper-slide d-flex align-items-center justify-content-center px-4">
                            <div class="mitra-card">
                                <img src="{{ asset('storage/' . $mitra->mitra_logo) }}" alt="{{ $mitra->mitra_name }}"
                                    class="img-fluid mitra-logo">
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center">
                            <p class="text-muted">Mitra belum tersedia.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <style>
        /* Import Font jika belum ada di layout main */
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

        .hero-section {
            position: relative;
            height: 90vh;
            /* Full screen untuk kesan megah perusahaan besar */
            width: 100%;
            overflow: hidden;
            background: #0f172a;
        }

        /* Background Slider & Animation */
        .hero-background-slider .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.4) grayscale(20%);
            /* Sedikit grayscale untuk kesan mature */
            transform: scale(1.15);
            transition: transform 8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .swiper-slide-active img {
            transform: scale(1) !important;
        }

        /* Overlay: Menggunakan Vignette yang lebih kuat di kiri */
        .hero-overlay {
            position: absolute;
            inset: 0;
            z-index: 5;
            display: flex;
            align-items: center;
            background: linear-gradient(90deg,
                    rgba(15, 23, 42, 0.9) 0%,
                    rgba(15, 23, 42, 0.5) 50%,
                    rgba(15, 23, 42, 0.2) 100%);
        }

        /* Tagline: Lebih subtle & clean */
        .hero-tagline {
            display: inline-block;
            color: #94a3b8;
            /* Slate gray */
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 4px;
            /* Letter spacing diperlebar agar elegan */
            margin-bottom: 1.5rem;
            border-left: 3px solid #2563eb;
            padding-left: 15px;
        }

        /* Typography */
        .hero-title {
            font-family: 'Inter', sans-serif;
            font-size: clamp(2.8rem, 6vw, 4.5rem);
            font-weight: 800;
            line-height: 1.05;
            color: #ffffff;
            margin-bottom: 2rem;
            letter-spacing: -2px;
        }

        .text-accent-gradient {
            background: linear-gradient(to right, #ffffff, #94a3b8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-description {
            font-size: 1.15rem;
            color: rgba(248, 250, 252, 0.75);
            margin-bottom: 3rem;
            line-height: 1.8;
            max-width: 650px;
            font-weight: 300;
        }

        /* Buttons: Lebih tajam (4px - 6px radius) */
        .btn-hero {
            padding: 18px 36px;
            border-radius: 4px;
            /* Sudut lebih tajam = lebih formal */
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            transition: all 0.4s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-hero-primary {
            background: #2563eb;
            color: white;
            border: 1px solid #2563eb;
        }

        .btn-hero-primary:hover {
            background: transparent;
            color: white;
            transform: translateY(-3px);
        }

        .btn-hero-outline {
            border: 1px solid rgba(255, 255, 255, 0.5);
            color: white;
            margin-left: 1.2rem;
        }

        .btn-hero-outline:hover {
            background: white;
            color: #0f172a;
            transform: translateY(-3px);
        }

        /* Swiper Pagination Minimalis */
        .swiper-pagination {
            bottom: 40px !important;
            text-align: right !important;
            padding-right: 50px;
        }

        .swiper-pagination-bullet {
            background: #fff !important;
            width: 40px;
            height: 2px;
            border-radius: 0;
            /* Garis lurus bukan bulat */
            opacity: 0.3;
        }

        .swiper-pagination-bullet-active {
            opacity: 1;
            background: #2563eb !important;
        }

        /* Section About Us */
        .about-section {
            background: #ffffff;
            position: relative;
            overflow: hidden;
        }

        /* Dekorasi Garis Atas */
        .accent-line {
            width: 60px;
            height: 4px;
            background: #0046af;
            /* Sesuaikan dengan brand color utama */
            border-radius: 2px;
        }

        .text-overline {
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: #64748b;
            margin-bottom: 1rem;
        }

        .about-title {
            font-size: clamp(2rem, 4vw, 2.8rem);
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }

        .about-title .highlight {
            color: #0046af;
        }

        .description-text {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #475569;
            margin-bottom: 2rem;
            font-weight: 300;
        }

        /* Quote Box Elegan */
        .quote-container {
            padding: 2rem;
            background: #f8fafc;
            border-radius: 0 16px 16px 0;
            border-left: 5px solid #0046af;
        }

        .corporate-quote {
            font-style: italic;
            font-size: 1rem;
            color: #1e293b;
            margin-bottom: 0.5rem;
            line-height: 1.6;
        }

        .quote-author {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
        }

        /* Grid Gambar Modern */
        .image-experience-grid {
            position: relative;
        }

        .img-wrapper {
            overflow: hidden;
            border-radius: 8px;
            /* Sudut halus tapi tegas */
            position: relative;
        }

        .img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .img-wrapper:hover img {
            transform: scale(1.05);
        }

        .main-img {
            height: 400px;
        }

        .sub-img {
            height: 190px;
        }

        /* Floating Experience Card */
        .experience-card {
            position: absolute;
            bottom: 20px;
            right: -20px;
            background: #0046af;
            color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0, 70, 175, 0.3);
            text-align: center;
            z-index: 10;
        }

        .exp-number {
            display: block;
            font-size: 1.8rem;
            font-weight: 800;
            line-height: 1;
        }

        .exp-text {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .shadow-blue {
            box-shadow: 20px 20px 0px rgba(0, 70, 175, 0.05);
        }

        .event-section {
            background-color: #f8fafc;
            position: relative;
        }

        /* Corporate Button */
        .btn-corporate-outline {
            display: inline-block;
            padding: 14px 35px;
            border: 2px solid #182957;
            color: #182957;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-corporate-outline:hover {
            background: #182957;
            color: #fff;
            box-shadow: 0 10px 20px rgba(24, 41, 87, 0.2);
        }

        /* --- FEATURE STYLE --- */
        .feature-box {
            padding: 40px 30px;
            background: #fff;
            border-radius: 20px;
            border: 1px solid #f0f2f5;
            transition: all 0.3s ease;
            height: 100%;
        }

        .feature-icon-wrapper {
            width: 60px;
            height: 60px;
            background: rgba(13, 110, 253, 0.1);
            color: #0d6efd;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            font-size: 1.8rem;
            margin-bottom: 25px;
            transition: 0.3s;
        }

        .feature-box:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(24, 41, 87, 0.08);
            border-color: transparent;
        }

        .feature-box.active {
            background: #182957;
            border-color: #182957;
        }

        .feature-box.active h4,
        .feature-box.active p {
            color: #fff !important;
        }

        .feature-box.active .feature-icon-wrapper {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        /* Section lokasi */
        /* Mengatur Map agar mengisi penuh tinggi kolom di desktop */
        .map-container {
            position: relative;
            min-height: 400px;
        }

        /* Penyesuaian shadow dan radius untuk kesan elegan */
        .rounded-4 {
            border-radius: 1.25rem !important;
        }

        /* Memastikan iframe Google Maps tidak memiliki border sisa */
        iframe {
            filter: grayscale(0.2) contrast(1.1);
            /* Sedikit gaya elegan agar tidak terlalu terang */
        }

        /* Hover effect pada card alamat */
        .bg-primary {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%) !important;
            transition: transform 0.3s ease;
        }

        /* Section Mitra */
        .mitra-section {
            background-color: #ffffff;
            /* Latar belakang abu-abu sangat muda agar logo putih terlihat */
            overflow: hidden;
        }

        .mitra-card {
            transition: all 0.4s ease;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .mitra-logo {
            max-height: 100px;
            width: auto;
            filter: grayscale(100%);
            /* Logo jadi hitam putih agar seragam */
            opacity: 0.6;
            transition: all 0.4s ease;
        }

        /* Efek saat mouse mendekat atau slide aktif */
        .mitra-card:hover .mitra-logo {
            filter: grayscale(0%);
            /* Berwarna kembali */
            opacity: 1;
            transform: scale(1.1);
        }

        /* Gradient halus di pinggir agar slider terlihat 'menghilang' di tepi */
        .mitraSwiper {
            position: relative;
        }

        .mitraSwiper::before,
        .mitraSwiper::after {
            content: "";
            position: absolute;
            top: 0;
            width: 100px;
            height: 100%;
            z-index: 2;
            pointer-events: none;
        }

        .mitraSwiper::before {
            left: 0;
            background: linear-gradient(to right, #f8fafc, transparent);
        }

        .mitraSwiper::after {
            right: 0;
            background: linear-gradient(to left, #f8fafc, transparent);
        }

        /* Responsive Mobile */
        @media (max-width: 768px) {
            .hero-section {
                height: 90vh;
            }

            .hero-overlay {
                background: linear-gradient(to top, rgba(15, 23, 42, 0.95) 20%, rgba(15, 23, 42, 0.6) 100%);
                text-align: center;
                justify-content: center;
            }

            .hero-description {
                margin-inline: auto;
            }

            .btn-hero {
                width: 100%;
                margin: 0.5rem 0 !important;
            }


        }

        @media (min-width: 992px) {
            .map-container {
                height: 100%;
            }

            .experience-card {
                right: 10px;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var swiper = new Swiper(".heroSwiper", {
                loop: true,
                speed: 1500,
                /* Transisi lebih lambat agar elegan */
                autoplay: {
                    delay: 6000,
                    disableOnInteraction: false,
                },
                effect: 'fade',
                fadeEffect: {
                    crossFade: true
                },
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
            });

            if (typeof window.Swiper !== 'undefined') {
                new window.Swiper(".mitraSwiper", {
                    loop: true,
                    speed: 5000, // Kecepatan jalan (makin besar makin lambat/halus)
                    autoplay: {
                        delay: 0,
                        disableOnInteraction: false,
                    },
                    slidesPerView: 2, // Default mobile
                    spaceBetween: 30,
                    allowTouchMove: false, // Biar user gak bisa narik-narik (opsional)
                    breakpoints: {
                        640: {
                            slidesPerView: 3
                        },
                        768: {
                            slidesPerView: 4
                        },
                        1024: {
                            slidesPerView: 5
                        },
                        1440: {
                            slidesPerView: 6
                        },
                    },
                    // Rahasia jalan terus menerus tanpa berhenti:
                    freeMode: true,
                    momentum: false,
                });
            }
        });
    </script>
@endsection
