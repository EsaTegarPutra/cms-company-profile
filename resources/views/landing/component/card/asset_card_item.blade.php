<div class="asset-modern-card h-100 d-flex flex-column">

    <div class="asset-img-container">
        <img src="{{ $asset->thumbnail ? asset('storage/' . $asset->thumbnail) : asset('img/pulau.jpg') }}"
            alt="{{ $asset->title }}">

        <div class="asset-img-overlay"></div>
        <div class="asset-badge">{{ $asset->category->category_name }}</div>

        {{-- Diskon Label yang lebih Bold --}}
        @if ($asset->price > $asset->final_price)
            <div class="asset-discount-label"
                style="position: absolute; top: 15px; right: 15px; background: #ef4444; color: white; padding: 4px 10px; border-radius: 8px; font-size: 0.7rem; font-weight: 800;">
                @if ($asset->discount_type == 'percentage')
                    {{ round($asset->discount_value) }}% OFF
                @else
                    SPECIAL PROMO
                @endif
            </div>
        @endif

        <div class="asset-price-tag">
            @if ($asset->price > $asset->final_price)
                <div class="text-white-50 text-decoration-line-through"
                    style="font-size: 0.75rem; font-weight: 400; margin-bottom: -5px;">
                    Rp {{ number_format($asset->price, 0, ',', '.') }}
                </div>
            @endif
            Rp {{ number_format($asset->final_price, 0, ',', '.') }}
        </div>
    </div>

    <div class="asset-body p-4 pt-2 d-flex flex-column">
        <h5 class="asset-title mb-1 fw-bold text-dark">{{ Str::limit($asset->title, 40) }}</h5>
        <div class="asset-location mb-3">
            <i class="bi bi-geo-alt-fill text-primary me-1"></i>
            {{ $asset->location ?? 'Indonesia' }}
        </div>

        <p class="text-muted small">
            {{ Str::limit($asset->summary ?? '', 70) }}
        </p>

        {{-- Bagian Type diganti dengan Stat Ringkas --}}
        <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
            <div class="d-flex gap-3">
                {{-- <span class="small text-muted">
                    <i class="bi bi-eye me-1"></i> Terlihat
                </span> --}}
                <span class="small text-muted">
                    <i class="bi bi-calendar-event me-1"></i>
                    {{ $asset->created_at->format('M Y') }}
                </span>
            </div>

            <a href="{{ route('show_asset_page', $asset->id) }}" class="btn-detail-circle">
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</div>
<style>
    /* --- ASSET STYLE --- */
    .asset-modern-card {
        background: #ffffff;
        border-radius: 24px;
        border: 1px solid rgba(0, 0, 0, 0.05);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }

    .asset-modern-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
    }

    .asset-img-container {
        position: relative;
        overflow: hidden;
        margin: 10px;
        border-radius: 18px;
    }

    .asset-img-container img {
        transition: transform 0.6s ease;
        object-fit: cover;
        height: 220px;
        width: 100%;
    }

    .asset-modern-card:hover .asset-img-container img {
        transform: scale(1.1);
    }

    /* Gradient overlay agar text di atas gambar kebaca */
    .asset-img-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.6) 0%, transparent 60%);
    }

    .asset-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(8px);
        color: #0f172a;
        padding: 5px 14px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        z-index: 2;
    }

    .asset-price-tag {
        position: absolute;
        bottom: 15px;
        left: 15px;
        color: white;
        font-weight: 800;
        font-size: 1.1rem;
        z-index: 2;
    }

    .btn-detail-circle {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: #3b82f6;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
        text-decoration: none;
    }

    .btn-detail-circle:hover {
        background: #1d4ed8;
        transform: rotate(-45deg);
        color: white;
    }

    .asset-location {
        color: #64748b;
        font-size: 0.85rem;
    }
</style>
