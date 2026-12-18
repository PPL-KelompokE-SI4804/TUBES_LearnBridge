@extends('layout', ['title' => $announcement->title . ' · Pengumuman LearnBridge', 'theme' => 'cert'])

@section('note_feedback', 'inline')

@section('content')
@php
    $ownsAnnouncement = $user->isInstitution()
        && (int) $announcement->user_id === (int) $user->id
        && (int) $announcement->institution_id === (int) optional($user->institution)->id;
    $canManageAnnouncement = $user->isAdmin()
        ? $announcement->type === 'platform'
        : $ownsAnnouncement;
    $canDeleteAnnouncement = $user->isAdmin() || $ownsAnnouncement;
@endphp

<style>
    .announcement-article-board { max-width: 1040px; margin: 0 auto; border-color: #cbd5e1; }
    .announcement-article { max-width: 820px; margin: 0 auto; }
    .announcement-article-back { display: inline-flex; margin-bottom: 28px; color: #0d9488; font-weight: 700; text-decoration: none; }
    .announcement-article-back:hover { text-decoration: underline; }
    .announcement-article-badges { display: flex; flex-wrap: wrap; gap: 9px; margin-bottom: 18px; }
    .announcement-article-badge { display: inline-flex; align-items: center; padding: 7px 12px; border: 1px solid #dce8e7; border-radius: 999px; background: #f1f8f7; color: #0f766e; font-size: 12px; font-weight: 800; letter-spacing: .045em; line-height: 1.35; }
    .announcement-article-badge.is-status { background: #e8f7f2; border-color: #c6eadc; color: #13795b; }
    .announcement-article-badge.is-draft { background: #fff7e8; border-color: #f5dfb3; color: #93620b; }
    .announcement-article-title { margin: 0 0 16px; color: #10243b; font-size: 32px; font-weight: 800; line-height: 1.25; overflow-wrap: anywhere; }
    .announcement-article-meta { display: flex; flex-wrap: wrap; gap: 7px 10px; color: #65758a; font-size: 14px; line-height: 1.7; }
    .announcement-article-meta span + span:before { content: '•'; margin-right: 10px; color: #0d9488; font-weight: 800; }
    .announcement-article-rule { height: 1px; margin: 26px 0; border: 0; background: #e5ecef; }
    .announcement-article-image { display: block; width: 100%; max-height: 440px; margin: 0 0 28px; border-radius: 18px; object-fit: cover; }
    .announcement-article-body { color: #34465b; font-size: 17px; line-height: 1.75; overflow-wrap: anywhere; }
    .announcement-article-body p { margin: 0 0 1.2em; }
    .announcement-program-cta { display: flex; align-items: center; justify-content: space-between; gap: 20px; margin-top: 30px; padding: 22px 24px; border: 1px solid #b9e5df; border-radius: 18px; background: linear-gradient(135deg, #f0fdfa, #f7fbff); }
    .announcement-program-cta-copy { min-width: 0; }
    .announcement-program-cta-copy strong { display: block; margin-bottom: 5px; color: #10243b; font-size: 16px; }
    .announcement-program-cta-copy p { margin: 0; color: #65758a; line-height: 1.55; }
    .announcement-program-cta .cert-btn { flex: 0 0 auto; white-space: nowrap; }
    .announcement-article-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-top: 30px; padding-top: 22px; border-top: 1px solid #e5ecef; }
    .announcement-article-actions form { margin: 0; }
    .announcement-related { max-width: 1040px; margin: 44px auto 0; }
    .announcement-related h2 { margin: 0 0 18px; color: #fff; font-size: 22px; font-weight: 800; }
    .announcement-related-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
    .announcement-related-card { display: block; min-width: 0; padding: 20px; border: 1px solid #cbd5e1; border-radius: 16px; background: #fff; color: inherit; text-decoration: none; box-shadow: 0 6px 16px #142c4a12; transition: border-color .18s ease, transform .18s ease, box-shadow .18s ease; }
    .announcement-related-card:hover, .announcement-related-card:focus-visible { transform: translateY(-2px); border-color: #94a3b8; box-shadow: 0 10px 22px #142c4a1a; }
    .announcement-related-card span { display: block; margin-bottom: 8px; color: #0d9488; font-size: 11px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
    .announcement-related-card strong { display: block; color: #10243b; font-size: 16px; line-height: 1.45; overflow-wrap: anywhere; }
    .announcement-related-card small { display: block; margin-top: 10px; color: #718096; line-height: 1.5; }
    .announcement-related-empty { padding: 22px; border: 1px dashed #d7e2e5; border-radius: 16px; color: #718096; text-align: center; }
    @media (max-width: 720px) {
        .announcement-article-title { font-size: 27px; }
        .announcement-article-body { font-size: 16px; }
        .announcement-related-grid { grid-template-columns: 1fr; }
        .announcement-program-cta { align-items: stretch; flex-direction: column; }
        .announcement-program-cta .cert-btn { align-self: flex-start; white-space: normal; }
    }
</style>

<section class="cert-intro auth-copy">
    <span class="auth-eyebrow">PENGUMUMAN PEMBELAJARAN</span>
    <h2>Informasi terbaru,<br><span>langsung untukmu.</span></h2>
    <p>Baca informasi lengkap dari platform dan institusi LearnBridge.</p>
</section>

<section class="cert-board announcement-article-board" aria-label="Artikel pengumuman">
    @if(session('success') || $errors->any())
        <div class="auth-alerts">
            @if(session('success'))
                <p class="success" role="status">{{ session('success') }}</p>
            @endif
            @if($errors->any())
                <div class="card error" role="alert">
                    <strong>Periksa kembali isian:</strong>
                    <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
        </div>
    @endif

    <article class="announcement-article">
        <a class="announcement-article-back" href="/modul/pengumuman">← Kembali ke Semua Pengumuman</a>

        <header>
            <div class="announcement-article-badges">
                <span class="announcement-article-badge">PENGUMUMAN {{ $announcement->type === 'platform' ? 'PLATFORM' : 'INSTITUSI' }}</span>
                <span class="announcement-article-badge {{ $announcement->status === 'published' ? 'is-status' : 'is-draft' }}">{{ strtoupper($announcement->status) }}</span>
                <span class="announcement-article-badge">SASARAN: {{ strtoupper($announcement->audience) }}</span>
            </div>
            <h1 class="announcement-article-title">{{ $announcement->title }}</h1>
            <div class="announcement-article-meta">
                <span>{{ $announcement->author_name ?? 'Pengguna LearnBridge' }}{{ $announcement->type === 'institution' && $announcement->institution_name ? ' · ' . $announcement->institution_name : '' }}</span>
                <span>{{ $announcement->published_at ? \Illuminate\Support\Carbon::parse($announcement->published_at)->translatedFormat('d F Y, H:i') : 'Belum diterbitkan' }}</span>
                @if($announcement->program_id)
                    <span>{{ $announcement->program_type === 'bootcamp' ? 'Bootcamp' : 'Kursus' }}: {{ $announcement->program_title ?? ('Program #' . $announcement->program_id) }}</span>
                @endif
            </div>
        </header>

        <hr class="announcement-article-rule">

        @if($announcement->image_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($announcement->image_path))
            <img class="announcement-article-image" src="{{ asset('storage/' . $announcement->image_path) }}" alt="Banner {{ $announcement->title }}">
        @endif

        <div class="announcement-article-body">{!! nl2br(e($announcement->body)) !!}</div>

        @if($showRegistrationCta && $ctaUrl)
            <aside class="announcement-program-cta" aria-label="Pendaftaran program">
                <div class="announcement-program-cta-copy">
                    <strong>{{ $ctaIsLearning ? 'Lanjutkan perjalanan belajarmu' : 'Program baru tersedia untukmu' }}</strong>
                    <p>{{ $ctaProgramType ? 'Daftar sekarang dan program akan ditambahkan ke daftar belajarmu.' : ($ctaIsLearning ? 'Buka ruang belajar atau lihat program kursus dan bootcamp yang tersedia.' : 'Lihat pilihan kursus dan bootcamp yang tersedia di LearnBridge.') }}</p>
                </div>
                @if($ctaProgramType && $ctaProgramId)
                    <form method="post" action="{{ $ctaUrl }}">
                        @csrf
                        <input type="hidden" name="program_type" value="{{ $ctaProgramType }}">
                        <input type="hidden" name="program_id" value="{{ $ctaProgramId }}">
                        <button class="cert-btn is-primary" type="submit">{{ $ctaLabel }}</button>
                    </form>
                @else
                    <a class="cert-btn is-primary" href="{{ $ctaUrl }}">{{ $ctaLabel }}</a>
                @endif
            </aside>
        @endif

        @if($canManageAnnouncement || $canDeleteAnnouncement)
            <footer class="announcement-article-actions">
                @if($canManageAnnouncement && $announcement->status !== 'published')
                    <form method="post" action="/modul/pengumuman/{{ $announcement->id }}/publish">
                        @csrf
                        <button class="cert-btn is-primary" type="submit">Terbitkan</button>
                    </form>
                @endif
                @if($canManageAnnouncement)
                    <details>
                        <summary class="cert-btn">Edit Pengumuman</summary>
                        <form class="auth-form cert-form" method="post" action="/modul/pengumuman/{{ $announcement->id }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <label for="edit-announcement-title">Judul pengumuman</label>
                            <input id="edit-announcement-title" name="title" value="{{ $announcement->title }}" maxlength="180" required>
                            <label for="edit-announcement-audience">Sasaran audiens</label>
                            <select id="edit-announcement-audience" name="audience" required>
                                <option value="all" @selected($announcement->audience === 'all')>Semua pengguna</option>
                                <option value="pelajar" @selected($announcement->audience === 'pelajar')>Pelajar</option>
                                <option value="institusi" @selected($announcement->audience === 'institusi')>Institusi</option>
                            </select>
                            <label for="edit-announcement-body">Isi pengumuman</label>
                            <textarea id="edit-announcement-body" name="body" rows="7" required>{{ $announcement->body }}</textarea>
                            <label for="edit-announcement-status">Status</label>
                            <select id="edit-announcement-status" name="status">
                                <option value="draft" @selected($announcement->status === 'draft')>Draft</option>
                                <option value="published" @selected($announcement->status === 'published')>Published</option>
                            </select>
                            <label for="edit-announcement-image">Ganti banner (opsional)</label>
                            <input id="edit-announcement-image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
                            @if($announcement->image_path)
                                <label><input type="checkbox" name="remove_image" value="1" style="display:inline;width:auto"> Hapus banner saat ini</label>
                            @endif
                            <button class="cert-btn is-primary" type="submit">Simpan Perubahan →</button>
                        </form>
                    </details>
                @endif
                @if($canDeleteAnnouncement)
                    <form method="post" action="/modul/pengumuman/{{ $announcement->id }}" onsubmit="return confirm('Hapus pengumuman ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="cert-btn is-danger" type="submit">Hapus</button>
                    </form>
                @endif
            </footer>
        @endif
    </article>
</section>

<section class="announcement-related" aria-label="Pengumuman lainnya">
    <h2>Pengumuman Lainnya</h2>
    @if($relatedAnnouncements->isNotEmpty())
        <div class="announcement-related-grid">
            @foreach($relatedAnnouncements as $related)
                <a class="announcement-related-card" href="/modul/pengumuman/{{ $related->id }}">
                    <span>{{ $related->type === 'platform' ? 'Platform' : ($related->institution_name ?? 'Institusi') }}</span>
                    <strong>{{ $related->title }}</strong>
                    <small>{{ $related->published_at ? \Illuminate\Support\Carbon::parse($related->published_at)->translatedFormat('d F Y, H:i') : 'Belum diterbitkan' }}</small>
                </a>
            @endforeach
        </div>
    @else
        <div class="announcement-related-empty">Belum ada pengumuman lain untuk ditampilkan.</div>
    @endif
</section>
@endsection
