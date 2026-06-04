@extends('admin.main-admin')
@section('content')
    <div class="container mt-5">
        <h3 class="mb-4 fw-semibold">Landing Setting</h3>
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger rounded-4 shadow-sm">
                <i class="bi bi-exclamation-circle me-2"></i>
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        {{-- MENU TAB --}}
        <ul class="nav nav-tabs mb-4" id="landingSettingTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-medium text-dark {{ request('tab', 'general') == 'general' ? 'active' : '' }}"
                    data-bs-toggle="tab" data-bs-target="#general">
                    <i class="bi bi-info-circle me-1"></i> Informasi Umum
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-medium text-dark {{ request('tab') == 'banner' ? 'active' : '' }}"
                    data-bs-toggle="tab" data-bs-target="#banner">
                    <i class="bi bi-image me-1"></i> Banner
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-medium text-dark {{ request('tab') == 'about' ? 'active' : '' }}"
                    data-bs-toggle="tab" data-bs-target="#about">
                    <i class="bi bi-person-circle me-1"></i> Tentang Kami
                </button>
            </li>
            {{-- <li class="nav-item" role="presentation">
                <button class="nav-link fw-medium text-dark {{ request('tab') == 'gallery' ? 'active' : '' }}"
                    data-bs-toggle="tab" data-bs-target="#gallery">
                    <i class="bi bi-images me-1"></i> Galeri
                </button>
            </li> --}}
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-medium text-dark {{ request('tab') == 'feature' ? 'active' : '' }}"
                    data-bs-toggle="tab" data-bs-target="#feature">
                    <i class="bi bi-clipboard-check me-1"></i> Fitur
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-medium text-dark {{ request('tab') == 'event' ? 'active' : '' }}"
                    data-bs-toggle="tab" data-bs-target="#event">
                    <i class="bi bi-calendar2-event me-1"></i> Event
                </button>
            </li>
            {{-- <li class="nav-item" role="presentation">
                <button class="nav-link fw-medium text-dark {{ request('tab') == 'esg' ? 'active' : '' }}"
                    data-bs-toggle="tab" data-bs-target="#esg">
                    <i class="bi bi-file-pdf me-1"></i> ESG
                </button>
            </li> --}}
        </ul>

        {{-- TAB CONTENT --}}
        <div class="tab-content">
            {{-- ===================== GENERAL LANDING SETTINGS ===================== --}}
            <div class="tab-pane fade {{ request('tab', 'general') == 'general' ? 'show active' : '' }}" id="general">
                <form action="{{ route('admin.setting.general-landing.update') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        {{-- KOLOM KIRI: IDENTITAS, KONTAK & SEO --}}
                        <div class="col-lg-8">
                            {{-- CARD 1: IDENTITAS UTAMA --}}
                            <div class="card border-0 shadow-sm rounded-4 mb-4">
                                <div class="card-header bg-white border-0 pt-4 px-4">
                                    <h5 class="fw-bold mb-0">Identitas & Branding</h5>
                                    <p class="text-muted small">Kelola nama instansi dan jargon website Anda.</p>
                                </div>
                                <div class="card-body px-4 pb-4">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Nama Instansi (Company Name)</label>
                                            <input type="text" name="company_name" class="form-control"
                                                placeholder="Contoh: PT. Maju Bersama"
                                                value="{{ $generalLanding->company_name ?? '' }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Judul Website (Title)</label>
                                            <input type="text" name="title" class="form-control"
                                                placeholder="Contoh: Website Resmi RW 05"
                                                value="{{ $generalLanding->title ?? '' }}">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-semibold">Tagline / Slogan</label>
                                            <input type="text" name="tagline" class="form-control"
                                                placeholder="Contoh: Mengabdi dengan Hati, Membangun Negeri"
                                                value="{{ $generalLanding->tagline ?? '' }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- CARD 2: KONTAK & LOKASI --}}
                            <div class="card border-0 shadow-sm rounded-4 mb-4">
                                <div class="card-header bg-white border-0 pt-4 px-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                                            <i class="bi bi-headset text-primary fs-4"></i>
                                        </div>
                                        <div>
                                            <h5 class="fw-bold mb-0">Kontak & Operasional</h5>
                                            <p class="text-muted small mb-0">Atur bagaimana warga menghubungi Anda dan waktu
                                                layanan instansi.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body px-4 pb-4">
                                    <div class="row g-4">
                                        {{-- SEKSI KONTAK --}}
                                        <div class="col-12">
                                            <h6 class="fw-bold text-uppercase small text-spacing-1 mb-3 text-secondary">
                                                Informasi Kontak</h6>
                                            <div class="row g-3">
                                                <div class="col-md-4">
                                                    <label class="form-label small fw-semibold">Kode Wilayah</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text bg-light border-end-0"><i
                                                                class="bi bi-hash"></i></span>
                                                        <input type="text" name="area_code"
                                                            class="form-control border-start-0" placeholder="Contoh: 32.01"
                                                            value="{{ $generalLanding->area_code ?? '' }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label small fw-semibold">Email Resmi</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text bg-light border-end-0"><i
                                                                class="bi bi-envelope"></i></span>
                                                        <input type="email" name="email"
                                                            class="form-control border-start-0"
                                                            placeholder="admin@desa.id"
                                                            value="{{ $generalLanding->email ?? '' }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label small fw-semibold">No.
                                                        Telepon/WhatsApp</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text bg-light border-end-0"><i
                                                                class="bi bi-whatsapp"></i></span>
                                                        <input type="text" name="phone_number"
                                                            class="form-control border-start-0" placeholder="0812..."
                                                            value="{{ $generalLanding->phone_number ?? '' }}">
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label small fw-semibold">Alamat Kantor/Titik
                                                        Temu</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text bg-light border-end-0"><i
                                                                class="bi bi-geo-alt"></i></span>
                                                        <textarea name="address" rows="2" class="form-control border-start-0" placeholder="Jl. Merpati No. 5...">{{ $generalLanding->address ?? '' }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <hr class="my-2 opacity-50">

                                        {{-- SEKSI OPERASIONAL --}}
                                        <div class="col-12">
                                            <h6 class="fw-bold text-uppercase small text-spacing-1 mb-3 text-secondary">
                                                Hari & Jam Layanan</h6>
                                            <div class="row g-3">
                                                {{-- Hari Buka --}}
                                                <div class="col-md-3">
                                                    <label class="form-label small fw-semibold">Hari Mulai</label>
                                                    <select name="start_day" class="form-select border-primary-subtle">
                                                        @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                                                            <option value="{{ $hari }}"
                                                                {{ ($generalLanding->start_day ?? '') == $hari ? 'selected' : '' }}>
                                                                {{ $hari }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label small fw-semibold">Hari Sampai</label>
                                                    <select name="end_day" class="form-select border-primary-subtle">
                                                        @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                                                            <option value="{{ $hari }}"
                                                                {{ ($generalLanding->end_day ?? 'Jumat') == $hari ? 'selected' : '' }}>
                                                                {{ $hari }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                {{-- Jam Operasional --}}
                                                <div class="col-md-3">
                                                    <label class="form-label small fw-semibold text-success"><i
                                                            class="bi bi-clock-fill me-1"></i> Jam Buka</label>
                                                    <input type="time" name="start_time" class="form-control"
                                                        value="{{ $generalLanding?->start_time ? \Carbon\Carbon::parse($generalLanding->start_time)->format('H:i') : '08:00' }}">
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label small fw-semibold text-danger"><i
                                                            class="bi bi-clock-history me-1"></i> Jam Tutup</label>
                                                    <input type="time" name="end_time" class="form-control"
                                                        value="{{ $generalLanding?->end_time ? \Carbon\Carbon::parse($generalLanding->end_time)->format('H:i') : '16:00' }}">
                                                </div>
                                            </div>
                                            <div class="mt-3 p-3 bg-light rounded-3">
                                                <p class="mb-0 small text-muted">
                                                    <i class="bi bi-info-circle-fill me-2 text-primary"></i>
                                                    Informasi ini akan muncul di bagian <strong>Footer</strong> dan halaman
                                                    <strong>Kontak</strong> website.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- CARD 3: SEO SETTINGS --}}
                            <div class="card border-0 shadow-sm rounded-4 mb-4">
                                <div class="card-header bg-white border-0 pt-4 px-4">
                                    <h5 class="fw-bold mb-0"><i class="bi bi-search me-2 text-info"></i>SEO Settings</h5>
                                    <p class="text-muted small">Optimasi agar website mudah ditemukan di Google.</p>
                                </div>
                                <div class="card-body px-4 pb-4">
                                    <div class="row g-3">
                                        <div class="col-6">
                                            <label class="form-label fw-semibold">Meta Title</label>
                                            <input type="text" name="meta_title" class="form-control"
                                                value="{{ $generalLanding->meta_title ?? '' }}">
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label fw-semibold">Meta Keywords</label>
                                            <input type="text" name="meta_keywords" class="form-control"
                                                placeholder="keyword1, keyword2, keyword3"
                                                value="{{ $generalLanding->meta_keywords ?? '' }}">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-semibold">Meta Description</label>
                                            <textarea name="meta_description" rows="3" class="form-control">{{ $generalLanding->meta_description ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- KOLOM KANAN: ASSET VISUAL & ACTION --}}
                        <div class="col-lg-4">
                            {{-- LOGO --}}
                            <div class="card border-0 shadow-sm rounded-4 mb-4">
                                <div class="card-header bg-white border-0 pt-4 px-4 text-center">
                                    <h5 class="fw-bold mb-0">Logo & Favicon</h5>
                                </div>
                                <div class="card-body px-4 pb-4">
                                    {{-- Logo Preview --}}
                                    <div class="text-center mb-4">
                                        <label class="form-label d-block small fw-bold">Main Logo</label>
                                        <img src="{{ !empty($generalLanding->logo) ? asset('storage/' . $generalLanding->logo) : asset('img/no-image.png') }}"
                                            id="previewLogo" class="img-fluid rounded-3 border p-2 mb-2"
                                            style="max-height: 120px; background: #f8f9fa;">
                                        <input type="file" name="logo" class="form-control form-control-sm"
                                            onchange="previewImage(this, 'previewLogo')">
                                    </div>
                                    <hr>
                                    {{-- Favicon Preview --}}
                                    <div class="text-center">
                                        <label class="form-label d-block small fw-bold">Favicon (Ikon Tab)</label>
                                        <img src="{{ !empty($generalLanding->favicon) ? asset('storage/' . $generalLanding->favicon) : asset('img/no-image.png') }}"
                                            id="previewFavicon" class="img-fluid rounded-3 border p-2 mb-2"
                                            style="max-height: 50px; background: #f8f9fa;">
                                        <input type="file" name="favicon" class="form-control form-control-sm"
                                            onchange="previewImage(this, 'previewFavicon')">
                                    </div>
                                </div>
                            </div>

                            {{-- CARD: SOSIAL MEDIA --}}
                            <div class="card border-0 shadow-sm rounded-4 mb-4">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center mb-4">
                                        <div class="bg-info bg-opacity-10 p-2 rounded-3 me-3">
                                            <i class="bi bi-share-fill text-info fs-5"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-0">Eksistensi Digital</h6>
                                            <small class="text-muted">Tautkan akun media sosial resmi instansi.</small>
                                        </div>
                                    </div>

                                    <div class="vstack gap-3">
                                        {{-- Facebook --}}
                                        <div class="form-group">
                                            <label class="form-label small fw-bold text-secondary">Facebook</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-primary text-white border-0"
                                                    style="width: 45px; justify-content: center;">
                                                    <i class="bi bi-facebook"></i>
                                                </span>
                                                <input type="url" name="facebook" class="form-control"
                                                    placeholder="https://facebook.com/username"
                                                    value="{{ $generalLanding->facebook ?? '' }}">
                                            </div>
                                        </div>

                                        {{-- Instagram --}}
                                        <div class="form-group">
                                            <label class="form-label small fw-bold text-secondary">Instagram</label>
                                            <div class="input-group">
                                                <span class="input-group-text text-white border-0"
                                                    style="width: 45px; justify-content: center; background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fdf497 5%, #fd5949 45%,#d6249f 60%,#285AEB 90%);">
                                                    <i class="bi bi-instagram"></i>
                                                </span>
                                                <input type="url" name="instagram" class="form-control"
                                                    placeholder="https://instagram.com/username"
                                                    value="{{ $generalLanding->instagram ?? '' }}">
                                            </div>
                                        </div>

                                        {{-- TikTok --}}
                                        <div class="form-group">
                                            <label class="form-label small fw-bold text-secondary">TikTok</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-dark text-white border-0"
                                                    style="width: 45px; justify-content: center;">
                                                    <i class="bi bi-tiktok"></i>
                                                </span>
                                                <input type="url" name="tiktok" class="form-control"
                                                    placeholder="https://tiktok.com/@username"
                                                    value="{{ $generalLanding->tiktok ?? '' }}">
                                            </div>
                                        </div>

                                        {{-- YouTube --}}
                                        <div class="form-group">
                                            <label class="form-label small fw-bold text-secondary">YouTube Channel</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-danger text-white border-0"
                                                    style="width: 45px; justify-content: center;">
                                                    <i class="bi bi-youtube"></i>
                                                </span>
                                                <input type="url" name="youtube" class="form-control"
                                                    placeholder="https://youtube.com/c/channelname"
                                                    value="{{ $generalLanding->youtube ?? '' }}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-4 p-3 border-start border-4 border-info bg-light rounded-end">
                                        <p class="mb-0 small text-muted italic">
                                            <strong>Tips:</strong> Pastikan menggunakan format URL lengkap (beserta
                                            <code>https://</code>) agar tautan dapat diklik langsung oleh pengunjung.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- ACTION --}}
                            <div class="card border-0 shadow-sm rounded-4">
                                <div class="card-body p-4">
                                    <button type="submit" class="btn btn-primary w-100 py-2 rounded-2 shadow-sm mb-2">
                                        <i class="bi bi-cloud-arrow-up-fill me-2"></i> Simpan Perubahan
                                    </button>
                                    <a href="{{ url('/') }}" target="_blank"
                                        class="btn btn-outline-secondary w-100 mt-2 py-2 rounded-3">
                                        <i class="bi bi-eye me-1"></i> Lihat Live Website
                                    </a>
                                    <div class="form-check form-switch mb-3 mt-3">
                                        <input class="form-check-input" type="checkbox" name="maintenance_mode"
                                            id="maintenance"
                                            {{ $generalLanding->maintenance_mode ?? false ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold text-danger" for="maintenance">Maintenance
                                            Mode</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- ===================== ABOUT LANDING SETTINGS ===================== --}}
            <div class="tab-pane fade {{ request('tab') == 'about' ? 'show active' : '' }}" id="about">
                <form class="ajax-form" action="{{ route('admin.setting.about-landing.update') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-lg-7">
                            <div class="card shadow-sm border-0 rounded-4 mb-4">
                                <div class="card-header bg-white py-3">
                                    <h5 class="mb-0 fw-bold">Konten Utama & Narasi</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Header Title</label>
                                        <input type="text" name="header" class="form-control"
                                            value="{{ $aboutLanding->header ?? '' }}"
                                            placeholder="Contoh: Membangun Kepercayaan Melalui Inovasi">
                                        <small class="text-muted">Gunakan tag &lt;span
                                            class="highlight"&gt;teks&lt;/span&gt; untuk warna aksen.</small>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Deskripsi Perusahaan</label>
                                        <textarea name="description" class="form-control" rows="5"
                                            placeholder="Tuliskan deskripsi lengkap perusahaan...">{{ $aboutLanding->description ?? '' }}</textarea>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Visi</label>
                                                <textarea name="vision" class="form-control" rows="4">{{ $aboutLanding->vision ?? '' }}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Misi</label>
                                                <textarea name="mission" class="form-control" rows="4">{{ $aboutLanding->mission ?? '' }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card shadow-sm border-0 rounded-4">
                                <div class="card-header bg-white py-3">
                                    <h5 class="mb-0 fw-bold">Kutipan Korporat (Quote)</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Teks Kutipan</label>
                                        <textarea name="quote_text" class="form-control" rows="2">{{ $aboutLanding->quote_text ?? '' }}</textarea>
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label fw-semibold">Penulis / Author</label>
                                        <input type="text" name="quote_author" class="form-control"
                                            value="{{ $aboutLanding->quote_author ?? '' }}"
                                            placeholder="Contoh: Board of Directors">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="card shadow-sm border-0 rounded-4">
                                <div class="card-header bg-white py-3">
                                    <h5 class="mb-0 fw-bold">Manajemen Gambar (Grid)</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-4 text-center">
                                        <label class="form-label fw-bold d-block text-start">Gambar Utama (Besar)</label>
                                        <img src="{{ !empty($aboutLanding->picture_1) ? asset('storage/' . $aboutLanding->picture_1) : asset('img/no-image.png') }}"
                                            class="img-fluid rounded-3 border mb-2 shadow-sm"
                                            style="width: 100%; height: 200px; object-fit: cover;" id="previewPic1">
                                        <input type="file" name="picture_1" class="form-control form-control-sm"
                                            onchange="previewImage(this, 'previewPic1')">
                                    </div>

                                    <div class="row">
                                        <div class="col-6">
                                            <div class="mb-3 text-center">
                                                <label class="form-label fw-bold d-block text-start">Gambar Kecil 1</label>
                                                <img src="{{ !empty($aboutLanding->picture_2) ? asset('storage/' . $aboutLanding->picture_2) : asset('img/no-image.png') }}"
                                                    class="img-fluid rounded-3 border mb-2 shadow-sm"
                                                    style="width: 100%; height: 120px; object-fit: cover;"
                                                    id="previewPic2">
                                                <input type="file" name="picture_2"
                                                    class="form-control form-control-sm"
                                                    onchange="previewImage(this, 'previewPic2')">
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3 text-center">
                                                <label class="form-label fw-bold d-block text-start">Gambar Kecil 2</label>
                                                <img src="{{ !empty($aboutLanding->picture_3) ? asset('storage/' . $aboutLanding->picture_3) : asset('img/no-image.png') }}"
                                                    class="img-fluid rounded-3 border mb-2 shadow-sm"
                                                    style="width: 100%; height: 120px; object-fit: cover;"
                                                    id="previewPic3">
                                                <input type="file" name="picture_3"
                                                    class="form-control form-control-sm"
                                                    onchange="previewImage(this, 'previewPic3')">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="alert alert-info border-0 shadow-none mt-2">
                                        <small><i class="bi bi-info-circle me-1"></i> Format: JPG/PNG, Maks: 2MB per
                                            file.</small>
                                    </div>

                                    <hr>

                                    <div class="d-grid mt-4">
                                        <button type="submit" class="btn btn-primary btn-lg shadow">
                                            <i class="bi bi-check-circle me-2"></i>Update About Landing
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- ===================== BANNER ===================== --}}
            <div class="tab-pane fade {{ request('tab') == 'banner' ? 'show active' : '' }}" id="banner">
                <div class="row g-4">
                    {{-- KIRI: FORM PENGATURAN TEKS UTAMA --}}
                    <div class="col-lg-7">
                        <div class="card border-0 shadow-sm rounded-4">
                            <div class="card-header bg-white border-0 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="p-2 bg-primary bg-opacity-10 text-primary rounded-3 me-3">
                                        <i class="bi bi-window-stack fs-4"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-0">Banner Content</h5>
                                        <p class="text-muted small mb-0">Teks statis yang muncul di atas gambar banner.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body p-4">
                                <form id="bannerForm" action="{{ route('admin.setting.banner-content.update') }}" method="POST" class="ajax-form">
                                    @csrf
                                    @method('PUT')

                                    <div class="mb-3">
                                        <label class="form-label fw-bold small">JUDUL UTAMA (TITLE)</label>
                                        <input type="text" name="title"
                                            class="form-control form-control-lg bg-light border-0 shadow-none"
                                            value="{{ $bannerContent->title ?? '' }}" placeholder="Masukkan headline...">
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label fw-bold small">DESKRIPSI (DESCRIPTION)</label>
                                        <textarea name="description" rows="3" class="form-control bg-light border-0 shadow-none"
                                            placeholder="Masukkan sub-headline...">{{ $bannerContent->description ?? '' }}</textarea>
                                    </div>

                                    {{-- Section Tombol --}}
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="p-3 border rounded-3 bg-light">
                                                <label class="form-label fw-bold text-primary small mb-2 d-block">TOMBOL
                                                    UTAMA</label>
                                                <input type="text" name="button_1"
                                                    class="form-control form-control-sm mb-2" placeholder="Teks Tombol"
                                                    value="{{ $bannerContent->button_1 ?? '' }}">
                                                <input type="text" name="button_1_url"
                                                    class="form-control form-control-sm"
                                                    placeholder="URL Link (misal: /layanan)"
                                                    value="{{ $bannerContent->button_1_url ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="p-3 border rounded-3 bg-light">
                                                <label class="form-label fw-bold text-secondary small mb-2 d-block">TOMBOL
                                                    KEDUA</label>
                                                <input type="text" name="button_2"
                                                    class="form-control form-control-sm mb-2" placeholder="Teks Tombol"
                                                    value="{{ $bannerContent->button_2 ?? '' }}">
                                                <input type="text" name="button_2_url"
                                                    class="form-control form-control-sm"
                                                    placeholder="URL Link (misal: #kontak)"
                                                    value="{{ $bannerContent->button_2_url ?? '' }}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-end mt-4">
                                        <button type="submit"
                                            class="btn btn-primary px-4 py-2 rounded-pill fw-bold shadow-sm">
                                            <i class="bi bi-save me-1"></i> Simpan Konten
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- KANAN: FORM UPLOAD GAMBAR SLIDER --}}
                    <div class="col-lg-5">
                        <div class="card border-0 shadow-sm rounded-4">
                            <div class="card-header bg-white border-0 py-3">
                                <h5 class="fw-bold mb-0">{{ isset($banner) ? 'Edit Slider' : 'Tambah Slider' }}</h5>
                                <small class="text-muted">Background yang akan bergeser.</small>
                            </div>

                            <div class="card-body p-4">
                                <form
                                    action="{{ isset($banner) ? route('admin.setting.banner.update', $banner->id) : route('admin.setting.banner.store') }}"
                                    method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @isset($banner)
                                        @method('PUT')
                                    @endisset

                                    <div class="mb-3">
                                        <label class="form-label fw-bold small">NAMA SLIDER</label>
                                        <input type="text" name="title"
                                            class="form-control bg-light border-0 shadow-none"
                                            value="{{ old('title', $banner->title ?? '') }}"
                                            placeholder="Contoh: Banner Promo">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold small">FILE GAMBAR</label>
                                        <input type="file" name="picture"
                                            class="form-control border-dashed shadow-none">

                                        @isset($banner)
                                            <div class="mt-3 p-2 border rounded-3 text-center bg-light">
                                                <p class="small text-muted mb-2">Gambar Saat Ini:</p>
                                                <img src="{{ asset('storage/' . $banner->picture) }}"
                                                    class="rounded img-fluid" style="max-height: 120px;">
                                            </div>
                                        @endisset
                                    </div>

                                    <div class="d-grid gap-2 mt-4">
                                        <button class="btn btn-primary fw-bold shadow-sm py-2">
                                            {{ isset($banner) ? 'Update Gambar' : 'Upload Gambar' }}
                                        </button>
                                        @isset($banner)
                                            <a href="{{ route('admin.setting.setting_page', ['tab' => 'banner']) }}"
                                                class="btn btn-outline-secondary border-0 small">Batal / Reset</a>
                                        @endisset
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- LIST BANNER (BAWAH) --}}
                    <div class="col-12 mt-4">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                            <div
                                class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                                <h5 class="fw-bold mb-0">Slider Background Terpasang</h5>
                                <span class="badge bg-light text-primary border rounded-pill">{{ count($banners) }}
                                    Item</span>
                            </div>

                            <div class="table-responsive">
                                <table id="bannerTable" class="table align-middle mb-0">
                                    <thead class="table-light text-secondary small text-uppercase">
                                        <tr>
                                            <th class="ps-4">No</th>
                                            <th>Label</th>
                                            <th>Preview Gambar</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="border-top-0">
                                        @foreach ($banners as $index => $b)
                                            <tr>
                                                <td class="ps-4 text-muted fw-bold">{{ $index + 1 }}</td>
                                                <td>
                                                    <div class="fw-bold">{{ $b->title }}</div>
                                                    <small class="text-muted">Terakhir diubah:
                                                        {{ $b->updated_at->diffForHumans() }}</small>
                                                </td>
                                                <td>
                                                    <img src="{{ asset('storage/' . $b->picture) }}"
                                                        class="rounded shadow-sm border"
                                                        style="width: 120px; height: 60px; object-fit: cover;">
                                                </td>
                                                <td class="text-center">
                                                    <div class="d-inline-flex gap-2">
                                                        <a href="{{ route('admin.setting.setting_page', ['edit_banner' => $b->id, 'tab' => 'banner']) }}"
                                                            class="btn btn-sm btn-white border shadow-sm text-primary"
                                                            title="Edit">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>
                                                        <form action="{{ route('admin.setting.banner.destroy', $b->id) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf @method('DELETE')
                                                            <button
                                                                class="btn btn-sm btn-white border shadow-sm text-danger"
                                                                onclick="return confirm('Hapus slider ini?')">
                                                                <i class="bi bi-trash3"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== FEATURE ===================== --}}
            <div class="tab-pane fade {{ request('tab') == 'feature' ? 'show active' : '' }}" id="feature">

                {{-- FORM SECTION --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-pencil-square me-2 text-primary"></i>
                            {{ isset($feature) ? 'Update Feature' : 'Tambah Feature Baru' }}
                        </h5>

                        <form
                            action="{{ isset($feature) ? route('admin.setting.feature.update', $feature->id) : route('admin.setting.feature.store') }}"
                            method="POST">
                            @csrf
                            @if (isset($feature))
                                @method('PUT')
                            @endif

                            <div class="row g-3">
                                {{-- TITLE --}}
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Judul Feature</label>
                                    <input type="text" name="title" class="form-control"
                                        placeholder="Contoh: Mudah & Cepat"
                                        value="{{ old('title', $feature->title ?? '') }}" required>
                                </div>

                                {{-- SUBTITLE --}}
                                <div class="col-md-5">
                                    <label class="form-label small fw-bold">Subtitle / Deskripsi Singkat</label>
                                    <input type="text" name="subtitle" class="form-control"
                                        placeholder="Contoh: Proses hanya beberapa menit"
                                        value="{{ old('subtitle', $feature->subtitle ?? '') }}" required>
                                </div>

                                {{-- ICON --}}
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">Bootstrap Icon</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light">
                                            <i id="iconPreview"
                                                class="{{ old('icon', $feature->icon ?? 'bi bi-star') }}"></i>
                                        </span>
                                        <input type="text" name="icon" id="iconInput"
                                            class="form-control text-center" placeholder="bi bi-star"
                                            value="{{ old('icon', $feature->icon ?? 'bi bi-star') }}">
                                        {{-- BUTTON LINK KE BOOTSTRAP ICON --}}
                                        <a href="https://icons.getbootstrap.com/" target="_blank"
                                            class="btn btn-outline-primary" title="Cari Icon">
                                            <i class="bi bi-box-arrow-up-right"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="col-12 text-end">
                                    @if (isset($feature))
                                        <a href="{{ route('admin.setting.setting_page', ['tab' => 'feature']) }}"
                                            class="btn btn-light border px-4">Batal</a>
                                    @endif
                                    <button type="submit" class="btn btn-primary px-4">
                                        {{ isset($feature) ? 'Simpan Perubahan' : 'Tambah Feature' }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- LIST TABLE --}}
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold text-uppercase small tracking-wider">Daftar Keunggulan (Features)</h6>
                    </div>
                    <div class="table-responsive">
                        <table id="featureTable" class="table align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th class="ps-4">No</th>
                                    <th>Icon</th>
                                    <th>Detail Content</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($features as $index => $item)
                                    <tr>
                                        <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                                        <td>
                                            <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center"
                                                style="width: 40px; height: 40px;">
                                                <i class="{{ $item->icon }} fs-5"></i>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-bold mb-0">{{ $item->title }}</div>
                                            <small class="text-muted">{{ $item->subtitle }}</small>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('admin.setting.setting_page', ['edit_feature' => $item->id, 'tab' => 'feature']) }}"
                                                    class="btn btn-outline-primary btn-sm">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('admin.setting.feature.destroy', $item->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                                        onclick="return confirm('Hapus data ini?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>


            {{-- ===================== EVENT ===================== --}}
            <div class="tab-pane fade {{ request('tab') == 'event' ? 'show active' : '' }}" id="event">
                {{-- FORM EVENT --}}
                <div class="card shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-0 fw-semibold">{{ isset($event) ? 'Edit Event' : 'Tambah Event' }}</h5>
                            <small class="text-muted">Atur informasi event landing page</small>
                        </div>
                        <span class="badge bg-light text-primary border">
                            Landing Page
                        </span>
                    </div>

                    <div class="card-body pt-4">
                        <form
                            action="{{ isset($event) ? route('admin.setting.event.update', $event->id) : route('admin.setting.event.store') }}"
                            method="POST" enctype="multipart/form-data">

                            @csrf
                            @isset($event)
                                @method('PUT')
                            @endisset

                            <div class="row g-4">

                                {{-- TITLE --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Event Title</label>
                                    <input type="text" name="title" class="form-control form-control-lg"
                                        value="{{ old('title', $event->title ?? '') }}"
                                        placeholder="Contoh: Seminar Digital Procurement" required>
                                </div>

                                {{-- DATE --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Event Date</label>
                                    <input type="date" name="date" class="form-control form-control-lg"
                                        value="{{ old('date', $event->date ?? '') }}" required>
                                </div>

                                {{-- POSTER --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Event Poster</label>
                                    <input type="file" name="poster" class="form-control form-control-lg"
                                        accept=".jpg,.jpeg,.png,image/jpeg,image/png">

                                    <small class="text-muted mt-1 d-block">
                                        <i class="bi bi-info-circle me-1"></i>
                                        JPG / PNG · Maks 2MB · Rasio disarankan 16:9
                                    </small>

                                    @error('poster')
                                        <small class="text-danger d-block mt-1">
                                            <i class="bi bi-x-circle me-1"></i>{{ $message }}
                                        </small>
                                    @enderror
                                </div>

                                {{-- POSTER PREVIEW --}}
                                @isset($event)
                                    <div class="col-md-6">
                                        <div class="border rounded-4 p-3 bg-light d-flex align-items-center gap-3">
                                            <img src="{{ asset('storage/' . $event->poster) }}" class="rounded-3 border"
                                                style="width:200px;height:110px;object-fit:cover">

                                            <div>
                                                <div class="fw-medium mb-1">
                                                    Poster Event Saat Ini
                                                </div>
                                                <small class="text-muted">
                                                    Poster akan diganti jika Anda mengupload gambar baru
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                @endisset

                                {{-- DESCRIPTION --}}
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Event Description</label>
                                    <textarea name="description" id="editor" class="form-control" rows="5"
                                        placeholder="Masukkan deskripsi kegiatan di sini...">{{ old('description', $event->description ?? '') }}</textarea>
                                    <div class="form-text">
                                        Tips: Saat ini fitur teks tebal/miring dinonaktifkan.
                                    </div>
                                </div>
                            </div>

                            {{-- ACTION --}}
                            <div class="mt-4 d-flex justify-content-end gap-2">
                                @isset($event)
                                    <a href="{{ route('admin.setting.setting_page', ['tab' => 'event']) }}"
                                        class="btn btn-outline-secondary px-4">
                                        Batal
                                    </a>
                                @endisset

                                <button class="btn btn-primary px-4">
                                    <i class="bi bi-save me-1"></i>
                                    {{ isset($event) ? 'Update Event' : 'Simpan Event' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- LIST EVENT --}}
                <div class="card shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold">List Event</h5>
                        <span class="text-muted small">
                            Total: {{ count($events) }} event
                        </span>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="eventTable" class="table align-middle table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th width="60">No</th>
                                        <th>Event</th>
                                        <th width="140">Tanggal</th>
                                        <th width="180">Poster</th>
                                        <th width="140" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($events as $item => $event)
                                        <tr>
                                            <td>{{ $item + 1 }}</td>

                                            <td>
                                                <div class="fw-medium">{{ $event->title }}</div>
                                                <small class="text-muted">
                                                    {{ Str::limit($event->description, 60) }}
                                                </small>
                                            </td>

                                            <td>
                                                <span class="badge bg-light text-dark border">
                                                    {{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}
                                                </span>
                                            </td>

                                            <td>
                                                <img src="{{ asset('storage/' . $event->poster) }}"
                                                    class="rounded-3 border"
                                                    style="width:150px;height:80px;object-fit:cover">
                                            </td>

                                            <td class="text-center">
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('admin.setting.setting_page', [
                                                        'edit_event' => $event->id,
                                                        'tab' => 'event',
                                                    ]) }}"
                                                        class="btn btn-outline-primary">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>

                                                    <form action="{{ route('admin.setting.event.destroy', $event->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin hapus event ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-outline-danger">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <script>
        // Script untuk menjaga tab tetap aktif setelah refresh
        const tabLinks = document.querySelectorAll('button[data-bs-toggle="tab"]');
        tabLinks.forEach(el => {
            el.addEventListener('shown.bs.tab', function(event) {
                // Ambil ID dari target tab (misal: #profile menjadi profile)
                const tabId = event.target.getAttribute('data-bs-target').replace('#', '');

                // Update URL tanpa refresh halaman
                const url = new URL(window.location);
                url.searchParams.set('tab', tabId);
                window.history.pushState({}, '', url);
            });
        });

        // Live Icon Preview (Pure JS)
        document.getElementById('iconInput')?.addEventListener('input', function(e) {
            document.getElementById('iconPreview').className = e.target.value;
        });

        function previewImage(input, previewId) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById(previewId).src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Datatable
        document.addEventListener('DOMContentLoaded', function() {
            $('#bannerTable').DataTable({
                pageLength: 10,
                ordering: true,
                searching: true,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    paginate: {
                        previous: "<",
                        next: ">"
                    }
                }
            });
            $('#baganTable').DataTable({
                pageLength: 10,
                ordering: true,
                searching: true,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    paginate: {
                        previous: "<",
                        next: ">"
                    }
                }
            });
            $('#featureTable').DataTable({
                pageLength: 10,
                ordering: true,
                searching: true,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    paginate: {
                        previous: "<",
                        next: ">"
                    }
                }
            });
            $('#eventTable').DataTable({
                pageLength: 10,
                ordering: true,
                searching: true,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    paginate: {
                        previous: "<",
                        next: ">"
                    }
                }
            });

            // const bannerForm = document.getElementById('bannerForm');

            // bannerForm.addEventListener('submit', function(e) {
            //     e.preventDefault();

            //     let bannerFormData = new FormData(bannerForm);

            //     // karena ini PUT
            //     bannerFormData.append('_method', 'PUT');

            //     fetch(bannerForm.action, {
            //             method: 'POST',
            //             headers: {
            //                 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            //                 'Accept': 'application/json'
            //             },
            //             body: bannerFormData
            //         })
            //         .then(res => {
            //             if (!res.ok) throw res;
            //             return res.json();
            //         })
            //         .then(data => {

            //             Swal.fire({
            //                 icon: 'success',
            //                 title: 'Berhasil!',
            //                 text: data.message ?? 'Data berhasil disimpan'
            //             });

            //         })
            //         .catch(async err => {

            //             let message = 'Terjadi kesalahan';

            //             if (err instanceof Response) {
            //                 try {
            //                     const error = await err.json();
            //                     message = Object.values(error.errors ?? {}).flat().join('<br>') ||
            //                         error.message;
            //                 } catch {
            //                     message = 'Server tidak mengirim JSON';
            //                 }
            //             } else {
            //                 message = err.message;
            //             }

            //             Swal.fire({
            //                 icon: 'error',
            //                 title: 'Error!',
            //                 html: message
            //             });

            //         });

            // });
        });

        // const map = L.map('map').setView([-6.208763, 106.845599], 14);

        // L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        //     attribution: '&copy; OpenStreetMap contributors'
        // }).addTo(map);

        // let marker;

        // /* typing effect */
        // function typeValue(el, value, speed = 40) {
        //     el.value = '';
        //     let i = 0;
        //     const text = value.toString();

        //     const interval = setInterval(() => {
        //         if (i < text.length) {
        //             el.value += text.charAt(i);
        //             i++;
        //         } else {
        //             clearInterval(interval);
        //         }
        //     }, speed);
        // }

        // map.on('click', function(e) {
        //     const lat = e.latlng.lat.toFixed(7);
        //     const lng = e.latlng.lng.toFixed(7);

        //     if (marker) {
        //         marker.setLatLng(e.latlng);
        //     } else {
        //         marker = L.marker(e.latlng).addTo(map);
        //     }

        //     typeValue(document.getElementById('latitude'), lat);
        //     typeValue(document.getElementById('longitude'), lng);
        // });
    </script>
@endsection
