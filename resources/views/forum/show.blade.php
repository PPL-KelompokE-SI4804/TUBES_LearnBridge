<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $thread->title }} - Forum LearnBridge</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #f4f6f9; margin: 0; color: #1f2937; }
        .topbar { background: #1e3a5f; color: #fff; padding: 14px 32px; display: flex; justify-content: space-between; align-items: center; }
        .topbar a { color: #fff; text-decoration: none; font-weight: 700; font-size: 18px; }
        .container { max-width: 960px; margin: 28px auto; padding: 0 20px; }
        .card { background: #fff; border-radius: 10px; padding: 24px; box-shadow: 0 1px 4px rgba(0,0,0,0.06); margin-bottom: 20px; }
        .alert-success { background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; }
        .meta { font-size: 13px; color: #6b7280; margin-bottom: 14px; display: flex; flex-wrap: wrap; align-items: center; gap: 6px; }
        .badge { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 600; }
        .badge-reply { background: #e0f2fe; color: #0369a1; }
        .badge-role { background: #f3f4f6; color: #4b5563; text-transform: capitalize; }
        .badge-status { background: #fef3c7; color: #92400e; text-transform: capitalize; }
        .comment-item { border-bottom: 1px solid #e5e7eb; padding: 15px 0; }
        .comment-item:last-child { border-bottom: none; padding-bottom: 0; }
        input[type="text"], textarea, select { font-family: inherit; width: 100%; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 13px; box-sizing: border-box; background: #fff; color: #1f2937; }
        input[type="text"]:focus, textarea:focus, select:focus { outline: none; border-color: #2b548a; box-shadow: 0 0 0 2px rgba(43, 84, 138, 0.12); }
        .btn { font-family: inherit; background: #2b548a; color: #fff; border: none; padding: 8px 14px; border-radius: 7px; cursor: pointer; font-weight: 600; font-size: 13px; display: inline-flex; align-items: center; justify-content: center; transition: background 0.15s; }
        .btn:hover { background: #1e3a5f; }
        .btn-outline { background: #fff; color: #1e3a5f; border: 1px solid #cbd5e1; }
        .btn-outline:hover { background: #f8fafc; }
        .btn-secondary { background: #4b5563; color: #fff; }
        .btn-secondary:hover { background: #374151; }
        .btn-sm { padding: 4px 10px; font-size: 12px; border-radius: 6px; font-weight: 500; }
        .btn-soft-danger { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .btn-soft-danger:hover { background: #fee2e2; }
        .filter-bar { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        .filter-input, .filter-select { height: 34px; padding: 0 10px; font-size: 12.5px; border-radius: 7px; border: 1px solid #d1d5db; background: #f9fafb; color: #374151; }
        .filter-input:focus, .filter-select:focus { background: #fff; }
        .filter-btn { height: 34px; padding: 0 14px; font-size: 12.5px; border-radius: 7px; font-weight: 600; }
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

        <p><a href="{{ route('forum.index') }}" style="color:#2b548a; text-decoration:none; font-size:14px;">&larr; Kembali ke Daftar Diskusi</a></p>

        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px;">
                <h1 style="margin:0 0 8px 0; font-size:21px;">{{ $thread->title }}</h1>
                <span class="badge badge-reply">{{ $thread->comments_count }} Reply</span>
            </div>
            <div class="meta">
                <span>Dibuat oleh <strong>{{ $thread->user->name ?? 'Pengguna' }}</strong></span>
                <span class="badge badge-role">{{ $thread->user->role ?? 'pelajar' }}</span>
                <span>&bull; {{ $thread->created_at?->format('d M Y, H:i') }}</span>
                <span>&bull;</span>
                <span class="badge badge-status">{{ $thread->status }}</span>
            </div>
            <p style="line-height:1.65; white-space:pre-line; margin-bottom:0; font-size:14px;">{{ $thread->body }}</p>

            @if ($thread->canBeEditedBy(auth()->user()))
                <details style="margin-top:16px; border-top:1px solid #e5e7eb; padding-top:12px;">
                    <summary style="cursor:pointer; font-size:13px; font-weight:600; color:#2b548a;">Edit Topik Diskusi</summary>
                    <form action="{{ route('forum.threads.update', $thread->id) }}" method="POST" style="margin-top:10px;">
                        @csrf
                        @method('PUT')
                        <div style="margin-bottom:10px;">
                            <label style="display:block; font-weight:600; margin-bottom:4px; font-size:13px;">Judul Diskusi</label>
                            <input type="text" name="title" value="{{ $thread->title }}" required>
                        </div>
                        <div style="margin-bottom:10px;">
                            <label style="display:block; font-weight:600; margin-bottom:4px; font-size:13px;">Isi Diskusi</label>
                            <textarea name="body" rows="3" required>{{ $thread->body }}</textarea>
                        </div>
                        @if (auth()->user()->role === 'admin')
                            <div style="margin-bottom:10px;">
                                <label style="display:block; font-weight:600; margin-bottom:4px; font-size:13px;">Status Moderasi</label>
                                <select name="status" style="max-width:200px;">
                                    <option value="visible" {{ $thread->status === 'visible' ? 'selected' : '' }}>Visible</option>
                                    <option value="hidden" {{ $thread->status === 'hidden' ? 'selected' : '' }}>Hidden</option>
                                    <option value="archived" {{ $thread->status === 'archived' ? 'selected' : '' }}>Archived</option>
                                </select>
                            </div>
                        @endif
                        <button type="submit" class="btn btn-secondary btn-sm">Simpan Perubahan Topik</button>
                    </form>
                </details>
            @endif
        </div>

        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:8px;">
                <h2 style="margin:0; font-size:17px;">Komentar / Balasan ({{ $thread->comments_count }})</h2>
                <form method="GET" action="{{ route('forum.show', $thread->id) }}" class="filter-bar">
                    <input type="text" name="comment_search" value="{{ $commentSearch }}" placeholder="Cari balasan..." class="filter-input" style="width:180px;">
                    <select name="comment_sort" onchange="this.form.submit()" class="filter-select" style="width:130px;">
                        <option value="oldest" {{ $commentSort === 'oldest' ? 'selected' : '' }}>Terlama</option>
                        <option value="latest" {{ $commentSort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                    </select>
                    <button type="submit" class="btn btn-outline filter-btn">Filter</button>
                </form>
            </div>

            @forelse ($thread->comments as $comment)
                <div class="comment-item">
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
                        <div style="display:flex; align-items:center; flex-wrap:wrap; gap:6px;">
                            <strong style="font-size:14px;">{{ $comment->user->name ?? 'Pengguna' }}</strong>
                            <span class="badge badge-role">{{ $comment->user->role ?? 'pelajar' }}</span>
                            <span style="font-size:12px; color:#6b7280;">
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
                                <button type="submit" class="btn btn-sm btn-soft-danger">Hapus</button>
                            </form>
                        @endif
                    </div>
                    <p style="margin:8px 0; line-height:1.55; white-space:pre-line; font-size:14px;">{{ $comment->body }}</p>

                    @if ($comment->canBeEditedBy(auth()->user()))
                        <details style="margin-top:6px;">
                            <summary style="cursor:pointer; font-size:12px; color:#2b548a; font-weight:500;">Edit balasan ini</summary>
                            <form action="{{ route('forum.comments.update', [$thread->id, $comment->id]) }}" method="POST" style="margin-top:8px;">
                                @csrf
                                @method('PUT')
                                <textarea name="body" rows="2" required>{{ $comment->body }}</textarea>
                                <button type="submit" class="btn btn-secondary btn-sm" style="margin-top:6px;">Simpan Perubahan</button>
                            </form>
                        </details>
                    @endif
                </div>
            @empty
                <p style="color:#6b7280; font-size:14px; margin-bottom:0;">Belum ada balasan pada diskusi ini. Jadilah yang pertama memberikan tanggapan!</p>
            @endforelse
        </div>

        <div class="card">
            <h3 style="margin-top:0; font-size:16px;">Tulis Balasan (Reply)</h3>
            <form action="{{ route('forum.comments.store', $thread->id) }}" method="POST">
                @csrf
                <textarea name="body" rows="3" placeholder="Tulis jawaban atau tanggapan Anda di sini..." required>{{ old('body') }}</textarea>
                <div style="margin-top:12px;">
                    <button type="submit" class="btn">Kirim Balasan</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>