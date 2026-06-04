<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');

    :root {
        --primary-dark: #121212;
        --accent-blue: #0056b3;
        /* Biru yang lebih dalam/mahal */
        --text-gray: #4a5568;
    }

    body {
        font-family: 'Inter', sans-serif;
    }

    .navbar-custom {
        background-color: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        box-shadow: 0 1px 0 rgba(0, 0, 0, 0.05);
        /* Garis tipis halus di bawah */
        padding: 1rem 0;
        transition: all 0.4s ease;
    }

    .brand-title {
        font-weight: 700;
        color: var(--primary-dark);
        font-size: 1.15rem;
        letter-spacing: -0.02em;
    }

    /* Link Navigasi - Elegan & Responsif */
    .nav-link {
        color: var(--text-gray) !important;
        font-weight: 500;
        font-size: 0.95rem;
        padding: 0.5rem 0 !important;
        /* Padding horizontal dikosongkan untuk garis bawah */
        margin: 0 1.2rem;
        position: relative;
        transition: color 0.3s ease !important;
    }

    /* Efek Underline yang Anda Minta (Dibuat Lebih Presisi) */
    .nav-link::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 2px;
        background-color: var(--accent-blue);
        transition: width 0.3s cubic-bezier(0.65, 0, 0.35, 1);
    }

    .nav-link:hover {
        color: var(--primary-dark) !important;
    }

    .nav-link:hover::after,
    .nav-link.active::after {
        width: 100%;
        /* Garis penuh di bawah teks saat hover */
    }

    .nav-link.active {
        color: var(--accent-blue) !important;
        font-weight: 600;
    }

    /* Tombol Hubungi Kami - Lebih Berwibawa */
    .btn-contact {
        border: 1.5px solid var(--primary-dark);
        color: var(--primary-dark);
        background: transparent;
        border-radius: 4px;
        /* Kotak sedikit tumpul, sangat korporat */
        padding: 8px 22px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
    }

    .btn-contact:hover {
        background-color: var(--primary-dark);
        color: #fff !important;
        transform: translateY(-2px);
    }

    /* Desktop View Spacing */
    @media (min-width: 992px) {
        .navbar-nav {
            align-items: center;
        }
    }

    /* Mobile Menu Style */
    @media (max-width: 991px) {
        .navbar-collapse {
            margin-top: 1rem;
            padding: 1.5rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .nav-link {
            margin: 0.5rem 0;
            display: inline-block;
        }

        .btn-contact {
            width: 100%;
            margin-top: 1rem;
            text-align: center;
        }
    }
</style>

<nav class="navbar navbar-expand-lg sticky-top navbar-custom">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
            <img src="{{ $generalLanding->logo ? asset('storage/' . $generalLanding->logo) : '' }}"
                style="height: 40px; width: auto; margin-right: 12px;">
            <span class="brand-title">{{ $generalLanding->title ? $generalLanding->title : '' }}</span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
            data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ url('/') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('about*') ? 'active' : '' }}"
                        href="{{ url('/about') }}">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('asset*') ? 'active' : '' }}"
                        href="{{ url('/asset') }}">Produk & Layanan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('event*') ? 'active' : '' }}"
                        href="{{ url('/event') }}">Event</a>
                </li>
                <li class="nav-item ms-lg-4">
                    <a href="{{ url('/contact') }}" class="btn btn-contact">Hubungi Kami</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const navLinks = document.querySelectorAll('.nav-link');

        // 1. Smooth Scroll untuk Anchor Links
        navLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');

                if (href.includes('#') && (window.location.pathname === '/' || window.location
                        .pathname === '/index.php')) {
                    const targetId = href.substring(href.indexOf('#'));
                    const targetElement = document.querySelector(targetId);

                    if (targetElement) {
                        e.preventDefault();
                        const offset = 80; // Sesuaikan dengan tinggi navbar
                        const elementPosition = targetElement.offsetTop;
                        const offsetPosition = elementPosition - offset;

                        window.scrollTo({
                            top: offsetPosition,
                            behavior: 'smooth'
                        });

                        // Tutup menu mobile jika sedang terbuka
                        const bsCollapse = bootstrap.Collapse.getInstance(document
                            .getElementById('mainNavbar'));
                        if (bsCollapse) bsCollapse.hide();
                    }
                }
            });
        });

        // 2. Efek Navbar Berubah Saat Scroll (Optional)
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('.navbar-custom');
            if (window.scrollY > 50) {
                nav.style.padding = "0.5rem 0";
                nav.style.backgroundColor = "rgba(255, 255, 255, 0.98)";
            } else {
                nav.style.padding = "0.8rem 0";
                nav.style.backgroundColor = "rgba(255, 255, 255, 0.9)";
            }
        });
    });
</script>
