@extends('landing.main')
@section('content')
    {{-- --- HERO SECTION CONTACT --- --}}
    <section class="contact-hero py-5 bg-light">
        <div class="container py-lg-5">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <h6 class="text-primary fw-bold text-uppercase tracking-widest mb-2">Hubungi Kami</h6>
                    <h1 class="display-4 fw-bold text-dark-blue mb-4">Ada Pertanyaan? Kami Siap Membantu Anda</h1>
                    <p class="lead text-muted mb-0">Silakan hubungi tim kami melalui formulir di bawah atau kontak resmi
                        perusahaan kami.</p>
                </div>
                <div class="col-lg-6 text-center" data-aos="fade-left">
                    <img src="{{ asset('img/contact-illustration.png') }}" class="img-fluid" style="max-height: 400px;"
                        alt="Contact Us">
                </div>
            </div>
        </div>
    </section>

    {{-- --- CONTACT CONTENT --- --}}
    <section class="py-5">
        <div class="container py-lg-5">
            <div class="row g-5">
                {{-- INFORMASI KONTAK (KIRI) --}}
                <div class="col-lg-5" data-aos="fade-up">
                    <div class="mb-5">
                        <h3 class="fw-bold text-dark-blue mb-4">Informasi Kontak</h3>

                        {{-- Alamat --}}
                        <div class="d-flex mb-4">
                            <div class="contact-icon bg-primary text-white rounded-3 me-3 d-flex align-items-center justify-content-center"
                                style="width: 50px; height: 50px; min-width: 50px;">
                                <i class="bi bi-geo-alt fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Kantor Pusat</h6>
                                <p class="text-muted mb-0">
                                    {{ $generalLanding->address ?? 'Belum diatur' }}
                                </p>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="d-flex mb-4">
                            <div class="contact-icon bg-primary text-white rounded-3 me-3 d-flex align-items-center justify-content-center"
                                style="width: 50px; height: 50px; min-width: 50px;">
                                <i class="bi bi-envelope fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Email Resmi</h6>
                                <p class="text-muted mb-0">{{ $generalLanding->email ?? 'Belum diatur' }}</p>
                            </div>
                        </div>

                        {{-- Telepon --}}
                        <div class="d-flex mb-4">
                            <div class="contact-icon bg-primary text-white rounded-3 me-3 d-flex align-items-center justify-content-center"
                                style="width: 50px; height: 50px; min-width: 50px;">
                                <i class="bi bi-telephone fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Telepon / WhatsApp</h6>
                                <p class="text-muted mb-0">{{ $generalLanding->phone_number ?? 'Belum diatur' }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- GOOGLE MAPS --}}
                    <div class="rounded-4 overflow-hidden shadow-sm border" style="height: 250px;">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126920.24133465366!2d106.75947792610738!3d-6.229728025255474!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x5371bf0fdad786a2!2sJakarta%20Pusat%2C%20Kota%20Jakarta%20Pusat%2C%20Daerah%20Khusus%20Ibukota%20Jakarta!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid"
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>

                {{-- FORMULIR KONTAK (KANAN) --}}
                <div class="col-lg-7" data-aos="fade-up" data-aos-delay="200">
                    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
                        <h3 class="fw-bold text-dark-blue mb-4">Kirim Pesan</h3>
                        <form action="{{ route('contact.wa') }}" target="_blank" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">Nama Lengkap</label>
                                    <input type="text" name="name" class="form-control bg-light border-0 py-3"
                                        placeholder="Masukkan nama" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">Email Aktif</label>
                                    <input type="email" name="email" class="form-control bg-light border-0 py-3"
                                        placeholder="nama@email.com" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-muted">Subjek</label>
                                    <input type="text" name="subject" class="form-control bg-light border-0 py-3"
                                        placeholder="Topik pembicaraan" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-muted">Pesan</label>
                                    <textarea name="message" class="form-control bg-light border-0 py-3" rows="5"
                                        placeholder="Tuliskan pesan Anda di sini..." required></textarea>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-3 shadow-sm">
                                        <i class="bi bi-send me-2"></i> Kirim Pesan Sekarang
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- --- CSS KHUSUS CONTACT --- --}}
    <style>
        .text-dark-blue {
            color: #182957;
        }

        .bg-light {
            background-color: #f8fafc !important;
        }

        .tracking-widest {
            letter-spacing: 0.15em;
        }

        .contact-hero {
            border-bottom: 1px solid #eef0f2;
        }

        .form-control:focus {
            background-color: #fff !important;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
            border: 1px solid #0d6efd !important;
        }

        .contact-icon {
            transition: transform 0.3s ease;
        }

        .contact-icon:hover {
            transform: rotate(10deg) scale(1.1);
        }
    </style>
@endsection
