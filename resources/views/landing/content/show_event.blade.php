@extends('landing.main')

@section('content')
    <div class="main-content-wrapper section-padding-top">
        <div class="container pb-5">

            {{-- NAVIGATION --}}
            <nav aria-label="breadcrumb" class="mb-4" data-aos="fade-down">
                <a href="{{ url()->previous() }}" class="back-link">
                    <div class="icon-circle me-2">
                        <i class="bi bi-arrow-left"></i>
                    </div>
                    <span>Kembali ke Agenda</span>
                </a>
            </nav>

            <div class="row g-4 g-lg-5">
                {{-- SISI KIRI: POSTER --}}
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="sticky-poster">
                        <div class="poster-card">
                            <img src="{{ asset('storage/' . $event->poster) }}" alt="{{ $event->title }}" class="img-main"
                                onerror="this.src='https://placehold.co/600x800?text=Poster+Event'">
                            <div class="poster-overlay"></div>
                        </div>
                    </div>
                </div>

                {{-- SISI KANAN: KONTEN --}}
                <div class="col-lg-7" data-aos="fade-left">
                    <div class="event-details-wrapper ps-lg-3">
                        <div class="badge-group mb-3">
                            <span class="badge-custom">Upcoming Event</span>
                        </div>

                        <h1 class="event-display-title mb-4">{{ $event->title }}</h1>

                        {{-- QUICK INFO CARD --}}
                        <div class="quick-info-grid mb-5">
                            <div class="info-item">
                                <div class="info-icon"><i class="bi bi-calendar-event"></i></div>
                                <div class="info-text">
                                    <label>Tanggal</label>
                                    <strong>{{ \Carbon\Carbon::parse($event->date)->translatedFormat('l, d F Y') }}</strong>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon"><i class="bi bi-geo-alt"></i></div>
                                <div class="info-text">
                                    <label>Lokasi</label>
                                    <strong>{{ $event->location ?? 'Lokasi Tertera di Poster' }}</strong>
                                </div>
                            </div>
                        </div>

                        <div class="content-section">
                            <h5 class="section-subtitle">Tentang Kegiatan</h5>
                            <div class="description-body">
                                {{ $event->description }}
                            </div>
                        </div>

                        {{-- CTA / SHARE --}}
                        <div
                            class="share-box mt-5 p-4 rounded-4 bg-light d-flex align-items-center justify-content-between">
                            <div>
                                <span class="d-block fw-bold text-dark">Tertarik bergabung?</span>
                                <small class="text-muted">Simpan jadwal ini atau hubungi kami.</small>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-primary rounded-pill px-4">Daftar Sekarang</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .section-padding-top {
            padding-top: 50px;
            /* Jarak dari Navbar */
            background-color: #ffffff;
        }

        /* Back Link Style */
        .back-link {
            text-decoration: none;
            color: var(--text-slate);
            display: inline-flex;
            align-items: center;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .back-link .icon-circle {
            width: 40px;
            height: 40px;
            background: #f1f5f9;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
        }

        .back-link:hover {
            color: var(--primary);
        }

        .back-link:hover .icon-circle {
            background: var(--primary);
            color: white;
            transform: translateX(-5px);
        }

        /* Poster Card */
        .poster-card {
            position: relative;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .img-main {
            width: 100%;
            max-height: 700px;
            object-fit: cover;
            display: block;
        }

        /* Typography */
        .event-display-title {
            font-size: 2.8rem;
            font-weight: 800;
            color: var(--blue);
            line-height: 1.1;
            letter-spacing: -0.02em;
        }

        .badge-custom {
            background: rgba(13, 110, 253, 0.1);
            color: var(--primary);
            padding: 6px 16px;
            border-radius: 100px;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Quick Info Grid */
        .quick-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            padding: 25px;
            background: #f8fafc;
            border-radius: 20px;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .info-icon {
            width: 45px;
            height: 45px;
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1.2rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.03);
        }

        .info-text label {
            display: block;
            font-size: 0.75rem;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 2px;
            font-weight: 600;
        }

        .info-text strong {
            color: var(--blue);
            font-size: 0.95rem;
        }

        /* Content Area */
        .section-subtitle {
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        .description-body {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--text-slate);
        }

        @media (min-width: 992px) {
            .sticky-poster {
                position: sticky;
                top: 100px;
            }
        }

        @media (max-width: 768px) {
            .event-display-title {
                font-size: 2rem;
            }

            .quick-info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection
