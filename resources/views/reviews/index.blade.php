@extends('layout', ['title' => 'Ulasan & Rating Program · LearnBridge'])

@section('content')
<style>
    html, body {
        background: #f3f7f9 !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    /* Selaraskan bar atas bawaan layout & tombol Keluar agar rapi dan tidak menonjol */
    body > header,
    body > nav,
    .topbar,
    .navbar {
        background: #0d263f !important;
        border-bottom: 1px solid rgba(216, 246, 240, 0.12) !important;
        box-shadow: none !important;
        color: #e2eef4 !important;
    }
    body > header a,
    body > nav a,
    .topbar a,
    .navbar a {
        color: #ffffff !important;
        font-weight: 800 !important;
    }
    body > header form button,
    body > nav form button,
    .topbar form button,
    .navbar form button,
    body > header button,
    body > nav button,
    .topbar button,
    .navbar button {
        background: transparent !important;
        color: #b7efe5 !important;
        border: 1px solid rgba(183, 239, 229, 0.28) !important;
        border-radius: 8px !important;
        padding: 4px 12px !important;
        font-size: 12.5px !important;
        font-weight: 600 !important;
        box-shadow: none !important;
        transition: all 0.15s ease;
    }
    body > header button:hover,
    body > nav button:hover,
    .topbar button:hover,
    .navbar button:hover {
        background: rgba(255, 255, 255, 0.08) !important;
        color: #ffffff !important;
        border-color: rgba(255, 255, 255, 0.45) !important;
    }

    .lb-review-page {
        --lb-navy: #122f4b;
        --lb-navy-soft: #1b4166;
        --lb-teal: #1c9c9a;
        --lb-teal-bright: #27b8b1;
        --lb-mint: #75ead4;
        --lb-mint-bg: #e6f8f5;
        --lb-gold: #f59e0b;
        --lb-gold-soft: #fef6e4;
        --lb-surface: #ffffff;
        --lb-border: #dce6ec;
        --lb-text: #10263b;
        --lb-muted: #5a7184;
        max-width: 1120px;
        margin: 24px auto 52px;
        padding: 0 20px;
        box-sizing: border-box;
        color: var(--lb-text);
    }

    /* Hero Banner sejajar presisi dengan kotak putih di bawahnya */
    .lb-review-hero {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #0d263f 0%, #15395b 55%, #195668 100%);
        border-radius: 18px;
        padding: 26px 30px;
        color: #ffffff;
        margin-bottom: 20px;
        box-shadow: 0 10px 24px rgba(13, 38, 63, 0.12);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 24px;
        flex-wrap: wrap;
    }
    .lb-review-hero::after {
        content: "";
        position: absolute;
        right: -50px;
        top: -65px;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(117, 234, 212, 0.2) 0%, rgba(117, 234, 212, 0) 70%);
        pointer-events: none;
    }
    .lb-back-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 600;
        color: #9be3d6;
        text-decoration: none;
        margin-bottom: 8px;
        transition: color 0.15s;
    }
    .lb-back-link:hover { color: #ffffff; }
    .lb-review-hero h1 {
        margin: 0 0 6px;
        font-size: 25px;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: #ffffff;
    }
    .lb-review-hero h1 span { color: #75ead4; }
    .lb-review-hero p {
        margin: 0;
        font-size: 13.5px;
        color: #cde0ea;
        max-width: 550px;
        line-height: 1.55;
    }

    /* Metric Ringkasan di sisi kanan Hero */
    .lb-hero-metrics {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        position: relative;
        z-index: 1;
    }
    .lb-metric-pill {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(216, 246, 240, 0.2);
        backdrop-filter: blur(8px);
        border-radius: 14px;
        padding: 13px 18px;
        min-width: 130px;
    }
    .lb-metric-label {
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #b5dce2;
    }
    .lb-metric-value {
        font-size: 23px;
        font-weight: 800;
        color: #ffffff;
        margin-top: 3px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .lb-metric-value .star-accent { color: #f8c977; }

    /* Alert */
    .lb-alert-success {
        background: #e6f8f5;
        border: 1px solid #9be3d6;
        color: #0f5e59;
        padding: 12px 16px;
        border-radius: 12px;
        margin-bottom: 18px;
        font-size: 13.5px;
        font-weight: 600;
    }
    .lb-alert-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        padding: 12px 16px;
        border-radius: 12px;
        margin-bottom: 18px;
        font-size: 13.5px;
        font-weight: 600;
    }

    /* Card Umum */
    .lb-card {
        background: var(--lb-surface);
        border: 1px solid var(--lb-border);
        border-radius: 18px;
        padding: 22px 26px;
        box-shadow: 0 4px 16px rgba(18, 47, 75, 0.04);
        margin-bottom: 20px;
    }
    .lb-kicker {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--lb-teal);
        margin: 0 0 3px;
    }
    .lb-section-title {
        margin: 0 0 15px;
        font-size: 17.5px;
        font-weight: 800;
        color: var(--lb-navy);
        letter-spacing: -0.01em;
    }

    /* Top Courses */
    .lb-top-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-top: 14px;
    }
    .lb-top-item {
        border: 1px solid #d5ebe7;
        background: linear-gradient(180deg, #f7fcfb 0%, #ffffff 100%);
        border-radius: 13px;
        padding: 14px 16px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .lb-top-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(28, 156, 154, 0.09);
    }

    /* Form Inputs selaras Login */
    .lb-form-grid-3 {
        display: grid;
        grid-template-columns: 1fr 1.85fr 1.55fr;
        gap: 16px;
        margin-bottom: 14px;
        align-items: start;
    }
    .lb-label {
        display: block;
        font-weight: 700;
        margin-bottom: 6px;
        font-size: 12.5px;
        color: var(--lb-navy);
    }
    .lb-control, .lb-textarea, .lb-select {
        font-family: inherit;
        width: 100%;
        padding: 9px 13px;
        border: 1.5px solid var(--lb-border);
        border-radius: 10px;
        font-size: 13.5px;
        box-sizing: border-box;
        background: #f9fbfc;
        color: var(--lb-text);
        transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
    }
    .lb-select { height: 40px; }
    .lb-control:focus, .lb-textarea:focus, .lb-select:focus {
        outline: none;
        background: #ffffff;
        border-color: var(--lb-teal-bright);
        box-shadow: 0 0 0 3px rgba(39, 184, 177, 0.16);
    }

    /* Star Picker Bersih Tanpa Kotak */
    .lb-star-picker {
        display: flex;
        align-items: center;
        gap: 10px;
        min-height: 40px;
        padding: 1px 0;
        flex-wrap: wrap;
    }
    .lb-star-picker-stars {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .lb-star-btn {
        background: none;
        border: none;
        padding: 0;
        font-size: 24px;
        line-height: 1;
        cursor: pointer;
        color: #cbd5e1;
        transition: transform 0.12s ease, color 0.12s ease;
    }
    .lb-star-btn:hover { transform: scale(1.15); }
    .lb-star-btn.is-active { color: #f59e0b; }
    .lb-star-meaning {
        font-size: 11.5px;
        font-weight: 700;
        color: #0f5e59;
        background: var(--lb-mint-bg);
        border: 1px solid #a7e8dc;
        padding: 3px 10px;
        border-radius: 999px;
        white-space: nowrap;
    }
    .lb-star-meaning:empty { display: none; }

    /* Buttons */
    .lb-btn-primary {
        font-family: inherit;
        background: linear-gradient(135deg, #218c8d 0%, #27b8b1 100%);
        color: #ffffff;
        border: none;
        padding: 10px 18px;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        font-size: 13.5px;
        box-shadow: 0 6px 14px rgba(33, 140, 141, 0.22);
        transition: transform 0.12s, box-shadow 0.15s, filter 0.15s;
    }
    .lb-btn-primary:hover {
        filter: brightness(1.04);
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(33, 140, 141, 0.28);
    }
    .lb-btn-outline {
        font-family: inherit;
        background: #ffffff;
        color: var(--lb-navy);
        border: 1.5px solid var(--lb-border);
        padding: 0 15px;
        border-radius: 9px;
        cursor: pointer;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12.5px;
        line-height: 1;
        margin: 0;
        box-sizing: border-box;
        transition: background 0.15s, border-color 0.15s;
    }
    .lb-btn-outline:hover {
        background: #f2f7fa;
        border-color: #b9ccd7;
    }
    .lb-btn-mint {
        font-family: inherit;
        background: var(--lb-mint-bg);
        color: #0f5e59;
        border: 1px solid #a7e8dc;
        padding: 6px 13px;
        border-radius: 9px;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .lb-btn-mint:hover { background: #d5f4ee; }
    .lb-btn-danger {
        font-family: inherit;
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        margin: 0;
        transition: background 0.15s;
    }
    .lb-btn-danger:hover { background: #fee2e2; }
    .lb-btn-danger-solid {
        font-family: inherit;
        background: #dc2626;
        color: #ffffff;
        border: none;
        padding: 9px 18px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        margin: 0;
        transition: background 0.15s;
    }
    .lb-btn-danger-solid:hover { background: #b91c1c; }
    .lb-btn-navy {
        font-family: inherit;
        background: var(--lb-navy);
        color: #ffffff;
        border: none;
        padding: 6px 13px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    /* Tabs & Star Filter Pills */
    .lb-tabs {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        border-bottom: 1px solid var(--lb-border);
        padding-bottom: 13px;
        margin-bottom: 13px;
    }
    .lb-tab-link {
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        color: var(--lb-muted);
        background: #f1f6f9;
        transition: all 0.15s;
    }
    .lb-tab-link:hover { color: var(--lb-navy); background: #e4eef4; }
    .lb-tab-link.active {
        background: var(--lb-navy);
        color: #ffffff;
    }

    .lb-star-pills {
        display: flex;
        gap: 7px;
        flex-wrap: wrap;
        align-items: center;
        margin-bottom: 16px;
    }
    .lb-star-pill {
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        color: var(--lb-muted);
        background: #f8fbfc;
        border: 1px solid var(--lb-border);
        transition: all 0.15s;
    }
    .lb-star-pill:hover {
        background: var(--lb-gold-soft);
        border-color: #f8c977;
        color: #92400e;
    }
    .lb-star-pill.active {
        background: var(--lb-gold-soft);
        border-color: #f59e0b;
        color: #92400e;
    }

    /* Filter Bar sejajar rapi */
    .lb-filter-bar {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
        margin: 0;
    }
    .lb-filter-input, .lb-filter-select {
        font-family: inherit;
        height: 36px;
        padding: 0 12px;
        margin: 0;
        font-size: 12.5px;
        border-radius: 9px;
        border: 1.5px solid var(--lb-border);
        background: #f9fbfc;
        color: var(--lb-text);
        box-sizing: border-box;
    }
    .lb-filter-input:focus, .lb-filter-select:focus {
        outline: none;
        background: #ffffff;
        border-color: var(--lb-teal-bright);
    }
    .lb-filter-btn {
        height: 36px !important;
        margin: 0 !important;
    }

    /* Review Cards */
    .lb-review-list {
        display: flex;
        flex-direction: column;
        gap: 13px;
        margin-top: 15px;
    }
    .lb-review-card {
        border: 1px solid var(--lb-border);
        border-radius: 13px;
        padding: 16px 18px;
        background: #ffffff;
        transition: border-color 0.15s;
    }
    .lb-review-card:hover { border-color: #b7d5d2; }
    .lb-stars-display {
        color: #f59e0b;
        font-size: 15px;
        letter-spacing: 1px;
    }
    .lb-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
    }
    .lb-badge-course { background: #e6f8f5; color: #0f5e59; }
    .lb-badge-bootcamp { background: #e8eef7; color: #122f4b; }
    .lb-badge-role { background: #f1f5f9; color: #475569; text-transform: capitalize; }

    /* Custom Modal Konfirmasi Hapus */
    .lb-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(13, 38, 63, 0.48);
        backdrop-filter: blur(3px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        z-index: 9999;
    }
    .lb-modal-backdrop.is-open {
        display: flex;
        animation: lbFadeIn 0.15s ease-out;
    }
    .lb-modal-box {
        background: #ffffff;
        border: 1px solid var(--lb-border);
        border-radius: 18px;
        width: 100%;
        max-width: 400px;
        padding: 24px 26px;
        box-shadow: 0 20px 44px rgba(13, 38, 63, 0.22);
        text-align: center;
        animation: lbPopIn 0.18s ease-out;
    }
    .lb-modal-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #dc2626;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
    }
    .lb-modal-title {
        margin: 0 0 6px;
        font-size: 18px;
        font-weight: 800;
        color: var(--lb-navy);
    }
    .lb-modal-desc {
        margin: 0 0 20px;
        font-size: 13.5px;
        color: var(--lb-muted);
        line-height: 1.5;
    }
    .lb-modal-actions {
        display: flex;
        gap: 10px;
        justify-content: center;
    }
    @keyframes lbFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes lbPopIn {
        from { opacity: 0; transform: scale(0.95) translateY(6px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }

    @media (max-width: 768px) {
        .lb-form-grid-3, .lb-top-grid { grid-template-columns: 1fr; }
        .lb-review-hero { padding: 22px 20px; }
    }
</style>

<div class="lb-review-page">
    @if (session('status'))
        <div class="lb-alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="lb-alert-error">{{ $errors->first() }}</div>
    @endif

    <section class="lb-review-hero" aria-label="Header Ulasan dan Rating">
        <div>
            <a href="{{ url('/dashboard') }}" class="lb-back-link">&larr; Kembali ke Dashboard</a>
            <h1>Ulasan &amp; <span>Rating Program</span></h1>
            <p>Bagikan pengalaman belajarmu untuk membantu sesama pelajar menemukan kelas dan bootcamp terbaik.</p>
        </div>

        <div class="lb-hero-metrics">
            <div class="lb-metric-pill">
                <div class="lb-metric-label">Jumlah Ulasan</div>
                <div class="lb-metric-value">{{ $summary['total_reviews'] }}</div>
            </div>
            <div class="lb-metric-pill">
                <div class="lb-metric-label">Rata-rata Rating</div>
                <div class="lb-metric-value">
                    <span class="star-accent">&#9733;</span>
                    {{ $summary['average_rating'] > 0 ? number_format($summary['average_rating'], 1) : '0.0' }}
                </div>
            </div>
        </div>
    </section>

    @if ($topCourses->isNotEmpty())
        <div class="lb-card" style="padding:20px 26px;">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                <div>
                    <p class="lb-kicker">Rekomendasi Komunitas</p>
                    <h2 class="lb-section-title" style="margin-bottom:0;">Kursus Rating Tertinggi</h2>
                </div>
                <a href="{{ route('comments.index') }}" class="lb-btn-mint">Buka Diskusi &rarr;</a>
            </div>
            <div class="lb-top-grid">
                @foreach ($topCourses as $course)
                    <div class="lb-top-item">
                        <div style="font-weight:700; font-size:14px; color:#10263b;">{{ $course->title }}</div>
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-top:12px;">
                            <span style="font-size:12.5px; font-weight:700; color:#b45309;">
                                &#9733; {{ number_format((float) $course->avg_rating, 1) }} / 5.0 ({{ $course->reviews_count }} ulasan)
                            </span>
                            <a href="{{ url('/kursus/' . $course->id) }}" class="lb-btn-outline" style="padding:6px 11px; font-size:12px;">Detail</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="lb-card">
        <p class="lb-kicker">Bagikan Pengalaman</p>
        <h2 class="lb-section-title">Tulis Ulasan &amp; Rating Program</h2>

        <form action="{{ route('reviews.store') }}" method="POST">
            @csrf
            <div class="lb-form-grid-3">
                <div>
                    <label class="lb-label" for="program_type_select">Jenis Program</label>
                    <select class="lb-select" name="program_type" id="program_type_select" onchange="toggleProgramOptions()" required>
                        <option value="course" {{ old('program_type', 'course') === 'course' ? 'selected' : '' }}>Kursus</option>
                        <option value="bootcamp" {{ old('program_type') === 'bootcamp' ? 'selected' : '' }}>Bootcamp</option>
                    </select>
                </div>
                <div>
                    <label class="lb-label" for="program_id_select">Pilih Program</label>
                    <select class="lb-select" name="program_id" id="program_id_select" required>
                        <option value="">-- Pilih Program --</option>
                    </select>
                </div>
                <div>
                    <label class="lb-label">Rating Bintang</label>
                    @php $initialRating = old('rating', ''); @endphp
                    <div class="lb-star-picker" data-star-picker data-initial="{{ $initialRating }}">
                        <input type="hidden" name="rating" value="{{ $initialRating }}" required>
                        <div class="lb-star-picker-stars" role="radiogroup" aria-label="Rating Bintang">
                            @for ($s = 1; $s <= 5; $s++)
                                <button type="button" class="lb-star-btn {{ $initialRating && $s <= (int) $initialRating ? 'is-active' : '' }}" data-value="{{ $s }}" aria-label="{{ $s }} Bintang">&#9733;</button>
                            @endfor
                        </div>
                        <span class="lb-star-meaning" data-star-label></span>
                    </div>
                </div>
            </div>

            <div>
                <label class="lb-label" for="review_body">Isi Ulasan Pengalaman Belajar</label>
                <textarea id="review_body" class="lb-textarea" name="body" rows="3" placeholder="Bagikan pendapatmu tentang materi, mentor, dan manfaat program ini..." required>{{ old('body') }}</textarea>
            </div>

            <div style="margin-top:14px;">
                <button type="submit" class="lb-btn-primary">
                    Kirim Ulasan &amp; Rating
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
            </div>
        </form>
    </div>

    <div class="lb-card">
        <div class="lb-tabs">
            <a href="{{ route('reviews.index', ['tab' => 'all', 'rating' => $ratingFilter ?: null, 'search' => $search ?: null, 'sort' => $sort]) }}" class="lb-tab-link {{ $tab === 'all' ? 'active' : '' }}">Semua Ulasan</a>
            <a href="{{ route('reviews.index', ['tab' => 'courses', 'rating' => $ratingFilter ?: null, 'search' => $search ?: null, 'sort' => $sort]) }}" class="lb-tab-link {{ $tab === 'courses' ? 'active' : '' }}">Ulasan Kursus</a>
            <a href="{{ route('reviews.index', ['tab' => 'bootcamps', 'rating' => $ratingFilter ?: null, 'search' => $search ?: null, 'sort' => $sort]) }}" class="lb-tab-link {{ $tab === 'bootcamps' ? 'active' : '' }}">Ulasan Bootcamp</a>
            <a href="{{ route('reviews.index', ['tab' => 'mine', 'rating' => $ratingFilter ?: null, 'search' => $search ?: null, 'sort' => $sort]) }}" class="lb-tab-link {{ $tab === 'mine' ? 'active' : '' }}">Ulasan Saya</a>
        </div>

        <div class="lb-star-pills">
            <span style="font-size:12.5px; font-weight:700; color:#5a7184; margin-right:4px;">Filter Rating:</span>
            <a href="{{ route('reviews.index', ['tab' => $tab, 'search' => $search ?: null, 'sort' => $sort]) }}" class="lb-star-pill {{ empty($ratingFilter) ? 'active' : '' }}">Semua Bintang</a>
            @for ($r = 1; $r <= 5; $r++)
                <a href="{{ route('reviews.index', ['tab' => $tab, 'rating' => $r, 'search' => $search ?: null, 'sort' => $sort]) }}" class="lb-star-pill {{ (int) $ratingFilter === $r ? 'active' : '' }}">
                    &#9733; {{ $r }}
                </a>
            @endfor
        </div>

        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
            <div>
                <h2 class="lb-section-title" style="margin-bottom:0;">Daftar Ulasan Pengguna</h2>
            </div>

            <form method="GET" action="{{ route('reviews.index') }}" class="lb-filter-bar">
                <input type="hidden" name="tab" value="{{ $tab }}">
                @if ($ratingFilter)
                    <input type="hidden" name="rating" value="{{ $ratingFilter }}">
                @endif
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari ulasan / program..." class="lb-filter-input" style="width:195px;">
                <select name="sort" onchange="this.form.submit()" class="lb-filter-select" style="width:160px;">
                    <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="highest" {{ $sort === 'highest' ? 'selected' : '' }}>Rating Tertinggi</option>
                    <option value="lowest" {{ $sort === 'lowest' ? 'selected' : '' }}>Rating Terendah</option>
                    <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Terlama</option>
                </select>
                <button type="submit" class="lb-btn-outline lb-filter-btn">Terapkan</button>
            </form>
        </div>

        <div class="lb-review-list">
            @forelse ($reviews as $review)
                <div class="lb-review-card">
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                        <div style="display:flex; align-items:center; flex-wrap:wrap; gap:7px;">
                            <strong style="font-size:14.5px; color:#10263b;">{{ $review->user->name ?? 'Pengguna' }}</strong>
                            <span class="lb-badge lb-badge-role">{{ $review->user->role ?? 'pelajar' }}</span>
                            <span class="lb-badge {{ $review->program_type === 'bootcamp' ? 'lb-badge-bootcamp' : 'lb-badge-course' }}">
                                {{ $review->program_type_label }}: {{ $review->program_title }}
                            </span>
                            <span style="font-size:12px; color:#5a7184;">
                                &bull; {{ $review->created_at?->diffForHumans() }}
                                @if ($review->is_edited)
                                    &bull; <em>diedit</em>
                                @endif
                            </span>
                        </div>

                        <div style="display:flex; gap:10px; align-items:center;">
                            <span class="lb-stars-display" title="{{ $review->rating }} dari 5">
                                {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', max(0, 5 - $review->rating)) }}
                            </span>
                            @if ($review->canBeManagedBy(auth()->user()))
                                <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" style="margin:0;" class="lb-delete-review-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="lb-btn-danger" onclick="openDeleteModal(this.closest('form'))">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <p style="margin:11px 0 0; font-size:14px; line-height:1.6; color:#1e3448; white-space:pre-line;">{{ $review->body }}</p>

                    @if ($review->canBeManagedBy(auth()->user()))
                        <details style="margin-top:12px;">
                            <summary style="cursor:pointer; font-size:12.5px; color:#1c9c9a; font-weight:700;">Edit ulasan &amp; rating</summary>
                            <form action="{{ route('reviews.update', $review->id) }}" method="POST" style="margin-top:10px;">
                                @csrf
                                @method('PUT')
                                <div class="lb-star-picker" data-star-picker data-initial="{{ (int) $review->rating }}" style="margin-bottom:8px;">
                                    <input type="hidden" name="rating" value="{{ (int) $review->rating }}" required>
                                    <div class="lb-star-picker-stars" role="radiogroup" aria-label="Edit Rating Bintang">
                                        @for ($s = 1; $s <= 5; $s++)
                                            <button type="button" class="lb-star-btn {{ $s <= (int) $review->rating ? 'is-active' : '' }}" data-value="{{ $s }}" aria-label="{{ $s }} Bintang">&#9733;</button>
                                        @endfor
                                    </div>
                                    <span class="lb-star-meaning" data-star-label></span>
                                </div>
                                <textarea class="lb-textarea" name="body" rows="2" required>{{ $review->body }}</textarea>
                                <button type="submit" class="lb-btn-navy" style="margin-top:8px;">Simpan Perubahan</button>
                            </form>
                        </details>
                    @endif
                </div>
            @empty
                <p style="text-align:center; color:#5a7184; padding:28px; font-size:14px;">
                    Belum ada ulasan pada filter ini.
                </p>
            @endforelse
        </div>

        <div style="margin-top:18px;">
            {{ $reviews->links() }}
        </div>
    </div>
</div>

<!-- Custom Modal Konfirmasi Hapus Ulasan -->
<div class="lb-modal-backdrop" id="lbDeleteModal" role="dialog" aria-modal="true" aria-labelledby="lbDeleteModalTitle">
    <div class="lb-modal-box">
        <div class="lb-modal-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <h3 class="lb-modal-title" id="lbDeleteModalTitle">Hapus Ulasan Ini?</h3>
        <p class="lb-modal-desc">Ulasan dan rating yang dihapus tidak dapat dikembalikan lagi.</p>
        <div class="lb-modal-actions">
            <button type="button" class="lb-btn-outline" style="height:38px; padding:0 18px;" onclick="closeDeleteModal()">Batal</button>
            <button type="button" class="lb-btn-danger-solid" id="lbConfirmDeleteBtn">Ya, Hapus</button>
        </div>
    </div>
</div>

<script>
    const coursesData = @json($courses);
    const bootcampsData = @json($bootcamps);
    const oldProgramId = @json(old('program_id'));
    let pendingDeleteForm = null;

    const ratingMeanings = {
        1: '1 - Sangat Kurang',
        2: '2 - Kurang',
        3: '3 - Cukup',
        4: '4 - Baik',
        5: '5 - Sangat Baik',
    };

    function toggleProgramOptions() {
        const typeSelect = document.getElementById('program_type_select');
        const programSelect = document.getElementById('program_id_select');
        const items = typeSelect.value === 'bootcamp' ? bootcampsData : coursesData;

        programSelect.innerHTML = '<option value="">-- Pilih ' + (typeSelect.value === 'bootcamp' ? 'Bootcamp' : 'Kursus') + ' --</option>';

        items.forEach(item => {
            const option = document.createElement('option');
            option.value = item.id;
            option.textContent = item.title;
            if (oldProgramId && String(oldProgramId) === String(item.id)) {
                option.selected = true;
            }
            programSelect.appendChild(option);
        });
    }

    function initStarPickers() {
        document.querySelectorAll('[data-star-picker]').forEach(picker => {
            const input = picker.querySelector('input[name="rating"]');
            const buttons = picker.querySelectorAll('.lb-star-btn');
            const label = picker.querySelector('[data-star-label]');

            const render = (val) => {
                const num = Number(val) || 0;
                buttons.forEach(btn => {
                    btn.classList.toggle('is-active', num > 0 && Number(btn.dataset.value) <= num);
                });
                if (label) {
                    label.textContent = num > 0 ? (ratingMeanings[num] || '') : '';
                }
            };

            render(input.value || picker.dataset.initial || 0);

            buttons.forEach(btn => {
                btn.addEventListener('click', () => {
                    input.value = btn.dataset.value;
                    render(btn.dataset.value);
                });
            });
        });
    }

    function openDeleteModal(form) {
        pendingDeleteForm = form;
        const modal = document.getElementById('lbDeleteModal');
        modal.classList.add('is-open');
    }

    function closeDeleteModal() {
        pendingDeleteForm = null;
        const modal = document.getElementById('lbDeleteModal');
        modal.classList.remove('is-open');
    }

    document.addEventListener('DOMContentLoaded', () => {
        toggleProgramOptions();
        initStarPickers();

        const modal = document.getElementById('lbDeleteModal');
        const confirmBtn = document.getElementById('lbConfirmDeleteBtn');

        confirmBtn.addEventListener('click', () => {
            if (pendingDeleteForm) {
                pendingDeleteForm.submit();
            }
        });

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeDeleteModal();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.classList.contains('is-open')) {
                closeDeleteModal();
            }
        });
    });
</script>
@endsection