@extends('layout', ['title' => $thread->title . ' · Forum LearnBridge', 'theme' => 'bookmark'])

@section('content')
<style>
    /* Pill metadata di Hero Navy */
    .fm-meta-row {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
        margin-top: 14px;
    }
    .fm-hero-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 13px;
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
    .fm-hero-pill--neutral {
        background: rgba(255, 255, 255, 0.12);
        border-color: rgba(255, 255, 255, 0.22);
        color: #e2eef4;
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

    /* Isi Topik Utama — Sejajar Tengah dengan Tombol Edit Topik */
    .fm-topic-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
    }
    .fm-thread-body {
        margin: 0;
        font-size: 14.5px;
        line-height: 1.6;
        color: #1e3448;
        white-space: pre-line;
        flex: 1;
    }

    /* Edit Inline Panel */
    .fm-edit-panel {
        margin-top: 14px;
        padding-top: 14px;
        border-top: 1px solid #e6eef2;
    }
    .fm-edit-panel[hidden] {
        display: none;
    }
    .fm-edit-form {
        display: grid;
        gap: 10px;
    }
    .fm-edit-form label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #122f4b;
        margin-bottom: 4px;
    }
    .fm-edit-form input[type="text"],
    .fm-edit-form textarea,
    .fm-edit-form select {
        width: 100% !important;
        margin: 0 !important;
        box-sizing: border-box !important;
    }

    /* FORM TULIS BALASAN — 1 BARIS SEJAJAR */
    .fm-reply-inline {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 12px;
        align-items: center;
    }
    .fm-reply-inline textarea {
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
    .fm-reply-submit {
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

    /* HEADER & FILTER DAFTAR BALASAN — 1 BARIS SEJAJAR PRESISI */
    .fm-replies-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 16px;
    }
    .fm-filter-bar {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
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
    }
    .fm-filter-bar .cert-btn {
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

    /* DAFTAR KARTU BALASAN */
    .fm-comment-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .fm-comment-card {
        border: 1px solid #dce6ec;
        border-radius: 14px;
        padding: 15px 18px;
        background: #ffffff;
        transition: border-color 0.15s ease;
    }
    .fm-comment-card:hover {
        border-color: #b7d5d2;
    }
    .fm-comment-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .fm-comment-author {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
    }
    .fm-badge-role {
        display: inline-block;
        padding: 2px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        background: #eef3f7;
        color: #466178;
        text-transform: capitalize;
    }
    .fm-comment-time {
        font-size: 12px;
        color: #5a7184;
    }
    .fm-comment-actions {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .fm-comment-body {
        margin: 9px 0 0;
        font-size: 14px;
        line-height: 1.62;
        color: #1e3448;
        white-space: pre-line;
    }
    .fm-btn-xs {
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
    .fm-report-link {
        height:30px; min-height:30px; padding:0 11px; display:inline-flex; align-items:center; justify-content:center;
        border:1px solid #f2c9c9; border-radius:8px; background:#fffafa; color:#a34242; text-decoration:none;
        font-size:12px; font-weight:700; white-space:nowrap; box-sizing:border-box;
    }
    .fm-report-link:hover { border-color:#e8a7a7; background:#fff1f1; color:#8f2f2f; }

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

    @media (max-width: 720px) {
        .fm-reply-inline,
        .fm-topic-row {
            grid-template-columns: 1fr;
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

{{-- HERO SECTION --}}
<section class="cert-intro auth-copy">
    <a class="cert-back" href="{{ route('forum.index') }}">← Kembali ke Daftar Diskusi</a>
    <span class="auth-eyebrow">Topik diskusi</span>
    <h1>{{ $thread->title }}</h1>
    <p>Oleh <strong style="color:#ffffff;">{{ $thread->user->name ?? 'Pengguna' }}</strong> ({{ ucfirst($thread->user->role ?? 'pelajar') }}) &bull; Dipublikasikan {{ $thread->created_at?->format('d M Y, H:i') }}</p>

    <div class="fm-meta-row">
        <span class="fm-hero-pill"><strong>{{ $thread->comments_count }}</strong> balasan</span>
        <span class="fm-hero-pill fm-hero-pill--neutral">Status: <strong>{{ ucfirst($thread->status) }}</strong></span>
    </div>
</section>

{{-- PAPAN UTAMA (CERT-BOARD) --}}
<section class="cert-board" aria-label="Detail topik dan balasan diskusi">
    <div class="cert-board-head auth-heading">
        <div>
            <p class="kicker">Detail diskusi</p>
            <h2>Pertanyaan &amp; diskusi komunitas</h2>
        </div>
        <span class="cert-count">{{ $thread->comments_count }} reply</span>
    </div>

    @if (session('status'))
        <div class="fm-alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="fm-alert-error">{{ $errors->first() }}</div>
    @endif

    {{-- 1. ISI TOPIK DISKUSI + TOMBOL EDIT SEBARIS SEJAJAR TENGAH --}}
    <div class="fm-section-block">
        <div class="fm-topic-row">
            <p class="fm-thread-body">{{ $thread->body }}</p>
            @if ($thread->canBeEditedBy(auth()->user()))
                <button type="button" class="cert-btn fm-btn-xs" data-toggle-edit="edit-topic-panel">Edit Topik</button>
            @endif
            @if (auth()->user()->role === 'pelajar')
                <a class="fm-report-link" href="{{ url('/modul/laporan') . '?' . http_build_query(['target_type' => 'discussion', 'target_id' => $thread->id]) }}">Laporkan</a>
            @endif
        </div>

        @if ($thread->canBeEditedBy(auth()->user()))
            <div id="edit-topic-panel" class="fm-edit-panel" hidden>
                <form action="{{ route('forum.threads.update', $thread->id) }}" method="POST" class="fm-edit-form">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="edit_thread_title">Judul diskusi</label>
                        <input id="edit_thread_title" type="text" name="title" value="{{ $thread->title }}" required>
                    </div>
                    <div>
                        <label for="edit_thread_body">Isi diskusi</label>
                        <textarea id="edit_thread_body" name="body" rows="3" required>{{ $thread->body }}</textarea>
                    </div>
                    @if (auth()->user()->role === 'admin')
                        <div>
                            <label for="edit_thread_status">Status moderasi</label>
                            <select id="edit_thread_status" name="status" style="max-width:220px !important;">
                                <option value="visible" {{ $thread->status === 'visible' ? 'selected' : '' }}>Visible</option>
                                <option value="hidden" {{ $thread->status === 'hidden' ? 'selected' : '' }}>Hidden</option>
                                <option value="archived" {{ $thread->status === 'archived' ? 'selected' : '' }}>Archived</option>
                            </select>
                        </div>
                    @endif
                    <div style="display:flex; gap:8px;">
                        <button type="submit" class="cert-btn is-primary fm-btn-xs">Simpan Perubahan</button>
                        <button type="button" class="cert-btn fm-btn-xs" data-close-edit="edit-topic-panel">Batal</button>
                    </div>
                </form>
            </div>
        @endif
    </div>

    {{-- 2. FORM TULIS BALASAN (1 BARIS SEJAJAR) --}}
    <div class="fm-section-block">
        <h3 class="fm-subhead">Tulis balasan (reply)</h3>
        <form action="{{ route('forum.comments.store', $thread->id) }}" method="POST" class="fm-reply-inline">
            @csrf
            <textarea name="body" rows="1" placeholder="Tulis jawaban atau tanggapan Anda di sini..." required>{{ old('body') }}</textarea>
            <button type="submit" class="cert-btn is-primary fm-reply-submit">Kirim Balasan</button>
        </form>
    </div>

    {{-- 3. DAFTAR BALASAN / KOMENTAR --}}
    <div class="fm-section-block">
        <div class="fm-replies-head">
            <h3 class="fm-subhead" style="margin:0;">Daftar Balasan ({{ $thread->comments_count }})</h3>
            <form method="GET" action="{{ route('forum.show', $thread->id) }}" class="fm-filter-bar">
                <input type="text" name="comment_search" value="{{ $commentSearch }}" placeholder="Cari isi balasan..." style="width:205px !important;">
                <select name="comment_sort" onchange="this.form.submit()" style="width:140px !important;">
                    <option value="oldest" {{ $commentSort === 'oldest' ? 'selected' : '' }}>Terlama</option>
                    <option value="latest" {{ $commentSort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                </select>
                <button type="submit" class="cert-btn is-primary">Filter</button>
                @if ($commentSearch !== '' || $commentSort !== 'oldest')
                    <a href="{{ route('forum.show', $thread->id) }}" class="cert-btn">Reset</a>
                @endif
            </form>
        </div>

        <div class="fm-comment-list">
            @forelse ($thread->comments as $comment)
                <article class="fm-comment-card">
                    <div class="fm-comment-top">
                        <div class="fm-comment-author">
                            <strong style="font-size:14px; color:#10263b;">{{ $comment->user->name ?? 'Pengguna' }}</strong>
                            <span class="fm-badge-role">{{ $comment->user->role ?? 'pelajar' }}</span>
                            <span class="fm-comment-time">
                                &bull; {{ $comment->created_at?->diffForHumans() }}
                                @if ($comment->is_edited)
                                    &bull; <em>diedit</em>
                                @endif
                            </span>
                        </div>

                        <div class="fm-comment-actions">
                            @if ($comment->canBeEditedBy(auth()->user()))
                                <button type="button" class="cert-btn fm-btn-xs" data-toggle-edit="edit-comment-{{ $comment->id }}">Edit</button>
                            @endif
                            @if ($comment->canBeDeletedBy(auth()->user()))
                                <form action="{{ route('forum.comments.destroy', [$thread->id, $comment->id]) }}" method="POST" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="cert-btn is-danger fm-btn-xs" onclick="openDeleteModal(this.closest('form'))">Hapus</button>
                                </form>
                            @endif
                            @if (auth()->user()->role === 'pelajar')
                                <a class="fm-report-link" href="{{ url('/modul/laporan') . '?' . http_build_query(['target_type' => 'comment', 'target_id' => $comment->id]) }}">Laporkan</a>
                            @endif
                        </div>
                    </div>

                    <p class="fm-comment-body">{{ $comment->body }}</p>

                    @if ($comment->canBeEditedBy(auth()->user()))
                        <div id="edit-comment-{{ $comment->id }}" class="fm-edit-panel" hidden>
                            <form action="{{ route('forum.comments.update', [$thread->id, $comment->id]) }}" method="POST" class="fm-edit-form">
                                @csrf
                                @method('PUT')
                                <textarea name="body" rows="2" required>{{ $comment->body }}</textarea>
                                <div style="display:flex; gap:8px;">
                                    <button type="submit" class="cert-btn is-primary fm-btn-xs">Simpan</button>
                                    <button type="button" class="cert-btn fm-btn-xs" data-close-edit="edit-comment-{{ $comment->id }}">Batal</button>
                                </div>
                            </form>
                        </div>
                    @endif
                </article>
            @empty
                <div class="cert-empty" style="padding:26px 16px;">
                    @if ($commentSearch !== '')
                        <p><strong>Tidak ada balasan yang cocok dengan kata kunci tersebut.</strong></p>
                        <p style="margin-top:10px;"><a class="cert-btn is-primary" href="{{ route('forum.show', $thread->id) }}">Tampilkan Semua Balasan</a></p>
                    @else
                        <p><strong>Belum ada balasan pada diskusi ini.</strong> Jadilah yang pertama memberikan tanggapan di atas!</p>
                    @endif
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- CUSTOM MODAL KONFIRMASI HAPUS BALASAN --}}
<div class="lb-modal-backdrop" id="lbDeleteModal" role="dialog" aria-modal="true" aria-labelledby="lbDeleteModalTitle">
    <div class="lb-modal-box">
        <div class="lb-modal-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <h3 class="lb-modal-title" id="lbDeleteModalTitle">Hapus Balasan Ini?</h3>
        <p class="lb-modal-desc">Balasan yang dihapus tidak dapat dikembalikan lagi.</p>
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
