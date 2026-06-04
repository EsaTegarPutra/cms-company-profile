@extends('landing.main')

@section('content')
    <div class="main-content-wrapper mt-4">
        <div class="container pb-5">

            {{-- NAVIGATION --}}
            <nav aria-label="breadcrumb" class="mb-4" data-aos="fade-down">
                <a href="{{ url()->previous() }}" class="back-link">
                    <div class="icon-circle me-2">
                        <i class="bi bi-arrow-left"></i>
                    </div>
                    <span>Kembali ke Daftar Aset</span>
                </a>
            </nav>

            <div class="row g-4 g-lg-5">
                {{-- SISI KIRI: VISUAL HUB (Thumbnail + Gallery) --}}
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="sticky-visual-hub">
                        {{-- THUMBNAIL UTAMA --}}
                        <div class="poster-card mb-3">
                            <a href="{{ asset('storage/' . $asset->thumbnail) }}" class="glightbox"
                                data-gallery="asset-gallery">
                                <img src="{{ asset('storage/' . $asset->thumbnail) }}" class="img-main"
                                    alt="{{ $asset->title }}" loading="lazy">
                            </a>

                            @if ($asset->price > $asset->final_price)
                                <div class="detail-discount-badge">
                                    <i class="bi bi-tag-fill me-1"></i>
                                    {{ $asset->discount_type == 'percentage' ? round($asset->discount_value) . '%' : 'PROMO' }}
                                    OFF
                                </div>
                            @endif
                        </div>

                        {{-- PHOTO GALLERY --}}
                        @if ($asset->photos && count($asset->photos) > 0)
                            <div class="gallery-strip">
                                <div class="row g-2">
                                    @foreach (collect($asset->photos)->take(4) as $photo)
                                        <div class="col-3">
                                            <a href="{{ asset('storage/' . $photo) }}"
                                                class="glightbox gallery-item-wrapper" data-gallery="asset-gallery">
                                                <img src="{{ asset('storage/' . $photo) }}" class="gallery-img"
                                                    alt="Detail {{ $asset->title }}">
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- SISI KANAN: KONTEN --}}
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="asset-details-wrapper">
                        <div class="badge-group mb-3 d-flex gap-2">
                            <span class="badge-custom">{{ $asset->category->category_name }}</span>
                        </div>

                        <h1 class="asset-display-title mb-2">{{ $asset->title }}</h1>
                        <p class="text-muted lead mb-4">{{ $asset->summary }}</p>

                        {{-- PRICING CARD --}}
                        <div class="price-display-card mb-4">
                            <label class="text-uppercase tracking-wider small fw-bold text-muted d-block mb-1">Harga
                                Penawaran</label>
                            <div class="d-flex align-items-center gap-3">
                                <h2 class="price-main mb-0">Rp {{ number_format($asset->final_price, 0, ',', '.') }}</h2>
                                @if ($asset->price > $asset->final_price)
                                    <span class="price-old">Rp {{ number_format($asset->price, 0, ',', '.') }}</span>
                                @endif
                            </div>
                        </div>

                        {{-- QUICK INFO --}}
                        <div class="quick-info-grid mb-4">
                            <div class="info-item">
                                <div class="info-icon"><i class="bi bi-geo-alt"></i></div>
                                <div class="info-text">
                                    <label>Lokasi</label>
                                    <strong>{{ $asset->location ?? 'Indonesia' }}</strong>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon"><i class="bi bi-shield-check"></i></div>
                                <div class="info-text">
                                    <label>Status Aset</label>
                                    <strong>{{ $asset->is_active ? 'Tersedia' : 'Terjual' }}</strong>
                                </div>
                            </div>
                        </div>

                        {{-- DESKRIPSI --}}
                        <div class="content-section mb-5">
                            <h5 class="section-subtitle">Deskripsi Lengkap</h5>
                            <div class="description-body">
                                {!! nl2br(e($asset->description)) !!}
                            </div>
                        </div>

                        {{-- BUY NOW BOX --}}
                        <div class="buy-box p-4 rounded-4 shadow-lg d-flex align-items-center justify-content-between">
                            <div class="me-3">
                                <span class="d-block fw-bold fs-5 text-white">Tertarik dengan Aset ini?</span>
                                <small class="text-white-50">Hubungi kami untuk informasi lebih lanjut.</small>
                            </div>
                            <a href="https://wa.me/628123456789?text=Saya+tertarik+dengan+aset+{{ urlencode($asset->title) }}"
                                class="btn btn-light rounded-pill px-4 fw-bold py-2 whitespace-nowrap">
                                <i class="bi bi-whatsapp me-2 text-success"></i>Buy Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Navigation */
        .back-link {
            text-decoration: none;
            color: var(--text-slate);
            display: inline-flex;
            align-items: center;
            font-weight: 500;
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

        .back-link:hover .icon-circle {
            background: var(--primary);
            color: white;
            transform: translateX(-5px);
        }

        /* Sisi Kiri: Sticky Hub */
        /* Container utama agar tetap nempel saat scroll (sticky) */
        .sticky-visual-hub {
            position: sticky;
            top: 100px;
            /* Atur jarak dari navbar */
        }

        /* Thumbnail Utama: Dipertinggi dan dibuat cinematic */
        .poster-card {
            position: relative;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            background: #f1f5f9;
        }

        .img-main {
            width: 100%;
            /* Kita set height yang lebih dominan */
            height: 550px;
            object-fit: cover;
            display: block;
            transition: transform 0.5s ease;
        }

        .poster-card:hover .img-main {
            transform: scale(1.02);
        }

        /* Badge Diskon di Detail */
        .detail-discount-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: #ef4444;
            color: white;
            padding: 8px 16px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 1rem;
            box-shadow: 0 10px 20px rgba(239, 68, 68, 0.3);
            z-index: 10;
        }

        /* Styling Gallery Strip di Bawah */
        .gallery-item-wrapper {
            display: block;
            border-radius: 12px;
            overflow: hidden;
            height: 100px;
            /* Tinggi seragam untuk galeri kecil */
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .gallery-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .gallery-item-wrapper:hover {
            border-color: #3b82f6;
            transform: translateY(-5px);
        }

        /* Efek Overlay Halus pada main image */
        .poster-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, transparent 70%, rgba(0, 0, 0, 0.2));
            pointer-events: none;
        }

        /* Badge & Typography */
        .badge-custom {
            background: rgba(13, 110, 253, 0.1);
            color: var(--primary);
            padding: 6px 16px;
            border-radius: 100px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .badge-custom.outline {
            background: transparent;
            border: 1px solid var(--primary);
        }

        .detail-discount-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #ef4444;
            color: white;
            padding: 6px 15px;
            border-radius: 50px;
            font-weight: 800;
            font-size: 0.8rem;
        }

        .asset-display-title {
            font-size: 2.3rem;
            font-weight: 800;
            color: var(--dark-blue);
            line-height: 1.2;
        }

        .section-subtitle {
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.85rem;
            margin-bottom: 15px;
        }

        /* Pricing & Info */
        .price-display-card {
            background: #f8fafc;
            padding: 20px;
            border-radius: 20px;
            border-left: 5px solid var(--primary);
        }

        .price-main {
            font-size: 2rem;
            font-weight: 800;
            color: var(--dark-blue);
        }

        .price-old {
            text-decoration: line-through;
            color: #94a3b8;
            font-size: 1.1rem;
        }

        .quick-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px;
            background: #f8fafc;
            border-radius: 15px;
        }

        .info-icon {
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .info-text label {
            display: block;
            font-size: 0.7rem;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .info-text strong {
            font-size: 0.9rem;
            color: var(--dark-blue);
        }

        .description-body {
            font-size: 1rem;
            line-height: 1.7;
            color: var(--text-slate);
        }

        /* Buy Box */
        .buy-box {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        }

        .whitespace-nowrap {
            white-space: nowrap;
        }

        @media (max-width: 991px) {
            .sticky-visual-hub {
                position: relative;
                top: 0;
                margin-bottom: 20px;
            }

            .img-main {
                height: 300px;
            }

            .asset-display-title {
                font-size: 1.8rem;
            }
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const lightbox = GLightbox({
                selector: '.glightbox',
                touchNavigation: true,
                loop: true,
                zoomable: true,
                draggable: true
            });
        });
    </script>
@endsection
