@extends('layout', ['title' => 'Dashboard · LearnBridge'])

@section('content')
    <h1>Dashboard</h1>
    <p class="muted">Selamat datang di ruang belajar LearnBridge. Pilih modul untuk melanjutkan.</p>

    @if (auth()->user()->role === 'pelajar')
        <div class="card">
            <h2>Daftar program</h2>
            <form method="post" action="/pendaftaran">
                @csrf
                <label>Jenis program</label>
                <select name="program_type">
                    <option value="course">Kursus</option>
                    <option value="bootcamp">Bootcamp</option>
                </select>

                <label>ID program</label>
                <input name="program_id" type="number" min="1" required>

                <button class="btn">Daftar</button>
            </form>
            <p class="muted">Buka modul Kursus atau Bootcamp untuk melihat ID program yang tersedia.</p>
        </div>
    @endif

    <style>
        .announcement-section {
            margin: 20px 0;
        }
        .announcement-section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }
        .announcement-section-head h2 {
            margin: 0;
        }
        .announcement-slider {
            position: relative;
            height: clamp(280px, 31vw, 360px);
            min-height: 280px;
            overflow: hidden;
            border-radius: 18px;
            background: linear-gradient(120deg, #0b3c75, #176ca4 55%, #48a8c8);
            isolation: isolate;
        }
        .announcement-slide {
            position: absolute;
            inset: 0;
            display: none;
            overflow: hidden;
        }
        .announcement-slide.is-active {
            display: block;
        }
        .announcement-slide-image {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .announcement-slide--fallback {
            background:
                radial-gradient(circle at 82% 20%, #77c9e955 0 2px, transparent 3px),
                radial-gradient(circle at 82% 20%, transparent 0 86px, #ffffff12 87px 89px, transparent 90px),
                linear-gradient(120deg, #0b3470, #126c9f 58%, #48a8c8);
            background-size: 28px 28px, auto, auto;
        }
        .announcement-fallback-icon {
            position: absolute;
            right: 13%;
            top: 13%;
            width: 150px;
            height: 150px;
            color: #ffffff2e;
        }
        .announcement-bottom-scrim {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(90deg, #06172b55 0%, transparent 72%),
                linear-gradient(0deg, #041326ed 0%, #06182bbd 38%, transparent 88%);
        }
        .announcement-slide-content {
            position: absolute;
            z-index: 2;
            left: 0;
            right: 100px;
            bottom: 0;
            padding: 26px 34px 28px;
            color: #fff;
        }
        .announcement-meta {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 9px;
        }
        .announcement-source {
            display: inline-flex;
            padding: 5px 10px;
            border-radius: 999px;
            background: #ffffff24;
            border: 1px solid #ffffff48;
            font-size: .82rem;
            font-weight: 700;
            backdrop-filter: blur(8px);
        }
        .announcement-date {
            font-size: .85rem;
            color: #ffffffd1;
        }
        .announcement-slide-content h2 {
            max-width: 760px;
            margin: 0 0 7px;
            font-size: clamp(1.45rem, 2.8vw, 2.25rem);
            line-height: 1.15;
            color: #fff;
        }
        .announcement-summary {
            max-width: 680px;
            margin: 0 0 13px;
            color: #ffffffdf;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .announcement-read-more {
            color: #fff;
            text-decoration: none;
            font-weight: 700;
            border-bottom: 1px solid #ffffff9c;
            padding-bottom: 2px;
        }
        .announcement-read-more:hover {
            color: #d9f2ff;
        }
        .announcement-nav {
            position: absolute;
            z-index: 3;
            top: 50%;
            transform: translateY(-50%);
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            border: 1px solid #ffffff66;
            border-radius: 50%;
            background: #07182d75;
            color: #fff;
            font-size: 2rem;
            line-height: 1;
            cursor: pointer;
            backdrop-filter: blur(7px);
        }
        .announcement-prev {
            left: 14px;
        }
        .announcement-next {
            right: 14px;
        }
        .announcement-dots {
            position: absolute;
            z-index: 3;
            right: 70px;
            bottom: 30px;
            display: flex;
            align-items: center;
            gap: 7px;
        }
        .announcement-dot {
            width: 9px;
            height: 9px;
            padding: 0;
            border: 0;
            border-radius: 50%;
            background: #ffffff88;
            cursor: pointer;
        }
        .announcement-dot.is-active {
            width: 23px;
            border-radius: 8px;
            background: #fff;
        }
        .announcement-empty {
            height: 280px;
            display: flex;
            align-items: flex-end;
            padding: 28px 34px;
            color: #fff;
            background-image:
                linear-gradient(0deg, #041326ed, #06182b22),
                radial-gradient(circle at 80% 20%, #ffffff30 0 2px, transparent 3px),
                linear-gradient(120deg, #0b3470, #126c9f 58%, #48a8c8);
            background-size: auto, 28px 28px, auto;
        }
        .announcement-empty h3 {
            margin: 0 0 7px;
            color: #fff;
        }
        .announcement-empty p {
            margin: 0 0 12px;
            color: #ffffffd6;
        }
        @media (max-width: 600px) {
            .announcement-section-head {
                align-items: flex-start;
            }
            .announcement-slider {
                height: 320px;
            }
            .announcement-slide-content {
                right: 54px;
                padding: 20px 18px 26px;
            }
            .announcement-prev {
                left: 8px;
            }
            .announcement-next {
                right: 8px;
            }
            .announcement-nav {
                width: 34px;
                height: 34px;
                font-size: 1.6rem;
            }
            .announcement-dots {
                right: 18px;
                bottom: 13px;
            }
            .announcement-fallback-icon {
                width: 110px;
                height: 110px;
                right: 8%;
                top: 8%;
            }
        }
    </style>

    <section class="announcement-section" aria-labelledby="latest-announcements-title">
        <div class="announcement-section-head">
            <h2 id="latest-announcements-title">Pengumuman Terbaru</h2>
            <a class="btn secondary" href="/modul/pengumuman">Lihat Semua Pengumuman →</a>
        </div>

        @if ($latestAnnouncements->isEmpty())
            <div class="announcement-slider announcement-empty">
                <div>
                    <h3>Belum ada pengumuman terbaru</h3>
                    <p>Informasi penting dari institusi dan LearnBridge akan muncul di sini.</p>
                    @if (auth()->user()->isAdmin() || auth()->user()->isInstitution())
                        <a class="btn secondary" href="/modul/pengumuman">Kelola pengumuman</a>
                    @endif
                </div>
            </div>
        @else
            <div class="announcement-slider" id="announcement-slider" aria-roledescription="carousel" aria-label="Pengumuman terbaru">
                @foreach ($latestAnnouncements as $announcement)
                    <article
                        class="announcement-slide {{ $loop->first ? 'is-active' : '' }} {{ $announcement->image_url ? '' : 'announcement-slide--fallback' }}"
                        data-announcement-slide
                        aria-hidden="{{ $loop->first ? 'false' : 'true' }}"
                    >
                        @if ($announcement->image_url)
                            <img class="announcement-slide-image" src="{{ $announcement->image_url }}" alt="Banner {{ $announcement->title }}">
                        @else
                            <svg class="announcement-fallback-icon" viewBox="0 0 100 100" fill="none" aria-hidden="true">
                                <path d="M18 42h16l38-20v56L34 58H18V42Z" stroke="currentColor" stroke-width="5" stroke-linejoin="round"/>
                                <path d="m34 58 8 22h14L46 64M81 38c6 7 6 17 0 24M87 30c11 12 11 29 0 41" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>
                            </svg>
                        @endif

                        <div class="announcement-bottom-scrim" aria-hidden="true"></div>

                        <div class="announcement-slide-content">
                            <div class="announcement-meta">
                                <span class="announcement-source">
                                    {{ $announcement->type === 'institution' ? ($announcement->institution?->name ?? 'Institusi') : 'Platform LearnBridge' }}
                                </span>
                                <time class="announcement-date" datetime="{{ $announcement->published_at?->toISOString() }}">
                                    {{ $announcement->published_at?->format('d M Y, H:i') }}
                                </time>
                            </div>
                            <h2>{{ $announcement->title }}</h2>
                            <p class="announcement-summary">{{ Str::limit($announcement->body, 180) }}</p>
                            <a class="announcement-read-more" href="/modul/pengumuman/{{ $announcement->id }}">Read More →</a>
                        </div>
                    </article>
                @endforeach

                @if ($latestAnnouncements->count() > 1)
                    <button class="announcement-nav announcement-prev" type="button" aria-label="Pengumuman sebelumnya">‹</button>
                    <button class="announcement-nav announcement-next" type="button" aria-label="Pengumuman berikutnya">›</button>

                    <div class="announcement-dots" role="tablist" aria-label="Pilih pengumuman">
                        @foreach ($latestAnnouncements as $announcement)
                            <button
                                class="announcement-dot {{ $loop->first ? 'is-active' : '' }}"
                                type="button"
                                data-announcement-dot="{{ $loop->index }}"
                                aria-label="Pengumuman {{ $loop->iteration }}"
                                aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                            ></button>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif
    </section>

    <script>
        (() => {
            const slider = document.getElementById('announcement-slider');
            if (!slider) return;

            const slides = [...slider.querySelectorAll('[data-announcement-slide]')];
            const dots = [...slider.querySelectorAll('[data-announcement-dot]')];
            if (slides.length < 2) return;

            let active = 0;
            let timer;

            const show = (index) => {
                active = (index + slides.length) % slides.length;
                slides.forEach((slide, i) => {
                    slide.classList.toggle('is-active', i === active);
                    slide.setAttribute('aria-hidden', i === active ? 'false' : 'true');
                });
                dots.forEach((dot, i) => {
                    dot.classList.toggle('is-active', i === active);
                    dot.setAttribute('aria-selected', i === active ? 'true' : 'false');
                });
            };

            const stop = () => window.clearInterval(timer);
            const start = () => {
                stop();
                timer = window.setInterval(() => show(active + 1), 5000);
            };

            slider.querySelector('.announcement-prev')?.addEventListener('click', () => {
                show(active - 1);
                start();
            });
            slider.querySelector('.announcement-next')?.addEventListener('click', () => {
                show(active + 1);
                start();
            });
            dots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    show(Number(dot.dataset.announcementDot));
                    start();
                });
            });

            slider.addEventListener('mouseenter', stop);
            slider.addEventListener('mouseleave', start);
            slider.addEventListener('focusin', stop);
            slider.addEventListener('focusout', start);
            start();
        })();
    </script>

    {{-- LEAR-11: Akses halaman progres belajar --}}
    @if (auth()->user()->role === 'pelajar' && \Illuminate\Support\Facades\Route::has('progress.index'))
        <section aria-labelledby="lear11-dashboard-title" style="background:linear-gradient(120deg,#14243e,#17495a);border-radius:18px;padding:24px;margin:22px 0;color:#fff;">
            <span style="color:#69dfce;font-size:12px;font-weight:700;letter-spacing:1px;">PERJALANAN BELAJAR</span>
            <h2 id="lear11-dashboard-title" style="color:#fff;margin:10px 0;">Pantau progres belajarmu.</h2>
            <p style="color:#d2e4ef;">Lihat perkembangan kursus dan bootcamp yang sedang kamu ikuti.</p>
            <a href="{{ route('progress.index') }}" style="display:inline-block;background:#087f80;color:#fff;padding:12px 18px;border-radius:9px;text-decoration:none;font-weight:700;">Lihat Progres Belajar →</a>
        </section>
    @endif

    <style>
        .lms-overview-section {
            margin-top: 22px;
        }
        .lms-overview-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }
        .lms-overview-head h2 {
            margin: 0 0 4px;
        }
        .lms-overview-head p {
            margin: 0;
        }
        .lms-overview-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }
        .lms-create-panel {
            margin: 0 0 18px;
            padding: 18px;
            border: 1px solid #dbe6f3;
            border-radius: 12px;
            background: #f8fbff;
        }
        .lms-create-panel[hidden] {
            display: none;
        }
        .lms-create-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 12px;
        }
        .lms-create-panel input,
        .lms-create-panel select,
        .lms-create-panel textarea {
            margin: 6px 0 10px;
        }
        .lms-program-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 16px;
        }
        .lms-program-card {
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid #dbe4f0;
            border-radius: 14px;
            background: #fff;
            text-decoration: none;
            color: inherit;
            transition: transform .16s ease, box-shadow .16s ease, border-color .16s ease;
        }
        .lms-program-card:hover {
            transform: translateY(-2px);
            border-color: #93b7dc;
            box-shadow: 0 10px 24px #163b6714;
        }
        .lms-program-banner {
            position: relative;
            padding: 16px 18px 18px;
            color: #fff;
            background: linear-gradient(135deg, #163b67, #2563a8 62%, #3c8ac7);
        }
        .lms-program-banner--bootcamp {
            background: linear-gradient(135deg, #2d2a6e, #47439c 58%, #3382b8);
        }
        .lms-program-pills {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }
        .lms-program-pill {
            display: inline-flex;
            align-items: center;
            padding: 3px 9px;
            border-radius: 999px;
            background: #ffffff24;
            border: 1px solid #ffffff3d;
            color: #fff;
            font-size: .75rem;
            font-weight: 700;
        }
        .lms-program-banner h3 {
            margin: 0;
            font-size: 1.08rem;
            line-height: 1.3;
            color: #fff;
        }
        .lms-program-body {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 16px 18px;
            flex: 1;
        }
        .lms-program-meta {
            margin: 0;
            color: #64748b;
            font-size: .88rem;
        }
        .lms-progress-wrap {
            display: grid;
            gap: 6px;
        }
        .lms-progress-track {
            height: 8px;
            border-radius: 999px;
            background: #e5edf7;
            overflow: hidden;
        }
        .lms-progress-fill {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, #1d67ad, #1faeaa);
        }
        .lms-progress-label {
            display: flex;
            justify-content: space-between;
            font-size: .8rem;
            color: #475569;
            font-weight: 600;
        }
        .lms-program-footer {
            margin-top: auto;
            padding-top: 4px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }
    </style>

    <section class="card lms-overview-section">
        <div class="lms-overview-head">
            <div>
                <h2>Kursus sedang berjalan</h2>
                <p class="muted">
                    {{ auth()->user()->role === 'pelajar'
                        ? 'Lanjutkan kursus yang sedang Anda ikuti.'
                        : 'Menampilkan kursus aktif (published). Gunakan Kelola kursus untuk draft & arsip.' }}
                </p>
            </div>

            @if (auth()->user()->role !== 'pelajar')
                <div class="lms-overview-actions">
                    @if ($canCreateProgram)
                        <button type="button" class="btn" data-toggle-panel="dashboard-create-course" aria-expanded="false">
                            + Tambah Kursus
                        </button>
                    @endif
                    <a class="btn secondary" href="/modul/kursus">Kelola kursus →</a>
                </div>
            @endif
        </div>

        @if (auth()->user()->role !== 'pelajar' && $canCreateProgram)
            <div id="dashboard-create-course" class="lms-create-panel" hidden>
                <h3 style="margin-top:0">Tambah kursus baru</h3>
                <form method="post" action="/modul/kursus">
                    @csrf
                    <div class="lms-create-grid">
                        @if (auth()->user()->isAdmin())
                            <div>
                                <label>Institusi penyelenggara</label>
                                <select name="institution_id" required>
                                    <option value="">Pilih institusi</option>
                                    @foreach ($institutionsList as $inst)
                                        <option value="{{ $inst->id }}">{{ $inst->name }} ({{ ucfirst($inst->verification_status) }})</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div>
                            <label>Judul kursus</label>
                            <input name="title" maxlength="180" required placeholder="Contoh: Dasar Pemrograman Web">
                        </div>

                        <div>
                            <label>Kategori</label>
                            <select name="category_id">
                                <option value="">Tanpa kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label>Status</label>
                            <select name="status">
                                <option value="published">Sedang berjalan (Published)</option>
                                <option value="draft">Draft</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>

                        <div>
                            <label>Nilai lulus</label>
                            <input type="number" name="passing_score" min="0" max="100" value="70">
                        </div>
                    </div>

                    <label>Deskripsi kursus</label>
                    <textarea name="description" rows="2" placeholder="Ringkasan materi dan tujuan pembelajaran"></textarea>

                    <div class="actions">
                        <button class="btn">Simpan Kursus</button>
                        <button type="button" class="btn secondary" data-close-panel="dashboard-create-course">Batal</button>
                    </div>
                </form>
            </div>
        @endif

        @if ($currentCourses->isEmpty())
            <p class="muted">
                {{ auth()->user()->role === 'pelajar'
                    ? 'Belum ada kursus yang sedang berjalan.'
                    : 'Belum ada kursus yang sedang berjalan (published).' }}
            </p>
            @if (auth()->user()->role === 'pelajar')
                <a class="btn secondary" href="/katalog">Jelajahi katalog</a>
            @endif
        @else
            <div class="lms-program-grid">
                @foreach ($currentCourses as $course)
                    <a class="lms-program-card" href="{{ route('course.show', $course->id) }}">
                        <div class="lms-program-banner">
                            <div class="lms-program-pills">
                                <span class="lms-program-pill">Sedang berjalan</span>
                                @if (!empty($course->category_name))
                                    <span class="lms-program-pill">{{ $course->category_name }}</span>
                                @endif
                            </div>
                            <h3>{{ $course->title }}</h3>
                        </div>

                        <div class="lms-program-body">
                            <p class="lms-program-meta">{{ $course->institution_name }}</p>
                            <p class="lms-program-meta">{{ $course->section_count }} modul · {{ $course->material_count }} materi</p>

                            @if (auth()->user()->role === 'pelajar')
                                <div class="lms-progress-wrap">
                                    <div class="lms-progress-track">
                                        <div class="lms-progress-fill" style="width:{{ $course->progress_percent }}%"></div>
                                    </div>
                                    <div class="lms-progress-label">
                                        <span>{{ $course->completed_count }} / {{ $course->material_count }} selesai</span>
                                        <span>{{ $course->progress_percent }}%</span>
                                    </div>
                                </div>
                            @endif

                            <div class="lms-program-footer">
                                <span class="btn secondary">
                                    {{ auth()->user()->role === 'pelajar' ? 'Lanjutkan belajar →' : 'Kelola materi →' }}
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    <section class="card lms-overview-section">
        <div class="lms-overview-head">
            <div>
                <h2>Bootcamp sedang berjalan</h2>
                <p class="muted">
                    {{ auth()->user()->role === 'pelajar'
                        ? 'Akses materi bootcamp secara bertahap per minggu atau modul.'
                        : 'Menampilkan bootcamp aktif (published). Institusi & admin memiliki panel yang sama untuk menambah bootcamp.' }}
                </p>
            </div>

            @if (auth()->user()->role !== 'pelajar')
                <div class="lms-overview-actions">
                    @if ($canCreateProgram)
                        <button type="button" class="btn" data-toggle-panel="dashboard-create-bootcamp" aria-expanded="false">
                            + Tambah Bootcamp
                        </button>
                    @endif
                    <a class="btn secondary" href="/modul/bootcamp">Kelola bootcamp →</a>
                </div>
            @endif
        </div>

        @if (auth()->user()->role === 'institusi' && !$canCreateProgram)
            <p class="muted" style="margin-bottom:14px">
                Akun institusi Anda harus berstatus <strong>approved</strong> oleh admin sebelum dapat menambah atau mengelola materi bootcamp.
            </p>
        @endif

        @if (auth()->user()->role !== 'pelajar' && $canCreateProgram)
            <div id="dashboard-create-bootcamp" class="lms-create-panel" hidden>
                <h3 style="margin-top:0">Tambah bootcamp baru</h3>
                <form method="post" action="/modul/bootcamp">
                    @csrf
                    <div class="lms-create-grid">
                        @if (auth()->user()->isAdmin())
                            <div>
                                <label>Institusi penyelenggara</label>
                                <select name="institution_id" required>
                                    <option value="">Pilih institusi</option>
                                    @foreach ($institutionsList as $inst)
                                        <option value="{{ $inst->id }}">{{ $inst->name }} ({{ ucfirst($inst->verification_status) }})</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div>
                            <label>Judul bootcamp</label>
                            <input name="title" maxlength="180" required placeholder="Contoh: Fullstack Laravel Bootcamp">
                        </div>

                        <div>
                            <label>Kategori</label>
                            <select name="category_id">
                                <option value="">Tanpa kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label>Status</label>
                            <select name="status">
                                <option value="published">Sedang berjalan (Published)</option>
                                <option value="draft">Draft</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>

                        <div>
                            <label>Nilai lulus</label>
                            <input type="number" name="passing_score" min="0" max="100" value="70">
                        </div>
                    </div>

                    <label>Deskripsi bootcamp</label>
                    <textarea name="description" rows="2" placeholder="Ringkasan kurikulum bertahap bootcamp"></textarea>

                    <div class="actions">
                        <button class="btn">Simpan Bootcamp</button>
                        <button type="button" class="btn secondary" data-close-panel="dashboard-create-bootcamp">Batal</button>
                    </div>
                </form>
            </div>
        @endif

        @if ($currentBootcamps->isEmpty())
            <p class="muted">
                {{ auth()->user()->role === 'pelajar'
                    ? 'Belum ada bootcamp yang sedang berjalan. Jelajahi katalog atau daftar ke bootcamp yang tersedia.'
                    : 'Belum ada bootcamp yang sedang berjalan (published).' }}
            </p>
            @if (auth()->user()->role === 'pelajar')
                <a class="btn secondary" href="/katalog">Jelajahi katalog</a>
            @endif
        @else
            <div class="lms-program-grid">
                @foreach ($currentBootcamps as $bootcamp)
                    <a class="lms-program-card" href="{{ route('bootcamp.show', $bootcamp->id) }}">
                        <div class="lms-program-banner lms-program-banner--bootcamp">
                            <div class="lms-program-pills">
                                <span class="lms-program-pill">Sedang berjalan</span>
                                @if (!empty($bootcamp->category_name))
                                    <span class="lms-program-pill">{{ $bootcamp->category_name }}</span>
                                @endif
                            </div>
                            <h3>{{ $bootcamp->title }}</h3>
                        </div>

                        <div class="lms-program-body">
                            <p class="lms-program-meta">{{ $bootcamp->institution_name }}</p>
                            <p class="lms-program-meta">{{ $bootcamp->section_count }} minggu/modul · {{ $bootcamp->material_count }} materi</p>

                            @if (auth()->user()->role === 'pelajar')
                                <div class="lms-progress-wrap">
                                    <div class="lms-progress-track">
                                        <div class="lms-progress-fill" style="width:{{ $bootcamp->progress_percent }}%"></div>
                                    </div>
                                    <div class="lms-progress-label">
                                        <span>{{ $bootcamp->completed_count }} / {{ $bootcamp->material_count }} selesai</span>
                                        <span>{{ $bootcamp->progress_percent }}%</span>
                                    </div>
                                </div>
                            @endif

                            <div class="lms-program-footer">
                                <span class="btn secondary">
                                    {{ auth()->user()->role === 'pelajar' ? 'Buka bootcamp →' : 'Kelola materi →' }}
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    <script>
        (() => {
            document.querySelectorAll('[data-toggle-panel]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const panel = document.getElementById(btn.dataset.togglePanel);
                    if (!panel) return;
                    const willOpen = panel.hidden;
                    panel.hidden = !willOpen;
                    btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                });
            });

            document.querySelectorAll('[data-close-panel]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const panel = document.getElementById(btn.dataset.closePanel);
                    if (!panel) return;
                    panel.hidden = true;
                    const toggle = document.querySelector('[data-toggle-panel="' + btn.dataset.closePanel + '"]');
                    if (toggle) toggle.setAttribute('aria-expanded', 'false');
                });
            });
        })();
    </script>

    {{-- PBI 14, 15, 16: kartu generik sertifikat/bookmark/catatan disembunyikan karena sudah ada kartu khusus (Sertifikat Saya, Penerbitan Sertifikat, Bookmark Saya, Catatan Belajar). Route /modul/... tetap ada. --}}
    <div class="grid" style="margin-top:18px">
        @foreach ($cards->except(['sertifikat', 'bookmark', 'catatan']) as $key => $card)
            @continue($key === 'materi')
            <a class="card" href="/modul/{{ $key }}" style="text-decoration:none;color:inherit">
                <span class="pill">Modul</span>
                <h2>{{ $card['title'] }}</h2>
                <p class="muted">Buka dan kelola {{ strtolower($card['title']) }} LearnBridge.</p>
                <span class="btn secondary">Buka modul →</span>
            </a>
        @endforeach

        @if (auth()->user()->role === 'pelajar')
            <a class="card" href="/katalog" style="text-decoration:none;color:inherit">
                <span class="pill">Modul</span>
                <h2>Katalog Kursus</h2>
                <p class="muted">Jelajahi kursus dan simpan yang diminati ke bookmark.</p>
                <span class="btn secondary">Buka katalog →</span>
            </a>

            <a class="card" href="/bookmark" style="text-decoration:none;color:inherit">
                <span class="pill">Modul</span>
                <span class="pill" data-bookmark-count>{{ \App\Models\Bookmark::countForUser(auth()->id()) }} bookmark</span>
                <h2>Bookmark Saya</h2>
                <p class="muted">Kelola daftar kursus yang Anda simpan.</p>
                <span class="btn secondary">Buka bookmark →</span>
            </a>

            <a class="card" href="/catatan" style="text-decoration:none;color:inherit">
                <span class="pill">Modul</span>
                <h2>Catatan Belajar</h2>
                <p class="muted">Kelola catatan belajar pribadi Anda dari Ruang Belajar.</p>
                <span class="btn secondary">Buka catatan →</span>
            </a>

            <a class="card" href="/sertifikat-saya" style="text-decoration:none;color:inherit">
                <span class="pill">Modul</span>
                <h2>Sertifikat Saya</h2>
                <p class="muted">Lihat, cetak, dan verifikasi sertifikat milik Anda.</p>
                <span class="btn secondary">Buka sertifikat →</span>
            </a>
        @endif

        @if (auth()->user()->isAdmin())
            <a class="card" href="/admin/sertifikat" style="text-decoration:none;color:inherit">
                <span class="pill">Modul</span>
                <h2>Penerbitan Sertifikat</h2>
                <p class="muted">Terbitkan sertifikat dari pendaftaran yang memenuhi syarat dan kelola pencabutan.</p>
                <span class="btn secondary">Buka modul →</span>
            </a>

            <a class="card" href="/admin/verifikasi-institusi" style="text-decoration:none;color:inherit">
                <span class="pill">Modul</span>
                <h2>Verifikasi institusi</h2>
                <p class="muted">Tinjau institusi yang menunggu persetujuan.</p>
                <span class="btn secondary">Buka modul →</span>
            </a>

            <a class="card" href="/admin/kategori" style="text-decoration:none;color:inherit">
                <span class="pill">Modul</span>
                <h2>Kategori</h2>
                <p class="muted">Buka dan kelola kategori LearnBridge.</p>
                <span class="btn secondary">Buka modul →</span>
            </a>

            <a class="card" href="/admin/institusi" style="text-decoration:none;color:inherit">
                <span class="pill">Modul</span>
                <h2>Kelola institusi</h2>
                <p class="muted">Kelola data profil institusi, termasuk pencarian dan status keaktifan.</p>
                <span class="btn secondary">Buka modul →</span>
            </a>
        @endif
    </div>
@endsection
