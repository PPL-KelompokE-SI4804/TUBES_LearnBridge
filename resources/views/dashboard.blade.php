@extends('layout', ['title' => 'Dashboard · LearnBridge'])

@section('content')
    <style>
        .wrap{max-width:1280px}
        .dash-shell{display:grid;grid-template-columns:268px minmax(0,1fr);gap:24px;align-items:start}
        .dash-shell.is-collapsed{grid-template-columns:minmax(0,1fr)}
        .dash-shell.is-collapsed .dash-sidebar{display:none}
        .dash-sidebar{position:sticky;top:20px;background:#fff;color:#1c2841;border:1px solid #ffffff26;border-radius:20px;padding:0;box-shadow:0 24px 60px #050b1866;max-height:calc(100vh - 40px);overflow:hidden}
        .dash-sidebar-scroll{width:calc(100% - 12px);max-height:calc(100vh - 40px);margin-right:12px;padding:16px;overflow-y:auto;scrollbar-width:thin;scrollbar-color:#aebfd3 transparent;scroll-behavior:smooth;overscroll-behavior-y:auto;-webkit-overflow-scrolling:touch}
        .dash-sidebar-scroll::-webkit-scrollbar{width:6px}
        .dash-sidebar-scroll::-webkit-scrollbar-track{margin:10px 0;background:transparent}
        .dash-sidebar-scroll::-webkit-scrollbar-thumb{border:1px solid transparent;border-radius:999px;background:#b5c5d8;background-clip:padding-box}
        .dash-sidebar-scroll::-webkit-scrollbar-thumb:hover{background:#8198b5;background-clip:padding-box}
        .dash-sidebar-head{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:2px 4px 12px;border-bottom:1px solid #eef2f6;margin-bottom:12px}
        .dash-sidebar-title{margin:0;font-size:.98rem;font-weight:800;color:#15243b}
        .dash-sidebar-close{border:1px solid #dbe4f0;background:#f8fafc;color:#334155;border-radius:8px;padding:4px 9px;cursor:pointer;font-weight:700;font-size:.85rem}
        .dash-nav-group{margin-bottom:12px;padding:10px;border:1.5px solid #cbd9e9;border-radius:14px;background:linear-gradient(145deg,#f0f6fd,#fff 72%);box-shadow:0 6px 16px #17324d12,inset 0 1px 0 #fff}
        .dash-nav-group + .dash-nav-group{margin-top:10px}
        .dash-nav-group:last-child{margin-bottom:0}
        .dash-nav-label{display:flex;align-items:center;gap:8px;padding:0 2px 9px;font-size:.68rem;font-weight:850;letter-spacing:.1em;text-transform:uppercase;color:#60738d}
        .dash-nav-label:before{content:"";width:4px;height:13px;flex:0 0 4px;border-radius:999px;background:#22a99d}
        .dash-nav-list{display:grid;gap:3px}
        .dash-nav-link{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:9px 11px;border-radius:10px;text-decoration:none;color:#1e293b;font-size:.9rem;font-weight:600;transition:background .15s,color .15s}
        .dash-nav-link:hover{background:#eff6ff;color:#164a7b}
        .dash-nav-link.is-active{background:#e9f1fa;color:#164a7b;font-weight:700}
        .dash-nav-badge{padding:2px 8px;border-radius:999px;background:#e9f1fa;color:#164a7b;font-size:.75rem;font-weight:700}
        .dash-topbar{display:flex;align-items:flex-start;justify-content:flex-start;gap:14px;flex-wrap:wrap;margin-bottom:14px}
        .dash-topbar h1{margin:0 0 4px;color:#ffffff}
        .dash-topbar p{margin:0;color:#bfd0e4}
        .announcement-section-head h2{color:#ffffff}
        .dash-menu-btn{border:1px solid #dbe4f0;background:#fff;color:#164a7b;border-radius:10px;padding:8px 13px;cursor:pointer;font:inherit;font-weight:700;font-size:.88rem;box-shadow:0 2px 8px #14345b08}
        .dash-menu-btn[hidden]{display:none}
        .dash-menu-btn:hover{background:#f1f7fd}
        @media(max-width:960px){.dash-shell{grid-template-columns:1fr}.dash-sidebar{position:static;max-height:none;overflow:visible}.dash-sidebar-scroll{width:100%;max-height:none;margin:0;padding:16px;overflow:visible}}
    </style>

    <div class="dash-shell" id="dash-shell">
        <aside class="dash-sidebar" aria-label="Menu Modul LearnBridge">
            <div class="dash-sidebar-scroll">
            <div class="dash-sidebar-head">
                <span class="dash-sidebar-title">Menu LearnBridge</span>
                <button type="button" class="dash-sidebar-close" id="dash-sidebar-close" aria-label="Tutup menu sidebar">×</button>
            </div>

            <div class="dash-nav-group">
                <span class="dash-nav-label">Utama</span>
                <nav class="dash-nav-list">
                    <a class="dash-nav-link is-active" href="/dashboard"><span>Dashboard</span></a>
                </nav>
            </div>

            <div class="dash-nav-group">
                <span class="dash-nav-label">Modul</span>
                <nav class="dash-nav-list">
                    @foreach ($cards->except(['sertifikat', 'bookmark', 'catatan']) as $key => $card)
                        @continue($key === 'materi')
                        <a class="dash-nav-link" href="/modul/{{ $key }}">
                            <span>{{ $card['title'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            @if (auth()->user()->role === 'pelajar')
                <div class="dash-nav-group">
                    <span class="dash-nav-label">Belajar Saya</span>
                    <nav class="dash-nav-list">
                        <a class="dash-nav-link" href="/katalog"><span>Katalog Kursus</span></a>
                        <a class="dash-nav-link" href="/bookmark">
                            <span>Bookmark Saya</span>
                            <span class="dash-nav-badge" data-bookmark-count>{{ \App\Models\Bookmark::countForUser(auth()->id()) }} bookmark</span>
                        </a>
                        <a class="dash-nav-link" href="/catatan"><span>Catatan Belajar</span></a>
                        <a class="dash-nav-link" href="/sertifikat-saya"><span>Sertifikat Saya</span></a>
                    </nav>
                </div>
            @endif

            @if (auth()->user()->isAdmin())
                <div class="dash-nav-group">
                    <span class="dash-nav-label">Administrasi</span>
                    <nav class="dash-nav-list">
                        <a class="dash-nav-link" href="/admin/sertifikat"><span>Penerbitan Sertifikat</span></a>
                        <a class="dash-nav-link" href="/admin/verifikasi-institusi"><span>Verifikasi institusi</span></a>
                        <a class="dash-nav-link" href="/admin/kategori"><span>Kategori</span></a>
                        <a class="dash-nav-link" href="/admin/institusi"><span>Kelola institusi</span></a>
                    </nav>
                </div>
            @endif
            </div>
        </aside>

        <div class="dash-main">
            <div class="dash-topbar">
                <button type="button" class="dash-menu-btn" id="dash-sidebar-toggle" aria-expanded="true" hidden>☰ Menu</button>
                <div>
                    <h1>Dashboard</h1>
                    <p class="muted">Selamat datang di ruang belajar LearnBridge. Pilih modul dari menu sidebar untuk melanjutkan.</p>
                </div>
            </div>

    @if (auth()->user()->role === 'pelajar')
        <div class="card">
            <h2>Program aktif</h2>
            <p class="muted">Kamu sedang mengikuti {{ $currentCourses->count() }} kursus dan {{ $currentBootcamps->count() }} bootcamp.</p>
            <a class="btn" href="/modul/pendaftaran">Kelola &amp; Daftar Program →</a>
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
            border: 1px solid #86abc4;
            box-shadow: 0 6px 18px #07182d30;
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
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            aspect-ratio: 1 / 1;
            padding: 0;
            flex-shrink: 0;
            box-sizing: border-box;
            border: 1px solid #ffffff66;
            border-radius: 50%;
            background: #07182d75;
            color: #fff;
            line-height: 1;
            cursor: pointer;
            backdrop-filter: blur(7px);
        }
        .announcement-nav svg {
            display: block;
            width: 20px;
            height: 20px;
            flex: none;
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
            }
            .announcement-nav svg {
                width: 18px;
                height: 18px;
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
                    <button class="announcement-nav announcement-prev" type="button" aria-label="Pengumuman sebelumnya">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m15 6-6 6 6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <button class="announcement-nav announcement-next" type="button" aria-label="Pengumuman berikutnya">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m9 6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>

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
            min-width: 0;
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
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 92px;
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
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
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
                            <h3 title="{{ $course->title }}">{{ $course->title }}</h3>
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
                            <h3 title="{{ $bootcamp->title }}">{{ $bootcamp->title }}</h3>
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

        (() => {
            const shell = document.getElementById('dash-shell');
            const toggle = document.getElementById('dash-sidebar-toggle');
            const closeBtn = document.getElementById('dash-sidebar-close');
            const setCollapsed = (collapsed) => {
                if (!shell) return;
                shell.classList.toggle('is-collapsed', collapsed);
                if (toggle) {
                    toggle.hidden = !collapsed;
                    toggle.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
                }
            };
            setCollapsed(false);
            toggle?.addEventListener('click', () => setCollapsed(false));
            closeBtn?.addEventListener('click', () => setCollapsed(true));
        })();
    </script>
        </div>
    </div>
@endsection
