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

        /* Form Inputs */
        .form-grid { display: grid; grid-template-columns: 1fr 1.5fr; gap: 16px; }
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
        .btn-sm { padding: 5px 11px; font-size: 12px; border-radius: 8px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; }
        .btn-soft-mint { background: #e6f8f5; color: #0f5e59; border: 1px solid #a7e8dc; }
        .btn-soft-mint:hover { background: #d5f4ee; }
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
        .filter-check {
            height: 36px;
            padding: 0 12px;
            margin: 0;
            font-size: 12.5px;
            font-weight: 600;
            border-radius: 9px;
            border: 1.5px solid #dce6ec;
            background: #f9fbfc;
            color: #122f4b;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            box-sizing: border-box;
            user-select: none;
        }
        .filter-check input[type="checkbox"] { margin: 0; accent-color: #1c9c9a; cursor: pointer; }
        .filter-btn { height: 36px; margin: 0; }

        /* Table */
        .action-stack { display: flex; flex-direction: column; gap: 6px; max-width: 155px; }
        .action-row { display: flex; gap: 6px; align-items: center; }
        .status-select-sm { font-family: inherit; height: 30px; padding: 0 8px; font-size: 12px; border-radius: 8px; border: 1px solid #dce6ec; color: #122f4b; background: #f9fbfc; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { text-align: left; padding: 14px 12px; border-bottom: 1px solid #e6eef2; vertical-align: middle; font-size: 14px; }
        th { color: #5a7184; font-weight: 700; background: #f7fafb; font-size: 12px; text-transform: uppercase; letter-spacing: 0.04em; }
        tbody tr:hover { background: #fafcfd; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; }
        .badge-reply { background: #e8eef7; color: #122f4b; }
        .badge-role { background: #f1f5f9; color: #475569; text-transform: capitalize; }
        .badge-status { background: #fef6e4; color: #92400e; text-transform: capitalize; }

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
            <p class="lb-kicker">Mulai Obrolan</p>
            <h2 class="lb-section-title">Buat Topik Diskusi Baru</h2>
            <form action="{{ route('forum.threads.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div>
                        <label class="lb-label">Judul Diskusi</label>
                        <input type="text" name="title" value="{{ old('title') }}" placeholder="Contoh: Cara memakai Eloquent di Laravel" required>
                    </div>
                    <div>
                        <label class="lb-label">Isi Diskusi</label>
                        <textarea name="body" rows="2" placeholder="Tuliskan detail pertanyaan atau topik diskusi Anda..." required>{{ old('body') }}</textarea>
                    </div>
                </div>
                <div style="margin-top:14px;">
                    <button type="submit" class="btn-primary">
                        Publikasikan Diskusi
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </div>
            </form>
        </div>

        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:6px;">
                <h2 class="lb-section-title" style="margin-bottom:0;">Daftar Topik Diskusi</h2>
                <form method="GET" action="{{ route('forum.index') }}" class="filter-bar">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari judul / isi..." class="filter-input" style="width:185px;">
                    <select name="sort" onchange="this.form.submit()" class="filter-select" style="width:150px;">
                        <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="popular" {{ $sort === 'popular' ? 'selected' : '' }}>Reply Terbanyak</option>
                        <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Terlama</option>
                    </select>
                    @if (auth()->user()->role === 'admin')
                        <select name="status" onchange="this.form.submit()" class="filter-select" style="width:135px;">
                            <option value="">Semua Status</option>
                            <option value="visible" {{ $statusFilter === 'visible' ? 'selected' : '' }}>Visible</option>
                            <option value="hidden" {{ $statusFilter === 'hidden' ? 'selected' : '' }}>Hidden</option>
                            <option value="archived" {{ $statusFilter === 'archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                    @endif
                    <label class="filter-check">
                        <input type="checkbox" name="mine" value="1" onchange="this.form.submit()" {{ $mine ? 'checked' : '' }}> Diskusi Saya
                    </label>
                    <button type="submit" class="btn-outline filter-btn">Terapkan</button>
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
                                <strong style="font-size:14px; color:#10263b;">{{ $thread->title }}</strong>
                                @if ($thread->status !== 'visible')
                                    <div style="margin-top:4px;"><span class="badge badge-status">{{ $thread->status }}</span></div>
                                @endif
                                <div style="font-size:11.5px; color:#5a7184; margin-top:3px;">
                                    {{ $thread->created_at?->diffForHumans() }}
                                </div>
                            </td>
                            <td style="color:#334b61; font-size:13.5px;">{{ $thread->excerpt }}</td>
                            <td>
                                <div style="font-weight:700; font-size:13.5px; color:#10263b;">{{ $thread->user->name ?? 'Pengguna' }}</div>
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
                                        <a href="{{ route('forum.show', $thread->id) }}" class="btn-sm btn-soft-mint">Reply</a>
                                        @if ($thread->canBeEditedBy(auth()->user()))
                                            <form action="{{ route('forum.threads.destroy', $thread->id) }}" method="POST" style="margin:0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn-sm btn-soft-danger" onclick="openDeleteModal(this.closest('form'))">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; color:#5a7184; padding:28px; font-size:14px;">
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

    <!-- Custom Modal Konfirmasi Hapus Topik Diskusi -->
    <div class="lb-modal-backdrop" id="lbDeleteModal" role="dialog" aria-modal="true" aria-labelledby="lbDeleteModalTitle">
        <div class="lb-modal-box">
            <div class="lb-modal-icon" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <h3 class="lb-modal-title" id="lbDeleteModalTitle">Hapus Topik Diskusi?</h3>
            <p class="lb-modal-desc">Topik diskusi beserta seluruh balasan di dalamnya akan dihapus secara permanen.</p>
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