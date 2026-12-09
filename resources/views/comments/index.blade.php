<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komentar Diskusi & Rekomendasi Kursus - LearnBridge</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #f4f6f9; margin: 0; color: #1f2937; }
        .topbar { background: #1e3a5f; color: #fff; padding: 14px 32px; display: flex; justify-content: space-between; align-items: center; }
        .topbar a { color: #fff; text-decoration: none; font-weight: 700; font-size: 18px; }
        .container { max-width: 1120px; margin: 28px auto; padding: 0 20px; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 22px; }
        .stat-box { background: #fff; border-radius: 10px; padding: 16px 20px; box-shadow: 0 1px 4px rgba(0,0,0,0.06); }
        .stat-label { font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.04em; }
        .stat-value { font-size: 24px; font-weight: 700; color: #1e3a5f; margin-top: 4px; }
        .card { background: #fff; border-radius: 10px; padding: 24px; box-shadow: 0 1px 4px rgba(0,0,0,0.06); margin-bottom: 22px; }
        .alert-success { background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; }
        .rec-banner { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-top: 12px; }
        .rec-item { border: 1px solid #dbeafe; background: #f8fbff; border-radius: 9px; padding: 12px 14px; display: flex; flex-direction: column; justify-content: space-between; }
        .rec-rating { font-size: 12px; font-weight: 700; color: #b45309; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px; }
        input[type="text"], textarea, select { font-family: inherit; width: 100%; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 13px; box-sizing: border-box; background: #fff; color: #1f2937; }
        input[type="text"]:focus, textarea:focus, select:focus { outline: none; border-color: #2b548a; box-shadow: 0 0 0 2px rgba(43, 84, 138, 0.12); }
        .btn { font-family: inherit; background: #2b548a; color: #fff; border: none; padding: 8px 14px; border-radius: 7px; cursor: pointer; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; font-size: 13px; transition: background 0.15s; }
        .btn:hover { background: #1e3a5f; }
        .btn-outline { background: #fff; color: #1e3a5f; border: 1px solid #cbd5e1; }
        .btn-outline:hover { background: #f8fafc; }
        .btn-secondary { background: #4b5563; color: #fff; }
        .btn-sm { padding: 4px 10px; font-size: 12px; border-radius: 6px; font-weight: 500; }
        .btn-soft-primary { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .btn-soft-primary:hover { background: #dbeafe; }
        .btn-soft-warning { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
        .btn-soft-warning:hover { background: #fef3c7; }
        .btn-soft-danger { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .btn-soft-danger:hover { background: #fee2e2; }
        .tabs { display: flex; gap: 8px; flex-wrap: wrap; border-bottom: 1px solid #e5e7eb; padding-bottom: 12px; margin-bottom: 16px; }
        .tab-link { padding: 6px 13px; border-radius: 999px; font-size: 13px; font-weight: 600; text-decoration: none; color: #4b5563; background: #f3f4f6; }
        .tab-link.active { background: #1e3a5f; color: #fff; }
        .filter-bar { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        .filter-input, .filter-select { height: 34px; padding: 0 10px; font-size: 12.5px; border-radius: 7px; border: 1px solid #d1d5db; background: #f9fafb; color: #374151; }
        .filter-btn { height: 34px; padding: 0 14px; font-size: 12.5px; border-radius: 7px; font-weight: 600; }
        .stream-list { display: flex; flex-direction: column; gap: 14px; margin-top: 14px; }
        .stream-card { border: 1px solid #e5e7eb; border-radius: 10px; padding: 16px 18px; background: #fff; }
        .stream-card.is-flagged { border-left: 4px solid #f59e0b; background: #fffdf7; }
        .stream-card.is-hidden { border-left: 4px solid #dc2626; background: #fefafa; }
        .quote-box { background: #f8fafc; border-left: 3px solid #94a3b8; padding: 8px 12px; border-radius: 0 6px 6px 0; margin: 10px 0; font-size: 12.5px; color: #475569; }
        .course-pill { display: inline-flex; align-items: center; gap: 8px; margin-top: 10px; padding: 8px 12px; border-radius: 8px; background: #eff6ff; border: 1px solid #bfdbfe; font-size: 12.5px; color: #1e3a5f; text-decoration: none; }
        .course-pill:hover { background: #dbeafe; }
        .badge { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 600; }
        .badge-role { background: #f3f4f6; color: #4b5563; text-transform: capitalize; }
        .badge-visible { background: #dcfce7; color: #166534; }
        .badge-flagged { background: #fef3c7; color: #92400e; }
        .badge-hidden { background: #fee2e2; color: #991b1b; }
        .status-select-sm { font-family: inherit; height: 28px; padding: 0 8px; font-size: 12px; border-radius: 6px; border: 1px solid #d1d5db; color: #374151; background: #f9fafb; cursor: pointer; }
        @media (max-width: 768px) { .stats-grid, .form-grid, .rec-banner { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="topbar">
        <a href="{{ url('/dashboard') }}">LearnBridge</a>
        <div style="font-size:14px;">{{ auth()->user()->name }} &bull; {{ ucfirst(auth()->user()->role) }}</div>
    </div>

    <div class="container">
        @if (session('status'))
            <div class="alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <p><a href="{{ url('/dashboard') }}" style="color:#2b548a; text-decoration:none; font-size:14px;">&larr; Dashboard</a></p>
        <h1 style="margin-bottom:4px; font-size:24px;">Komentar Diskusi & Rekomendasi Kursus</h1>
        <p style="color:#6b7280; margin-top:0; margin-bottom:20px; font-size:14px;">Berpartisipasi dalam diskusi sambil membagikan rujukan kursus ber-rating tinggi berdasarkan ulasan pengguna.</p>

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
            <div class="card" style="padding:18px 22px;">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                    <strong style="font-size:15px; color:#1e3a5f;">Rekomendasi Kursus Teratas (Berdasarkan Ulasan & Rating)</strong>
                    <a href="{{ url('/modul/ulasan') }}" style="font-size:12.5px; color:#2b548a; text-decoration:none; font-weight:600;">Lihat Semua Ulasan &rarr;</a>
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
                                <div style="font-weight:700; font-size:13.5px; color:#1f2937;">{{ $course->title }}</div>
                            </div>
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:10px;">
                                <span class="rec-rating">&#9733; {{ $rating }}</span>
                                <a href="{{ url('/kursus/' . $course->id) }}" class="btn btn-sm btn-soft-primary">Detail</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="card">
            <h2 style="margin-top:0; font-size:17px;">Kirim Komentar & Rekomendasi Kursus</h2>
            <form action="{{ route('comments.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div>
                        <label style="display:block; font-weight:600; margin-bottom:6px; font-size:13px;">Topik Diskusi Tujuan</label>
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
                        <label style="display:block; font-weight:600; margin-bottom:6px; font-size:13px;">Lampirkan Rekomendasi Kursus (Opsional)</label>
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
                    <label style="display:block; font-weight:600; margin-bottom:6px; font-size:13px;">Isi Komentar</label>
                    <textarea name="body" rows="2" placeholder="Tuliskan tanggapan diskusi atau alasan mengapa Anda merekomendasikan kursus tersebut..." required>{{ old('body') }}</textarea>
                </div>
                <div style="margin-top:12px;">
                    <button type="submit" class="btn">Kirim Komentar</button>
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
                <h2 style="margin:0; font-size:17px;">Aliran Komentar & Rujukan Program</h2>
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
                    <button type="submit" class="btn btn-outline filter-btn">Terapkan</button>
                </form>
            </div>

            <div class="stream-list">
                @forelse ($comments as $comment)
                    @php
                        $statusClass = $comment->status === 'flagged' ? 'is-flagged' : ($comment->status === 'hidden' ? 'is-hidden' : '');
                    @endphp
                    <div class="stream-card {{ $statusClass }}">
                        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                            <div style="display:flex; align-items:center; flex-wrap:wrap; gap:6px;">
                                <strong style="font-size:14px;">{{ $comment->user->name ?? 'Pengguna' }}</strong>
                                <span class="badge badge-role">{{ $comment->user->role ?? 'pelajar' }}</span>
                                <span class="badge badge-{{ $comment->status ?? 'visible' }}">{{ ucfirst($comment->status ?? 'visible') }}</span>
                                <span style="font-size:12px; color:#6b7280;">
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
                                        <button type="submit" class="btn btn-sm btn-soft-warning">Tandai</button>
                                    </form>
                                @endif

                                @if ($comment->thread)
                                    <a href="{{ route('forum.show', $comment->thread->id) }}" class="btn btn-sm btn-soft-primary">Buka Topik</a>
                                @endif

                                @if ($comment->canBeDeletedBy(auth()->user()))
                                    <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" style="margin:0;" onsubmit="return confirm('Hapus komentar ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-soft-danger">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        @if ($comment->thread)
                            <div class="quote-box">
                                <strong>Topik Diskusi:</strong> {{ $comment->thread->title }}
                            </div>
                        @endif

                        <p style="margin:8px 0 0 0; font-size:14px; line-height:1.55; white-space:pre-line;">{{ $comment->body }}</p>

                        @if ($comment->recommendedCourse)
                            <a href="{{ url('/kursus/' . $comment->recommendedCourse->id) }}" class="course-pill">
                                <span><strong>Rekomendasi Kursus:</strong> {{ $comment->recommendedCourse->title }}</span>
                                <span style="font-weight:700;">Lihat Kursus &rarr;</span>
                            </a>
                        @endif

                        @if ($comment->moderation_note)
                            <div style="margin-top:8px; font-size:12px; color:#b45309;">
                                <strong>Catatan Moderasi:</strong> {{ $comment->moderation_note }}
                            </div>
                        @endif

                        @if ($comment->canBeEditedBy(auth()->user()))
                            <details style="margin-top:10px;">
                                <summary style="cursor:pointer; font-size:12px; color:#2b548a; font-weight:500;">Edit komentar</summary>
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
                                    <button type="submit" class="btn btn-secondary btn-sm" style="margin-top:6px;">Simpan Perubahan</button>
                                </form>
                            </details>
                        @endif
                    </div>
                @empty
                    <p style="text-align:center; color:#6b7280; padding:24px;">
                        Belum ada komentar pada kategori ini.
                    </p>
                @endforelse
            </div>

            <div style="margin-top:16px;">
                {{ $comments->links() }}
            </div>
        </div>
    </div>
</body>
</html>