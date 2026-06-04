@extends('landing.main')

@section('content')
    <style>
        /* --- 1. HERO SECTION (Featured) --- */
        .featured-hero {
            position: relative;
            height: 75vh;
            min-height: 550px;
            border-radius: 40px;
            overflow: hidden;
            margin-bottom: 60px;
            display: flex;
            align-items: flex-end;
            box-shadow: 0 30px 30px -15px rgba(0, 0, 0, 0.3);
            background-color: #000;
            /* Fallback warna hitam */
        }

        .featured-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 0;
        }

        .featured-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.9) 0%, rgba(0, 0, 0, 0.3) 60%, transparent 100%);
            z-index: 1;
        }

        .featured-content {
            position: relative;
            z-index: 2;
            padding: 80px;
            color: white;
            width: 100%;
        }

        /* --- 2. MENU FILTER CATEGORY (Pills) --- */
        .category-filter-wrapper {
            background: #ffffff;
            padding: 8px;
            border-radius: 100px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            display: inline-flex;
            margin-bottom: 50px;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        /* RESET TOTAL dekorasi bawaan template/bootstrap */
        .nav-pills {
            border: none !important;
        }

        .nav-pills .nav-link {
            color: #64748b !important;
            background: transparent !important;
            border-radius: 100px !important;
            padding: 12px 28px !important;
            font-weight: 600 !important;
            font-size: 0.9rem !important;
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            transition: all 0.3s ease !important;
            text-decoration: none !important;
            /* Hapus garis bawah */
            position: relative;
        }

        .nav-pills .nav-link::after,
        .nav-pills .nav-link::before {
            display: none !important;
        }

        /* STATE: ACTIVE */
        .nav-pills .nav-link.active {
            background: #3b82f6 !important;
            color: #ffffff !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(59, 130, 246, 0.25) !important;
        }

        .nav-pills .nav-link:hover:not(.active) {
            color: #3b82f6 !important;
            background: rgba(59, 130, 246, 0.05) !important;
        }

        /* --- 3. UI COMPONENTS --- */
        .section-title h2 {
            font-size: 2.5rem;
            letter-spacing: -1px;
            font-weight: 800;
        }

        .empty-state {
            padding: 100px 0;
            text-align: center;
        }

        .empty-state img {
            width: 180px;
            filter: grayscale(1) opacity(0.4);
            margin-bottom: 20px;
        }

        /* --- SEARCH BAR STYLE --- */
        .search-wrapper {
            max-width: 600px;
            margin: 0 auto 40px;
        }

        .search-input-group {
            background: #ffffff;
            padding: 10px 15px;
            border-radius: 100px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .search-input-group:focus-within {
            border-color: #3b82f6;
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.15);
        }

        .search-input-group input {
            border: none !important;
            box-shadow: none !important;
            padding-left: 15px;
            font-size: 1rem;
        }

        .btn-search {
            background: #3b82f6;
            color: white;
            border-radius: 100px;
            padding: 8px 25px;
            border: none;
            transition: 0.3s;
        }

        .btn-search:hover {
            background: #2563eb;
        }

        .category-select {
            border-radius: 100px;
            padding: 12px 25px;
            border: 1px solid rgba(0, 0, 0, 0.1);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            font-weight: 600;
            color: #64748b;
            cursor: pointer;
            transition: all 0.3s ease;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%2364748b' class='bi bi-chevron-down' viewBox='0 0 16 16'%3E%3Cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 20px center;
            background-size: 12px;
            padding-right: 45px;
        }

        .category-select:focus {
            border-color: #3b82f6;
            outline: none;
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.15);
        }

        .filter-search-container {
            background: #ffffff;
            padding: 15px 20px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 40px;
        }

        .filter-search-container .category-filter-wrapper {
            margin-bottom: 0 !important;
            padding: 0 !important;
            flex-shrink: 0;
        }

        .filter-search-container .category-select {
            height: 50px;
            min-width: 220px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
        }

        .filter-search-container .search-wrapper {
            margin: 0 !important;
            flex-grow: 1;
            max-width: none !important;
        }

        .filter-search-container .search-input-group {
            height: 50px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
        }

        .filter-search-container .search-input-group input {
            background: transparent;
            font-weight: 500;
        }

        .filter-search-container .btn-search {
            height: 38px;
            padding: 0 25px;
            font-weight: 700;
            box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3);
        }

        @media (max-width: 768px) {
            .filter-search-container {
                flex-direction: column;
                border-radius: 25px;
                padding: 20px;
            }

            .filter-search-container .category-filter-wrapper,
            .filter-search-container .search-wrapper {
                width: 100%;
            }

            .filter-search-container .category-select {
                width: 100%;
            }
        }
    </style>

    <div class="container py-5">

        {{-- SECTION 1: FEATURED HERO --}}
        @if ($asset_featured->count() > 0)
            <div class="swiper heroSwiper" data-aos="zoom-out">
                <div class="swiper-wrapper">
                    @foreach ($asset_featured as $item)
                        <div class="swiper-slide">
                            <div class="featured-hero">
                                <img src="{{ $item->thumbnail ? asset('storage/' . $item->thumbnail) : asset('img/pulau.jpg') }}" class="featured-img"
                                    alt="{{ $item->title }}">
                                <div class="featured-overlay"></div>
                                <div class="featured-content">
                                    <div class="d-flex align-items-center gap-2 mb-3">
                                        <span class="badge bg-primary rounded-pill px-3 py-2">
                                            {{ $item->category->category_name ?? 'Uncategorized' }}
                                        </span>
                                        <span class="text-white-50 small">
                                            <i class="bi bi-clock me-1"></i> Terbit {{ $item->created_at->diffForHumans() }}
                                        </span>
                                    </div>

                                    <h1 class="display-3 fw-bold mb-3">{{ $item->title }}</h1>
                                    <p class="text-white-50 mb-5 fs-5" style="max-width: 700px; line-height: 1.6;">
                                        {{ Str::limit($item->summary, 160) }}
                                    </p>

                                    <div class="d-flex align-items-center flex-wrap gap-4">
                                        <div class="price-box p-3 rounded-4"
                                            style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2);">
                                            <span class="d-block text-white-50 small text-uppercase fw-bold"
                                                style="font-size: 0.7rem;">Harga</span>
                                            <h2 class="text-white fw-bold mb-0">Rp
                                                {{ number_format($item->final_price, 0, ',', '.') }}</h2>
                                        </div>
                                        <a href="{{ route('show_asset_page', $item->id) }}"
                                            class="btn btn-light btn-lg rounded-pill px-5 py-3 shadow-lg fw-bold">
                                            Lihat Detail <i class="bi bi-arrow-right ms-2"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Navigasi Slider --}}
                <div class="swiper-button-next text-white"></div>
                <div class="swiper-button-prev text-white"></div>
                <div class="swiper-pagination"></div>
            </div>
        @endif

        {{-- SECTION 2: FILTER & GRID --}}
        <div class="section-title text-center my-4" data-aos="fade-up">
            <h2 class="text-dark">Koleksi Aset Strategis</h2>
            <p class="text-muted mx-auto" style="max-width: 500px;">Telusuri aset berdasarkan kategori atau kata kunci
                spesifik.</p>
        </div>

        {{-- UNITING FILTER (DROPDOWN) & SEARCH --}}
        <div class="filter-search-container" data-aos="fade-up">

            {{-- Dropdown Kategori (Kiri) --}}
            <div class="category-filter-wrapper border-0 shadow-none bg-transparent">
                <select class="form-select category-select" id="categoryDropdown">
                    <option value="#pills-all">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="#pills-{{ $cat->id }}">{{ $cat->category_name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Search Bar (Kanan) --}}
            <div class="search-wrapper">
                <form action="{{ url()->current() }}" method="GET">
                    <div class="search-input-group">
                        <i class="bi bi-search text-muted ms-2"></i>
                        <input type="text" name="search" class="form-control" placeholder="Cari aset..."
                            value="{{ request('search') }}">
                        <button type="submit" class="btn-search">Cari</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Info Hasil Pencarian --}}
        @if (request('search'))
            <div class="mb-4" data-aos="fade-in">
                <span class="badge bg-light text-dark p-2 rounded-3 border">
                    Hasil pencarian: <strong>"{{ request('search') }}"</strong>
                    <a href="{{ url()->current() }}" class="text-danger ms-2"><i class="bi bi-x-circle-fill"></i></a>
                </span>
            </div>
        @endif

        <ul class="nav nav-pills d-none" id="pills-tab" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" id="pills-all-tab" data-bs-toggle="pill" data-bs-target="#pills-all"
                    type="button"></button>
            </li>
            @foreach ($categories as $cat)
                <li class="nav-item">
                    <button class="nav-link" id="pills-{{ $cat->id }}-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-{{ $cat->id }}" type="button"></button>
                </li>
            @endforeach
        </ul>

        <div class="tab-content mt-2" id="pills-tabContent">
            {{-- Tab Semua --}}
            <div class="tab-pane fade show active" id="pills-all" role="tabpanel">
                <div class="row g-4">
                    @forelse ($assets as $asset)
                        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                            @include('landing.component.card.asset_card_item', ['asset' => $asset])
                        </div>
                    @empty
                        {{-- Notifikasi Jika Benar-benar Kosong (Global) --}}
                        <div class="col-12 empty-state" data-aos="zoom-in">
                            <img src="{{ asset('img/no-file.jpg') }}" alt="Empty">
                            <h4 class="text-dark fw-bold">Aset Tidak Ditemukan</h4>
                            <p class="text-muted">Maaf, saat ini belum ada aset yang sesuai dengan kriteria Anda.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Tab Per Kategori --}}
            @foreach ($categories as $cat)
                <div class="tab-pane fade" id="pills-{{ $cat->id }}" role="tabpanel">
                    <div class="row g-4">
                        @php $filteredAssets = $assets->where('category_id', $cat->id); @endphp

                        @forelse($filteredAssets as $asset)
                            <div class="col-lg-3 col-md-6" data-aos="fade-up">
                                @include('landing.component.card.asset_card_item', ['asset' => $asset])
                            </div>
                        @empty
                            <div class="col-12 empty-state">
                                <img src="{{ asset('img/no-file.jpg') }}" alt="Empty">
                                <h4 class="text-dark fw-bold">Belum Ada Aset</h4>
                                <p class="text-muted">Kategori <strong>{{ $cat->category_name }}</strong> saat ini belum
                                    tersedia.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- LOGIKA FILTER DROPDOWN ---
            const categoryDropdown = document.getElementById('categoryDropdown');

            if (categoryDropdown) {
                categoryDropdown.addEventListener('change', function() {
                    const targetTabSelector = this.value; // Contoh: "#pills-1"

                    // Cari tombol trigger yang ada di dalam <ul> hidden tadi
                    const triggerEl = document.querySelector(
                        `button[data-bs-target="${targetTabSelector}"]`);

                    if (triggerEl) {
                        // Inisialisasi dan jalankan fungsi Tab dari Bootstrap
                        const tabTrigger = new bootstrap.Tab(triggerEl);
                        tabTrigger.show();
                    }
                });
            }

            if (typeof window.Swiper !== 'undefined') {
                new window.Swiper(".heroSwiper", {
                    loop: true,
                    effect: "fade", // Efek fade agar transisi teks dan gambar smooth
                    autoplay: {
                        delay: 5000,
                        disableOnInteraction: false,
                    },
                    pagination: {
                        el: ".swiper-pagination",
                        clickable: true,
                    },
                    navigation: {
                        nextEl: ".swiper-button-next",
                        prevEl: ".swiper-button-prev",
                    },
                });
            }
        });
    </script>
@endsection
