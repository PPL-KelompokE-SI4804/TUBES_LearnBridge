<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komentar Diskusi & Rekomendasi Kursus · LearnBridge</title>
    <style>
        html, body {
            font-family: system-ui, -apple-system, sans-serif;
            background: #f3f7f9;
            margin: 0;
            padding: 0;
            color: #10263b;
        }
        .topbar {
            background: #0d263f;
            border-bottom: 1px solid rgba(216, 246, 240, 0.12);
            color: #e2eef4;
            padding: 14px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .topbar a {
            color: #ffffff;
            text-decoration: none;
            font-weight: 800;
            font-size: 18px;
            letter-spacing: -0.01em;
        }
        .topbar-user {
            font-size: 13px;
            color: #b7efe5;
            font-weight: 600;
        }
        .container {
            max-width: 1120px;
            margin: 24px auto 52px;
            padding: 0 20px;
            box-sizing: border-box;
        }

        /* Hero Banner Navy-Teal */
        .lb-hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #0d263f 0%, #15395b 55%, #195668 100%);
            border-radius: 18px;
            padding: 26px 30px;
            color: #ffffff;
            margin-bottom: 20px;
            box-shadow: 0 10px 24px rgba(13, 38, 63, 0.12);
        }
        .lb-hero::after {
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
        }
        .lb-back-link:hover { color: #ffffff; }
        .lb-hero h1 {
            margin: 0 0 6px;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #ffffff;
        }
        .lb-hero h1 span { color: #75ead4; }
        .lb-hero p {
            margin: 0;
            font-size: 13.5px;
            color: #cde0ea;
            max-width: 650px;
            line-height: 1.55;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }
        .stat-box {
            background: #ffffff;
            border: 1px solid #dce6ec;
            border-radius: 16px;
            padding: 16px 20px;
            box-shadow: 0 4px 16px rgba(18, 47, 75, 0.04);
        }
        .stat-label {
            font-size: 11px;
            font-weight: 700;
            color: #1c9c9a;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }
        .stat-value {
            font-size: 25px;
            font-weight: 800;
            color: #122f4b;
            margin-top: 4px;
        }

        /* Card & Typography */
        .card {
            background: #ffffff;
            border: 1px solid #dce6ec;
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
            color: #1c9c9a;
            margin: 0 0 3px;
        }
        .lb-section-title {
            margin: 0 0 15px;
            font-size: 17.5px;
            font-weight: 800;
            color: #122f4b;
            letter-spacing: -0.01em;
        }

        .alert-success { background: #e6f8f5; border: 1px solid #9be3d6; color: #0f5e59; padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; font-size: 13.5px; font-weight: 600; }
        .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; font-size: 13.5px; font-weight: 600; }

        /* Rekomendasi Kursus Teratas */
        .rec-banner { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-top: 14px; }
        .rec-item {
            border: 1px solid #cde9e5;
            background: linear-gradient(180deg, #f6fcfb 0%, #ffffff 100%);
            border-radius: 14px;
            padding: 14px 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.12s, box-shadow 0.15s;
        }
        .rec-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(28, 156, 154, 0.1);
        }
        .rec-rating { font-size: 12px; font-weight: 700; color: #b45309; background: #fef6e4; padding: 3px 9px; border-radius: 999px; }

        /* Form Inputs */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 14px; }
        .lb-label { display: block; font-weight: 700; margin-bottom: 6px; font-size: 12.5px; color: #122f4b; }
        input[type="text"], textarea, select {
            font-family: inherit;
            width: 100%;
            padding: 9px 13px;
            border: 1.5px solid #dce6ec;
            border-radius: 10px;
            font-size: 13.5px;
            box-sizing: border-box;
            background: #f9fbfc;
            color: #10263b;
            transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
        }
        input[type="text"]:focus, textarea:focus, select:focus {
            outline: none;
            background: #ffffff;
            border-color: #27b8b1;
            box-shadow: 0 0 0 3px rgba(39, 184, 177, 0.16);
        }

        /* Buttons */
        .btn-primary {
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
        .btn-primary:hover {
            filter: brightness(1.04);
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(33, 140, 141, 0.28);
        }
        .btn-outline {
            font-family: inherit;
            background: #ffffff;
            color: #122f4b;
            border: 1.5px solid #dce6ec;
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
        .btn-outline:hover { background: #f2f7fa; border-color: #b9ccd7; }
        .btn-navy {
            font-family: inherit;
            background: #122f4b;
            color: #ffffff;
            border: none;
            padding: 6px 13px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-sm { padding: 5px 11px; font-size: 12px; border-radius: 8px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; }
        .btn-soft-mint { background: #e6f8f5; color: #0f5e59; border: 1px solid #a7e8dc; }
        .btn-soft-mint:hover { background: #d5f4ee; }
        .btn-soft-primary { background: #e8eef7; color: #122f4b; border: 1px solid #cbd7ea; }
        .btn-soft-primary:hover { background: #dce5f3; }
        .btn-soft-warning { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; font-family: inherit; }
        .btn-soft-warning:hover { background: #fef3c7; }
        .btn-soft-danger { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; font-family: inherit; }
        .btn-soft-danger:hover { background: #fee2e2; }
        .btn-danger-solid {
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
        .btn-danger-solid:hover { background: #b91c1c; }

        /* Tabs */
        .tabs { display: flex; gap: 8px; flex-wrap: wrap; border-bottom: 1px solid #e6eef2; padding-bottom: 14px; margin-bottom: 16px; }
        .tab-link {
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            color: #466178;
            background: #f1f6f9;
            border: 1px solid transparent;
            transition: all 0.15s;
        }
        .tab-link:hover { background: #e4eef4; color: #122f4b; }
        .tab-link.active {
            background: #122f4b;
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(18, 47, 75, 0.16);
        }

        /* Filter Bar */
        .filter-bar { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; margin: 0; }
        .filter-input, .filter-select {
            height: 36px;
            padding: 0 12px;
            margin: 0;
            font-size: 12.5px;
            border-radius: 9px;
            border: 1.5px solid #dce6ec;
            background: #f9fbfc;
            color: #10263b;
            box-sizing: border-box;
        }
        .filter-btn { height: 36px; margin: 0; }

        /* Stream List & Cards */
        .stream-list { display: flex; flex-direction: column; gap: 14px; margin-top: 16px; }
        .stream-card {
            border: 1px solid #dce6ec;
            border-radius: 14px;
            padding: 18px 20px;
            background: #ffffff;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .stream-card:hover {
            border-color: #b7d5d2;
            box-shadow: 0 4px 14px rgba(18, 47, 75, 0.04);
        }
        .stream-card.is-flagged { border-left: 4px solid #f59e0b; background: #fffdf7; }
        .stream-card.is-hidden { border-left: 4px solid #dc2626; background: #fefafa; }

        .quote-box {
            background: #f4f8fb;
            border-left: 3px solid #1c9c9a;
            padding: 9px 13px;
            border-radius: 0 10px 10px 0;
            margin: 11px 0;
            font-size: 12.5px;
            color: #334b61;
        }
        .course-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 11px;
            padding: 9px 14px;
            border-radius: 10px;
            background: #e6f8f5;
            border: 1px solid #a7e8dc;
            font-size: 12.5px;
            color: #0f5e59;
            text-decoration: none;
            transition: background 0.15s;
        }
        .course-pill:hover { background: #d5f4ee; }

        .badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; }
        .badge-role { background: #f1f5f9; color: #475569; text-transform: capitalize; }
        .badge-visible { background: #e6f8f5; color: #0f5e59; }
        .badge-flagged { background: #fef6e4; color: #92400e; }
        .badge-hidden { background: #fee2e2; color: #991b1b; }
        .status-select-sm { font-family: inherit; height: 30px; padding: 0 8px; font-size: 12px; border-radius: 8px; border: 1px solid #dce6ec; color: #122f4b; background: #f9fbfc; cursor: pointer; }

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
            border: 1px solid #dce6ec;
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
        @keyframes lbFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes lbPopIn {
            from { opacity: 0; transform: scale(0.95) translateY(6px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        @media (max-width: 768px) { .stats-grid, .form-grid, .rec-banner { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="topbar">
        <a href="{{ url('/dashboard') }}">LearnBridge</a>
        <div class="topbar-user">{{ auth()->user()->name }} &bull; {{ ucfirst(auth()->user()->role) }}</div>
    </div>

    <div class="container">
        @if (session('status'))
            <div class="alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <section class="lb-hero">
            <a href="{{ url('/dashboard') }}" class="lb-back-link">&larr; Kembali ke Dashboard</a>
            <h1>Komentar Diskusi & <span>Rekomendasi Kursus</span></h1>
            <p>Berpartisipasi dalam diskusi sambil membagikan rujukan kursus ber-rating tinggi berdasarkan ulasan pengguna LearnBridge.</p>
        </section>

        <div class="stats-grid">
            <div class="stat-box">
                <div class="stat-label">Total Komentar</div>
                <div class="stat-value">{{ $summary['total_comments'] }}</div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Komentar Saya</div>
                <div class="stat-value">{{ $summary['my_comments'] }}</div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Komentar + Rekomendasi</div>
                <div class="stat-value">{{ $summary['with_recommendation'] }}</div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Ditandai / Dimoderasi</div>
                <div class="stat-value">{{ $summary['flagged_comments'] }}</div>
            </div>
        </div>

        @if ($topRatedCourses->isNotEmpty())
            <div class="card">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                    <div>
                        <p class="lb-kicker">Pilihan Komunitas</p>
                        <strong style="font-size:17px; color:#122f4b; font-weight:800;">Rekomendasi Kursus Teratas (Berdasarkan Ulasan & Rating)</strong>
                    </div>
                    <a href="{{ url('/modul/ulasan') }}" style="font-size:13px; color:#1c9c9a; text-decoration:none; font-weight:700;">Lihat Semua Ulasan &rarr;</a>
                </div>
                <div class="rec-banner">
                    @foreach ($topRatedCourses as $course)
                        @php
                            $rating = isset($course->avg_rating) && (float) $course->avg_rating > 0
                                ? number_format((float) $course->avg_rating, 1) . ' / 5.0 (' . $course->reviews_count . ' ulasan)'
                                : 'Belum ada rating';
                        @endphp
                        <div class="rec-item">
                            <div>
                                <div style="font-weight:700; font-size:14px; color:#10263b; line-height:1.4;">{{ $course->title }}</div>
                            </div>
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:12px; gap:8px;">
                                <span class="rec-rating">&#9733; {{ $rating }}</span>
                                <a href="{{ url('/kursus/' . $course->id) }}" class="btn-sm btn-soft-mint">Detail</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="card">
            <p class="lb-kicker">Berbagi Wawasan</p>
            <h2 class="lb-section-title">Kirim Komentar & Rekomendasi Kursus</h2>
            <form action="{{ route('comments.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div>
                        <label class="lb-label">Topik Diskusi Tujuan</label>
                        <select name="discussion_id" required>
                            <option value="">-- Pilih Topik Diskusi --</option>
                            @foreach ($availableThreads as $item)
                                <option value="{{ $item->id }}" {{ (int) old('discussion_id') === (int) $item->id ? 'selected' : '' }}>
                                    {{ $item->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="lb-label">Lampirkan Rekomendasi Kursus (Opsional)</label>
                        <select name="recommended_course_id">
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
                <div>
                    <label class="lb-label">Isi Komentar</label>
                    <textarea name="body" rows="2" placeholder="Tuliskan tanggapan diskusi atau alasan mengapa Anda merekomendasikan kursus tersebut..." required>{{ old('body') }}</textarea>
                </div>
                <div style="margin-top:14px;">
                    <button type="submit" class="btn-primary">
                        Kirim Komentar
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </div>
            </form>
        </div>

        <div class="card">
            <div class="tabs">
                <a href="{{ route('comments.index', ['tab' => 'all']) }}" class="tab-link {{ $tab === 'all' ? 'active' : '' }}">Semua Komentar</a>
                <a href="{{ route('comments.index', ['tab' => 'recommended']) }}" class="tab-link {{ $tab === 'recommended' ? 'active' : '' }}">Dengan Rekomendasi ({{ $summary['with_recommendation'] }})</a>
                <a href="{{ route('comments.index', ['tab' => 'mine']) }}" class="tab-link {{ $tab === 'mine' ? 'active' : '' }}">Komentar Saya</a>
                <a href="{{ route('comments.index', ['tab' => 'incoming']) }}" class="tab-link {{ $tab === 'incoming' ? 'active' : '' }}">Balasan di Topik Saya</a>
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('comments.index', ['tab' => 'flagged']) }}" class="tab-link {{ $tab === 'flagged' ? 'active' : '' }}">Perlu Moderasi ({{ $summary['flagged_comments'] }})</a>
                @endif
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
                <h2 class="lb-section-title" style="margin-bottom:0;">Aliran Komentar & Rujukan Program</h2>
                <form method="GET" action="{{ route('comments.index') }}" class="filter-bar">
                    <input type="hidden" name="tab" value="{{ $tab }}">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari komentar / kursus..." class="filter-input" style="width:185px;">
                    <select name="thread_id" onchange="this.form.submit()" class="filter-select" style="width:190px;">
                        <option value="">Semua Topik Diskusi</option>
                        @foreach ($availableThreads as $item)
                            <option value="{{ $item->id }}" {{ $selectedThreadId === (int) $item->id ? 'selected' : '' }}>
                                {{ \Illuminate\Support\Str::limit($item->title, 28) }}
                            </option>
                        @endforeach
                    </select>
                    <select name="sort" onchange="this.form.submit()" class="filter-select" style="width:125px;">
                        <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Terlama</option>
                    </select>
                    <button type="submit" class="btn-outline filter-btn">Terapkan</button>
                </form>
            </div>

            <div class="stream-list">
                @forelse ($comments as $comment)
                    @php
                        $statusClass = $comment->status === 'flagged' ? 'is-flagged' : ($comment->status === 'hidden' ? 'is-hidden' : '');
                    @endphp
                    <div class="stream-card {{ $statusClass }}">
                        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                            <div style="display:flex; align-items:center; flex-wrap:wrap; gap:7px;">
                                <strong style="font-size:14.5px; color:#10263b;">{{ $comment->user->name ?? 'Pengguna' }}</strong>
                                <span class="badge badge-role">{{ $comment->user->role ?? 'pelajar' }}</span>
                                <span class="badge badge-{{ $comment->status ?? 'visible' }}">{{ ucfirst($comment->status ?? 'visible') }}</span>
                                <span style="font-size:12px; color:#5a7184;">
                                    &bull; {{ $comment->created_at?->diffForHumans() }}
                                    @if ($comment->is_edited)
                                        &bull; <em>diedit</em>
                                    @endif
                                </span>
                            </div>

                            <div style="display:flex; gap:6px; align-items:center; flex-wrap:wrap;">
                                @if (auth()->user()->role === 'admin')
                                    <form action="{{ route('comments.moderate', $comment->id) }}" method="POST" style="margin:0;">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="status-select-sm">
                                            <option value="visible" {{ $comment->status === 'visible' ? 'selected' : '' }}>Visible</option>
                                            <option value="flagged" {{ $comment->status === 'flagged' ? 'selected' : '' }}>Flagged</option>
                                            <option value="hidden" {{ $comment->status === 'hidden' ? 'selected' : '' }}>Hidden</option>
                                        </select>
                                    </form>
                                @elseif ((int) $comment->user_id !== (int) auth()->id() && $comment->status === 'visible')
                                    <form action="{{ route('comments.moderate', $comment->id) }}" method="POST" style="margin:0;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-sm btn-soft-warning">Tandai</button>
                                    </form>
                                @endif

                                @if ($comment->thread)
                                    <a href="{{ route('forum.show', $comment->thread->id) }}" class="btn-sm btn-soft-primary">Buka Topik</a>
                                @endif

                                @if ($comment->canBeDeletedBy(auth()->user()))
                                    <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" style="margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn-sm btn-soft-danger" onclick="openDeleteModal(this.closest('form'))">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        @if ($comment->thread)
                            <div class="quote-box">
                                <strong style="color:#122f4b;">Topik Diskusi:</strong> {{ $comment->thread->title }}
                            </div>
                        @endif

                        <p style="margin:8px 0 0 0; font-size:14px; line-height:1.6; white-space:pre-line; color:#1e3448;">{{ $comment->body }}</p>

                        @if ($comment->recommendedCourse)
                            <a href="{{ url('/kursus/' . $comment->recommendedCourse->id) }}" class="course-pill">
                                <span><strong>Rekomendasi Kursus:</strong> {{ $comment->recommendedCourse->title }}</span>
                                <span style="font-weight:800;">Lihat Kursus &rarr;</span>
                            </a>
                        @endif

                        @if ($comment->moderation_note)
                            <div style="margin-top:9px; font-size:12.5px; color:#b45309; background:#fffbeb; padding:7px 11px; border-radius:8px; border:1px solid #fde68a;">
                                <strong>Catatan Moderasi:</strong> {{ $comment->moderation_note }}
                            </div>
                        @endif

                        @if ($comment->canBeEditedBy(auth()->user()))
                            <details style="margin-top:11px; border-top:1px solid #edf2f5; padding-top:9px;">
                                <summary style="cursor:pointer; font-size:12.5px; color:#1c9c9a; font-weight:700;">Edit komentar</summary>
                                <form action="{{ route('comments.update', $comment->id) }}" method="POST" style="margin-top:8px;">
                                    @csrf
                                    @method('PUT')
                                    <select name="recommended_course_id" style="margin-bottom:8px;">
                                        <option value="">-- Tanpa Lampiran Kursus --</option>
                                        @foreach ($recommendableCourses as $course)
                                            <option value="{{ $course->id }}" {{ (int) $comment->recommended_course_id === (int) $course->id ? 'selected' : '' }}>
                                                {{ $course->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <textarea name="body" rows="2" required>{{ $comment->body }}</textarea>
                                    <button type="submit" class="btn-navy" style="margin-top:8px;">Simpan Perubahan</button>
                                </form>
                            </details>
                        @endif
                    </div>
                @empty
                    <p style="text-align:center; color:#5a7184; padding:28px; font-size:14px;">
                        Belum ada komentar pada kategori ini.
                    </p>
                @endforelse
            </div>

            <div style="margin-top:16px;">
                {{ $comments->links() }}
            </div>
        </div>
    </div>

    <!-- Custom Modal Konfirmasi Hapus Komentar -->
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
                <button type="button" class="btn-outline" style="height:38px; padding:0 18px;" onclick="closeDeleteModal()">Batal</button>
                <button type="button" class="btn-danger-solid" id="lbConfirmDeleteBtn">Ya, Hapus</button>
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
</body>
</html>