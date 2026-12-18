@extends('layout', ['title' => 'Pengumuman · LearnBridge', 'theme' => 'cert'])

@section('note_feedback', 'inline')

@section('content')
@php($isSingleAnnouncement = $isSingleAnnouncement ?? false)
<style>
    .announcement-list-board .cert-card {
        border-color: #cbd5e1;
        box-shadow: 0 6px 16px #142c4a12;
        transition: border-color .18s, transform .18s, box-shadow .18s;
    }
    .announcement-list-board .cert-card:hover,
    .announcement-list-board .cert-card:focus-within {
        border-color: #94a3b8;
        box-shadow: 0 10px 22px #142c4a1a;
    }
</style>
<section class="cert-intro auth-copy">
    <a class="cert-back" href="/dashboard">← Kembali ke Dashboard</a>
    <span class="auth-eyebrow">Pengumuman Pembelajaran</span>
    <h2>Informasi terbaru,<br><span>langsung untukmu.</span></h2>
    <p>{{ $user->role === 'pelajar'
        ? 'Baca informasi pembelajaran terbaru dari platform dan institusi yang ditujukan untukmu.'
        : ($user->isAdmin() ? 'Terbitkan informasi dari platform dan pantau pengumuman institusi.' : 'Buat dan kelola informasi untuk peserta program dari institusimu.') }}</p>
</section>

<section class="cert-board announcement-list-board" aria-label="Pengumuman pembelajaran">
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

    <div class="cert-privacy">
        <div class="cert-privacy-info">
            <span class="cert-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M4 10V6.5l13-3v17L4 17v-3M4 10h4l2 7M19 8.5a4 4 0 0 1 0 7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 10v4" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg></span>
            <div>
                <p><strong>{{ $user->role === 'pelajar' ? 'Pengumuman disesuaikan dengan sasaran audiens.' : 'Sampaikan informasi yang tepat kepada komunitas LearnBridge.' }}</strong></p>
                <p>{{ $user->role === 'pelajar'
                    ? 'Pelajar melihat pengumuman yang sudah terbit dan ditujukan untuk semua pengguna atau pelajar.'
                    : ($user->isAdmin() ? 'Pengumuman yang Anda buat akan diterbitkan atas nama platform. Daftar juga memuat pengumuman institusi.' : 'Anda dapat menyimpan draft atau menerbitkan pengumuman milik institusi Anda.') }}</p>
            </div>
        </div>
        @if($isSingleAnnouncement)
            <a class="cert-btn is-primary" href="/modul/pengumuman">Semua Pengumuman →</a>
        @else
            <a class="cert-btn is-primary" href="/dashboard">Dashboard →</a>
        @endif
    </div>

    <div class="cert-board-head auth-heading">
        <div>
            <p class="kicker">Informasi LearnBridge</p>
            <h2>{{ $isSingleAnnouncement ? 'Detail Pengumuman' : 'Daftar Pengumuman' }}</h2>
        </div>
        <span class="cert-count">{{ $rows->count() }} pengumuman</span>
    </div>

    @if(!$isSingleAnnouncement && $canCreateAnnouncement)
        <form class="auth-form cert-form cert-verify-inline" method="post" action="/modul/pengumuman" enctype="multipart/form-data">
            @csrf
            <p><strong>Buat pengumuman</strong></p>
            @if($user->isAdmin())
                <p class="cert-field-note">Sumber akan ditetapkan otomatis sebagai Platform.</p>
            @endif
            <label for="announcement-title">Judul pengumuman</label>
            <div class="auth-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 5h14v14H5zM8 9h8M8 13h8M8 17h5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <input id="announcement-title" name="title" type="text" maxlength="180" value="{{ old('title') }}" placeholder="Judul pengumuman" required>
            </div>
            <label for="announcement-audience">Sasaran audiens</label>
            <select id="announcement-audience" name="audience" required>
                <option value="all" @selected(old('audience', 'all') === 'all')>Semua pengguna</option>
                <option value="pelajar" @selected(old('audience') === 'pelajar')>Pelajar</option>
                <option value="institusi" @selected(old('audience') === 'institusi')>Institusi</option>
            </select>
            @if($user->isInstitution())
                <label for="announcement-program-target">Kursus / Bootcamp terkait (opsional)</label>
                <select id="announcement-program-target" name="program_target">
                    <option value="">Semua program institusi</option>
                    @foreach($announcementPrograms as $program)
                        <option value="{{ $program->program_type }}:{{ $program->id }}" @selected(old('program_target') === $program->program_type . ':' . $program->id)>{{ $program->program_type === 'bootcamp' ? 'Bootcamp' : 'Kursus' }} · {{ $program->title }}</option>
                    @endforeach
                </select>
                <p class="cert-field-note">Jika dipilih, pengumuman hanya tampil kepada pelajar yang terdaftar aktif pada program tersebut.</p>
            @endif
            <label for="announcement-body">Isi pengumuman</label>
            <textarea id="announcement-body" name="body" rows="5" required>{{ old('body') }}</textarea>
            <label for="announcement-status">Status publikasi</label>
            <select id="announcement-status" name="status" required>
                <option value="draft" @selected(old('status', 'draft') === 'draft')>Simpan sebagai Draft</option>
                <option value="published" @selected(old('status') === 'published')>Terbitkan sekarang</option>
            </select>
            <label for="announcement-image">Banner (opsional)</label>
            <input id="announcement-image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
            <button class="cert-btn is-primary" type="submit">Simpan Pengumuman →</button>
        </form>
    @elseif(!$isSingleAnnouncement && $user->isInstitution() && optional($user->institution)->verification_status !== 'approved')
        <div class="cert-hint" role="status">
            <span class="cert-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3 21 19H3L12 3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M12 9v4M12 16.5v.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></span>
            <span>Institusi perlu berstatus <strong>approved</strong> untuk membuat pengumuman. Anda tetap dapat melihat pengumuman milik institusi ini.</span>
        </div>
    @endif

    @if($rows->isEmpty())
        <div class="cert-empty">
            <span class="cert-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M4 10V6.5l13-3v17L4 17v-3M4 10h4l2 7M19 8.5a4 4 0 0 1 0 7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            <strong>Belum ada pengumuman</strong>
            <p>{{ $user->role === 'pelajar' ? 'Pengumuman yang ditujukan untukmu akan muncul di sini.' : 'Pengumuman yang dapat Anda lihat akan muncul di sini.' }}</p>
        </div>
    @else
        <div class="cert-grid">
            <?php foreach ($rows as $row): ?>
                <?php
                    $ownsAnnouncement = $user->isInstitution()
                        && (int) $row->user_id === (int) $user->id
                        && (int) $row->institution_id === (int) optional($user->institution)->id;
                    $canManageAnnouncement = $user->isAdmin() ? $row->type === 'platform' : $ownsAnnouncement;
                    $canDeleteAnnouncement = $user->isAdmin() || $ownsAnnouncement;
                ?>
                <article class="cert-card">
                    <div class="cert-card-top">
                        <div class="cert-card-row">
                            <span class="cert-card-brand">LearnBridge</span>
                            <span class="cert-badge is-valid">{{ $row->type === 'institution' ? ($row->institution_name ?? 'Institusi') : 'Platform' }}</span>
                            <span class="cert-badge {{ $row->status === 'published' ? 'is-valid' : 'is-revoked' }}">{{ $row->status === 'published' ? 'Published' : 'Draft' }}</span>
                        </div>
                        <p class="cert-card-label">{{ $row->type === 'institution' ? 'Pengumuman institusi' : 'Pengumuman platform' }}</p>
                        <p class="cert-card-name">{{ $row->title }}</p>
                    </div>
                    <div class="cert-card-body">
                        <div>
                            <span class="cert-card-type">Sasaran: {{ ucfirst($row->audience) }}</span>
                            @if($row->program_id)
                                <p class="cert-sub">{{ $row->program_type === 'bootcamp' ? 'Bootcamp' : 'Kursus' }} terkait: {{ $row->program_title ?? ('Program #' . $row->program_id) }}</p>
                            @elseif($row->type === 'institution')
                                <p class="cert-sub">Cakupan: Semua program institusi</p>
                            @endif
                            <p class="cert-sub">{{ $row->author_name ?? 'Pengguna LearnBridge' }} · {{ $row->published_at ? \Illuminate\Support\Carbon::parse($row->published_at)->translatedFormat('d F Y, H:i') : 'Belum diterbitkan' }}</p>
                        </div>
                        @if($row->image_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($row->image_path))
                            <img src="{{ asset('storage/' . $row->image_path) }}" alt="Banner {{ $row->title }}" style="display:block;width:100%;max-height:240px;object-fit:cover;border-radius:16px">
                        @endif
                        <p style="margin:0;color:#65758a;line-height:1.65">{{ $isSingleAnnouncement ? $row->body : \Illuminate\Support\Str::limit($row->body, 240) }}</p>
                    </div>
                    <div class="cert-card-foot cert-actions">
                        @if(!$isSingleAnnouncement)
                            <a class="cert-btn" href="/modul/pengumuman/{{ $row->id }}">Baca selengkapnya →</a>
                        @else
                            <a class="cert-btn" href="/modul/pengumuman">← Semua Pengumuman</a>
                        @endif
                        @if($canManageAnnouncement && $row->status !== 'published')
                            <form method="post" action="/modul/pengumuman/{{ $row->id }}/publish">
                                @csrf
                                <button class="cert-btn is-primary" type="submit">Terbitkan</button>
                            </form>
                        @endif
                        @if($canManageAnnouncement)
                            <details style="flex-basis:100%">
                                <summary class="cert-btn">Edit</summary>
                                <form class="auth-form cert-form cert-verify-inline" method="post" action="/modul/pengumuman/{{ $row->id }}" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <label for="edit-title-{{ $row->id }}">Judul pengumuman</label>
                                    <div class="auth-input-wrap"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 5h14v14H5zM8 9h8M8 13h8M8 17h5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg><input id="edit-title-{{ $row->id }}" name="title" value="{{ $row->title }}" maxlength="180" required></div>
                                    <label for="edit-audience-{{ $row->id }}">Sasaran audiens</label>
                                    <select id="edit-audience-{{ $row->id }}" name="audience" required>
                                        <option value="all" @selected($row->audience === 'all')>Semua pengguna</option>
                                        <option value="pelajar" @selected($row->audience === 'pelajar')>Pelajar</option>
                                        <option value="institusi" @selected($row->audience === 'institusi')>Institusi</option>
                                    </select>
                                    @if($user->isInstitution())
                                        <label for="edit-program-target-{{ $row->id }}">Kursus / Bootcamp terkait (opsional)</label>
                                        <select id="edit-program-target-{{ $row->id }}" name="program_target">
                                            <option value="">Semua program institusi</option>
                                            @foreach($announcementPrograms as $program)
                                                <option value="{{ $program->program_type }}:{{ $program->id }}" @selected($row->program_type === $program->program_type && (int) $row->program_id === (int) $program->id)>{{ $program->program_type === 'bootcamp' ? 'Bootcamp' : 'Kursus' }} · {{ $program->title }}</option>
                                            @endforeach
                                        </select>
                                    @endif
                                    <label for="edit-body-{{ $row->id }}">Isi pengumuman</label>
                                    <textarea id="edit-body-{{ $row->id }}" name="body" rows="5" required>{{ $row->body }}</textarea>
                                    <label for="edit-status-{{ $row->id }}">Status publikasi</label>
                                    <select id="edit-status-{{ $row->id }}" name="status">
                                        <option value="draft" @selected($row->status === 'draft')>Draft</option>
                                        <option value="published" @selected($row->status === 'published')>Published</option>
                                    </select>
                                    <label for="edit-image-{{ $row->id }}">Ganti banner (opsional)</label>
                                    <input id="edit-image-{{ $row->id }}" name="image" type="file" accept="image/jpeg,image/png,image/webp">
                                    @if($row->image_path)
                                        <label><input type="checkbox" name="remove_image" value="1" style="display:inline;width:auto"> Hapus banner saat ini</label>
                                    @endif
                                    <button class="cert-btn is-primary" type="submit">Simpan Perubahan →</button>
                                </form>
                            </details>
                        @endif
                        @if($canDeleteAnnouncement)
                            <form method="post" action="/modul/pengumuman/{{ $row->id }}" onsubmit="return confirm('Hapus pengumuman ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="cert-btn is-danger" type="submit">Hapus</button>
                            </form>
                        @endif
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    @endif
</section>
@endsection
