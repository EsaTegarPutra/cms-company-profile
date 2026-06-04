<style>
    .main-footer {
        background-color: #020617;
        /* Midnight Blue yang lebih dalam */
        color: #94a3b8;
        padding: 80px 0 40px;
        font-family: 'Inter', -apple-system, sans-serif;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
    }

    /* Brand Style */
    .footer-brand-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: #ffffff;
        letter-spacing: -1px;
        margin-bottom: 1rem;
    }

    .footer-small-desc {
        font-size: 0.9rem;
        line-height: 1.7;
        color: #64748b;
        margin-bottom: 1.5rem;
    }

    /* Section Headers */
    .footer-section-title {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: #3b82f6;
        /* Accent Blue */
        margin-bottom: 1.5rem;
    }

    /* List & Links */
    .footer-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-link-item {
        margin-bottom: 12px;
    }

    .footer-link {
        font-size: 0.9rem;
        color: #94a3b8;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
    }

    .footer-link:hover {
        color: #ffffff;
        transform: translateX(5px);
    }

    /* Contact Info */
    .contact-wrapper {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .contact-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: 0.9rem;
    }

    .contact-item i {
        color: #3b82f6;
        font-size: 1.1rem;
        margin-top: 2px;
    }

    /* Social Icons Modern */
    .social-group {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .social-icon-btn {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 10px;
        color: #cbd5e1;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none !important;
    }

    .social-icon-btn:hover {
        background: #3b82f6;
        color: white !important;
        transform: translateY(-5px) rotate(8deg);
        border-color: #3b82f6;
    }

    /* Jam Operasional Premium Style */
    .ops-container {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.03) 0%, rgba(255, 255, 255, 0) 100%);
        border: 1px solid rgba(255, 255, 255, 0.08);
        padding: 20px;
        border-radius: 20px;
    }

    /* Status ONLINE (Hijau) */
    .ops-status.online {
        color: #10b981;
        background: rgba(16, 185, 129, 0.1);
        padding: 4px 12px;
        border-radius: 100px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.7rem;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .ops-status.online .dot {
        width: 6px;
        height: 6px;
        background: #10b981;
        border-radius: 50%;
        animation: pulse-green 2s infinite;
    }

    /* Status OFFLINE (Merah/Abu-abu) */
    .ops-status.offline {
        color: #f87171;
        background: rgba(248, 113, 113, 0.1);
        padding: 4px 12px;
        border-radius: 100px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.7rem;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .ops-status.offline .dot {
        width: 6px;
        height: 6px;
        background: #f87171;
        border-radius: 50%;
    }

    @keyframes pulse-green {
        0% {
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
        }

        70% {
            box-shadow: 0 0 0 8px rgba(16, 185, 129, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
        }
    }

    /* Bottom Copyright */
    .footer-bottom {
        margin-top: 60px;
        padding-top: 30px;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        font-size: 0.85rem;
        color: #475569;
    }

    /* Responsiveness Tweaks */
    @media (max-width: 991.98px) {
        /* .main-footer {
            text-align: center;
        } */

        .footer-small-desc {
            margin-left: auto;
            margin-right: auto;
        }

        /* .social-group {
            justify-content: center;
        }

        .contact-item {
            justify-content: center;
        } */

        .ops-badge {
            display: inline-block;
            text-align: left;
            min-width: 200px;
        }
    }
</style>

<footer class="main-footer">
    <div class="container">
        <div class="row gy-5">

            {{-- COLUMN 1: BRAND --}}
            <div class="col-lg-4 col-md-12">
                <div class="footer-brand-title">{{ $generalLanding->title ? $generalLanding->title : '' }}</div>
                <p class="footer-small-desc">
                    {{ $generalLanding?->tagline ?? 'Memberikan solusi strategis dan layanan terintegrasi yang dirancang untuk mempercepat pertumbuhan bisnis Anda di era digital yang dinamis.' }}
                </p>

                <div class="social-group">
                    @foreach (['facebook', 'instagram', 'youtube', 'tiktok', 'linkedin'] as $soc)
                        @if ($generalLanding?->$soc)
                            <a href="{{ $generalLanding->$soc }}" target="_blank" class="social-icon-btn">
                                <i class="bi bi-{{ $soc }}"></i>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- COLUMN 2: LINKS --}}
            <div class="col-lg-2 col-4">
                <h6 class="footer-section-title">Navigasi</h6>
                <ul class="footer-list">
                    <li class="footer-link-item"><a href="/" class="footer-link">Beranda</a></li>
                    <li class="footer-link-item"><a href="/about" class="footer-link">Tentang Kami</a></li>
                    <li class="footer-link-item"><a href="/services" class="footer-link">Layanan</a></li>
                    <li class="footer-link-item"><a href="/contact" class="footer-link">Kontak</a></li>
                </ul>
            </div>

            {{-- COLUMN 3: CONTACT --}}
            <div class="col-lg-3 col-8">
                <h6 class="footer-section-title">Hubungi Kami</h6>
                <div class="contact-wrapper text-start">
                    @if ($generalLanding?->address)
                        <div class="contact-item">
                            <i class="bi bi-geo-alt"></i>
                            <span>{{ $generalLanding->address }}</span>
                        </div>
                    @endif
                    @if ($generalLanding?->email)
                        <div class="contact-item">
                            <i class="bi bi-envelope"></i>
                            <span>{{ $generalLanding->email }}</span>
                        </div>
                    @endif
                    @if ($generalLanding?->phone_number)
                        <div class="contact-item">
                            <i class="bi bi-telephone"></i>
                            <span>{{ $generalLanding->phone_number }}</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- COLUMN 4: OPS HOURS --}}
            <div class="col-lg-3 col-md-12">
                <h6 class="footer-section-title">Jam Operasional</h6>
                @if ($generalLanding?->start_time && $generalLanding?->end_time)
                    @php
                        $now = \Carbon\Carbon::now('Asia/Jakarta');

                        // Mapping hari ke angka (1 = Senin, 7 = Minggu)
                        $days = [
                            'Senin' => 1,
                            'Selasa' => 2,
                            'Rabu' => 3,
                            'Kamis' => 4,
                            'Jumat' => 5,
                            'Sabtu' => 6,
                            'Minggu' => 7,
                        ];

                        $startDayNum = $days[$generalLanding->start_day] ?? 1;
                        $endDayNum = $days[$generalLanding->end_day] ?? 5;
                        $currentDayNum = $now->dayOfWeek == 0 ? 7 : $now->dayOfWeek;

                        // Jam Operasional
                        $startTime = \Carbon\Carbon::createFromFormat(
                            'H:i:s',
                            $generalLanding->start_time,
                            'Asia/Jakarta',
                        );
                        $endTime = \Carbon\Carbon::createFromFormat('H:i:s', $generalLanding->end_time, 'Asia/Jakarta');

                        // Cek: Apakah hari ini masuk range kerja DAN jamnya masuk range kerja?
                        $isOpen =
                            $currentDayNum >= $startDayNum &&
                            $currentDayNum <= $endDayNum &&
                            $now->between($startTime, $endTime);
                    @endphp

                    <div class="ops-container">
                        <div class="ops-status {{ $isOpen ? 'online' : 'offline' }}">
                            <span class="dot"></span>
                            {{ $isOpen ? 'Customer Service Online' : 'Currently Offline' }}
                        </div>
                        <span class="d-block small text-white mb-1">{{ $generalLanding->start_day }} —
                            {{ $generalLanding->end_day }}</span>
                        <span class="ops-time">
                            {{ \Carbon\Carbon::parse($generalLanding->start_time)->format('H:i') }} —
                            {{ \Carbon\Carbon::parse($generalLanding->end_time)->format('H:i') }}
                            <small style="font-size: 0.65rem; opacity: 0.5;">WIB</small>
                        </span>
                    </div>
                @else
                    <div class="ops-container text-center">
                        <span class="small text-white italic">Jadwal belum dikonfigurasi.</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- FOOTER BOTTOM --}}
        <div class="footer-bottom">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <span>&copy; {{ date('Y') }} <strong>{{ $generalLanding?->title }}</strong>. Seluruh hak cipta
                        dilindungi.</span>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <div class="d-inline-flex gap-4">
                        <a href="#" class="footer-link" style="font-size: 0.75rem;">Privacy Policy</a>
                        <a href="#" class="footer-link" style="font-size: 0.75rem;">Terms of Service</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
