@extends('layout', ['title' => 'Ulasan & Rating Program · LearnBridge', 'theme' => 'bookmark'])

@section('content')
<style>
    /* Pill ringkasan di Hero Navy */
    .rv-stats-row {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 16px;
    }
    .rv-hero-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 999px;
        background: rgba(117, 234, 212, 0.16);
        border: 1px solid rgba(117, 234, 212, 0.34);
        color: #9be3d6;
        font-size: 12.5px;
        font-weight: 700;
    }
    .rv-hero-pill strong {
        color: #ffffff;
    }
    .rv-hero-pill .star-accent {
        color: #f8c977;
    }

    .rv-section-block {
        padding: 20px 24px;
        border-bottom: 1px solid #e3eaf0;
    }
    .rv-section-block:last-child {
        border-bottom: none;
    }
    .rv-subhead-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
    }
    .rv-subhead {
        margin: 0;
        font-size: 15px;
        font-weight: 800;
        color: #122f4b;
    }
    .rv-link-accent {
        font-size: 13px;
        color: #1c9c9a;
        text-decoration: none;
        font-weight: 700;
    }
    .rv-link-accent:hover {
        text-decoration: underline;
    }

    .rv-alert-success {
        background: #e6f8f5;
        border: 1px solid #9be3d6;
        color: #0f5e59;
        padding: 12px 16px;
        border-radius: 12px;
        margin: 18px 24px 0;
        font-size: 13.5px;
        font-weight: 600;
    }
    .rv-alert-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        padding: 12px 16px;
        border-radius: 12px;
        margin: 18px 24px 0;
        font-size: 13.5px;
        font-weight: 600;
    }

    /* Kursus Rating Tertinggi (Adaptif agar tidak menggantung jika item sedikit) */
    .rv-top-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 12px;
    }
    .rv-top-card {
        border: 1px solid #cde9e5;
        background: linear-gradient(180deg, #f6fcfb 0%, #ffffff 100%);
        border-radius: 12px;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        transition: transform 0.12s ease, box-shadow 0.15s ease;
    }
    .rv-top-card:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(28, 156, 154, 0.1);
    }
    .rv-top-info {
        display: flex;
        flex-direction: column;
        gap: 5px;
        min-width: 0;
    }
    .rv-top-title {
        font-weight: 700;
        font-size: 14px;
        color: #10263b;
        line-height: 1.35;
    }
    .rv-top-rating {
        display: inline-block;
        width: fit-content;
        font-size: 11.5px;
        font-weight: 700;
        color: #b45309;
        background: #fef6e4;
        padding: 2px 9px;
        border-radius: 999px;
    }

    /* Form Tulis Ulasan & Rating */
    .rv-form-grid-3 {
        display: grid;
        grid-template-columns: 180px 1fr auto;
        gap: 14px;
        margin-bottom: 12px;
        align-items: end;
    }
    .rv-field label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #122f4b;
        margin-bottom: 6px;
    }
    .rv-field select,
    .rv-field textarea {
        width: 100% !important;
        margin: 0 !important;
        box-sizing: border-box !important;
    }
    .rv-field select {
        height: 40px !important;
        min-height: 40px !important;
        padding: 0 12px !important;
        border-radius: 10px !important;
        border: 1.5px solid #d5e0e8 !important;
        background-color: #f9fbfc !important;
        font-size: 13px !important;
    }
    .rv-field textarea {
        padding: 10px 14px !important;
        border-radius: 10px !important;
        border: 1.5px solid #d5e0e8 !important;
        background-color: #f9fbfc !important;
        font-size: 13.5px !important;
        line-height: 1.5 !important;
        resize: vertical !important;
    }
    .rv-form-footer {
        display: flex;
        justify-content: flex-end;
        margin-top: 12px;
    }
    .rv-submit-btn {
        height: 40px !important;
        min-height: 40px !important;
        padding: 0 20px !important;
        margin: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        white-space: nowrap;
        box-sizing: border-box !important;
    }

    /* Star Picker Sejajar dengan Tinggi Input (40px) */
    .rv-star-picker {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        height: 40px;
        padding: 0 12px;
        border-radius: 10px;
        border: 1.5px solid #d5e0e8;
        background: #f9fbfc;
        box-sizing: border-box;
    }
    .rv-star-picker-stars {
        display: inline-flex;
        align-items: center;
        gap: 3px;
    }
    .rv-star-btn {
        background: none !important;
        border: none !important;
        padding: 0 !important;
        margin: 0 !important;
        box-shadow: none !important;
        font-size: 21px;
        line-height: 1;
        cursor: pointer;
        color: #cbd5e1;
        transition: transform 0.12s ease, color 0.12s ease;
    }
    .rv-star-btn:hover {
        transform: scale(1.15);
    }
    .rv-star-btn.is-active {
        color: #f59e0b;
    }
    .rv-star-meaning {
        font-size: 11.5px;
        font-weight: 700;
        color: #0f5e59;
        background: #e6f8f5;
        border: 1px solid #a7e8dc;
        padding: 2px 9px;
        border-radius: 999px;
        white-space: nowrap;
    }
    .rv-star-meaning:empty {
        display: none;
    }

    /* Tabs & Star Filter Digabung Rapi */
    .rv-nav-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding-bottom: 14px;
        margin-bottom: 16px;
        border-bottom: 1px solid #e6eef2;
    }
    .rv-tabs {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }
    .rv-tab-link {
        padding: 6px 13px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        color: #466178;
        background: #f1f6f9;
        transition: all 0.15s ease;
    }
    .rv-tab-link:hover {
        background: #e4eef4;
        color: #122f4b;
    }
    .rv-tab-link.active {
        background: #122f4b;
        color: #ffffff;
    }

    .rv-star-pills {
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
        align-items: center;
    }
    .rv-star-pill {
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        color: #5a7184;
        background: #f8fbfc;
        border: 1px solid #dce6ec;
        transition: all 0.15s ease;
    }
    .rv-star-pill:hover {
        background: #fef6e4;
        border-color: #f8c977;
        color: #92400e;
    }
    .rv-star-pill.active {
        background: #fef6e4;
        border-color: #f59e0b;
        color: #92400e;
    }

    /* Header & Filter Bar Sejajar Satu Garis */
    .rv-list-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 16px;
    }
    .rv-filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
    }
    .rv-filter-bar input[type="text"],
    .rv-filter-bar select {
        height: 38px !important;
        min-height: 38px !important;
        max-height: 38px !important;
        padding: 0 12px !important;
        margin: 0 !important;
        font-size: 13px !important;
        line-height: 36px !important;
        border-radius: 10px !important;
        border: 1.5px solid #d5e0e8 !important;
        background-color: #f9fbfc !important;
        box-sizing: border-box !important;
    }
    .rv-filter-bar .cert-btn {
        height: 38px !important;
        min-height: 38px !important;
        padding: 0 16px !important;
        margin: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        white-space: nowrap;
        box-sizing: border-box !important;
    }

    /* Daftar Kartu Ulasan */
    .rv-review-list {
        display: flex;
        flex-direction: column;
        gap: 13px;
    }
    .rv-review-card {
        border: 1px solid #dce6ec;
        border-radius: 14px;
        padding: 18px 20px;
        background: #ffffff;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .rv-review-card:hover {
        border-color: #b7d5d2;
        box-shadow: 0 4px 14px rgba(18, 47, 75, 0.04);
    }
    .rv-card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    .rv-author-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
    }
    .rv-card-actions {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .rv-stars-display {
        color: #f59e0b;
        font-size: 15px;
        letter-spacing: 1px;
    }
    .rv-badge {
        display: inline-block;
        padding: 2px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
    }
    .rv-badge-course {
        background: #e6f8f5;
        color: #0f5e59;
    }
    .rv-badge-bootcamp {
        background: #e8eef7;
        color: #122f4b;
    }
    .rv-badge-role {
        background: #eef3f7;
        color: #466178;
        text-transform: capitalize;
    }
    .rv-btn-xs {
        height: 30px !important;
        min-height: 30px !important;
        padding: 0 11px !important;
        margin: 0 !important;
        font-size: 12px !important;
        border-radius: 8px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        white-space: nowrap;
        box-sizing: border-box !important;
    }

    /* Inline Edit Panel */
    .rv-edit-panel {
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid #e6eef2;
    }
    .rv-edit-panel[hidden] {
        display: none;
    }
    .rv-edit-form {
        display: grid;
        gap: 10px;
    }
    .rv-edit-form textarea {
        width: 100% !important;
        margin: 0 !important;
        box-sizing: border-box !important;
    }

    /* Pagination Custom */
    .rv-pagination nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }
    .rv-pagination nav > div:first-child {
        display: none;
    }
    .rv-pagination nav > div:last-child {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        flex-wrap: wrap;
        gap: 12px;
    }
    .rv-pagination p {
        margin: 0;
        font-size: 13px;
        color: #5a7184;
    }
    .rv-pagination svg {
        width: 16px !important;
        height: 16px !important;
        display: inline-block;
        vertical-align: middle;
    }
    .rv-pagination span[aria-current="page"] > span,
    .rv-pagination a,
    .rv-pagination span[aria-disabled="true"] > span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        padding: 0 10px;
        margin: 0 2px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        border: 1px solid #d5e0e8;
        background: #ffffff;
        color: #122f4b;
        box-sizing: border-box;
    }
    .rv-pagination span[aria-current="page"] > span {
        background: #122f4b;
        border-color: #122f4b;
        color: #ffffff;
    }
    .rv-pagination a:hover {
        background: #eef6f7;
        border-color: #1c9c9a;
        color: #0f5e59;
    }
    .rv-pagination span[aria-disabled="true"] > span {
        opacity: 0.45;
        cursor: not-allowed;
    }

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
    }
    .lb-modal-box {
        background: #ffffff;
        border: 1px solid #dce6ec;
        border-radius: 18px;
        width: 100%;
        max-width: 400px;
        padding: 24px 26px;
        box-shadow: 0 20px 44px rgba(13, 38, 63, 0.22);
        text-align: center;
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
        color: #122f4b;
    }
    .lb-modal-desc {
        margin: 0 0 20px;
        font-size: 13.5px;
        color: #5a7184;
        line-height: 1.5;
    }
    .lb-modal-actions {
        display: flex;
        gap: 10px;
        justify-content: center;
    }

    @media (max-width: 820px) {
        .rv-form-grid-3 {
            grid-template-columns: 1fr;
        }
        .rv-star-picker {
            width: 100%;
            justify-content: space-between;
        }
    }
</style>

{{-- HERO SECTION --}}
<section class="cert-intro auth-copy">
    <a class="cert-back" href="/dashboard">← Kembali ke Dashboard</a>
    <span class="auth-eyebrow">Ulasan &amp; rating</span>
    <h1>Ulasan &amp; <span>Rating Program</span></h1>
    <p>Bagikan pengalaman belajarmu untuk membantu sesama pelajar menemukan kelas dan bootcamp terbaik.</p>

    <div class="rv-stats-row">
        <span class="rv-hero-pill"><strong>{{ $summary['total_reviews'] }}</strong> jumlah ulasan</span>
        <span class="rv-hero-pill">
            <span class="star-accent">&#9733;</span>
            <strong>{{ $summary['average_rating'] > 0 ? number_format($summary['average_rating'], 1) : '0.0' }}</strong> rata-rata rating
        </span>
    </div>
</section>

{{-- PAPAN UTAMA (CERT-BOARD) --}}
<section class="cert-board" aria-label="Pusat ulasan dan rating program">
    <div class="cert-board-head auth-heading">
        <div>
            <p class="kicker">Evaluasi pembelajaran</p>
            <h2>Ulasan &amp; rating kelas maupun bootcamp</h2>
        </div>
        <span class="cert-count">{{ $reviews->total() }} ulasan</span>
    </div>

    @if (session('status'))
        <div class="rv-alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="rv-alert-error">{{ $errors->first() }}</div>
    @endif

    {{-- KURSUS RATING TERTINGGI --}}
    @if ($topCourses->isNotEmpty())
        <div class="rv-section-block">
            <div class="rv-subhead-row">
                <h3 class="rv-subhead">Kursus rating tertinggi</h3>
                <a href="{{ route('comments.index') }}" class="rv-link-accent">Buka Diskusi &rarr;</a>
            </div>
            <div class="rv-top-grid">
                @foreach ($topCourses as $course)
                    <div class="rv-top-card">
                        <div class="rv-top-info">
                            <div class="rv-top-title">{{ $course->title }}</div>
                            <span class="rv-top-rating">
                                &#9733; {{ number_format((float) $course->avg_rating, 1) }} / 5.0 ({{ $course->reviews_count }} ulasan)
                            </span>
                        </div>
                        <a href="{{ url('/kursus/' . $course->id) }}" class="cert-btn is-primary rv-btn-xs">Detail</a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- FORM TULIS ULASAN & RATING --}}
    <div class="rv-section-block">
        <h3 class="rv-subhead" style="margin-bottom:12px;">Tulis ulasan &amp; rating program</h3>

        <form action="{{ route('reviews.store') }}" method="POST">
            @csrf
            <div class="rv-form-grid-3">
                <div class="rv-field">
                    <label for="program_type_select">Jenis program</label>
                    <select name="program_type" id="program_type_select" onchange="toggleProgramOptions()" required>
                        <option value="course" {{ old('program_type', 'course') === 'course' ? 'selected' : '' }}>Kursus</option>
                        <option value="bootcamp" {{ old('program_type') === 'bootcamp' ? 'selected' : '' }}>Bootcamp</option>
                    </select>
                </div>
                <div class="rv-field">
                    <label for="program_id_select">Pilih program</label>
                    <select name="program_id" id="program_id_select" required>
                        <option value="">-- Pilih Program --</option>
                    </select>
                </div>
                <div class="rv-field">
                    <label>Rating bintang</label>
                    @php $initialRating = old('rating', ''); @endphp
                    <div class="rv-star-picker" data-star-picker data-initial="{{ $initialRating }}">
                        <input type="hidden" name="rating" value="{{ $initialRating }}" required>
                        <div class="rv-star-picker-stars" role="radiogroup" aria-label="Rating Bintang">
                            @for ($s = 1; $s <= 5; $s++)
                                <button type="button" class="rv-star-btn {{ $initialRating && $s <= (int) $initialRating ? 'is-active' : '' }}" data-value="{{ $s }}" aria-label="{{ $s }} Bintang">&#9733;</button>
                            @endfor
                        </div>
                        <span class="rv-star-meaning" data-star-label></span>
                    </div>
                </div>
            </div>

            <div class="rv-field">
                <label for="review_body">Isi ulasan pengalaman belajar</label>
                <textarea id="review_body" name="body" rows="2" placeholder="Bagikan pendapatmu tentang materi, mentor, dan manfaat program ini..." required>{{ old('body') }}</textarea>
            </div>

            <div class="rv-form-footer">
                <button type="submit" class="cert-btn is-primary rv-submit-btn">Kirim Ulasan &amp; Rating</button>
            </div>
        </form>
    </div>

    {{-- TABS, FILTER & DAFTAR ULASAN PENGGUNA --}}
    <div class="rv-section-block">
        <div class="rv-nav-bar">
            <div class="rv-tabs">
                <a href="{{ route('reviews.index', ['tab' => 'all', 'rating' => $ratingFilter ?: null, 'search' => $search ?: null, 'sort' => $sort]) }}" class="rv-tab-link {{ $tab === 'all' ? 'active' : '' }}">Semua Ulasan</a>
                <a href="{{ route('reviews.index', ['tab' => 'courses', 'rating' => $ratingFilter ?: null, 'search' => $search ?: null, 'sort' => $sort]) }}" class="rv-tab-link {{ $tab === 'courses' ? 'active' : '' }}">Ulasan Kursus</a>
                <a href="{{ route('reviews.index', ['tab' => 'bootcamps', 'rating' => $ratingFilter ?: null, 'search' => $search ?: null, 'sort' => $sort]) }}" class="rv-tab-link {{ $tab === 'bootcamps' ? 'active' : '' }}">Ulasan Bootcamp</a>
                <a href="{{ route('reviews.index', ['tab' => 'mine', 'rating' => $ratingFilter ?: null, 'search' => $search ?: null, 'sort' => $sort]) }}" class="rv-tab-link {{ $tab === 'mine' ? 'active' : '' }}">Ulasan Saya</a>
            </div>

            <div class="rv-star-pills">
                <a href="{{ route('reviews.index', ['tab' => $tab, 'search' => $search ?: null, 'sort' => $sort]) }}" class="rv-star-pill {{ empty($ratingFilter) ? 'active' : '' }}">Semua ★</a>
                @for ($r = 1; $r <= 5; $r++)
                    <a href="{{ route('reviews.index', ['tab' => $tab, 'rating' => $r, 'search' => $search ?: null, 'sort' => $sort]) }}" class="rv-star-pill {{ (int) $ratingFilter === $r ? 'active' : '' }}">
                        ★ {{ $r }}
                    </a>
                @endfor
            </div>
        </div>

        <div class="rv-list-head">
            <h3 class="rv-subhead">Daftar ulasan pengguna</h3>

            <form method="GET" action="{{ route('reviews.index') }}" class="rv-filter-bar">
                <input type="hidden" name="tab" value="{{ $tab }}">
                @if ($ratingFilter)
                    <input type="hidden" name="rating" value="{{ $ratingFilter }}">
                @endif
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari ulasan / program..." style="width:200px !important;">
                <select name="sort" onchange="this.form.submit()" style="width:165px !important;">
                    <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="highest" {{ $sort === 'highest' ? 'selected' : '' }}>Rating Tertinggi</option>
                    <option value="lowest" {{ $sort === 'lowest' ? 'selected' : '' }}>Rating Terendah</option>
                    <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Terlama</option>
                </select>
                <button type="submit" class="cert-btn is-primary">Terapkan</button>
                @if ($search !== '' || $ratingFilter || $sort !== 'latest')
                    <a href="{{ route('reviews.index', ['tab' => $tab]) }}" class="cert-btn">Reset</a>
                @endif
            </form>
        </div>

        <div class="rv-review-list">
            @forelse ($reviews as $review)
                <article class="rv-review-card">
                    <div class="rv-card-top">
                        <div class="rv-author-meta">
                            <strong style="font-size:14.5px; color:#10263b;">{{ $review->user->name ?? 'Pengguna' }}</strong>
                            <span class="rv-badge rv-badge-role">{{ $review->user->role ?? 'pelajar' }}</span>
                            <span class="rv-badge {{ $review->program_type === 'bootcamp' ? 'rv-badge-bootcamp' : 'rv-badge-course' }}">
                                {{ $review->program_type_label }}: {{ $review->program_title }}
                            </span>
                            <span style="font-size:12px; color:#5a7184;">
                                &bull; {{ $review->created_at?->diffForHumans() }}
                                @if ($review->is_edited)
                                    &bull; <em>diedit</em>
                                @endif
                            </span>
                        </div>

                        <div class="rv-card-actions">
                            <span class="rv-stars-display" title="{{ $review->rating }} dari 5">
                                {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', max(0, 5 - $review->rating)) }}
                            </span>
                            @if ($review->canBeManagedBy(auth()->user()))
                                <button type="button" class="cert-btn rv-btn-xs" data-toggle-edit="edit-rv-{{ $review->id }}">Edit</button>
                                <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="cert-btn is-danger rv-btn-xs" onclick="openDeleteModal(this.closest('form'))">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <p style="margin:10px 0 0; font-size:14px; line-height:1.62; color:#1e3448; white-space:pre-line;">{{ $review->body }}</p>

                    @if ($review->canBeManagedBy(auth()->user()))
                        <div id="edit-rv-{{ $review->id }}" class="rv-edit-panel" hidden>
                            <form action="{{ route('reviews.update', $review->id) }}" method="POST" class="rv-edit-form">
                                @csrf
                                @method('PUT')
                                <div class="rv-star-picker" data-star-picker data-initial="{{ (int) $review->rating }}" style="width:fit-content;">
                                    <input type="hidden" name="rating" value="{{ (int) $review->rating }}" required>
                                    <div class="rv-star-picker-stars" role="radiogroup" aria-label="Edit Rating Bintang">
                                        @for ($s = 1; $s <= 5; $s++)
                                            <button type="button" class="rv-star-btn {{ $s <= (int) $review->rating ? 'is-active' : '' }}" data-value="{{ $s }}" aria-label="{{ $s }} Bintang">&#9733;</button>
                                        @endfor
                                    </div>
                                    <span class="rv-star-meaning" data-star-label></span>
                                </div>
                                <textarea name="body" rows="2" required>{{ $review->body }}</textarea>
                                <div style="display:flex; gap:8px;">
                                    <button type="submit" class="cert-btn is-primary rv-btn-xs">Simpan Perubahan</button>
                                    <button type="button" class="cert-btn rv-btn-xs" data-close-edit="edit-rv-{{ $review->id }}">Batal</button>
                                </div>
                            </form>
                        </div>
                    @endif
                </article>
            @empty
                <div class="cert-empty" style="padding:28px 16px;">
                    <p><strong>Belum ada ulasan pada filter ini.</strong></p>
                </div>
            @endforelse
        </div>

        <div class="rv-pagination" style="margin-top:18px;">
            {{ $reviews->links() }}
        </div>
    </div>
</section>

{{-- CUSTOM MODAL KONFIRMASI HAPUS ULASAN --}}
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
            <button type="button" class="cert-btn" onclick="closeDeleteModal()">Batal</button>
            <button type="button" class="cert-btn is-danger" id="lbConfirmDeleteBtn">Ya, Hapus</button>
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
            const buttons = picker.querySelectorAll('.rv-star-btn');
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
        document.getElementById('lbDeleteModal').classList.add('is-open');
    }

    function closeDeleteModal() {
        pendingDeleteForm = null;
        document.getElementById('lbDeleteModal').classList.remove('is-open');
    }

    document.addEventListener('DOMContentLoaded', () => {
        toggleProgramOptions();
        initStarPickers();

        document.querySelectorAll('[data-toggle-edit]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const panel = document.getElementById(btn.dataset.toggleEdit);
                if (panel) panel.hidden = !panel.hidden;
            });
        });

        document.querySelectorAll('[data-close-edit]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const panel = document.getElementById(btn.dataset.closeEdit);
                if (panel) panel.hidden = true;
            });
        });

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