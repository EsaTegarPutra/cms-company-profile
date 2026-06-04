@extends('landing.main')

@section('content')
    <section class="about-header position-relative d-flex align-items-center justify-content-center text-center">
        <div class="header-parallax-bg" style="background-image: url('{{ asset('storage/' . ($aboutLanding->picture_1 ?? 'img/about-placeholder.jpg')) }}');"></div>
        <div class="header-overlay-dark"></div>

        <div class="container position-relative z-index-2">
            <div class="row justify-content-center">
                <div class="col-lg-8" data-aos="fade-up">
                    <h1 class="display-3 fw-bold text-white mb-4 mt-2">
                        {{ $generalLanding->company_name ?? 'Nama Perusahaan' }}
                    </h1>
                </div>
            </div>
        </div>
    </section>

    <section class="vision-mission-section py-5 position-relative">
        <div class="container py-lg-5">
            <div class="row g-5 align-items-stretch">
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="vision-card h-100 p-5 shadow-blue-soft">
                        <div class="accent-line-top"></div>
                        <span class="text-overline">Our Vision</span>
                        <h2 class="fw-bold mb-4 mt-2">Visi</h2>
                        <p class="vision-text">
                            "{{ $aboutLanding->vision ?? 'Menjadi pemimpin industri yang transformatif dan berkelanjutan di tingkat global.' }}"
                        </p>
                    </div>
                </div>

                <div class="col-lg-7" data-aos="fade-left">
                    <div class="mission-container h-100 p-5">
                        <span class="text-overline">Our Mission</span>
                        <h2 class="fw-bold mb-4 mt-2">Misi Kami</h2>
                        <div class="mission-list text-muted">
                            {!! nl2br(
                                e($aboutLanding->mission ?? 'Fokus pada kepuasan pelanggan, efisiensi operasional, dan inovasi teknologi.'),
                            ) !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="about-section py-5 bg-light">
        <div class="container py-lg-5">
            <div class="row align-items-center gx-5">
                <div class="col-lg-6 mb-4 mb-lg-0" data-aos="zoom-in">
                    <div class="about-image-stack">
                        <img src="{{ asset('storage/' . ($aboutLanding->picture_1 ?? 'img/about-placeholder.jpg')) }}"
                            class="img-fluid rounded-4 main-about-img shadow-lg" alt="About">
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-up">
                    <div class="accent-line mb-4"></div>
                    {{-- <h6 class="text-primary fw-bold text-uppercase mb-2">Tentang Kami</h6> --}}
                    <h2 class="fw-bold mb-4">{!! $aboutLanding->header ??
                        'Membangun Kepercayaan Melalui <span class="highlight">Inovasi Berkelanjutan</span>' !!}</h2>
                    <div class="about-content text-secondary fs-6 lh-lg">
                        {!! nl2br(e($aboutLanding->description ?? 'Deskripsi sejarah perjalanan perusahaan belum tersedia.')) !!}
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- <section id="bagan" class="bagan-section py-5" data-aos="fade-up">
        <div class="container py-lg-4">
            <div class="section-title text-center">
                <h2 class="fw-bold mb-2">Bagan Struktur</h2>
                <p class="text-muted"></p>
            </div>
            <div class="row gy-4">
                @foreach ($bagans as $bagan)
                    <div class="col-md-6">
                        <div class="bagan-card" data-aos="fade-up" data-aos-delay="100">
                            <div class="bagan-picture-wrapper">
                                <img src="{{ asset('storage/' . $bagan->picture) }}" alt="{{ $bagan->title }}">

                                <div class="bagan-overlay">
                                    <h3 class="bagan-title">{{ $bagan->title }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section> --}}

    <section id="team" class="py-5 bg-light-sectio">
        <div class="container py-lg-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="text-primary fw-bold text-uppercase tracking-widest small d-block mb-2">Expert People</span>
                <h2 class="fw-bold mb-3 text-dark-blue display-6">Meet Our Team</h2>
                <div class="header-line-modern mx-auto"></div>
            </div>

            <div class="row g-4 justify-content-center">
                @foreach ($boards as $board)
                    <div class="col-xl-2 col-lg-3 col-md-4 col-6" data-aos="fade-up"
                        data-aos-delay="{{ $loop->iteration * 50 }}">
                        <div class="team-card-modern">
                            <div class="team-img-wrapper">
                                @if ($board->photo)
                                    <img src="{{ asset('storage/' . $board->photo) }}" alt="{{ $board->name }}"
                                        class="team-img">
                                @else
                                    <div class="no-img-placeholder">
                                        <i class="bi bi-person-circle"></i>
                                    </div>
                                @endif
                                <div class="team-overlay">
                                    <div class="social-links-minimal">
                                        <span class="text-white small fw-light">Professional Profile</span>
                                    </div>
                                </div>
                            </div>

                            <div class="team-info">
                                <div class="info-accent"></div>
                                <h6 class="member-name">{{ $board->name }}</h6>
                                <p class="member-position">{{ $board->position }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <style>
        /* Dekorasi Garis Atas */
        .accent-line {
            width: 80px;
            height: 4px;
            background: #0046af;
            /* Sesuaikan dengan brand color utama */
            border-radius: 2px;
        }

        /* Header Styles */
        .about-header {
            height: 40vh;
            min-height: 250px;
            background: #0f172a;
            overflow: hidden;
        }

        .header-parallax-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0.4;
            transform: scale(1.1);
        }

        .header-overlay-dark {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, transparent, #0f172a);
        }

        .text-primary-gradient {
            background: linear-gradient(45deg, #3b82f6, #60a5fa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Vision Card */
        .vision-card {
            background: white;
            border-radius: 24px;
            position: relative;
            overflow: hidden;
        }

        .accent-line-top {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: #3b82f6;
        }

        .vision-text {
            font-size: 1.4rem;
            font-style: italic;
            color: #1e293b;
            line-height: 1.6;
            font-weight: 300;
        }

        /* Mission Styling */
        .text-overline {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #3b82f6;
            font-weight: 800;
        }

        .mission-list {
            line-height: 1.8;
            font-size: 1.1rem;
        }

        /* about Image Stack */
        .about-image-stack {
            position: relative;
        }

        .main-about-img {
            width: 100%;
            height: 450px;
            object-fit: cover;
        }

        .experience-badge {
            position: absolute;
            bottom: 0;
            right: 0;
            background: #1e40af;
            color: white;
            padding: 30px;
            border-radius: 20px;
            text-align: center;
        }

        .year-count {
            display: block;
            font-size: 2.5rem;
            font-weight: 800;
            line-height: 1;
        }

        .year-text {
            font-size: 0.8rem;
            text-transform: uppercase;
            font-weight: 600;
        }

        /* Utilities */
        .shadow-blue-soft {
            box-shadow: 0 20px 50px rgba(59, 130, 246, 0.1);
        }

        .z-index-2 {
            z-index: 2;
        }

        /* bagan */
        .bagan-section {
            padding: 80px 0;
            background-color: #f4f7fa;
        }

        .bagan-card {
            background: #fff;
            border-radius: 20px;
            /* Lebih bulat agar elegan */
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            height: 400px;
            /* Kamu bisa atur tinggi card di sini */
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            position: relative;
        }

        .bagan-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(24, 41, 87, 0.15);
        }

        /* Membuat Wrapper Gambar Full */
        .bagan-picture-wrapper {
            position: relative;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .bagan-picture-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* Gambar tetap penuh tanpa gepeng */
            transition: transform 0.6s ease;
        }

        .bagan-card:hover .bagan-picture-wrapper img {
            transform: scale(1.1);
        }

        /* Title Overlay Transparan */
        .bagan-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            /* Gradient hitam transparan agar teks putih terbaca jelas */
            background: linear-gradient(to top, rgba(0, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0.4) 60%, transparent 100%);
            padding: 30px 20px 20px;
            transition: all 0.3s ease;
        }

        .bagan-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #ffffff;
            /* Teks jadi putih karena background gelap */
            margin: 0;
            line-height: 1.4;
            /* Batasi 2 baris */
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            /* Shadow halus pada teks */
        }


        /* Team */
        .header-line-modern {
            width: 50px;
            height: 3px;
            background: var(--primary);
            border-radius: 10px;
        }

        .team-card-modern {
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            height: 100%;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        /* --- IMAGE WRAPPER & ANIMATION --- */
        .team-img-wrapper {
            position: relative;
            width: 100%;
            aspect-ratio: 3 / 4;
            overflow: hidden;
        }

        .team-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top;
            transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .team-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(24, 41, 87, 0.4), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            padding-bottom: 20px;
        }

        .team-card-modern:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(24, 41, 87, 0.1);
            border-color: rgba(13, 110, 253, 0.2);
        }

        .team-card-modern:hover .team-img {
            transform: scale(1.1);
        }

        .team-card-modern:hover .team-overlay {
            opacity: 1;
        }

        /* --- TEXT CONTENT --- */
        .team-info {
            padding: 18px 12px;
            text-align: center;
            position: relative;
        }

        .info-accent {
            width: 20px;
            height: 2px;
            background: var(--primary);
            margin: 0 auto 10px;
            transition: width 0.3s ease;
        }

        .team-card-modern:hover .info-accent {
            width: 40px;
        }

        .member-name {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--blue);
            margin-bottom: 4px;
            letter-spacing: -0.2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .member-position {
            font-size: 0.75rem;
            font-weight: 500;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin: 0;
        }

        /* Placeholder Style */
        .no-img-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            background: #f1f3f5;
            color: #dee2e6;
            font-size: 4rem;
        }

        /* --- RESPONSIVE FIXES --- */
        @media (max-width: 576px) {
            .team-card {
                border-radius: 8px;
                /* Lebih kecil di mobile */
            }

            .member-name {
                font-size: 0.8rem;
            }

            .member-position {
                font-size: 0.6rem;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .display-4 {
                font-size: 2.2rem;
            }

            .page-header {
                padding: 40px 0 !important;
            }

            .bagan-card {
                height: 300px;
                /* Tinggi lebih pendek di mobile */
            }

            .bagan-title {
                font-size: 1.1rem;
            }

            .team-img-container {
                height: 240px;
            }
        }

        /* Responsive Fixes */
        @media (max-width: 991px) {
            .mt-n5 {
                margin-top: -2rem !important;
            }

            .page-header {
                padding: 4rem 0 !important;
            }

            .about-scroll-container {
                max-height: none;
                overflow-y: visible;
                padding-right: 0;
            }
        }
    </style>
@endsection
