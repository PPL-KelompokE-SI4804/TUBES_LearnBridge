@extends('layout', ['title' => 'Diskusi Forum · LearnBridge', 'theme' => 'bookmark'])

@section('content')
<style>
    /* Pill ringkasan di Hero Navy */
    .fm-stats-row {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 16px;
    }
    .fm-hero-pill {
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
    .fm-hero-pill strong {
        color: #ffffff;
    }

    .fm-section-block {
        padding: 22px 24px;
        border-bottom: 1px solid #e3eaf0;
    }
    .fm-section-block:last-child {
        border-bottom: none;
    }
    .fm-subhead {
        margin: 0 0 12px;
        font-size: 15.5px;
        font-weight: 800;
        color: #122f4b;
    }

    .fm-alert-success {
        background: #e6f8f5;
        border: 1px solid #9be3d6;
        color: #0f5e59;
        padding: 12px 16px;
        border-radius: 12px;
        margin: 18px 24px 0;
        font-size: 13.5px;
        font-weight: 600;
    }
    .fm-alert-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        padding: 12px 16px;
        border-radius: 12px;
        margin: 18px 24px 0;
        font-size: 13.5px;
        font-weight: 600;
    }

    /* Form Buat Diskusi — Satu Baris Presisi */
    .fm-create-grid {
        display: grid;
        grid-template-columns: 1fr 1.6fr auto;
        gap: 12px;
        align-items: end;
    }
    .fm-field label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #122f4b;
        margin-bottom: 5px;
    }
    .fm-field input[type="text"],
    .fm-field textarea {
        width: 100% !important;
        height: 40px !important;
        min-height: 40px !important;
        max-height: 40px !important;
        padding: 9px 12px !important;
        margin: 0 !important;
        line-height: 20px !important;
        resize: none !important;
        box-sizing: border-box !important;
    }
    .fm-create-submit {
        height: 40px !important;
        min-height: 40px !important;
        padding: 0 18px !important;
        margin: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        white-space: nowrap;
        box-sizing: border-box !important;
    }

    /* FILTER BAR — SEJAJAR PRESISI */
    .fm-filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: flex-end;
    }
    .fm-filter-item {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    .fm-filter-item--grow {
        flex: 1 1 220px;
    }
    .fm-filter-label {
        font-size: 12px;
        font-weight: 700;
        color: #122f4b;
        line-height: 1.2;
        margin: 0 !important;
    }
    .fm-filter-bar input[type="text"],
    .fm-filter-bar select {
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
        width: 100% !important;
    }
    .fm-check-pill {
        height: 38px !important;
        min-height: 38px !important;
        padding: 0 14px !important;
        margin: 0 !important;
        border: 1.5px solid #d5e0e8 !important;
        border-radius: 10px !important;
        background: #f9fbfc !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 7px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        color: #122f4b !important;
        cursor: pointer;
        user-select: none;
        box-sizing: border-box !important;
        white-space: nowrap;
    }
    .fm-check-pill input[type="checkbox"] {
        margin: 0 !important;
        width: 15px !important;
        height: 15px !important;
        accent-color: #1c9c9a;
        cursor: pointer;
    }
    .fm-filter-actions {
        display: inline-flex;
        gap: 8px;
        align-items: center;
    }
    .fm-filter-actions .cert-btn {
        height: 38px !important;
        min-height: 38px !important;
        padding: 0 16px !important;
        margin: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        box-sizing: border-box !important;
    }

    /* TABEL TOPIK DISKUSI */
    .fm-table-wrap {
        width: 100%;
        overflow-x: auto;
    }
    .fm-table {
        width: 100%;
        border-collapse: collapse;
    }
    .fm-table th,
    .fm-table td {
        text-align: left;
        padding: 15px 18px;
        border-bottom: 1px solid #e6eef2;
        vertical-align: middle;
        font-size: 13.5px;
    }
    .fm-table th {
        background: #f7fafc;
        color: #5a7184;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        white-space: nowrap;
    }
    .fm-table tbody tr:hover {
        background: #fafcfd;
    }
    .fm-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
    }
    .fm-badge-reply {
        background: #e6f8f5;
        color: #0f5e59;
    }
    .fm-badge-role {
        background: #eef3f7;
        color: #466178;
        text-transform: capitalize;
        margin-top: 3px;
    }
    .fm-badge-status {
        background: #fef6e4;
        color: #92400e;
        text-transform: capitalize;
    }

    /* KOLOM AKSI INLINE (SEJAJAR MENYAMPING) */
    .fm-action-bar {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-wrap: nowrap;
    }
    .fm-status-select {
        height: 32px !important;
        min-height: 32px !important;
        padding: 0 26px 0 10px !important;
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
    .fm-btn-xs {
        height: 32px !important;
        min-height: 32px !important;
        padding: 0 12px !important;
        margin: 0 !important;
        font-size: 12px !important;
        border-radius: 8px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        white-space: nowrap;
        box-sizing: border-box !important;
    }

    /* Pagination Custom (Mencegah SVG panah raksasa bawaan Laravel) */
    .fm-pagination nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }
    .fm-pagination nav > div:first-child {
        display: none;
    }
    .fm-pagination nav > div:last-child {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        flex-wrap: wrap;
        gap: 12px;
    }
    .fm-pagination p {
        margin: 0;
        font-size: 13px;
        color: #5a7184;
    }
    .fm-pagination svg {
        width: 16px !important;
        height: 16px !important;
        display: inline-block;
        vertical-align: middle;
    }
    .fm-pagination span[aria-current="page"] > span,
    .fm-pagination a,
    .fm-pagination span[aria-disabled="true"] > span {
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
    .fm-pagination span[aria-current="page"] > span {
        background: #122f4b;
        border-color: #122f4b;
        color: #ffffff;
    }
    .fm-pagination a:hover {
        background: #eef6f7;
        border-color: #1c9c9a;
        color: #0f5e59;
    }
    .fm-pagination span[aria-disabled="true"] > span {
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
        .fm-create-grid {
            grid-template-columns: 1fr;
        }
        .fm-action-bar {
            flex-wrap: wrap;
        }
    }
</style>

{{-- HERO SECTION --}}
<section class="cert-intro auth-copy">
    <a class="cert-back" href="/dashboard">← Kembali ke Dashboard</a>
    <span class="auth-eyebrow">Diskusi forum</span>
    <h1>Forum <span>Diskusi</span></h1>
    <p>Pantau topik diskusi, pembuat topik, jumlah balasan (reply), dan kirim tanggapan Anda bersama komunitas belajar.</p>

    <div class="fm-stats-row">
        <span class="fm-hero-pill"><strong>{{ $summary['total_threads'] }}</strong> diskusi aktif</span>
        <span class="fm-hero-pill"><strong>{{ $summary['total_comments'] }}</strong> total balasan</span>
        <span class="fm-hero-pill"><strong>{{ $summary['my_threads'] }}</strong> diskusi saya</span>
        <span class="fm-hero-pill"><strong>{{ $summary['my_comments'] }}</strong> balasan saya</span>
    </div>
</section>

{{-- PAPAN UTAMA --}}
<section class="cert-board" aria-label="Pusat diskusi forum LearnBridge">
    <div class="cert-board-head auth-heading">
        <div>
            <p class="kicker">Komunitas belajar</p>
            <h2>Ruang tanya jawab &amp; berbagi wawasan</h2>
        </div>
        <span class="cert-count">{{ $threads->total() }} topik</span>
    </div>

    @if (session('status'))
        <div class="fm-alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="fm-alert-error">{{ $errors->first() }}</div>
    @endif

    {{-- FORM BUAT TOPIK DISKUSI BARU (1 BARIS SEJAJAR) --}}
    <div class="fm-section-block">
        <h3 class="fm-subhead">Buat topik diskusi baru</h3>
        <form action="{{ route('forum.threads.store') }}" method="POST">
            @csrf
            <div class="fm-create-grid">
                <div class="fm-field">
                    <label for="forum_title">Judul diskusi</label>
                    <input id="forum_title" type="text" name="title" value="{{ old('title') }}" placeholder="Contoh: Cara memakai Eloquent di Laravel" required>
                </div>
                <div class="fm-field">
                    <label for="forum_body">Isi diskusi</label>
                    <textarea id="forum_body" name="body" rows="1" placeholder="Tuliskan detail pertanyaan atau topik diskusi Anda..." required>{{ old('body') }}</textarea>
                </div>
                <button type="submit" class="cert-btn is-primary fm-create-submit">Publikasikan Diskusi</button>
            </div>
        </form>
    </div>

    {{-- FILTER & PENCARIAN (SEJAJAR PRESISI) --}}
    <div class="fm-section-block">
        <form method="GET" action="{{ route('forum.index') }}" class="fm-filter-bar">
            <div class="fm-filter-item fm-filter-item--grow">
                <label class="fm-filter-label" for="fm_search">Kata kunci</label>
                <input id="fm_search" type="text" name="search" value="{{ $search }}" placeholder="Cari judul atau isi diskusi...">
            </div>

            <div class="fm-filter-item" style="min-width:160px;">
                <label class="fm-filter-label" for="fm_sort">Urutkan</label>
                <select id="fm_sort" name="sort" onchange="this.form.submit()">
                    <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="popular" {{ $sort === 'popular' ? 'selected' : '' }}>Reply Terbanyak</option>
                    <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Terlama</option>
                </select>
            </div>

            @if (auth()->user()->role === 'admin')
                <div class="fm-filter-item" style="min-width:145px;">
                    <label class="fm-filter-label" for="fm_status">Status</label>
                    <select id="fm_status" name="status" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="visible" {{ $statusFilter === 'visible' ? 'selected' : '' }}>Visible</option>
                        <option value="hidden" {{ $statusFilter === 'hidden' ? 'selected' : '' }}>Hidden</option>
                        <option value="archived" {{ $statusFilter === 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>
            @endif

            <label class="fm-check-pill">
                <input type="checkbox" name="mine" value="1" onchange="this.form.submit()" {{ $mine ? 'checked' : '' }}>
                <span>Diskusi Saya</span>
            </label>

            <div class="fm-filter-actions">
                <button type="submit" class="cert-btn is-primary">Terapkan</button>
                @if ($search !== '' || $sort !== 'latest' || $mine || $statusFilter !== '')
                    <a href="{{ route('forum.index') }}" class="cert-btn">Reset</a>
                @endif
            </div>
        </form>
    </div>

    {{-- DAFTAR TOPIK DISKUSI --}}
    @if ($threads->isEmpty())
        <div class="cert-empty">
            @if ($search !== '' || $mine || $statusFilter !== '')
                <p><strong>Tidak ada topik diskusi yang cocok</strong></p>
                <p style="margin-top:12px;"><a class="cert-btn is-primary" href="{{ route('forum.index') }}">Reset Filter</a></p>
            @else
                <span class="cert-icon">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <p><strong>Belum ada topik diskusi.</strong> Mulai pertanyaan atau obrolan pertamamu di atas untuk berdiskusi dengan komunitas.</p>
            @endif
        </div>
    @else
        <p style="padding:16px 24px 10px; margin:0; font-size:13px; color:#5a7184;">
            Menampilkan {{ $threads->firstItem() }}-{{ $threads->lastItem() }} dari {{ $threads->total() }} topik diskusi
        </p>

        <div class="fm-table-wrap">
            <table class="fm-table">
                <thead>
                    <tr>
                        <th style="width:22%;">Judul</th>
                        <th style="width:28%;">Isi Diskusi</th>
                        <th style="width:16%;">Dibuat Oleh</th>
                        <th style="width:13%;">Jumlah Reply</th>
                        <th style="width:21%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($threads as $thread)
                        <tr>
                            <td>
                                <strong style="font-size:14px; color:#10263b;">{{ $thread->title }}</strong>
                                @if ($thread->status !== 'visible')
                                    <div style="margin-top:4px;"><span class="fm-badge fm-badge-status">{{ $thread->status }}</span></div>
                                @endif
                                <div style="font-size:11.5px; color:#5a7184; margin-top:3px;">
                                    {{ $thread->created_at?->diffForHumans() }}
                                </div>
                            </td>
                            <td style="color:#334b61;">{{ $thread->excerpt }}</td>
                            <td>
                                <div style="font-weight:700; color:#10263b;">{{ $thread->user->name ?? 'Pengguna' }}</div>
                                <span class="fm-badge fm-badge-role">{{ $thread->user->role ?? 'pelajar' }}</span>
                            </td>
                            <td>
                                <span class="fm-badge fm-badge-reply">{{ $thread->comments_count }} Reply</span>
                            </td>
                            <td>
                                <div class="fm-action-bar">
                                    @if (auth()->user()->role === 'admin')
                                        <form action="{{ route('forum.threads.update', $thread->id) }}" method="POST" style="margin:0;">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="title" value="{{ $thread->title }}">
                                            <input type="hidden" name="body" value="{{ $thread->body }}">
                                            <select name="status" onchange="this.form.submit()" class="fm-status-select" title="Ubah status diskusi">
                                                <option value="visible" {{ $thread->status === 'visible' ? 'selected' : '' }}>Visible</option>
                                                <option value="hidden" {{ $thread->status === 'hidden' ? 'selected' : '' }}>Hidden</option>
                                                <option value="archived" {{ $thread->status === 'archived' ? 'selected' : '' }}>Archived</option>
                                            </select>
                                        </form>
                                    @endif
                                    <a href="{{ route('forum.show', $thread->id) }}" class="cert-btn is-primary fm-btn-xs">Reply</a>
                                    @if ($thread->canBeEditedBy(auth()->user()))
                                        <form action="{{ route('forum.threads.destroy', $thread->id) }}" method="POST" style="margin:0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="cert-btn is-danger fm-btn-xs" onclick="openDeleteModal(this.closest('form'))">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="fm-pagination" style="padding:20px 24px;">
            {{ $threads->links() }}
        </div>
    @endif
</section>

{{-- CUSTOM MODAL KONFIRMASI HAPUS --}}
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
