@extends('layout', ['title' => 'Komentar Diskusi & Rekomendasi Kursus · LearnBridge', 'theme' => 'bookmark'])

@section('content')
<style>
    /* Pill ringkasan di Hero Navy */
    .cm-stats-row {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 16px;
    }
    .cm-hero-pill {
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
    .cm-hero-pill strong {
        color: #ffffff;
    }

    .cm-section-block {
        padding: 22px 24px;
        border-bottom: 1px solid #e3eaf0;
    }
    .cm-section-block:last-child {
        border-bottom: none;
    }
    .cm-subhead-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 14px;
    }
    .cm-subhead {
        margin: 0;
        font-size: 15.5px;
        font-weight: 800;
        color: #122f4b;
    }
    .cm-link-accent {
        font-size: 13px;
        color: #1c9c9a;
        text-decoration: none;
        font-weight: 700;
    }
    .cm-link-accent:hover {
        text-decoration: underline;
    }

    .cm-alert-success {
        background: #e6f8f5;
        border: 1px solid #9be3d6;
        color: #0f5e59;
        padding: 12px 16px;
        border-radius: 12px;
        margin: 18px 24px 0;
        font-size: 13.5px;
        font-weight: 600;
    }
    .cm-alert-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        padding: 12px 16px;
        border-radius: 12px;
        margin: 18px 24px 0;
        font-size: 13.5px;
        font-weight: 600;
    }

    /* Rekomendasi Kursus Teratas */
    .cm-rec-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
    }
    .cm-rec-card {
        border: 1px solid #cde9e5;
        background: linear-gradient(180deg, #f6fcfb 0%, #ffffff 100%);
        border-radius: 14px;
        padding: 14px 16px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 12px;
        transition: transform 0.12s ease, box-shadow 0.15s ease;
    }
    .cm-rec-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(28, 156, 154, 0.1);
    }
    .cm-rec-title {
        font-weight: 700;
        font-size: 14px;
        color: #10263b;
        line-height: 1.4;
    }
    .cm-rec-foot {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
    }
    .cm-rec-rating {
        font-size: 11.5px;
        font-weight: 700;
        color: #b45309;
        background: #fef6e4;
        padding: 3px 9px;
        border-radius: 999px;
    }

    /* Form Kirim Komentar & Rekomendasi */
    .cm-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        margin-bottom: 12px;
    }
    .cm-field label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #122f4b;
        margin-bottom: 5px;
    }
    .cm-field select,
    .cm-field textarea {
        width: 100% !important;
        margin: 0 !important;
        box-sizing: border-box !important;
    }
    .cm-field select {
        height: 40px !important;
        min-height: 40px !important;
        padding: 0 12px !important;
        border-radius: 10px !important;
        border: 1.5px solid #d5e0e8 !important;
        background-color: #f9fbfc !important;
        font-size: 13px !important;
    }
    .cm-body-row {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 12px;
        align-items: center;
    }
    .cm-body-row textarea {
        width: 100% !important;
        height: 42px !important;
        min-height: 42px !important;
        max-height: 42px !important;
        padding: 10px 14px !important;
        margin: 0 !important;
        line-height: 20px !important;
        resize: none !important;
        box-sizing: border-box !important;
    }
    .cm-submit-btn {
        height: 42px !important;
        min-height: 42px !important;
        padding: 0 20px !important;
        margin: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        white-space: nowrap;
        box-sizing: border-box !important;
    }

    /* Tabs Navigasi Kategori */
    .cm-tabs {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        padding-bottom: 16px;
        margin-bottom: 16px;
        border-bottom: 1px solid #e6eef2;
    }
    .cm-tab-link {
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        color: #466178;
        background: #f1f6f9;
        border: 1px solid transparent;
        transition: all 0.15s ease;
    }
    .cm-tab-link:hover {
        background: #e4eef4;
        color: #122f4b;
    }
    .cm-tab-link.active {
        background: #122f4b;
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(18, 47, 75, 0.16);
    }

    /* Header & Filter Bar Sejajar Satu Garis */
    .cm-stream-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 16px;
    }
    .cm-filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
    }
    .cm-filter-bar input[type="text"],
    .cm-filter-bar select {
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
    .cm-filter-bar .cert-btn {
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

    /* Daftar Kartu Aliran Komentar */
    .cm-stream-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .cm-stream-card {
        border: 1px solid #dce6ec;
        border-radius: 14px;
        padding: 18px 20px;
        background: #ffffff;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .cm-stream-card:hover {
        border-color: #b7d5d2;
        box-shadow: 0 4px 14px rgba(18, 47, 75, 0.04);
    }
    .cm-stream-card.is-flagged {
        border-left: 4px solid #f59e0b;
        background: #fffdf7;
    }
    .cm-stream-card.is-hidden {
        border-left: 4px solid #dc2626;
        background: #fefafa;
    }
    .cm-card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    .cm-author-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
    }
    .cm-card-actions {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .cm-badge {
        display: inline-block;
        padding: 2px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
    }
    .cm-badge-role {
        background: #eef3f7;
        color: #466178;
        text-transform: capitalize;
    }
    .cm-badge-visible {
        background: #e6f8f5;
        color: #0f5e59;
    }
    .cm-badge-flagged {
        background: #fef6e4;
        color: #92400e;
    }
    .cm-badge-hidden {
        background: #fee2e2;
        color: #991b1b;
    }

    .cm-status-select {
        height: 30px !important;
        min-height: 30px !important;
        padding: 0 24px 0 9px !important;
        margin: 0 !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        border-radius: 8px !important;
        border: 1px solid #d5e0e8 !important;
        background-color: #f9fbfc !important;
        color: #122f4b !important;
        width: auto !important;
        cursor: pointer;
        box-sizing: border-box !important;
    }
    .cm-btn-xs {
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
    .cm-btn-warn {
        background: #fffbeb !important;
        color: #b45309 !important;
        border-color: #fde68a !important;
    }
    .cm-btn-warn:hover {
        background: #fef3c7 !important;
    }

    .cm-quote-box {
        background: #f4f8fb;
        border-left: 3px solid #1c9c9a;
        padding: 8px 13px;
        border-radius: 0 10px 10px 0;
        margin: 11px 0;
        font-size: 12.5px;
        color: #334b61;
    }
    .cm-course-pill {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-top: 11px;
        padding: 8px 14px;
        border-radius: 10px;
        background: #e6f8f5;
        border: 1px solid #a7e8dc;
        font-size: 12.5px;
        color: #0f5e59;
        text-decoration: none;
        transition: background 0.15s ease;
    }
    .cm-course-pill:hover {
        background: #d5f4ee;
    }
    .cm-mod-note {
        margin-top: 10px;
        font-size: 12.5px;
        color: #b45309;
        background: #fffbeb;
        padding: 8px 12px;
        border-radius: 8px;
        border: 1px solid #fde68a;
    }

    /* Inline Edit Panel */
    .cm-edit-panel {
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid #e6eef2;
    }
    .cm-edit-panel[hidden] {
        display: none;
    }
    .cm-edit-form {
        display: grid;
        gap: 10px;
    }
    .cm-edit-form select,
    .cm-edit-form textarea {
        width: 100% !important;
        margin: 0 !important;
        box-sizing: border-box !important;
    }

    /* Pagination Custom (Mencegah SVG raksasa dari default Laravel Tailwind pagination) */
    .cm-pagination nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }
    .cm-pagination nav > div:first-child {
        display: none;
    }
    .cm-pagination nav > div:last-child {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        flex-wrap: wrap;
        gap: 12px;
    }
    .cm-pagination p {
        margin: 0;
        font-size: 13px;
        color: #5a7184;
    }
    .cm-pagination svg {
        width: 16px !important;
        height: 16px !important;
        display: inline-block;
        vertical-align: middle;
    }
    .cm-pagination span[aria-current="page"] > span,
    .cm-pagination a,
    .cm-pagination span[aria-disabled="true"] > span {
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
    .cm-pagination span[aria-current="page"] > span {
        background: #122f4b;
        border-color: #122f4b;
        color: #ffffff;
    }
    .cm-pagination a:hover {
        background: #eef6f7;
        border-color: #1c9c9a;
        color: #0f5e59;
    }
    .cm-pagination span[aria-disabled="true"] > span {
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
        .cm-rec-grid,
        .cm-form-grid,
        .cm-body-row {
            grid-template-columns: 1fr;
        }
    }
</style>

{{-- HERO SECTION --}}
<section class="cert-intro auth-copy">
    <a class="cert-back" href="/dashboard">← Kembali ke Dashboard</a>
    <span class="auth-eyebrow">Komentar &amp; rekomendasi</span>
    <h1>Komentar Diskusi &amp; <span>Rekomendasi Kursus</span></h1>
    <p>Berpartisipasi dalam diskusi sambil membagikan rujukan kursus ber-rating tinggi berdasarkan ulasan pengguna LearnBridge.</p>

    <div class="cm-stats-row">
        <span class="cm-hero-pill"><strong>{{ $summary['total_comments'] }}</strong> total komentar</span>
        <span class="cm-hero-pill"><strong>{{ $summary['my_comments'] }}</strong> komentar saya</span>
        <span class="cm-hero-pill"><strong>{{ $summary['with_recommendation'] }}</strong> dengan rekomendasi</span>
        <span class="cm-hero-pill"><strong>{{ $summary['flagged_comments'] }}</strong> ditandai / dimoderasi</span>
    </div>
</section>

{{-- PAPAN UTAMA (CERT-BOARD) --}}
<section class="cert-board" aria-label="Pusat komentar diskusi dan rekomendasi kursus">
    <div class="cert-board-head auth-heading">
        <div>
            <p class="kicker">Rujukan komunitas</p>
            <h2>Komentar diskusi &amp; rekomendasi program</h2>
        </div>
        <span class="cert-count">{{ $comments->total() }} komentar</span>
    </div>

    @if (session('status'))
        <div class="cm-alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="cm-alert-error">{{ $errors->first() }}</div>
    @endif

    {{-- REKOMENDASI KURSUS TERATAS --}}
    @if ($topRatedCourses->isNotEmpty())
        <div class="cm-section-block">
            <div class="cm-subhead-row">
                <h3 class="cm-subhead">Rekomendasi kursus teratas (berdasarkan ulasan &amp; rating)</h3>
                <a href="{{ url('/modul/ulasan') }}" class="cm-link-accent">Lihat Semua Ulasan &rarr;</a>
            </div>
            <div class="cm-rec-grid">
                @foreach ($topRatedCourses as $course)
                    @php
                        $rating = isset($course->avg_rating) && (float) $course->avg_rating > 0
                            ? number_format((float) $course->avg_rating, 1) . ' / 5.0 (' . $course->reviews_count . ' ulasan)'
                            : 'Belum ada rating';
                    @endphp
                    <div class="cm-rec-card">
                        <div class="cm-rec-title">{{ $course->title }}</div>
                        <div class="cm-rec-foot">
                            <span class="cm-rec-rating">&#9733; {{ $rating }}</span>
                            <a href="{{ url('/kursus/' . $course->id) }}" class="cert-btn is-primary cm-btn-xs">Detail</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- FORM KIRIM KOMENTAR & REKOMENDASI KURSUS --}}
    <div class="cm-section-block">
        <h3 class="cm-subhead" style="margin-bottom:12px;">Kirim komentar &amp; rekomendasi kursus</h3>
        <form action="{{ route('comments.store') }}" method="POST">
            @csrf
            <div class="cm-form-grid">
                <div class="cm-field">
                    <label for="cm_discussion_id">Topik diskusi tujuan</label>
                    <select id="cm_discussion_id" name="discussion_id" required>
                        <option value="">-- Pilih Topik Diskusi --</option>
                        @foreach ($availableThreads as $item)
                            <option value="{{ $item->id }}" {{ (int) old('discussion_id') === (int) $item->id ? 'selected' : '' }}>
                                {{ $item->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="cm-field">
                    <label for="cm_course_id">Lampirkan rekomendasi kursus (opsional)</label>
                    <select id="cm_course_id" name="recommended_course_id">
                        <option value="">-- Tanpa Lampiran Kursus --</option>
                        @foreach ($recommendableCourses as $course)
                            @php
                                $labelRating = isset($course->avg_rating) && (float) $course->avg_rating > 0
                                    ? ' — ★ ' . number_format((float) $course->avg_rating, 1) . ' (' . $course->reviews_count . ' ulasan)'
                                    : '';
                            @endphp
                            <option value="{{ $course->id }}" {{ (int) old('recommended_course_id') === (int) $course->id ? 'selected' : '' }}>
                                {{ $course->title }}{{ $labelRating }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="cm-field">
                <label for="cm_body">Isi komentar</label>
                <div class="cm-body-row">
                    <textarea id="cm_body" name="body" rows="1" placeholder="Tuliskan tanggapan diskusi atau alasan mengapa Anda merekomendasikan kursus tersebut..." required>{{ old('body') }}</textarea>
                    <button type="submit" class="cert-btn is-primary cm-submit-btn">Kirim Komentar</button>
                </div>
            </div>
        </form>
    </div>

    {{-- TAB & FILTER ALIRAN KOMENTAR --}}
    <div class="cm-section-block">
        <div class="cm-tabs">
            <a href="{{ route('comments.index', ['tab' => 'all']) }}" class="cm-tab-link {{ $tab === 'all' ? 'active' : '' }}">Semua Komentar</a>
            <a href="{{ route('comments.index', ['tab' => 'recommended']) }}" class="cm-tab-link {{ $tab === 'recommended' ? 'active' : '' }}">Dengan Rekomendasi ({{ $summary['with_recommendation'] }})</a>
            <a href="{{ route('comments.index', ['tab' => 'mine']) }}" class="cm-tab-link {{ $tab === 'mine' ? 'active' : '' }}">Komentar Saya</a>
            <a href="{{ route('comments.index', ['tab' => 'incoming']) }}" class="cm-tab-link {{ $tab === 'incoming' ? 'active' : '' }}">Balasan di Topik Saya</a>
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('comments.index', ['tab' => 'flagged']) }}" class="cm-tab-link {{ $tab === 'flagged' ? 'active' : '' }}">Perlu Moderasi ({{ $summary['flagged_comments'] }})</a>
            @endif
        </div>

        <div class="cm-stream-head">
            <h3 class="cm-subhead">Aliran komentar &amp; rujukan program</h3>
            <form method="GET" action="{{ route('comments.index') }}" class="cm-filter-bar">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari komentar / kursus..." style="width:190px !important;">
                <select name="thread_id" onchange="this.form.submit()" style="width:190px !important;">
                    <option value="">Semua Topik Diskusi</option>
                    @foreach ($availableThreads as $item)
                        <option value="{{ $item->id }}" {{ $selectedThreadId === (int) $item->id ? 'selected' : '' }}>
                            {{ \Illuminate\Support\Str::limit($item->title, 28) }}
                        </option>
                    @endforeach
                </select>
                <select name="sort" onchange="this.form.submit()" style="width:130px !important;">
                    <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Terlama</option>
                </select>
                <button type="submit" class="cert-btn is-primary">Terapkan</button>
                @if ($search !== '' || $selectedThreadId || $sort !== 'latest')
                    <a href="{{ route('comments.index', ['tab' => $tab]) }}" class="cert-btn">Reset</a>
                @endif
            </form>
        </div>

        <div class="cm-stream-list">
            @forelse ($comments as $comment)
                @php
                    $statusClass = $comment->status === 'flagged' ? 'is-flagged' : ($comment->status === 'hidden' ? 'is-hidden' : '');
                @endphp
                <article class="cm-stream-card {{ $statusClass }}">
                    <div class="cm-card-top">
                        <div class="cm-author-meta">
                            <strong style="font-size:14.5px; color:#10263b;">{{ $comment->user->name ?? 'Pengguna' }}</strong>
                            <span class="cm-badge cm-badge-role">{{ $comment->user->role ?? 'pelajar' }}</span>
                            <span class="cm-badge cm-badge-{{ $comment->status ?? 'visible' }}">{{ ucfirst($comment->status ?? 'visible') }}</span>
                            <span style="font-size:12px; color:#5a7184;">
                                &bull; {{ $comment->created_at?->diffForHumans() }}
                                @if ($comment->is_edited)
                                    &bull; <em>diedit</em>
                                @endif
                            </span>
                        </div>

                        <div class="cm-card-actions">
                            @if (auth()->user()->role === 'admin')
                                <form action="{{ route('comments.moderate', $comment->id) }}" method="POST" style="margin:0;">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="cm-status-select" title="Status moderasi">
                                        <option value="visible" {{ $comment->status === 'visible' ? 'selected' : '' }}>Visible</option>
                                        <option value="flagged" {{ $comment->status === 'flagged' ? 'selected' : '' }}>Flagged</option>
                                        <option value="hidden" {{ $comment->status === 'hidden' ? 'selected' : '' }}>Hidden</option>
                                    </select>
                                </form>
                            @elseif ((int) $comment->user_id !== (int) auth()->id() && $comment->status === 'visible')
                                <form action="{{ route('comments.moderate', $comment->id) }}" method="POST" style="margin:0;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="cert-btn cm-btn-xs cm-btn-warn">Tandai</button>
                                </form>
                            @endif

                            @if ($comment->thread)
                                <a href="{{ route('forum.show', $comment->thread->id) }}" class="cert-btn cm-btn-xs">Buka Topik</a>
                            @endif

                            @if ($comment->canBeEditedBy(auth()->user()))
                                <button type="button" class="cert-btn cm-btn-xs" data-toggle-edit="edit-cm-{{ $comment->id }}">Edit</button>
                            @endif

                            @if ($comment->canBeDeletedBy(auth()->user()))
                                <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="cert-btn is-danger cm-btn-xs" onclick="openDeleteModal(this.closest('form'))">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </div>

                    @if ($comment->thread)
                        <div class="cm-quote-box">
                            <strong style="color:#122f4b;">Topik Diskusi:</strong> {{ $comment->thread->title }}
                        </div>
                    @endif

                    <p style="margin:8px 0 0; font-size:14px; line-height:1.62; white-space:pre-line; color:#1e3448;">{{ $comment->body }}</p>

                    @if ($comment->recommendedCourse)
                        <a href="{{ url('/kursus/' . $comment->recommendedCourse->id) }}" class="cm-course-pill">
                            <span><strong>Rekomendasi Kursus:</strong> {{ $comment->recommendedCourse->title }}</span>
                            <span style="font-weight:800;">Lihat Kursus &rarr;</span>
                        </a>
                    @endif

                    @if ($comment->moderation_note)
                        <div class="cm-mod-note">
                            <strong>Catatan Moderasi:</strong> {{ $comment->moderation_note }}
                        </div>
                    @endif

                    @if ($comment->canBeEditedBy(auth()->user()))
                        <div id="edit-cm-{{ $comment->id }}" class="cm-edit-panel" hidden>
                            <form action="{{ route('comments.update', $comment->id) }}" method="POST" class="cm-edit-form">
                                @csrf
                                @method('PUT')
                                <select name="recommended_course_id">
                                    <option value="">-- Tanpa Lampiran Kursus --</option>
                                    @foreach ($recommendableCourses as $course)
                                        <option value="{{ $course->id }}" {{ (int) $comment->recommended_course_id === (int) $course->id ? 'selected' : '' }}>
                                            {{ $course->title }}
                                        </option>
                                    @endforeach
                                </select>
                                <textarea name="body" rows="2" required>{{ $comment->body }}</textarea>
                                <div style="display:flex; gap:8px;">
                                    <button type="submit" class="cert-btn is-primary cm-btn-xs">Simpan Perubahan</button>
                                    <button type="button" class="cert-btn cm-btn-xs" data-close-edit="edit-cm-{{ $comment->id }}">Batal</button>
                                </div>
                            </form>
                        </div>
                    @endif
                </article>
            @empty
                <div class="cert-empty" style="padding:28px 16px;">
                    <p><strong>Belum ada komentar pada kategori ini.</strong></p>
                </div>
            @endforelse
        </div>

        <div class="cm-pagination" style="margin-top:18px;">
            {{ $comments->links() }}
        </div>
    </div>
</section>

{{-- CUSTOM MODAL KONFIRMASI HAPUS KOMENTAR --}}
<div class="lb-modal-backdrop" id="lbDeleteModal" role="dialog" aria-modal="true" aria-labelledby="lbDeleteModalTitle">
    <div class="lb-modal-box">
        <div class="lb-modal-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <h3 class="lb-modal-title" id="lbDeleteModalTitle">Hapus Komentar Ini?</h3>
        <p class="lb-modal-desc">Komentar beserta lampiran rekomendasi kursusnya akan dihapus permanen.</p>
        <div class="lb-modal-actions">
            <button type="button" class="cert-btn" onclick="closeDeleteModal()">Batal</button>
            <button type="button" class="cert-btn is-danger" id="lbConfirmDeleteBtn">Ya, Hapus</button>
        </div>
    </div>
</div>

<script>
    let pendingDeleteForm = null;

    function openDeleteModal(form) {
        pendingDeleteForm = form;
        document.getElementById('lbDeleteModal').classList.add('is-open');
    }

    function closeDeleteModal() {
        pendingDeleteForm = null;
        document.getElementById('lbDeleteModal').classList.remove('is-open');
    }

    document.addEventListener('DOMContentLoaded', () => {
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