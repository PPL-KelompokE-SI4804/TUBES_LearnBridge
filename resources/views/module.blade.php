@extends('layout', ['title' => $config['title'] . ' · LearnBridge'])

@section('content')
    @if($module === 'pengumuman')
        <style>
            /* =========================================================
               Pengumuman Module Styles
            ========================================================= */
            .announcement-page {
                --announcement-gap: 16px;
            }

            .announcement-page-header {
                display: flex;
                align-items: flex-end;
                justify-content: space-between;
                gap: 20px;
                margin: 0 0 22px;
            }

            .announcement-page-heading {
                min-width: 0;
            }

            .announcement-page-heading h1 {
                margin: 8px 0 5px;
            }

            .announcement-page-heading p {
                margin: 0;
            }

            .announcement-back {
                display: inline-block;
                color: #164a7b;
                text-decoration: none;
                font-weight: 600;
            }

            .announcement-page-action {
                flex: 0 0 auto;
            }

            .announcement-panel {
                margin: 0 0 20px;
            }

            .announcement-panel[hidden] {
                display: none;
            }

            .announcement-panel h2 {
                margin: 0 0 14px;
            }

            /* Form & Upload */
            .announcement-form {
                display: grid;
                gap: 16px;
            }

            .announcement-form-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 16px;
            }

            .announcement-form-field {
                min-width: 0;
            }

            .announcement-form-field-wide {
                grid-column: 1 / -1;
            }

            .announcement-form label {
                display: block;
                margin-bottom: 5px;
            }

            .announcement-form input,
            .announcement-form textarea,
            .announcement-form select {
                margin: 0;
            }

            .announcement-upload {
                display: grid;
                gap: 12px;
            }

            .announcement-dropzone {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                padding: 16px;
                border: 1px dashed #cbd5e1;
                border-radius: 10px;
                background: #f8fafc;
                cursor: pointer;
                transition: border-color .15s, background .15s;
            }

            .announcement-dropzone:hover,
            .announcement-dropzone.is-dragging {
                border-color: #5b8db8;
                background: #f1f7fc;
            }

            .announcement-dropzone-copy {
                display: grid;
                gap: 4px;
            }

            .announcement-dropzone-copy small,
            .announcement-file-info small {
                color: #64748b;
            }

            .announcement-file-input {
                position: absolute;
                width: 1px;
                height: 1px;
                overflow: hidden;
                clip: rect(0, 0, 0, 0);
                white-space: nowrap;
                clip-path: inset(50%);
            }

            .announcement-file-info {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                padding: 10px 12px;
                border: 1px solid #e4eaf2;
                border-radius: 9px;
                background: #fff;
            }

            .announcement-file-info[hidden],
            .announcement-upload-error[hidden],
            .announcement-preview[hidden],
            .announcement-live-preview img[hidden] {
                display: none;
            }

            .announcement-upload-error {
                color: #b42318;
                font-size: 12px;
            }

            .announcement-file-info div {
                display: grid;
                min-width: 0;
            }

            .announcement-file-name {
                overflow-wrap: anywhere;
                font-weight: 600;
            }

            .announcement-file-clear {
                padding: 4px 8px;
                font-size: 12px;
            }

            /* Preview & Counters */
            .announcement-preview-layout {
                display: grid;
                grid-template-columns: minmax(0, 1fr) minmax(240px, .8fr);
                gap: 16px;
                align-items: start;
            }

            .announcement-preview {
                display: flex;
                align-items: flex-start;
                gap: 14px;
                margin: 12px 0;
            }

            .announcement-preview img {
                width: min(100%, 320px);
                height: 180px;
                object-fit: cover;
                border-radius: 10px;
            }

            .announcement-live-preview {
                position: relative;
                min-height: 150px;
                overflow: hidden;
                border-radius: 10px;
                background: linear-gradient(135deg, #164a7b, #4b91c5);
                color: #fff;
            }

            .announcement-live-preview img {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .announcement-live-preview-scrim {
                position: absolute;
                inset: 30% 0 0;
                background: linear-gradient(transparent, rgba(9, 25, 43, .88));
            }

            .announcement-live-preview-content {
                position: absolute;
                inset: auto 14px 13px;
            }

            .announcement-live-preview h4 {
                margin: 6px 0;
                font-size: 15px;
                line-height: 1.25;
            }

            .announcement-live-preview p {
                display: -webkit-box;
                margin: 0;
                overflow: hidden;
                -webkit-box-orient: vertical;
                -webkit-line-clamp: 2;
                font-size: 12px;
                line-height: 1.4;
            }

            .announcement-live-preview-label {
                font-size: 10px;
                opacity: .85;
            }

            .announcement-character-field {
                position: relative;
            }

            .announcement-character-field input {
                padding-right: 64px;
            }

            .announcement-character-counter {
                position: absolute;
                right: 10px;
                bottom: 9px;
                color: #64748b;
                font-size: 11px;
                pointer-events: none;
            }

            .announcement-character-counter.is-over-limit {
                color: #b42318;
            }

            .announcement-body-counter {
                display: block;
                margin-top: 5px;
                text-align: right;
                color: #64748b;
                font-size: 11px;
            }

            .announcement-form-actions,
            .announcement-actions {
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 8px;
            }

            .announcement-form-actions {
                padding-top: 2px;
            }

            /* List & Detail Views */
            .announcement-list {
                display: grid;
                gap: 12px;
            }

            .announcement-item {
                display: flex;
                align-items: flex-start;
                gap: 18px;
                padding: 18px;
                background: #fff;
                border: 1px solid #e4eaf2;
                border-radius: 12px;
                box-shadow: 0 4px 14px #14345b0a;
            }

            .announcement-thumb {
                flex: 0 0 168px;
                width: 168px;
                height: 112px;
                overflow: hidden;
                border-radius: 9px;
                background: #e9f1fa;
            }

            .announcement-thumb img {
                display: block;
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .announcement-item-content {
                flex: 1;
                min-width: 0;
            }

            .announcement-item-heading {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                gap: 14px;
                flex-wrap: wrap;
            }

            .announcement-item-heading h3 {
                margin: 0;
                min-width: 0;
                overflow-wrap: anywhere;
            }

            .announcement-badges,
            .announcement-dates {
                display: flex;
                align-items: center;
                gap: 8px;
                flex-wrap: wrap;
            }

            .announcement-item-meta {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
                flex-wrap: wrap;
                margin: 9px 0;
            }

            .announcement-item-summary {
                margin: 0 0 14px;
                line-height: 1.55;
                color: #64748b;
            }

            .announcement-item details {
                position: relative;
            }

            .announcement-item details form {
                margin-top: 12px;
                min-width: min(420px, 80vw);
                padding: 16px;
                background: #f8fafc;
                border: 1px solid #e4eaf2;
                border-radius: 10px;
            }

            .announcement-item details summary {
                cursor: pointer;
                list-style: none;
            }

            .announcement-item details summary::-webkit-details-marker {
                display: none;
            }

            .announcement-item details form .announcement-form-actions {
                margin-top: 12px;
            }

            .announcement-detail {
                padding: 22px;
            }

            .announcement-detail-toolbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                flex-wrap: wrap;
                margin-bottom: 18px;
            }

            .announcement-detail-title {
                margin: 0 0 12px;
                line-height: 1.2;
                overflow-wrap: anywhere;
            }

            .announcement-detail-meta {
                display: flex;
                align-items: center;
                gap: 9px;
                flex-wrap: wrap;
                margin-bottom: 18px;
            }

            .announcement-detail-image {
                display: block;
                width: 100%;
                max-height: 440px;
                object-fit: cover;
                border-radius: 12px;
                margin: 0 0 22px;
            }

            .announcement-detail-body {
                margin: 0;
                white-space: pre-wrap;
                line-height: 1.75;
                overflow-wrap: anywhere;
            }

            .announcement-empty {
                padding: 22px;
            }

            .announcement-empty p {
                margin: 0;
                color: #64748b;
            }

            /* Responsive Breakpoints */
            @media (max-width: 700px) {
                .announcement-page-header {
                    align-items: stretch;
                    flex-direction: column;
                    gap: 14px;
                }

                .announcement-page-action {
                    align-self: flex-start;
                }

                .announcement-form-grid,
                .announcement-preview-layout {
                    grid-template-columns: 1fr;
                }

                .announcement-form-field-wide {
                    grid-column: auto;
                }

                .announcement-dropzone {
                    align-items: flex-start;
                    flex-direction: column;
                }

                .announcement-item {
                    gap: 13px;
                    padding: 15px;
                }

                .announcement-thumb {
                    flex-basis: 112px;
                    width: 112px;
                    height: 90px;
                }

                .announcement-item-heading {
                    display: block;
                }

                .announcement-badges {
                    margin-top: 8px;
                }

                .announcement-item-meta {
                    align-items: flex-start;
                    flex-direction: column;
                }

                .announcement-detail {
                    padding: 17px;
                }
            }

            @media (max-width: 460px) {
                .announcement-item {
                    display: block;
                }

                .announcement-thumb {
                    width: 100%;
                    height: 170px;
                    margin-bottom: 14px;
                }

                .announcement-actions > * {
                    max-width: 100%;
                }

                .announcement-item details form {
                    min-width: 0;
                    width: 100%;
                }
            }
        </style>

        @php
            $isAnnouncementDetail = !empty($isSingleAnnouncement) && $rows->isNotEmpty();
        @endphp

        <div class="announcement-page">
            <header class="announcement-page-header">
                <div class="announcement-page-heading">
                    @if($isAnnouncementDetail)
                        <a class="announcement-back" href="/modul/pengumuman">← Kembali ke daftar pengumuman</a>
                    @else
                        <a class="announcement-back" href="/dashboard">← Dashboard</a>
                    @endif
                    <h1>Pengumuman</h1>
                    <p class="muted">Informasi terbaru dari institusi dan platform LearnBridge.</p>
                </div>

                <div class="announcement-page-action">
                    @if($isAnnouncementDetail)
                        <a class="btn secondary" href="/modul/pengumuman">Semua Pengumuman</a>
                    @elseif($canCreate)
                        <button
                            type="button"
                            class="btn"
                            id="announcement-create-toggle"
                            aria-controls="announcement-create"
                            aria-expanded="false"
                        >
                            + Buat Pengumuman
                        </button>
                    @endif
                </div>
            </header>

            @if($isAnnouncementDetail)
                @php
                    $row = $rows->first();
                    $ownsAnnouncement = auth()->user()->isInstitution()
                        && (int) $row->user_id === (int) auth()->id()
                        && (int) $row->institution_id === (int) optional(auth()->user()->institution)->id;
                    $canManageAnnouncement = auth()->user()->isAdmin() ? $row->type === 'platform' : $ownsAnnouncement;
                    $canDeleteAnnouncement = auth()->user()->isAdmin() || $ownsAnnouncement;
                    $hasExistingImage = $row->image_path && Storage::disk('public')->exists($row->image_path);
                @endphp

                <article class="card announcement-detail">
                    <div class="announcement-detail-toolbar">
                        <span class="pill">Detail Pengumuman</span>
                        <div class="announcement-actions">
                            <a class="btn secondary" href="/modul/pengumuman">← Kembali</a>

                            @if($canManageAnnouncement && $row->status === 'draft')
                                <form method="post" action="/modul/pengumuman/{{ $row->id }}/publish">
                                    @csrf
                                    <button class="btn">Terbitkan</button>
                                </form>
                            @endif

                            @if($canDeleteAnnouncement)
                                <form method="post" action="/modul/pengumuman/{{ $row->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn secondary">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <h2 class="announcement-detail-title">{{ $row->title }}</h2>

                    <div class="announcement-detail-meta">
                        <span class="pill">{{ $row->type === 'institution' ? 'Institusi' : 'Platform' }}</span>
                        <span class="pill">{{ $row->status === 'published' ? 'Published' : 'Draft' }}</span>
                        <span class="muted">Penulis: {{ $row->type === 'institution' ? 'Institusi' : 'Admin LearnBridge' }}</span>
                        <span class="muted">
                            {{ $row->published_at ? \Illuminate\Support\Carbon::parse($row->published_at)->format('d M Y, H:i') : 'Belum diterbitkan' }}
                        </span>
                    </div>

                    @if($hasExistingImage)
                        <img class="announcement-detail-image" src="{{ asset('storage/' . $row->image_path) }}" alt="Banner {{ $row->title }}">
                    @endif

                    <p class="announcement-detail-body">{{ $row->body }}</p>

                    @if($canManageAnnouncement)
                        <details style="margin-top: 20px">
                            <summary class="btn secondary">Edit</summary>
                            <form class="announcement-form" data-announcement-form method="post" enctype="multipart/form-data" action="/modul/pengumuman/{{ $row->id }}">
                                @csrf
                                @method('PUT')
                                <div class="announcement-form-grid">
                                    <div class="announcement-form-field announcement-form-field-wide">
                                        <label>Judul</label>
                                        <div class="announcement-character-field">
                                            <input data-announcement-title name="title" value="{{ $row->title }}" required maxlength="120">
                                            <small class="announcement-character-counter" data-title-counter aria-live="polite">{{ mb_strlen($row->title) }}/120</small>
                                        </div>
                                    </div>

                                    <div class="announcement-form-field">
                                        <label>Audiens</label>
                                        <select name="audience" required>
                                            <option value="all" @selected($row->audience === 'all')>Semua pengguna</option>
                                            <option value="pelajar" @selected($row->audience === 'pelajar')>Pelajar</option>
                                            <option value="institusi" @selected($row->audience === 'institusi')>Institusi</option>
                                        </select>
                                    </div>

                                    <div class="announcement-form-field announcement-form-field-wide">
                                        <label>Isi pengumuman</label>
                                        <textarea data-announcement-body name="body" rows="5" required>{{ $row->body }}</textarea>
                                        <small class="announcement-body-counter" data-body-counter aria-live="polite">{{ mb_strlen($row->body) }} karakter</small>
                                    </div>

                                    <div class="announcement-form-field announcement-form-field-wide">
                                        <label>Gambar banner (opsional)</label>
                                        <div class="announcement-upload" data-announcement-upload>
                                            <label class="announcement-dropzone" data-dropzone>
                                                <span class="announcement-dropzone-copy">
                                                    <strong>Tarik gambar ke sini</strong>
                                                    <small>atau klik untuk memilih · JPG, PNG, WebP · maks. 2 MB</small>
                                                </span>
                                                <span class="btn secondary">Pilih gambar</span>
                                                <input class="announcement-file-input" type="file" name="image" accept="image/jpeg,image/png,image/webp" data-image-input>
                                            </label>

                                            <div class="announcement-file-info" data-file-info hidden>
                                                <div>
                                                    <span class="announcement-file-name" data-file-name></span>
                                                    <small data-file-size></small>
                                                </div>
                                                <button class="btn secondary announcement-file-clear" type="button" data-clear-image>Hapus pilihan</button>
                                            </div>

                                            @if($row->image_path)
                                                <label style="margin: 0; font-weight: 500">
                                                    <input type="checkbox" name="remove_image" value="1" data-remove-image style="display: inline; width: auto; margin: 0 6px 0 0">
                                                    Hapus gambar saat ini saat menyimpan
                                                </label>
                                            @endif

                                            <small class="announcement-upload-error" data-upload-error role="alert" hidden></small>

                                            <div class="announcement-preview-layout">
                                                <div class="announcement-preview" data-existing-preview @if(!$hasExistingImage) hidden @endif>
                                                    @if($hasExistingImage)
                                                        <img class="announcement-existing-image" src="{{ asset('storage/' . $row->image_path) }}" alt="Banner saat ini">
                                                    @endif
                                                </div>

                                                <div class="announcement-live-preview" data-live-preview>
                                                    <img
                                                        data-preview-image
                                                        @if(!$hasExistingImage) hidden @endif
                                                        @if($hasExistingImage) src="{{ asset('storage/' . $row->image_path) }}" @endif
                                                        alt=""
                                                    >
                                                    <div class="announcement-live-preview-scrim"></div>
                                                    <div class="announcement-live-preview-content">
                                                        <span class="announcement-live-preview-label">Pratinjau banner</span>
                                                        <h4 data-preview-title>{{ $row->title }}</h4>
                                                        <p data-preview-body>{{ \Illuminate\Support\Str::limit($row->body, 120) }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="announcement-form-actions">
                                    <button class="btn">Simpan Perubahan</button>
                                    <button class="btn secondary" type="button" onclick="this.closest('details').open = false">Batal</button>
                                </div>
                            </form>
                        </details>
                    @endif
                </article>
            @else
                @if($canCreate)
                    @php
                        $showAnnouncementCreate = $errors->any() || request()->query('edit') || request()->query('mode') === 'edit';
                    @endphp

                    <section
                        class="card announcement-panel"
                        id="announcement-create"
                        data-open="{{ $showAnnouncementCreate ? 'true' : 'false' }}"
                        @if(!$showAnnouncementCreate) hidden @endif
                    >
                        <h2>Tambah pengumuman</h2>
                        <form class="announcement-form" data-announcement-form method="post" enctype="multipart/form-data" action="/modul/pengumuman">
                            @csrf
                            <div class="announcement-form-grid">
                                <div class="announcement-form-field announcement-form-field-wide">
                                    <label>Judul</label>
                                    <div class="announcement-character-field">
                                        <input data-announcement-title name="title" required maxlength="120">
                                        <small class="announcement-character-counter" data-title-counter aria-live="polite">0/120</small>
                                    </div>
                                </div>

                                <div class="announcement-form-field">
                                    <label>Audiens</label>
                                    <select name="audience" required>
                                        <option value="all">Semua pengguna</option>
                                        <option value="pelajar">Pelajar</option>
                                        <option value="institusi">Institusi</option>
                                    </select>
                                </div>

                                <div class="announcement-form-field">
                                    <label>Status publikasi</label>
                                    <select name="status" required>
                                        <option value="draft">Simpan sebagai draft</option>
                                        <option value="published">Terbitkan sekarang</option>
                                    </select>
                                </div>

                                <div class="announcement-form-field announcement-form-field-wide">
                                    <label>Isi pengumuman</label>
                                    <textarea data-announcement-body name="body" rows="5" required></textarea>
                                    <small class="announcement-body-counter" data-body-counter aria-live="polite">0 karakter</small>
                                </div>

                                <div class="announcement-form-field announcement-form-field-wide">
                                    <label>Gambar banner (opsional)</label>
                                    <div class="announcement-upload" data-announcement-upload>
                                        <label class="announcement-dropzone" data-dropzone>
                                            <span class="announcement-dropzone-copy">
                                                <strong>Tarik gambar ke sini</strong>
                                                <small>atau klik untuk memilih · JPG, PNG, WebP · maks. 2 MB</small>
                                            </span>
                                            <span class="btn secondary">Pilih gambar</span>
                                            <input class="announcement-file-input" type="file" name="image" accept="image/jpeg,image/png,image/webp" data-image-input>
                                        </label>

                                        <div class="announcement-file-info" data-file-info hidden>
                                            <div>
                                                <span class="announcement-file-name" data-file-name></span>
                                                <small data-file-size></small>
                                            </div>
                                            <button class="btn secondary announcement-file-clear" type="button" data-clear-image>Hapus pilihan</button>
                                        </div>

                                        <small class="announcement-upload-error" data-upload-error role="alert" hidden></small>

                                        <div class="announcement-preview-layout">
                                            <div class="announcement-preview" data-existing-preview hidden></div>

                                            <div class="announcement-live-preview" data-live-preview>
                                                <img data-preview-image hidden alt="">
                                                <div class="announcement-live-preview-scrim"></div>
                                                <div class="announcement-live-preview-content">
                                                    <span class="announcement-live-preview-label">Pratinjau banner</span>
                                                    <h4 data-preview-title>Judul pengumuman</h4>
                                                    <p data-preview-body>Ringkasan isi pengumuman akan tampil di sini.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="announcement-form-actions">
                                <button class="btn">Simpan Pengumuman</button>
                                <button class="btn secondary" type="button" id="announcement-create-cancel">Batal</button>
                            </div>
                        </form>
                    </section>
                @endif

                <section class="card announcement-panel">
                    <div class="announcement-page-header" style="align-items: center; margin-bottom: 16px">
                        <div>
                            <h2 style="margin: 0">Daftar Pengumuman</h2>
                            <p class="muted" style="margin: 5px 0 0">{{ $rows->count() }} pengumuman ditampilkan</p>
                        </div>
                    </div>

                    @if($rows->isEmpty())
                        <div class="announcement-empty">
                            <p>Belum ada pengumuman untuk ditampilkan.</p>
                        </div>
                    @else
                        <div class="announcement-list">
                            @foreach($rows as $row)
                                @php
                                    $ownsAnnouncement = auth()->user()->isInstitution()
                                        && (int) $row->user_id === (int) auth()->id()
                                        && (int) $row->institution_id === (int) optional(auth()->user()->institution)->id;
                                    $canManageAnnouncement = auth()->user()->isAdmin() ? $row->type === 'platform' : $ownsAnnouncement;
                                    $canDeleteAnnouncement = auth()->user()->isAdmin() || $ownsAnnouncement;
                                    $hasRowImage = $row->image_path && Storage::disk('public')->exists($row->image_path);
                                @endphp

                                <article class="announcement-item">
                                    @if($hasRowImage)
                                        <a class="announcement-thumb" href="/modul/pengumuman/{{ $row->id }}">
                                            <img src="{{ asset('storage/' . $row->image_path) }}" alt="Banner {{ $row->title }}">
                                        </a>
                                    @endif

                                    <div class="announcement-item-content">
                                        <div class="announcement-item-heading">
                                            <h3>{{ $row->title }}</h3>
                                            <div class="announcement-badges">
                                                <span class="pill">{{ $row->type === 'institution' ? 'Institusi' : 'Platform' }}</span>
                                                <span class="pill">{{ $row->status === 'published' ? 'Published' : 'Draft' }}</span>
                                            </div>
                                        </div>

                                        <div class="announcement-item-meta">
                                            <span class="muted">
                                                {{ $row->published_at ? \Illuminate\Support\Carbon::parse($row->published_at)->format('d M Y, H:i') : 'Belum diterbitkan' }}
                                            </span>
                                            <span class="muted">Audiens: {{ ucfirst($row->audience) }}</span>
                                        </div>

                                        <p class="announcement-item-summary">{{ Str::limit($row->body, 180) }}</p>

                                        <div class="announcement-actions">
                                            <a class="btn secondary" href="/modul/pengumuman/{{ $row->id }}">Detail</a>

                                            @if($canManageAnnouncement && $row->status === 'draft')
                                                <form method="post" action="/modul/pengumuman/{{ $row->id }}/publish">
                                                    @csrf
                                                    <button class="btn">Terbitkan</button>
                                                </form>
                                            @endif

                                            @if($canManageAnnouncement)
                                                <details>
                                                    <summary class="btn secondary">Edit</summary>
                                                    <form class="announcement-form" data-announcement-form method="post" enctype="multipart/form-data" action="/modul/pengumuman/{{ $row->id }}">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="announcement-form-grid">
                                                            <div class="announcement-form-field announcement-form-field-wide">
                                                                <label>Judul</label>
                                                                <div class="announcement-character-field">
                                                                    <input data-announcement-title name="title" value="{{ $row->title }}" required maxlength="120">
                                                                    <small class="announcement-character-counter" data-title-counter aria-live="polite">{{ mb_strlen($row->title) }}/120</small>
                                                                </div>
                                                            </div>

                                                            <div class="announcement-form-field">
                                                                <label>Audiens</label>
                                                                <select name="audience" required>
                                                                    <option value="all" @selected($row->audience === 'all')>Semua pengguna</option>
                                                                    <option value="pelajar" @selected($row->audience === 'pelajar')>Pelajar</option>
                                                                    <option value="institusi" @selected($row->audience === 'institusi')>Institusi</option>
                                                                </select>
                                                            </div>

                                                            <div class="announcement-form-field announcement-form-field-wide">
                                                                <label>Isi pengumuman</label>
                                                                <textarea data-announcement-body name="body" rows="4" required>{{ $row->body }}</textarea>
                                                                <small class="announcement-body-counter" data-body-counter aria-live="polite">{{ mb_strlen($row->body) }} karakter</small>
                                                            </div>

                                                            <div class="announcement-form-field announcement-form-field-wide">
                                                                <label>Gambar banner</label>
                                                                <div class="announcement-upload" data-announcement-upload>
                                                                    <label class="announcement-dropzone" data-dropzone>
                                                                        <span class="announcement-dropzone-copy">
                                                                            <strong>Tarik gambar ke sini</strong>
                                                                            <small>atau klik untuk memilih · JPG, PNG, WebP · maks. 2 MB</small>
                                                                        </span>
                                                                        <span class="btn secondary">Pilih gambar</span>
                                                                        <input class="announcement-file-input" type="file" name="image" accept="image/jpeg,image/png,image/webp" data-image-input>
                                                                    </label>

                                                                    <div class="announcement-file-info" data-file-info hidden>
                                                                        <div>
                                                                            <span class="announcement-file-name" data-file-name></span>
                                                                            <small data-file-size></small>
                                                                        </div>
                                                                        <button class="btn secondary announcement-file-clear" type="button" data-clear-image>Hapus pilihan</button>
                                                                    </div>

                                                                    @if($row->image_path)
                                                                        <label style="margin: 0; font-weight: 500">
                                                                            <input type="checkbox" name="remove_image" value="1" data-remove-image style="display: inline; width: auto; margin: 0 6px 0 0">
                                                                            Hapus gambar saat ini saat menyimpan
                                                                        </label>
                                                                    @endif

                                                                    <small class="announcement-upload-error" data-upload-error role="alert" hidden></small>

                                                                    <div class="announcement-preview-layout">
                                                                        <div class="announcement-preview" data-existing-preview @if(!$hasRowImage) hidden @endif>
                                                                            @if($hasRowImage)
                                                                                <img class="announcement-existing-image" src="{{ asset('storage/' . $row->image_path) }}" alt="Banner saat ini">
                                                                            @endif
                                                                        </div>

                                                                        <div class="announcement-live-preview" data-live-preview>
                                                                            <img
                                                                                data-preview-image
                                                                                @if(!$hasRowImage) hidden @endif
                                                                                @if($hasRowImage) src="{{ asset('storage/' . $row->image_path) }}" @endif
                                                                                alt=""
                                                                            >
                                                                            <div class="announcement-live-preview-scrim"></div>
                                                                            <div class="announcement-live-preview-content">
                                                                                <span class="announcement-live-preview-label">Pratinjau banner</span>
                                                                                <h4 data-preview-title>{{ $row->title }}</h4>
                                                                                <p data-preview-body>{{ \Illuminate\Support\Str::limit($row->body, 120) }}</p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="announcement-form-actions">
                                                            <button class="btn">Simpan Perubahan</button>
                                                            <button class="btn secondary" type="button" onclick="this.closest('details').open = false">Batal</button>
                                                        </div>
                                                    </form>
                                                </details>
                                            @endif

                                            @if($canDeleteAnnouncement)
                                                <form method="post" action="/modul/pengumuman/{{ $row->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn secondary">Hapus</button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </section>
            @endif

            @if($canCreate)
                <script>
                    (() => {
                        const panel = document.getElementById('announcement-create');
                        const toggle = document.getElementById('announcement-create-toggle');
                        const cancel = document.getElementById('announcement-create-cancel');
                        if (!panel || !toggle) return;

                        const setOpen = (open) => {
                            panel.hidden = !open;
                            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                            if (open) {
                                panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            }
                        };

                        window.closeAnnouncementCreate = () => {
                            setOpen(false);
                            if (window.location.hash === '#announcement-create') {
                                window.history.replaceState(null, '', window.location.pathname + window.location.search);
                            }
                        };

                        toggle.addEventListener('click', () => {
                            const open = panel.hidden;
                            setOpen(open);
                            window.history.replaceState(
                                null,
                                '',
                                open ? '#announcement-create' : window.location.pathname + window.location.search
                            );
                        });

                        cancel?.addEventListener('click', window.closeAnnouncementCreate);

                        const openFromHash = () => {
                            if (window.location.hash === '#announcement-create') {
                                setOpen(true);
                            }
                        };

                        setOpen(panel.dataset.open === 'true' || window.location.hash === '#announcement-create');
                        window.addEventListener('hashchange', openFromHash);
                    })();

                    (() => {
                        document.querySelectorAll('[data-announcement-form]').forEach((form) => {
                            const title = form.querySelector('[data-announcement-title]');
                            const body = form.querySelector('[data-announcement-body]');

                            const updatePreview = () => {
                                const titleCounter = form.querySelector('[data-title-counter]');
                                const bodyCounter = form.querySelector('[data-body-counter]');
                                if (titleCounter) titleCounter.textContent = `${title.value.length}/120`;
                                if (bodyCounter) bodyCounter.textContent = `${body.value.length} karakter`;

                                const titlePreview = form.querySelector('[data-preview-title]');
                                const bodyPreview = form.querySelector('[data-preview-body]');
                                if (titlePreview) titlePreview.textContent = title.value.trim() || 'Judul pengumuman';
                                if (bodyPreview) {
                                    const summary = body.value.trim().replace(/\s+/g, ' ');
                                    bodyPreview.textContent = summary
                                        ? `${summary.slice(0, 120)}${summary.length > 120 ? '…' : ''}`
                                        : 'Ringkasan isi pengumuman akan tampil di sini.';
                                }
                            };

                            title?.addEventListener('input', updatePreview);
                            body?.addEventListener('input', updatePreview);
                            updatePreview();

                            const zone = form.querySelector('[data-dropzone]');
                            const input = form.querySelector('[data-image-input]');
                            const info = form.querySelector('[data-file-info]');
                            const image = form.querySelector('[data-preview-image]');
                            const existing = form.querySelector('.announcement-existing-image');
                            const error = form.querySelector('[data-upload-error]');
                            let previewUrl = null;

                            const clearSelection = () => {
                                if (previewUrl) URL.revokeObjectURL(previewUrl);
                                previewUrl = null;
                                input.value = '';
                                info.hidden = true;
                                error.hidden = true;

                                if (existing) {
                                    image.src = existing.src;
                                    image.hidden = false;
                                } else {
                                    image.removeAttribute('src');
                                    image.hidden = true;
                                }
                            };

                            const selectFile = (file) => {
                                if (!file) return;

                                const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
                                if (!allowedTypes.includes(file.type) || file.size > 2 * 1024 * 1024) {
                                    clearSelection();
                                    error.textContent = !allowedTypes.includes(file.type)
                                        ? 'Pilih gambar JPG, PNG, atau WebP.'
                                        : 'Ukuran gambar maksimal 2 MB.';
                                    error.hidden = false;
                                    return;
                                }

                                if (previewUrl) URL.revokeObjectURL(previewUrl);
                                previewUrl = URL.createObjectURL(file);
                                form.querySelector('[data-file-name]').textContent = file.name;
                                form.querySelector('[data-file-size]').textContent = `${(file.size / 1024).toFixed(0)} KB`;
                                info.hidden = false;
                                error.hidden = true;
                                image.src = previewUrl;
                                image.hidden = false;

                                const remove = form.querySelector('[data-remove-image]');
                                if (remove) remove.checked = false;
                            };

                            input?.addEventListener('change', () => selectFile(input.files[0]));
                            form.querySelector('[data-clear-image]')?.addEventListener('click', clearSelection);

                            ['dragenter', 'dragover'].forEach((name) => {
                                zone?.addEventListener(name, (event) => {
                                    event.preventDefault();
                                    zone.classList.add('is-dragging');
                                });
                            });

                            ['dragleave', 'dragend'].forEach((name) => {
                                zone?.addEventListener(name, () => zone.classList.remove('is-dragging'));
                            });

                            zone?.addEventListener('drop', (event) => {
                                event.preventDefault();
                                zone.classList.remove('is-dragging');
                                const file = event.dataTransfer.files[0];
                                if (!file) return;

                                const transfer = new DataTransfer();
                                transfer.items.add(file);
                                input.files = transfer.files;
                                selectFile(file);
                            });

                            form.querySelector('[data-remove-image]')?.addEventListener('change', (event) => {
                                if (event.target.checked && !previewUrl) {
                                    image.hidden = true;
                                } else if (!previewUrl && existing) {
                                    image.hidden = false;
                                }
                            });
                        });
                    })();
                </script>
            @endif
        </div>
    @elseif($module === 'laporan')
        <style>
            /* =========================================================
               Laporan Konten Module Styles
            ========================================================= */
            .report-page {
                --report-border: #dbe5f1;
                --report-muted: #5d7189;
            }

            .report-page .report-header {
                display: flex;
                align-items: flex-end;
                justify-content: space-between;
                gap: 18px;
                margin-bottom: 22px;
            }

            .report-page .report-header h1 {
                margin: 8px 0;
            }

            .report-page .report-muted {
                color: var(--report-muted);
            }

            .report-page .report-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
                gap: 16px;
            }

            .report-page .report-actions {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                align-items: end;
            }

            .report-page .report-stats {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(145px, 1fr));
                gap: 12px;
                margin: 18px 0;
            }

            .report-page .report-stat {
                border: 1px solid var(--report-border);
                border-radius: 12px;
                padding: 14px 16px;
                background: #fff;
            }

            .report-page .report-stat strong {
                display: block;
                font-size: 1.35rem;
                margin-top: 4px;
            }

            .report-page .report-badge {
                display: inline-flex;
                border-radius: 999px;
                padding: 4px 10px;
                font-size: .82rem;
                font-weight: 700;
                white-space: nowrap;
                background: #eef2f7;
                color: #334155;
            }

            .report-page .report-badge.pending {
                background: #fff7d6;
                color: #805b00;
            }

            .report-page .report-badge.under_review {
                background: #dceeff;
                color: #17528a;
            }

            .report-page .report-badge.resolved {
                background: #dcfce7;
                color: #166534;
            }

            .report-page .report-badge.dismissed {
                background: #fee2e2;
                color: #991b1b;
            }

            .report-page .report-detail-row > td {
                padding: 0 12px 16px;
                background: #f8fafc;
            }

            .report-page .report-panel {
                border: 1px solid var(--report-border);
                border-radius: 12px;
                padding: 20px;
                background: #fff;
            }

            .report-page .report-detail-grid {
                display: grid;
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
                gap: 24px;
            }

            .report-page .report-detail-column {
                min-width: 0;
            }

            .report-page .report-detail-column h3 {
                margin: 8px 0 12px;
            }

            .report-page .report-summary {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
                margin: 14px 0;
            }

            .report-page .report-summary > div {
                padding: 12px;
                border-radius: 10px;
                background: #f8fafc;
            }

            .report-page .report-panel form {
                margin: 16px 0;
                padding-top: 14px;
                border-top: 1px solid var(--report-border);
            }

            .report-page .report-panel form label {
                display: block;
                margin: 8px 0 4px;
            }

            .report-page .report-panel form textarea {
                min-height: 84px;
            }

            .report-page .report-timeline {
                border-left: 2px solid var(--report-border);
                padding-left: 16px;
                margin: 10px 0;
            }

            .report-page .report-event {
                position: relative;
                margin: 0 0 18px;
            }

            .report-page .report-event:before {
                content: "";
                position: absolute;
                width: 8px;
                height: 8px;
                border-radius: 50%;
                background: #3170b7;
                left: -21px;
                top: 6px;
            }

            .report-page .report-event time {
                display: block;
                color: var(--report-muted);
                font-size: .88rem;
                margin: 3px 0;
            }

            .report-page .report-filter {
                display: flex;
                flex-wrap: wrap;
                gap: 12px;
                align-items: end;
            }

            .report-page .report-filter > div {
                min-width: 170px;
            }

            .report-page .report-error {
                color: #b42318;
            }

            .report-page textarea {
                min-height: 90px;
            }

            .report-page [hidden] {
                display: none !important;
            }

            @media (max-width: 760px) {
                .report-page .report-detail-grid,
                .report-page .report-summary {
                    grid-template-columns: 1fr;
                }

                .report-page .report-detail-row > td {
                    padding: 0 4px 12px;
                }
            }
        </style>

        @php
            $isAdmin = auth()->user()->isAdmin();
            $statusOptions = [
                'pending' => 'Pending',
                'under_review' => 'Under Review',
                'resolved' => 'Resolved',
                'dismissed' => 'Dismissed',
            ];
            $categoryOptions = [
                'inappropriate' => 'Konten tidak pantas',
                'spam' => 'Spam',
                'plagiarism' => 'Plagiarisme',
                'misleading' => 'Informasi menyesatkan',
                'other' => 'Lainnya',
            ];
            $priorityOptions = [
                'low' => 'Low',
                'medium' => 'Medium',
                'high' => 'High',
                'critical' => 'Critical',
            ];
            $contentTypeOptions = [
                'course' => 'Kursus',
                'bootcamp' => 'Bootcamp',
                'material' => 'Materi',
                'announcement' => 'Pengumuman',
            ];
        @endphp

        <div class="report-page">
            <div class="report-header">
                <div>
                    <a href="/dashboard">← Dashboard</a>
                    <h1>Laporan konten</h1>
                    <p class="report-muted">
                        {{ $isAdmin ? 'Antrean laporan untuk ditinjau dan ditindaklanjuti.' : 'Buat laporan dan pantau tindak lanjut dari Admin.' }}
                    </p>
                </div>
            </div>

            @if(session('success'))
                <div class="card" role="status">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="card report-error">
                    <strong>Periksa kembali isian:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(!$isAdmin)
                <div class="card">
                    <h2>Tambah laporan konten</h2>
                    <form method="post" action="/modul/laporan" class="report-grid">
                        @csrf
                        <div>
                            <label for="report-content-type">Jenis konten</label>
                            <select id="report-content-type" name="content_type" required>
                                <option value="">Pilih jenis konten</option>
                                @foreach($contentTypeOptions as $type => $label)
                                    <option value="{{ $type }}" @selected(old('content_type', 'course') === $type)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="report-content-id">Konten</label>
                            <select id="report-content-id" name="content_id" required>
                                <option value="">Pilih judul konten</option>
                            </select>
                        </div>

                        <div>
                            <label for="report-category">Kategori laporan</label>
                            <select id="report-category" name="category" required>
                                <option value="">Pilih kategori</option>
                                @foreach($categoryOptions as $category => $label)
                                    <option value="{{ $category }}" @selected(old('category') === $category)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="report-description">Deskripsi</label>
                            <textarea id="report-description" name="description" maxlength="5000" required>{{ old('description') }}</textarea>
                        </div>

                        <div class="report-actions">
                            <button class="btn" type="submit">Kirim Laporan</button>
                        </div>
                    </form>

                    <script type="application/json" id="report-content-options">@json($reportContentOptions)</script>
                    <script>
                        (() => {
                            const types = document.getElementById('report-content-type');
                            const contents = document.getElementById('report-content-id');
                            const source = JSON.parse(document.getElementById('report-content-options').textContent);
                            const previousId = @json((string) old('content_id', ''));

                            const fillContents = (selectedId = '') => {
                                contents.replaceChildren(new Option('Pilih judul konten', ''));
                                (source[types.value] || []).forEach((item) => {
                                    const option = new Option(item.title, item.id);
                                    option.selected = String(item.id) === String(selectedId);
                                    contents.add(option);
                                });
                                if (contents.options.length === 1) {
                                    contents.options[0].text = 'Tidak ada konten tersedia';
                                }
                            };

                            types.addEventListener('change', () => fillContents());
                            fillContents(previousId);
                        })();
                    </script>
                </div>
            @else
                <div class="report-stats">
                    @foreach($statusOptions as $status => $label)
                        <div class="report-stat">
                            <span>{{ $label }}</span>
                            <strong>{{ $reportStats[$status] ?? 0 }}</strong>
                        </div>
                    @endforeach
                </div>

                <div class="card">
                    <form method="get" action="/modul/laporan" class="report-filter">
                        <div>
                            <label for="filter-status">Status</label>
                            <select id="filter-status" name="status">
                                <option value="">Semua status</option>
                                @foreach($statusOptions as $value => $label)
                                    <option value="{{ $value }}" @selected(($reportFilters['status'] ?? '') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="filter-category">Kategori</label>
                            <select id="filter-category" name="category">
                                <option value="">Semua kategori</option>
                                @foreach($categoryOptions as $value => $label)
                                    <option value="{{ $value }}" @selected(($reportFilters['category'] ?? '') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="filter-priority">Prioritas</label>
                            <select id="filter-priority" name="priority">
                                <option value="">Semua prioritas</option>
                                @foreach($priorityOptions as $value => $label)
                                    <option value="{{ $value }}" @selected(($reportFilters['priority'] ?? '') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <button class="btn" type="submit">Filter</button>
                        <a class="btn secondary" href="/modul/laporan">Reset</a>
                    </form>
                </div>
            @endif

            <div class="card">
                <h2>{{ $isAdmin ? 'Antrean Laporan' : 'Laporan Saya' }}</h2>

                @if($rows->isEmpty())
                    <p class="report-muted">{{ $isAdmin ? 'Belum ada laporan yang masuk.' : 'Anda belum mengirim laporan.' }}</p>
                @else
                    <div style="overflow: auto">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    @if($isAdmin)
                                        <th>Pelapor</th>
                                    @endif
                                    <th>Konten</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Prioritas</th>
                                    <th>Dibuat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rows as $row)
                                    @php
                                        $statusLabel = $statusOptions[$row->status] ?? ucfirst(str_replace('_', ' ', $row->status));
                                        $contentTitle = $reportContentTitles[$row->id] ?? null;
                                    @endphp

                                    <tr>
                                        <td>#{{ $row->id }}</td>

                                        @if($isAdmin)
                                            <td>{{ $row->reporter?->name ?? 'Pengguna #' . $row->user_id }}</td>
                                        @endif

                                        <td>
                                            {{ ucfirst($row->content_type) }} #{{ $row->content_id }}
                                            @if($contentTitle)
                                                — {{ $contentTitle }}
                                            @endif
                                        </td>

                                        <td>{{ $row->category }}</td>
                                        <td><span class="report-badge {{ $row->status }}">{{ $statusLabel }}</span></td>
                                        <td>{{ ucfirst($row->priority ?? 'medium') }}</td>
                                        <td>{{ $row->created_at?->format('d M Y H:i') }}</td>
                                        <td>
                                            <button
                                                type="button"
                                                class="btn secondary"
                                                data-report-toggle="report-detail-{{ $row->id }}"
                                                aria-expanded="false"
                                                aria-controls="report-detail-{{ $row->id }}"
                                            >
                                                {{ $isAdmin ? 'Tinjau / Detail' : 'Detail & Riwayat' }}
                                            </button>
                                        </td>
                                    </tr>

                                    <tr id="report-detail-{{ $row->id }}" class="report-detail-row" hidden>
                                        <td colspan="{{ $isAdmin ? 8 : 7 }}">
                                            <div class="report-panel report-detail-grid">
                                                <section class="report-detail-column">
                                                    <p><strong>Deskripsi pelapor</strong><br>{{ $row->description }}</p>

                                                    @if($isAdmin)
                                                        <p>
                                                            <strong>Pelapor:</strong>
                                                            {{ $row->reporter?->name ?? 'Pengguna #' . $row->user_id }}
                                                            ({{ $row->reporter?->email ?? '—' }})
                                                        </p>
                                                    @endif

                                                    <div class="report-summary">
                                                        <div>
                                                            <strong>Status</strong><br>
                                                            <span class="report-badge {{ $row->status }}">{{ $statusLabel }}</span>
                                                        </div>
                                                        <div>
                                                            <strong>Prioritas</strong><br>
                                                            {{ ucfirst($row->priority ?? 'medium') }}
                                                        </div>
                                                    </div>

                                                    @if($isAdmin)
                                                        @if(in_array($row->status, ['pending', 'under_review'], true))
                                                            <form method="post" action="/admin/laporan/{{ $row->id }}">
                                                                @csrf
                                                                @method('PATCH')
                                                                <h3>Perbarui penanganan</h3>

                                                                <label for="report-status-{{ $row->id }}">Status</label>
                                                                <select id="report-status-{{ $row->id }}" name="status">
                                                                    <option value="pending" @selected($row->status === 'pending')>Pending</option>
                                                                    <option value="under_review" @selected($row->status === 'under_review')>Under Review</option>
                                                                </select>

                                                                <label for="report-priority-{{ $row->id }}">Prioritas</label>
                                                                <select id="report-priority-{{ $row->id }}" name="priority">
                                                                    @foreach($priorityOptions as $value => $label)
                                                                        <option value="{{ $value }}" @selected(($row->priority ?? 'medium') === $value)>{{ $label }}</option>
                                                                    @endforeach
                                                                </select>

                                                                <label for="report-notes-{{ $row->id }}">Catatan penanganan</label>
                                                                <textarea id="report-notes-{{ $row->id }}" name="admin_notes">{{ $row->admin_notes }}</textarea>

                                                                <button class="btn" type="submit">Simpan Perubahan</button>
                                                            </form>

                                                            <form method="post" action="/admin/laporan/{{ $row->id }}/resolve">
                                                                @csrf
                                                                <h3>Selesaikan laporan</h3>
                                                                <label for="report-resolution-{{ $row->id }}">Deskripsi tindak lanjut</label>
                                                                <textarea id="report-resolution-{{ $row->id }}" name="resolution_action" required></textarea>
                                                                <button class="btn" type="submit">Selesaikan (Resolve)</button>
                                                            </form>

                                                            <form method="post" action="/admin/laporan/{{ $row->id }}/dismiss">
                                                                @csrf
                                                                <h3>Tutup laporan</h3>
                                                                <label for="report-dismissal-{{ $row->id }}">Alasan penutupan</label>
                                                                <textarea id="report-dismissal-{{ $row->id }}" name="dismissal_reason" required></textarea>
                                                                <button class="btn secondary" type="submit">Tutup Laporan (Dismiss)</button>
                                                            </form>
                                                        @else
                                                            <p><strong>Catatan Admin:</strong> {{ $row->admin_notes ?: ($row->resolution_note ?? '—') }}</p>
                                                            @if($row->resolution_action)
                                                                <p><strong>Tindak lanjut:</strong> {{ $row->resolution_action }}</p>
                                                            @endif
                                                            @if($row->dismissal_reason)
                                                                <p><strong>Alasan penutupan:</strong> {{ $row->dismissal_reason }}</p>
                                                            @endif
                                                        @endif

                                                        @if($row->handler)
                                                            <p><strong>Ditangani oleh:</strong> {{ $row->handler->name }}</p>
                                                        @endif
                                                    @else
                                                        <p><strong>Catatan Admin:</strong> {{ $row->admin_notes ?: ($row->resolution_note ?? 'Belum ada catatan.') }}</p>
                                                        @if($row->resolution_action)
                                                            <p><strong>Tindak lanjut:</strong> {{ $row->resolution_action }}</p>
                                                        @endif
                                                        @if($row->dismissal_reason)
                                                            <p><strong>Alasan penutupan:</strong> {{ $row->dismissal_reason }}</p>
                                                        @endif
                                                        @if($row->handler)
                                                            <p><strong>Ditangani oleh:</strong> {{ $row->handler->name }}</p>
                                                        @endif
                                                    @endif
                                                </section>

                                                <section class="report-detail-column">
                                                    <h3>Riwayat Penanganan</h3>
                                                    @php
                                                        $history = $row->handling_history ?? [];
                                                        if (is_string($history)) {
                                                            $history = json_decode($history, true) ?? [];
                                                        }
                                                    @endphp

                                                    @if(empty($history))
                                                        <p class="report-muted">Belum ada riwayat tindak lanjut.</p>
                                                    @else
                                                        @php
                                                            $fieldLabels = [
                                                                'admin_notes' => 'Catatan penanganan diperbarui',
                                                                'resolution_action' => 'Tindak lanjut dicatat',
                                                                'dismissal_reason' => 'Alasan penutupan dicatat',
                                                            ];
                                                        @endphp

                                                        <div class="report-timeline">
                                                            @foreach($history as $event)
                                                                @php
                                                                    $eventMessages = [];
                                                                    foreach ($event['changes'] ?? [] as $field => $change) {
                                                                        if ($field === 'status') {
                                                                            $fromValue = $change['from'] ?? null;
                                                                            $toValue = $change['to'] ?? null;
                                                                            $fromLabel = $statusOptions[$fromValue ?? ''] ?? ($fromValue ? ucfirst(str_replace('_', ' ', $fromValue)) : 'Belum ada');
                                                                            $toLabel = $statusOptions[$toValue ?? ''] ?? ($toValue ? ucfirst(str_replace('_', ' ', $toValue)) : '—');
                                                                            $eventMessages[] = "Status diubah dari {$fromLabel} ke {$toLabel}";
                                                                        } elseif ($field === 'priority') {
                                                                            $fromValue = $change['from'] ?? null;
                                                                            $toValue = $change['to'] ?? null;
                                                                            $fromLabel = $priorityOptions[$fromValue ?? ''] ?? ($fromValue ? ucfirst($fromValue) : 'Belum ada');
                                                                            $toLabel = $priorityOptions[$toValue ?? ''] ?? ($toValue ? ucfirst($toValue) : '—');
                                                                            $eventMessages[] = "Prioritas diubah dari {$fromLabel} ke {$toLabel}";
                                                                        } elseif (isset($fieldLabels[$field])) {
                                                                            $eventMessages[] = $fieldLabels[$field];
                                                                        }
                                                                    }

                                                                    if (empty($eventMessages)) {
                                                                        $eventMessages[] = match ($event['action'] ?? '') {
                                                                            'created' => 'Laporan dibuat',
                                                                            'resolved' => 'Laporan diselesaikan',
                                                                            'dismissed' => 'Laporan ditutup',
                                                                            default => 'Riwayat laporan diperbarui',
                                                                        };
                                                                    }

                                                                    $eventDate = !empty($event['at'])
                                                                        ? \Illuminate\Support\Carbon::parse($event['at'])->timezone(config('app.timezone'))->format('d M Y, H:i')
                                                                        : 'Waktu tidak tersedia';
                                                                @endphp

                                                                <div class="report-event">
                                                                    <strong>{{ implode(' · ', $eventMessages) }}</strong>
                                                                    <time>{{ $eventDate }} · Aktor #{{ $event['actor_id'] ?? '—' }}</time>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </section>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <script>
            document.querySelectorAll('[data-report-toggle]').forEach((button) => {
                button.addEventListener('click', () => {
                    const detail = document.getElementById(button.dataset.reportToggle);
                    if (!detail) return;
                    detail.hidden = !detail.hidden;
                    button.setAttribute('aria-expanded', String(!detail.hidden));
                });
            });
        </script>
    @else
        {{-- =========================================================
             Generic CRUD Module View
        ========================================================= --}}
        @php
            $user = auth()->user();
            $isAdmin = $user->isAdmin();
            $isInstitution = $user->isInstitution();
            $isCourseOrBootcamp = in_array($module, ['kursus', 'bootcamp'], true);
            $isMaterial = $module === 'materi';

            $requiredCreateFields = [
                'name', 'title', 'program_id', 'program_type', 'material_id',
                'quiz_id', 'user_id', 'institution_id', 'options', 'correct_option',
                'points', 'rating', 'content_type', 'content_id', 'category',
            ];

            $canInlineEditModule = !in_array($module, ['akun', 'sertifikat', 'pendaftaran', 'bookmark', 'progres', 'laporan'], true)
                && (
                    $isAdmin
                    || in_array($module, ['keterampilan', 'catatan', 'forum', 'komentar', 'ulasan'], true)
                    || ($isInstitution && in_array($module, ['kursus', 'bootcamp', 'kuis', 'soal'], true))
                );

            $canDeleteModule = $isAdmin
                || in_array($module, ['keterampilan', 'catatan', 'forum', 'komentar', 'ulasan', 'bookmark', 'materi'], true)
                || ($isInstitution && in_array($module, ['kursus', 'bootcamp', 'kuis', 'soal'], true));

            // PBI 14, 15, 16 - Modul berhalaman khusus hanya tampil baca di sini; jalur tulis generik ditutup (405).
            $dedicatedModulePage = [
                'sertifikat' => $isAdmin ? ['/admin/sertifikat', 'Penerbitan Sertifikat'] : ['/sertifikat-saya', 'Sertifikat Saya'],
                'catatan' => ['/catatan', 'Catatan Belajar'],
                'bookmark' => ['/bookmark', 'Bookmark Saya'],
            ][$module] ?? null;
            if ($dedicatedModulePage) {
                $canInlineEditModule = false;
                $canDeleteModule = false;
            }
        @endphp

        <p><a href="/dashboard">← Dashboard</a></p>
        <h1>{{ $config['title'] }}</h1>
        @if($dedicatedModulePage)
            <p class="muted">Halaman ini hanya untuk melihat data. Kelola lewat <a href="{{ $dedicatedModulePage[0] }}">{{ $dedicatedModulePage[1] }}</a>.</p>
        @endif

        @if($canCreate)
            <div class="card">
                <h2>Tambah {{ strtolower($config['title']) }}</h2>
                <form method="post" action="/modul/{{ $module }}" @if($isMaterial) enctype="multipart/form-data" @endif>
                    @csrf
                    <div>
                        @foreach($config['fields'] as $field => $label)
                            @if(!($field === 'institution_id' && $isInstitution))
                                <div>
                                    <label>{{ $label }}</label>

                                    @if($field === 'category_id')
                                        <select name="category_id">
                                            <option value="">Tanpa kategori</option>
                                            @foreach($categories as $category)
                                                @if(($category->status ?? 'active') === 'active')
                                                    <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>
                                                        {{ $category->name }}
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>
                                    @elseif($field === 'institution_id' && $isAdmin && isset($institutionsList) && $institutionsList->isNotEmpty())
                                        <select name="institution_id" required>
                                            <option value="">Pilih institusi</option>
                                            @foreach($institutionsList as $inst)
                                                <option value="{{ $inst->id }}" @selected((string) old('institution_id') === (string) $inst->id)>
                                                    #{{ $inst->id }} — {{ $inst->name }} ({{ ucfirst($inst->verification_status) }})
                                                </option>
                                            @endforeach
                                        </select>
                                    @elseif($field === 'status' && $isCourseOrBootcamp)
                                        <select name="status">
                                            <option value="published" @selected(old('status', 'published') === 'published')>Sedang berjalan (Published)</option>
                                            <option value="draft" @selected(old('status') === 'draft')>Draft</option>
                                            <option value="archived" @selected(old('status') === 'archived')>Archived</option>
                                        </select>
                                    @elseif($field === 'program_type' && $isMaterial)
                                        <select name="program_type" required>
                                            <option value="course" @selected(old('program_type') === 'course')>Kursus</option>
                                            <option value="bootcamp" @selected(old('program_type') === 'bootcamp')>Bootcamp</option>
                                        </select>
                                    @elseif($field === 'attachment' && $isMaterial)
                                        <input type="file" name="attachment" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.txt,.csv,.mp4,.webm,.mov,.m4v">
                                        <small class="muted">PDF, Office, ZIP, atau video; maksimum 50 MB.</small>
                                    @elseif($field === 'source_url' && $isMaterial)
                                        <input type="url" name="source_url" value="{{ old('source_url') }}" placeholder="https://...">
                                    @elseif($field === 'position' && $isMaterial)
                                        <input type="number" min="0" name="position" value="{{ old('position', 0) }}">
                                    @elseif(in_array($field, ['body', 'description', 'prompt'], true))
                                        <textarea name="{{ $field }}" rows="3" @required($field === 'prompt')>{{ old($field) }}</textarea>
                                    @else
                                        <input name="{{ $field }}" value="{{ old($field) }}" @required(in_array($field, $requiredCreateFields, true))>
                                    @endif
                                </div>
                            @endif
                        @endforeach

                        @if($isMaterial)
                            <div>
                                <label>Minggu / modul ke</label>
                                <input type="number" min="1" name="section_number" value="{{ old('section_number', 1) }}">
                            </div>
                            <div>
                                <label>Nama minggu / modul</label>
                                <input name="section_title" value="{{ old('section_title') }}" placeholder="Contoh: Minggu 1 — Pengenalan">
                            </div>
                            <div>
                                <label>Unggah dokumen (PDF, DOCX, PPTX, XLSX, ZIP)</label>
                                <input type="file" name="attachment" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.txt,.csv,.mp4,.webm,.mov,.m4v">
                            </div>
                            <div>
                                <label>Unggah video (MP4, WEBM, MOV)</label>
                                <input type="file" name="video" accept=".mp4,.webm,.mov,.m4v,.mkv,.avi">
                            </div>
                            <div>
                                <label>Tautan video / sumber (opsional)</label>
                                <input type="url" name="source_url" value="{{ old('source_url') }}" placeholder="https://...">
                            </div>
                        @endif
                    </div>

                    <button class="btn">Simpan</button>
                </form>
            </div>
        @endif

        <div class="card">
            <h2>Daftar data</h2>

            @if($rows->isEmpty())
                <p class="muted">Belum ada data.</p>
            @else
                <div style="overflow: auto">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                @foreach($config['fields'] as $field => $label)
                                    <th>{{ $label }}</th>
                                @endforeach
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rows as $row)
                                <tr>
                                    <td>{{ $row->id }}</td>

                                    @foreach(array_keys($config['fields']) as $field)
                                        <td>
                                            @php
                                                $value = $field === 'attachment' ? ($row->file_name ?? '') : ($row->$field ?? '');
                                            @endphp

                                            @if($field === 'attachment' && ($row->file_path ?? null))
                                                <a href="{{ route('material.file', $row->id) }}">{{ $row->file_name ?? 'Unduh berkas' }}</a>
                                            @elseif($field === 'source_url' && $value)
                                                <a href="{{ $value }}" target="_blank" rel="noopener">Buka tautan</a>
                                            @elseif($field === 'verification_code' && $value)
                                                <a href="{{ route('certificate.verify', $value) }}">{{ $value }}</a>
                                            @elseif(is_array($value) || is_object($value))
                                                {{ json_encode($value) }}
                                            @else
                                                {{ Str::limit((string) $value, 160) }}
                                            @endif
                                        </td>
                                    @endforeach

                                    <td class="actions">
                                        @if($module === 'bootcamp')
                                            <a class="btn secondary" href="{{ route('bootcamp.show', $row->id) }}">Buka LMS</a>
                                        @endif

                                        @if($module === 'kursus')
                                            <a class="btn secondary" href="{{ $user->role === 'pelajar' ? url('/kursus/' . $row->id) : route('course.show', $row->id) }}">
                                                Buka LMS
                                            </a>
                                        @endif

                                        @if($isMaterial)
                                            <a class="btn secondary" href="/materi/{{ $row->id }}">Buka Materi</a>
                                        @endif

                                        @if($module === 'institusi' && $isAdmin)
                                            <a class="btn secondary" href="/admin/verifikasi-institusi/{{ $row->id }}">Verifikasi</a>
                                        @endif

                                        @if($module === 'laporan' && $isAdmin)
                                            <form method="post" action="/admin/laporan/{{ $row->id }}/tindak-lanjut">
                                                @csrf
                                                <input type="hidden" name="status" value="resolved">
                                                <input type="hidden" name="resolution_note" value="Ditangani admin">
                                                <button class="btn">Selesaikan</button>
                                            </form>
                                        @endif

                                        @if($module === 'pendaftaran' && $user->role === 'pelajar' && ($row->status ?? null) === 'active')
                                            <form method="post" action="/modul/{{ $module }}/{{ $row->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn secondary">Batalkan</button>
                                            </form>
                                        @endif

                                        @if($module === 'akun' && $isAdmin)
                                            <details>
                                                <summary>Edit akun</summary>
                                                <form method="post" action="/modul/{{ $module }}/{{ $row->id }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <label>Nama</label>
                                                    <input name="name" value="{{ $row->name }}">

                                                    <label>Email</label>
                                                    <input name="email" type="email" value="{{ $row->email }}">

                                                    <label>Peran</label>
                                                    <select name="role">
                                                        <option value="pelajar" @selected($row->role === 'pelajar')>Pelajar</option>
                                                        <option value="institusi" @selected($row->role === 'institusi')>Institusi</option>
                                                        <option value="admin" @selected($row->role === 'admin')>Admin</option>
                                                    </select>

                                                    <button class="btn">Simpan akun</button>
                                                </form>
                                            </details>
                                        @endif

                                        @if($isMaterial && ($isAdmin || $isInstitution))
                                            <details>
                                                <summary>Edit</summary>
                                                <form method="post" action="/modul/materi/{{ $row->id }}" enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')

                                                    <label>Jenis program</label>
                                                    <select name="program_type">
                                                        <option value="course" @selected($row->program_type === 'course')>Kursus</option>
                                                        <option value="bootcamp" @selected($row->program_type === 'bootcamp')>Bootcamp</option>
                                                    </select>

                                                    <label>ID program</label>
                                                    <input name="program_id" value="{{ $row->program_id }}" required>

                                                    <label>Minggu / modul ke</label>
                                                    <input type="number" min="1" name="section_number" value="{{ $row->section_number ?? 1 }}">

                                                    <label>Nama minggu / modul</label>
                                                    <input name="section_title" value="{{ $row->section_title ?? '' }}">

                                                    <label>Judul materi</label>
                                                    <input name="title" value="{{ $row->title }}" required>

                                                    <label>Deskripsi materi</label>
                                                    <textarea name="body" rows="3">{{ $row->body }}</textarea>

                                                    <label>Tautan materi</label>
                                                    <input type="url" name="source_url" value="{{ $row->source_url }}">

                                                    <label>Ganti dokumen (PDF, DOCX, PPTX, dll)</label>
                                                    <input type="file" name="attachment" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.txt,.csv,.mp4,.webm,.mov,.m4v">

                                                    <label>Ganti video (MP4, WEBM, MOV)</label>
                                                    <input type="file" name="video" accept=".mp4,.webm,.mov,.m4v,.mkv,.avi">

                                                    <label>Urutan</label>
                                                    <input type="number" min="0" name="position" value="{{ $row->position }}">

                                                    <button class="btn">Perbarui</button>
                                                </form>
                                            </details>
                                        @elseif($canInlineEditModule)
                                            <details>
                                                <summary>Edit</summary>
                                                <form method="post" action="/modul/{{ $module }}/{{ $row->id }}">
                                                    @csrf
                                                    @method('PUT')

                                                    @foreach($config['fields'] as $field => $label)
                                                        @if(!($field === 'institution_id' && $isInstitution))
                                                            <label>{{ $label }}</label>

                                                            @if($field === 'category_id')
                                                                <select name="category_id">
                                                                    <option value="">Tanpa kategori</option>
                                                                    @foreach($categories as $category)
                                                                        @if(($category->status ?? 'active') === 'active' || (string) ($row->category_id ?? '') === (string) $category->id)
                                                                            <option value="{{ $category->id }}" @selected((string) ($row->category_id ?? '') === (string) $category->id)>
                                                                                {{ $category->name }}@if(($category->status ?? 'active') !== 'active') (nonaktif)@endif
                                                                            </option>
                                                                        @endif
                                                                    @endforeach
                                                                </select>
                                                            @elseif($field === 'institution_id' && $isAdmin && isset($institutionsList) && $institutionsList->isNotEmpty())
                                                                <select name="institution_id" required>
                                                                    @foreach($institutionsList as $inst)
                                                                        <option value="{{ $inst->id }}" @selected((string) ($row->institution_id ?? '') === (string) $inst->id)>
                                                                            #{{ $inst->id }} — {{ $inst->name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            @elseif($field === 'status' && $isCourseOrBootcamp)
                                                                <select name="status">
                                                                    <option value="draft" @selected(($row->status ?? '') === 'draft')>Draft</option>
                                                                    <option value="published" @selected(($row->status ?? '') === 'published')>Sedang berjalan (Published)</option>
                                                                    <option value="archived" @selected(($row->status ?? '') === 'archived')>Archived</option>
                                                                </select>
                                                            @else
                                                                <input
                                                                    name="{{ $field }}"
                                                                    value="{{ is_array($row->$field ?? null) ? implode('|', $row->$field) : ($row->$field ?? '') }}"
                                                                >
                                                            @endif
                                                        @endif
                                                    @endforeach

                                                    <button class="btn">Perbarui</button>
                                                </form>
                                            </details>
                                        @endif

                                        @if($canDeleteModule)
                                            <form method="post" action="/modul/{{ $module }}/{{ $row->id }}" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn secondary">{{ $module === 'sertifikat' ? 'Batalkan' : 'Hapus' }}</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>

                                @if($module === 'kuis' && isset($quizQuestions[$row->id]))
                                    <tr>
                                        <td colspan="100%">
                                            <form method="post" action="/kuis/{{ $row->id }}/kumpulkan">
                                                @csrf
                                                <strong>{{ $row->title }} · Kerjakan kuis</strong>

                                                @foreach($quizQuestions[$row->id] as $q)
                                                    <fieldset>
                                                        <legend>{{ $q->prompt }}</legend>
                                                        @foreach(json_decode($q->options, true) as $index => $option)
                                                            <label style="display: block; font-weight: 400">
                                                                <input
                                                                    type="radio"
                                                                    name="answers[{{ $q->id }}]"
                                                                    value="{{ $index }}"
                                                                    required
                                                                    style="display: inline; width: auto"
                                                                >
                                                                {{ $option }}
                                                            </label>
                                                        @endforeach
                                                    </fieldset>
                                                @endforeach

                                                <button class="btn">Kumpulkan jawaban</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        @if($isCourseOrBootcamp)
            <div class="card">
                <h2>Pendaftaran pelajar</h2>
                <p>Salin ID program dari daftar di atas, lalu gunakan formulir “Daftar program” pada dashboard.</p>
            </div>
        @endif
    @endif
@endsection