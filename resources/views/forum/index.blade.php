<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diskusi Forum · LearnBridge</title>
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
            max-width: 600px;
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

        .card { background: #fff; border: 1px solid #dce6ec; border-radius: 18px; padding: 24px; box-shadow: 0 4px 16px rgba(18, 47, 75, 0.04); margin-bottom: 20px; }
        .alert-success { background: #e6f8f5; border: 1px solid #9be3d6; color: #0f5e59; padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; font-size: 13.5px; font-weight: 600; }
        .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; font-size: 13.5px; font-weight: 600; }
        .form-grid { display: grid; grid-template-columns: 1fr 1.5fr; gap: 16px; }
        input[type="text"], textarea, select { font-family: inherit; width: 100%; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 13px; box-sizing: border-box; background: #fff; color: #1f2937; }
        input[type="text"]:focus, textarea:focus, select:focus { outline: none; border-color: #2b548a; box-shadow: 0 0 0 2px rgba(43, 84, 138, 0.12); }
        .btn { font-family: inherit; background: #2b548a; color: #fff; border: none; padding: 8px 14px; border-radius: 7px; cursor: pointer; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; font-size: 13px; transition: background 0.15s; }
        .btn:hover { background: #1e3a5f; }
        .btn-outline { background: #fff; color: #1e3a5f; border: 1px solid #cbd5e1; }
        .btn-outline:hover { background: #f8fafc; }
        .btn-sm { padding: 4px 10px; font-size: 12px; border-radius: 6px; font-weight: 500; }
        .btn-soft-primary { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .btn-soft-primary:hover { background: #dbeafe; }
        .btn-soft-danger { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .btn-soft-danger:hover { background: #fee2e2; }
        .filter-bar { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        .filter-input, .filter-select { height: 34px; padding: 0 10px; font-size: 12.5px; border-radius: 7px; border: 1px solid #d1d5db; background: #f9fafb; color: #374151; }
        .filter-check { height: 34px; padding: 0 10px; font-size: 12.5px; border-radius: 7px; border: 1px solid #d1d5db; background: #f9fafb; color: #374151; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; box-sizing: border-box; user-select: none; }
        .filter-btn { height: 34px; padding: 0 14px; font-size: 12.5px; border-radius: 7px; font-weight: 600; }
        .action-stack { display: flex; flex-direction: column; gap: 6px; max-width: 150px; }
        .action-row { display: flex; gap: 5px; align-items: center; }
        .status-select-sm { font-family: inherit; padding: 4px 8px; font-size: 12px; border-radius: 6px; border: 1px solid #d1d5db; color: #374151; background: #f9fafb; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { text-align: left; padding: 13px 10px; border-bottom: 1px solid #e5e7eb; vertical-align: middle; font-size: 14px; }
        th { color: #4b5563; font-weight: 600; background: #f9fafb; font-size: 13px; }
        .badge { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 600; }
        .badge-reply { background: #e0f2fe; color: #0369a1; }
        .badge-role { background: #f3f4f6; color: #4b5563; text-transform: capitalize; }
        .badge-status { background: #fef3c7; color: #92400e; text-transform: capitalize; }
        @media (max-width: 768px) { .stats-grid, .form-grid { grid-template-columns: 1fr; } }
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
            <h1>Diskusi <span>Forum</span></h1>
            <p>Pantau topik diskusi, pembuat topik, jumlah balasan (reply), dan kirim tanggapan Anda bersama komunitas belajar.</p>
        </section>

        <div class="stats-grid">
            <div class="stat-box">
                <div class="stat-label">Total Diskusi Aktif</div>
                <div class="stat-value">{{ $summary['total_threads'] }}</div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Total Balasan (Reply)</div>
                <div class="stat-value">{{ $summary['total_comments'] }}</div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Diskusi Saya</div>
                <div class="stat-value">{{ $summary['my_threads'] }}</div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Balasan Saya</div>
                <div class="stat-value">{{ $summary['my_comments'] }}</div>
            </div>
        </div>

        <div class="card">
            <h2 style="margin-top:0; font-size:17px;">Buat Topik Diskusi Baru</h2>
            <form action="{{ route('forum.threads.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div>
                        <label style="display:block; font-weight:600; margin-bottom:6px; font-size:13px;">Judul Diskusi</label>
                        <input type="text" name="title" value="{{ old('title') }}" placeholder="Contoh: Cara memakai Eloquent di Laravel" required>
                    </div>
                    <div>
                        <label style="display:block; font-weight:600; margin-bottom:6px; font-size:13px;">Isi Diskusi</label>
                        <textarea name="body" rows="2" placeholder="Tuliskan detail pertanyaan atau topik diskusi Anda..." required>{{ old('body') }}</textarea>
                    </div>
                </div>
                <div style="margin-top:12px;">
                    <button type="submit" class="btn">Publikasikan Diskusi</button>
                </div>
            </form>
        </div>

        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:10px;">
                <h2 style="margin:0; font-size:17px;">Daftar Topik Diskusi</h2>
                <form method="GET" action="{{ route('forum.index') }}" class="filter-bar">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari judul / isi..." class="filter-input" style="width:185px;">
                    <select name="sort" onchange="this.form.submit()" class="filter-select" style="width:145px;">
                        <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="popular" {{ $sort === 'popular' ? 'selected' : '' }}>Reply Terbanyak</option>
                        <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Terlama</option>
                    </select>
                    @if (auth()->user()->role === 'admin')
                        <select name="status" onchange="this.form.submit()" class="filter-select" style="width:130px;">
                            <option value="">Semua Status</option>
                            <option value="visible" {{ $statusFilter === 'visible' ? 'selected' : '' }}>Visible</option>
                            <option value="hidden" {{ $statusFilter === 'hidden' ? 'selected' : '' }}>Hidden</option>
                            <option value="archived" {{ $statusFilter === 'archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                    @endif
                    <label class="filter-check">
                        <input type="checkbox" name="mine" value="1" onchange="this.form.submit()" {{ $mine ? 'checked' : '' }}> Diskusi Saya
                    </label>
                    <button type="submit" class="btn btn-outline filter-btn">Terapkan</button>
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width:24%;">Judul</th>
                        <th style="width:30%;">Isi Diskusi</th>
                        <th style="width:18%;">Dibuat Oleh</th>
                        <th style="width:12%;">Jumlah Reply</th>
                        <th style="width:16%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($threads as $thread)
                        <tr>
                            <td>
                                <strong style="font-size:14px;">{{ $thread->title }}</strong>
                                @if ($thread->status !== 'visible')
                                    <div style="margin-top:4px;"><span class="badge badge-status">{{ $thread->status }}</span></div>
                                @endif
                                <div style="font-size:11px; color:#6b7280; margin-top:3px;">
                                    {{ $thread->created_at?->diffForHumans() }}
                                </div>
                            </td>
                            <td style="color:#4b5563; font-size:13px;">{{ $thread->excerpt }}</td>
                            <td>
                                <div style="font-weight:600; font-size:13px;">{{ $thread->user->name ?? 'Pengguna' }}</div>
                                <span class="badge badge-role">{{ $thread->user->role ?? 'pelajar' }}</span>
                            </td>
                            <td>
                                <span class="badge badge-reply">{{ $thread->comments_count }} Reply</span>
                            </td>
                            <td>
                                <div class="action-stack">
                                    @if (auth()->user()->role === 'admin')
                                        <form action="{{ route('forum.threads.update', $thread->id) }}" method="POST" style="margin:0;">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="title" value="{{ $thread->title }}">
                                            <input type="hidden" name="body" value="{{ $thread->body }}">
                                            <select name="status" onchange="this.form.submit()" class="status-select-sm" title="Ubah status diskusi">
                                                <option value="visible" {{ $thread->status === 'visible' ? 'selected' : '' }}>Visible</option>
                                                <option value="hidden" {{ $thread->status === 'hidden' ? 'selected' : '' }}>Hidden</option>
                                                <option value="archived" {{ $thread->status === 'archived' ? 'selected' : '' }}>Archived</option>
                                            </select>
                                        </form>
                                    @endif
                                    <div class="action-row">
                                        <a href="{{ route('forum.show', $thread->id) }}" class="btn btn-sm btn-soft-primary">Reply</a>
                                        @if ($thread->canBeEditedBy(auth()->user()))
                                            <form action="{{ route('forum.threads.destroy', $thread->id) }}" method="POST" style="margin:0;" onsubmit="return confirm('Hapus topik diskusi beserta seluruh balasannya?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-soft-danger">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; color:#6b7280; padding:24px;">
                                Belum ada topik diskusi yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div style="margin-top:16px;">
                {{ $threads->links() }}
            </div>
        </div>
    </div>
</body>
</html>