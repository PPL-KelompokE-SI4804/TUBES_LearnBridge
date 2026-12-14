<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $thread->title }} · Forum LearnBridge</title>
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
            max-width: 1020px;
            margin: 24px auto 52px;
            padding: 0 20px;
            box-sizing: border-box;
        }

        /* Hero Topik Utama */
        .lb-thread-hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #0d263f 0%, #15395b 55%, #195668 100%);
            border-radius: 18px;
            padding: 24px 28px;
            color: #ffffff;
            margin-bottom: 20px;
            box-shadow: 0 10px 24px rgba(13, 38, 63, 0.12);
        }
        .lb-back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #9be3d6;
            text-decoration: none;
            margin-bottom: 10px;
        }
        .lb-back-link:hover { color: #ffffff; }
        .lb-thread-hero h1 {
            margin: 0 0 10px;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.01em;
            color: #ffffff;
        }
        .hero-meta {
            font-size: 12.5px;
            color: #cde0ea;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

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
            margin: 0;
            font-size: 17.5px;
            font-weight: 800;
            color: #122f4b;
        }
        .alert-success { background: #e6f8f5; border: 1px solid #9be3d6; color: #0f5e59; padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; font-size: 13.5px; font-weight: 600; }
        .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; font-size: 13.5px; font-weight: 600; }

        .badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; }
        .badge-reply-hero { background: rgba(117, 234, 212, 0.18); color: #75ead4; border: 1px solid rgba(117, 234, 212, 0.3); }
        .badge-role { background: #f1f5f9; color: #475569; text-transform: capitalize; }
        .badge-role-hero { background: rgba(255, 255, 255, 0.14); color: #ffffff; text-transform: capitalize; }
        .badge-status { background: #fef6e4; color: #92400e; text-transform: capitalize; }

        .comment-list { display: flex; flex-direction: column; gap: 12px; margin-top: 14px; }
        .comment-item {
            border: 1px solid #dce6ec;
            border-radius: 13px;
            padding: 15px 18px;
            background: #ffffff;
        }
        .comment-item:hover { border-color: #b7d5d2; }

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
        }
        input[type="text"]:focus, textarea:focus, select:focus {
            outline: none;
            background: #ffffff;
            border-color: #27b8b1;
            box-shadow: 0 0 0 3px rgba(39, 184, 177, 0.16);
        }

        .btn-primary {
            font-family: inherit;
            background: linear-gradient(135deg, #218c8d 0%, #27b8b1 100%);
            color: #ffffff;
            border: none;
            padding: 10px 18px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 700;
            font-size: 13.5px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            box-shadow: 0 6px 14px rgba(33, 140, 141, 0.22);
        }
        .btn-primary:hover { filter: brightness(1.04); }
        .btn-outline {
            font-family: inherit;
            background: #ffffff;
            color: #122f4b;
            border: 1.5px solid #dce6ec;
            padding: 0 14px;
            border-radius: 9px;
            cursor: pointer;
            font-weight: 700;
            font-size: 12.5px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .btn-outline:hover { background: #f2f7fa; }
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
        .btn-soft-danger {
            font-family: inherit;
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-soft-danger:hover { background: #fee2e2; }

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

        <section class="lb-thread-hero">
            <a href="{{ route('forum.index') }}" class="lb-back-link">&larr; Kembali ke Daftar Diskusi</a>
            <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; flex-wrap:wrap;">
                <h1>{{ $thread->title }}</h1>
                <span class="badge badge-reply-hero">{{ $thread->comments_count }} Reply</span>
            </div>
            <div class="hero-meta">
                <span>Dibuat oleh <strong style="color:#ffffff;">{{ $thread->user->name ?? 'Pengguna' }}</strong></span>
                <span class="badge badge-role-hero">{{ $thread->user->role ?? 'pelajar' }}</span>
                <span>&bull; {{ $thread->created_at?->format('d M Y, H:i') }}</span>
                <span>&bull;</span>
                <span class="badge badge-status">{{ $thread->status }}</span>
            </div>
        </section>

        <div class="card">
            <p class="lb-kicker">Detail Pertanyaan / Topik</p>
            <p style="line-height:1.65; white-space:pre-line; margin:8px 0 0; font-size:14.5px; color:#1e3448;">{{ $thread->body }}</p>

            @if ($thread->canBeEditedBy(auth()->user()))
                <details style="margin-top:16px; border-top:1px solid #e6eef2; padding-top:12px;">
                    <summary style="cursor:pointer; font-size:13px; font-weight:700; color:#1c9c9a;">Edit Topik Diskusi</summary>
                    <form action="{{ route('forum.threads.update', $thread->id) }}" method="POST" style="margin-top:10px;">
                        @csrf
                        @method('PUT')
                        <div style="margin-bottom:10px;">
                            <label style="display:block; font-weight:700; margin-bottom:5px; font-size:12.5px; color:#122f4b;">Judul Diskusi</label>
                            <input type="text" name="title" value="{{ $thread->title }}" required>
                        </div>
                        <div style="margin-bottom:10px;">
                            <label style="display:block; font-weight:700; margin-bottom:5px; font-size:12.5px; color:#122f4b;">Isi Diskusi</label>
                            <textarea name="body" rows="3" required>{{ $thread->body }}</textarea>
                        </div>
                        @if (auth()->user()->role === 'admin')
                            <div style="margin-bottom:10px;">
                                <label style="display:block; font-weight:700; margin-bottom:5px; font-size:12.5px; color:#122f4b;">Status Moderasi</label>
                                <select name="status" style="max-width:200px;">
                                    <option value="visible" {{ $thread->status === 'visible' ? 'selected' : '' }}>Visible</option>
                                    <option value="hidden" {{ $thread->status === 'hidden' ? 'selected' : '' }}>Hidden</option>
                                    <option value="archived" {{ $thread->status === 'archived' ? 'selected' : '' }}>Archived</option>
                                </select>
                            </div>
                        @endif
                        <button type="submit" class="btn-navy">Simpan Perubahan Topik</button>
                    </form>
                </details>
            @endif
        </div>

        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                <h2 class="lb-section-title">Komentar / Balasan ({{ $thread->comments_count }})</h2>
                <form method="GET" action="{{ route('forum.show', $thread->id) }}" class="filter-bar">
                    <input type="text" name="comment_search" value="{{ $commentSearch }}" placeholder="Cari balasan..." class="filter-input" style="width:185px;">
                    <select name="comment_sort" onchange="this.form.submit()" class="filter-select" style="width:135px;">
                        <option value="oldest" {{ $commentSort === 'oldest' ? 'selected' : '' }}>Terlama</option>
                        <option value="latest" {{ $commentSort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                    </select>
                    <button type="submit" class="btn-outline filter-btn">Filter</button>
                </form>
            </div>

            <div class="comment-list">
                @forelse ($thread->comments as $comment)
                    <div class="comment-item">
                        <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
                            <div style="display:flex; align-items:center; flex-wrap:wrap; gap:7px;">
                                <strong style="font-size:14.5px; color:#10263b;">{{ $comment->user->name ?? 'Pengguna' }}</strong>
                                <span class="badge badge-role">{{ $comment->user->role ?? 'pelajar' }}</span>
                                <span style="font-size:12px; color:#5a7184;">
                                    &bull; {{ $comment->created_at?->diffForHumans() }}
                                    @if ($comment->is_edited)
                                        &bull; <em>diedit</em>
                                    @endif
                                </span>
                            </div>
                            @if ($comment->canBeDeletedBy(auth()->user()))
                                <form action="{{ route('forum.comments.destroy', [$thread->id, $comment->id]) }}" method="POST" style="margin:0;" onsubmit="return confirm('Hapus balasan komentar ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-soft-danger">Hapus</button>
                                </form>
                            @endif
                        </div>
                        <p style="margin:9px 0 0; line-height:1.6; white-space:pre-line; font-size:14px; color:#1e3448;">{{ $comment->body }}</p>

                        @if ($comment->canBeEditedBy(auth()->user()))
                            <details style="margin-top:10px;">
                                <summary style="cursor:pointer; font-size:12.5px; color:#1c9c9a; font-weight:700;">Edit balasan ini</summary>
                                <form action="{{ route('forum.comments.update', [$thread->id, $comment->id]) }}" method="POST" style="margin-top:8px;">
                                    @csrf
                                    @method('PUT')
                                    <textarea name="body" rows="2" required>{{ $comment->body }}</textarea>
                                    <button type="submit" class="btn-navy" style="margin-top:8px;">Simpan Perubahan</button>
                                </form>
                            </details>
                        @endif
                    </div>
                @empty
                    <p style="color:#5a7184; font-size:14px; text-align:center; padding:20px 0; margin:0;">Belum ada balasan pada diskusi ini. Jadilah yang pertama memberikan tanggapan!</p>
                @endforelse
            </div>
        </div>

        <div class="card">
            <p class="lb-kicker">Ikut Berdiskusi</p>
            <h3 class="lb-section-title" style="margin-bottom:12px;">Tulis Balasan (Reply)</h3>
            <form action="{{ route('forum.comments.store', $thread->id) }}" method="POST">
                @csrf
                <textarea name="body" rows="3" placeholder="Tulis jawaban atau tanggapan Anda di sini..." required>{{ old('body') }}</textarea>
                <div style="margin-top:12px;">
                    <button type="submit" class="btn-primary">
                        Kirim Balasan
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>