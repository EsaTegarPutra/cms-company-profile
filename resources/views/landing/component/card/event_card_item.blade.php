<div class="modern-event-card" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
    <div class="event-img-container">
        <img src="{{ $singleEvent->poster ? asset('storage/' . $singleEvent->poster) : asset('img/pulau2.jpeg') }}"
            alt="{{ $singleEvent->title }}" class="event-img">

        <div class="glass-date-badge">
            <span class="day">{{ date('d', strtotime($singleEvent->date)) }}</span>
            <span class="month">{{ date('M', strtotime($singleEvent->date)) }}</span>
        </div>
    </div>

    <div class="event-content">
        <div class="accent-line mb-4"></div>
        <h4 class="event-title-link">
            <a href="{{ url('event/' . $singleEvent->id) }}">{{ $singleEvent->title }}</a>
        </h4>
        <p class="event-excerpt">{{ Str::limit($singleEvent->description, 100) }}</p>

        <div class="event-action-area">
            <a href="{{ url('event/' . $singleEvent->id) }}" class="btn-read-more">
                Read More <i class="bi bi-arrow-right-short"></i>
            </a>
        </div>
    </div>
</div>
<style>
    .modern-event-card {
        background: #ffffff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
        border: 1px solid rgba(0, 0, 0, 0.03);
    }

    .modern-event-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.12);
    }

    .event-img-container {
        position: relative;
        height: 240px;
        overflow: hidden;
    }

    .event-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .modern-event-card:hover .event-img {
        transform: scale(1.1);
    }

    /* Glassmorphism Date Badge */
    .glass-date-badge {
        position: absolute;
        top: 20px;
        left: 20px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        padding: 10px 15px;
        border-radius: 12px;
        text-align: center;
        min-width: 65px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .glass-date-badge .day {
        display: block;
        font-size: 1.5rem;
        font-weight: 800;
        color: #ffffff;
        line-height: 1;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .glass-date-badge .month {
        display: block;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #ffffff;
        letter-spacing: 1px;
    }

    .event-content {
        padding: 30px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .badge-category {
        background: rgba(24, 41, 87, 0.08);
        color: #182957;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 50px;
        text-transform: uppercase;
        margin-right: 10px;
    }

    .event-time {
        font-size: 0.85rem;
        color: #64748b;
    }

    .event-title-link a {
        text-decoration: none;
        color: #0f172a;
        font-weight: 700;
        font-size: 1.3rem;
        transition: color 0.3s ease;
        line-height: 1.4;
    }

    .event-title-link a:hover {
        color: #182957;
    }

    .event-excerpt {
        color: #64748b;
        font-size: 0.95rem;
        line-height: 1.6;
        margin: 15px 0 25px 0;
    }

    .event-action-area {
        margin-top: auto;
        padding-top: 20px;
        border-top: 1px solid #7fb9f4;
    }

    .btn-read-more {
        color: #182957;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        transition: all 0.3s ease;
    }

    .btn-read-more i {
        font-size: 1.4rem;
        transition: transform 0.3s ease;
    }

    .btn-read-more:hover i {
        transform: translateX(5px);
    }
</style>
