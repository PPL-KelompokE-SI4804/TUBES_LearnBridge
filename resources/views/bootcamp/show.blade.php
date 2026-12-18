@extends('layout',['title'=>$program->title.' · LearnBridge'])
@section('content')
@php
    $isBootcamp = $programType === 'bootcamp';
    $storeRoute = $isBootcamp ? route('bootcamp.material.store', $program->id) : route('course.material.store', $program->id);
    $initials = collect(preg_split('/\s+/', trim($program->institution_name ?? 'LB')))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
    $extractYoutubeId = function (?string $url): ?string {
        if (!$url) return null;
        if (preg_match('~(?:youtube\.com/watch\?(?:.*&)?v=|youtu\.be/|youtube\.com/embed/)([A-Za-z0-9_-]{11})~', $url, $m)) {
            return $m[1];
        }
        return null;
    };
    $nextSectionNumber = $sections->keys()->max() ? ((int) $sections->keys()->max()) : 1;
@endphp
<style>
.wrap{max-width:1280px}
body.blue-panel-screen .wrap{position:static;z-index:auto}
.lms-topbar,.lms-shell{position:relative;z-index:1}
.lms-topbar{display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;margin-bottom:14px}
.lms-topbar-left{display:flex;align-items:center;gap:14px;flex-wrap:wrap}
.lms-topbar a{color:#8eeedc;font-weight:600;text-decoration:none}
.lms-topbar a:hover{text-decoration:underline}
.lms-menu-btn{border:1px solid #dbe4f0;background:#fff;color:#164a7b;border-radius:10px;padding:8px 13px;cursor:pointer;font:inherit;font-weight:700;font-size:.88rem;box-shadow:0 2px 8px #14345b08}
.lms-menu-btn:hover{background:#f1f7fd}
.lms-menu-btn[hidden]{display:none}
.lms-shell{display:grid;grid-template-columns:290px minmax(0,1fr);gap:22px;align-items:start}
.lms-shell.is-sidebar-collapsed{grid-template-columns:minmax(0,1fr)}
.lms-shell.is-sidebar-collapsed .lms-sidebar{display:none}
.lms-sidebar{position:sticky;top:18px;background:#fff;color:#1c2841;border:1px solid #ffffff26;border-radius:16px;padding:16px;box-shadow:0 24px 60px #050b1866;max-height:calc(100vh - 36px);overflow:auto}
.lms-sidebar-head{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:12px}
.lms-sidebar-head h2{margin:0;font-size:1.05rem}
.lms-icon-btn{border:1px solid #dbe4f0;background:#f8fafc;color:#334155;border-radius:8px;padding:5px 10px;cursor:pointer;font-weight:700;font-size:.85rem}
.lms-nav-primary{display:flex;align-items:center;justify-content:space-between;padding:9px 12px;margin-bottom:12px;border-radius:10px;background:#e9f1fa;color:#164a7b;font-size:.9rem;font-weight:700;text-decoration:none}
.lms-nav-primary:hover{background:#dce9f8}
.lms-menu-group{border:1px solid #cfe0f5;border-radius:10px;background:#f4f8ff;margin-bottom:10px;overflow:hidden;transition:border-color .15s,box-shadow .15s}
.lms-menu-group summary{list-style:none;cursor:pointer;padding:10px 12px;font-weight:700;font-size:.82rem;letter-spacing:.02em;text-transform:uppercase;color:#163b67;display:flex;align-items:center;justify-content:space-between;gap:8px;background:#eaf2fe;transition:background .15s,color .15s}
.lms-menu-group.is-active{border-color:#1d67ad;box-shadow:0 0 0 2px #1d67ad2e}
.lms-menu-group.is-active summary{background:#1d67ad;color:#fff}
.lms-menu-group summary::-webkit-details-marker{display:none}
.lms-menu-items{display:grid;background:#fff;border-top:1px solid #dbe7f6}
.lms-menu-item{display:flex;align-items:flex-start;gap:9px;padding:9px 12px;text-decoration:none;color:#1e293b;font-size:.87rem;border-top:1px solid #f8fafc;border-left:3px solid transparent;transition:background .15s,color .15s}
.lms-menu-item:hover{background:#f1f7fd}
.lms-menu-item.is-active{background:#e9f1fa;color:#164a7b;font-weight:700;border-left-color:#1d67ad}
.lms-menu-item.is-locked{color:#94a3b8}
.lms-status-dot{flex:0 0 18px;width:18px;height:18px;border-radius:50%;display:grid;place-items:center;font-size:.72rem;font-weight:800;margin-top:1px}
.lms-status-dot.done{background:#dcfce7;color:#15803d;border:1px solid #86efac}
.lms-status-dot.open{border:1.8px solid #94a3b8;color:#64748b}
.lms-status-dot.locked{background:#f1f5f9;color:#64748b;border:1px solid #cbd5e1}
.lms-banner{position:relative;overflow:hidden;border-radius:16px;padding:28px;margin-bottom:18px;color:#fff;background:radial-gradient(circle at 86% 18%,#ffffff1a 0 42px,transparent 43px),radial-gradient(circle at 74% 74%,#ffffff12 0 64px,transparent 65px),linear-gradient(135deg,#2a2868,#4b479c 55%,#3b82b8)}
.lms-banner-top{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:12px}
.lms-banner-pills{display:flex;gap:8px;flex-wrap:wrap}
.lms-banner-pill{display:inline-flex;align-items:center;padding:4px 11px;border-radius:999px;background:#ffffff24;border:1px solid #ffffff3d;color:#fff;font-size:.78rem;font-weight:700}
button.lms-banner-pill-btn{font:inherit;font-size:.78rem;font-weight:700;cursor:pointer}
button.lms-banner-pill-btn:hover{background:#ffffff38}
.lms-banner h1{display:inline-block;margin:0 0 12px;padding:8px 16px;border:1.5px solid #ffffff66;border-radius:12px;background:#ffffff12;font-size:clamp(1.45rem,2.4vw,2rem);line-height:1.2;color:#fff}
.lms-banner-desc{margin:0 0 16px;color:#e2e8f0;max-width:780px;line-height:1.55}
.lms-banner-foot{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap}
.lms-banner-foot-left{display:flex;align-items:center;gap:12px;flex-wrap:wrap}
.lms-banner-stats{display:flex;flex-wrap:wrap;gap:8px;justify-content:flex-end;align-items:center}
.lms-banner-stat{display:inline-flex;align-items:center;gap:5px;padding:5px 11px;border-radius:10px;background:#0f172a3d;border:1px solid #ffffff2b;color:#f1f5f9;font-size:.8rem}
.lms-banner-stat strong{color:#fff}
.lms-instructor{display:inline-flex;align-items:center;gap:10px}
.lms-avatar{width:34px;height:34px;border-radius:50%;background:#fff;color:#2a2868;display:grid;place-items:center;font-weight:800;font-size:.82rem}
.lms-participants-panel{margin-bottom:18px}
.lms-participants-panel[hidden]{display:none}
.lms-section-toolbar{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:14px}
.lms-section-card{background:#fff;color:#1c2841;border:1px solid #ffffff26;border-radius:16px;margin-bottom:16px;overflow:hidden;box-shadow:0 24px 60px #050b1866}
.lms-section-card summary.lms-section-head{list-style:none;cursor:pointer;padding:18px 20px;display:flex;align-items:center;justify-content:space-between;gap:12px;background:#fff}
.lms-section-card summary.lms-section-head::-webkit-details-marker{display:none}
.lms-section-title{margin:0;font-size:1.15rem;color:#1e293b}
.lms-section-body{padding:0 20px 18px;border-top:1px solid #f1f5f9}
.lms-material-item{padding:16px 0;border-top:1px solid #e8edf3}
.lms-material-item:first-child{border-top:0}
.lms-material-top{display:flex;justify-content:space-between;align-items:flex-start;gap:14px;flex-wrap:wrap}
.lms-material-badges{display:flex;gap:6px;flex-wrap:wrap;align-items:center;margin-bottom:6px}
.lms-badge-done{background:#dcfce7;color:#166534}.lms-badge-locked{background:#f1f5f9;color:#475569}.lms-badge-media{background:#eef4ff;color:#1e40af}
.lms-media-stack{display:grid;gap:12px;margin:12px 0}
.lms-video-frame{width:min(100%,760px);border-radius:10px;background:#0f172a}
.lms-embed-wrap{position:relative;width:min(100%,760px);aspect-ratio:16/9;border-radius:10px;overflow:hidden;background:#0f172a}
.lms-embed-wrap iframe{position:absolute;inset:0;width:100%;height:100%;border:0}
.lms-pdf-frame{width:100%;height:480px;border:1px solid #dbe4f0;border-radius:10px;margin-top:8px}
.lms-form-panel{color:#1c2841;border:1px solid #ffffff26;border-radius:16px;background:#f8fbff;padding:20px;margin-bottom:18px;box-shadow:0 24px 60px #050b1866}
.lms-form-panel[hidden]{display:none}
.lms-form-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px}
.lms-edit-box{margin-top:12px;padding:14px;border:1px solid #e2e8f0;border-radius:10px;background:#f8fafc}
.lms-right-backdrop{position:fixed;inset:0;z-index:90;background:#050b1885;backdrop-filter:blur(2px)}
.lms-right-backdrop[hidden]{display:none}
.lms-right-drawer{position:fixed;top:0;right:0;z-index:100;width:33.333vw;min-width:340px;max-width:580px;height:100vh;background:#f8fbff;color:#1c2841;border-left:1px solid #dbe4f0;box-shadow:-18px 0 50px #050b1866;display:flex;flex-direction:column}
.lms-right-drawer[hidden]{display:none}
.lms-right-head{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:18px 20px 14px;background:#fff;border-bottom:1px solid #e2e8f0}
.lms-right-head h2{margin:0;font-size:1.05rem;color:#15243b}
.lms-right-search-wrap{padding:14px 20px;background:#fff;border-bottom:1px solid #e2e8f0}
.lms-right-search-wrap input{margin:0}
.lms-right-body{flex:1;overflow-y:auto;padding:18px 20px 28px;display:grid;gap:22px;align-content:start}
.lms-right-group-title{margin:0 0 10px;font-size:.95rem;font-weight:800;color:#163b67;display:flex;align-items:center;justify-content:space-between}
.lms-nav-card-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.lms-program-card{display:flex;flex-direction:column;min-width:0;overflow:hidden;border:1px solid #dbe4f0;border-radius:14px;background:#fff;text-decoration:none;color:inherit;transition:transform .16s ease,box-shadow .16s ease,border-color .16s ease}
.lms-program-card:hover{transform:translateY(-2px);border-color:#93b7dc;box-shadow:0 10px 24px #163b6714}
.lms-program-card.is-current{border-color:#1d67ad;box-shadow:0 0 0 2px #1d67ad33}
.lms-program-card[hidden]{display:none}
.lms-program-banner{position:relative;display:flex;flex-direction:column;justify-content:space-between;min-height:84px;padding:12px 14px 14px;color:#fff;background:linear-gradient(135deg,#163b67,#2563a8 62%,#3c8ac7)}
.lms-program-banner--bootcamp{background:linear-gradient(135deg,#2d2a6e,#47439c 58%,#3382b8)}
.lms-program-pills{display:flex;gap:5px;flex-wrap:wrap;margin-bottom:8px}
.lms-program-pill{display:inline-flex;align-items:center;padding:2px 8px;border-radius:999px;background:#ffffff24;border:1px solid #ffffff3d;color:#fff;font-size:.7rem;font-weight:700}
.lms-program-banner h3{margin:0;font-size:.96rem;line-height:1.3;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.lms-program-body{display:flex;flex-direction:column;gap:6px;padding:12px 14px;flex:1}
.lms-program-meta{margin:0;color:#64748b;font-size:.8rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.lms-progress-wrap{display:grid;gap:4px;margin-top:2px}
.lms-progress-track{height:7px;border-radius:999px;background:#e5edf7;overflow:hidden}
.lms-progress-fill{height:100%;border-radius:999px;background:linear-gradient(90deg,#1d67ad,#1faeaa)}
.lms-progress-label{display:flex;justify-content:space-between;font-size:.74rem;color:#475569;font-weight:600}
@media(max-width:900px){.lms-shell{grid-template-columns:1fr}.lms-sidebar{position:static;max-height:none}}
@media(max-width:760px){.lms-right-drawer{width:100vw;min-width:0;max-width:440px}.lms-nav-card-grid{grid-template-columns:1fr}}
</style>

<div class="lms-topbar">
    <div class="lms-topbar-left">
        <button type="button" class="lms-menu-btn" id="lms-sidebar-toggle" aria-expanded="true" hidden>☰ Menu</button>
        <div class="actions">
            <a href="/dashboard">← Kembali ke dashboard</a>
            <span class="muted">·</span>
            <a href="{{ $isBootcamp ? '/modul/bootcamp' : '/modul/kursus' }}">Daftar {{ $isBootcamp ? 'Bootcamp' : 'Kursus' }}</a>
        </div>
    </div>
    <button type="button" class="lms-menu-btn" id="lms-right-toggle" aria-controls="lms-right-drawer" aria-expanded="false">Kursus &amp; Bootcamp ☰</button>
</div>

<div class="lms-shell" id="lms-shell">
    <aside class="lms-sidebar" aria-label="Course Menu">
        <div class="lms-sidebar-head">
            <h2>Course Menu</h2>
            <button type="button" class="lms-icon-btn" id="lms-sidebar-close" aria-label="Tutup Course Menu">×</button>
        </div>
        <a class="lms-nav-primary" href="#lms-materi-section">
            <span>{{ $isBootcamp ? 'Bootcamp' : 'Course' }}</span>
        </a>
        @if($sections->isEmpty())
            <p class="muted" style="font-size:.88rem">Belum ada minggu atau modul.</p>
        @else
            @foreach($sections as $number => $items)
                <details class="lms-menu-group" open data-lms-menu-section="{{ $number }}">
                    <summary>
                        <span>{{ $number }}. {{ $items->first()->section_title ?: 'Minggu / Modul '.$number }}</span>
                        <span>▾</span>
                    </summary>
                    <div class="lms-menu-items">
                        @foreach($items as $item)
                            <a class="lms-menu-item {{ $item->is_unlocked ? '' : 'is-locked' }}" href="#materi-{{ $item->id }}" data-jump-material="{{ $item->id }}">
                                <span class="lms-status-dot {{ $item->is_completed ? 'done' : ($item->is_unlocked ? 'open' : 'locked') }}">
                                    @if($item->is_completed)✓@elseif(!$item->is_unlocked)🔒@endif
                                </span>
                                <span>{{ $item->title }}</span>
                            </a>
                        @endforeach
                    </div>
                </details>
            @endforeach
        @endif
    </aside>

    <div class="lms-main">
        <header class="lms-banner">
            <div class="lms-banner-top">
                <div class="lms-banner-pills">
                    <span class="lms-banner-pill">{{ $isBootcamp ? 'Bootcamp' : 'Kursus' }}</span>
                    <span class="lms-banner-pill">{{ $program->category_name ?? 'Umum' }}</span>
                    <span class="lms-banner-pill">{{ $program->status === 'published' ? 'Sedang berjalan' : ucfirst($program->status) }}</span>
                </div>
                @if($isOwner)
                    <button type="button" class="lms-banner-pill lms-banner-pill-btn" id="lms-participants-toggle" aria-expanded="false">
                        👥 {{ $participantCount }} Peserta ▾
                    </button>
                @else
                    <span class="lms-banner-pill">👥 {{ $participantCount }} Peserta</span>
                @endif
            </div>
            <h1>{{ $program->title }}</h1>
            <p class="lms-banner-desc">{{ $program->description ?: ($isBootcamp ? 'Materi bootcamp disusun bertahap berdasarkan minggu atau modul.' : 'Materi kursus tersusun rapi berdasarkan modul pembelajaran.') }}</p>
            <div class="lms-banner-foot">
                <div class="lms-banner-foot-left">
                    <div class="lms-instructor">
                        <span class="lms-avatar">{{ $initials ?: 'LB' }}</span>
                        <strong>{{ $program->institution_name }}</strong>
                    </div>
                    @if(auth()->user()->role === 'pelajar' && $nextMaterial)
                        <a class="btn" style="background:#ffffff29;border:1px solid #ffffff52" href="#materi-{{ $nextMaterial->id }}" data-jump-material="{{ $nextMaterial->id }}">Lanjutkan: {{ Str::limit($nextMaterial->title, 36) }} →</a>
                    @endif
                </div>
                <div class="lms-banner-stats">
                    <span class="lms-banner-stat">Kategori: <strong>{{ $program->category_name ?? 'Umum' }}</strong></span>
                    <span class="lms-banner-stat">Nilai lulus: <strong>{{ $program->passing_score ?? 70 }}</strong></span>
                    <span class="lms-banner-stat"><strong>{{ $sections->count() }}</strong> modul · <strong>{{ $totalCount }}</strong> materi</span>
                    @if(auth()->user()->role === 'pelajar')
                        <span class="lms-banner-stat">Progres: <strong>{{ $completedCount }}/{{ $totalCount }} ({{ $progressPercent }}%)</strong></span>
                    @endif
                </div>
            </div>
        </header>

        @if($isOwner)
            <section class="card lms-participants-panel" id="lms-participants-panel" hidden>
                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px">
                    <h2 style="margin:0">Peserta Terdaftar ({{ $participantCount }})</h2>
                    <button type="button" class="btn secondary" id="lms-participants-close">Kembali ke Materi</button>
                </div>
                @if($participants->isEmpty())
                    <p class="muted" style="margin:0">Belum ada pelajar yang terdaftar pada {{ $isBootcamp ? 'bootcamp' : 'kursus' }} ini.</p>
                @else
                    <div style="margin-bottom:14px">
                        <input type="search" id="lms-participants-search" placeholder="Cari nama atau email peserta..." aria-label="Cari peserta" style="margin:0">
                    </div>
                    <div style="overflow:auto">
                        <table>
                            <thead><tr><th>Nama</th><th>Email</th><th>Terdaftar</th><th>Progres Materi</th></tr></thead>
                            <tbody>
                                @foreach($participants as $participant)
                                    <tr data-participant-row data-search="{{ mb_strtolower($participant->name.' '.$participant->email) }}">
                                        <td>{{ $participant->name }}</td>
                                        <td>{{ $participant->email }}</td>
                                        <td>{{ $participant->enrolled_at ? \Illuminate\Support\Carbon::parse($participant->enrolled_at)->format('d M Y') : '—' }}</td>
                                        <td>{{ $participant->completed_count }} / {{ $totalCount }} ({{ $participant->progress_percent }}%)</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="muted" id="lms-participants-empty" style="margin:12px 0 0" hidden>Tidak ada peserta yang cocok dengan pencarian.</p>
                @endif
            </section>
        @endif

        <section id="lms-materi-section">
            <div class="lms-section-toolbar">
                <div class="actions">
                    <button type="button" class="btn secondary" id="lms-expand-all">Expand all</button>
                    <button type="button" class="btn secondary" id="lms-collapse-all">Collapse all</button>
                </div>
                @if($canManage)
                    <div class="actions" style="display:flex;gap:8px;flex-wrap:wrap">
                        <button type="button" class="btn" id="lms-add-material-toggle" aria-expanded="false">+ Tambah materi</button>
                        <a class="btn" style="background:#087e82;color:white" href="{{ route('kuis.index', ['program_type' => $programType, 'program_id' => $program->id, 'create' => 1]) }}">+ Tambah kuis</a>
                    </div>
                @endif
            </div>

            @if($isOwner && !$canManage)
                <div class="card"><p class="muted" style="margin:0">Institusi Anda menunggu verifikasi admin sebelum dapat menambah atau mengubah materi.</p></div>
            @endif

            @if($canManage)
                <section id="lms-add-material-panel" class="lms-form-panel" hidden>
                    <h2 style="margin-top:0">Tambah materi {{ $isBootcamp ? 'bootcamp' : 'kursus' }}</h2>
                    <form method="post" action="{{ $storeRoute }}" enctype="multipart/form-data">
                        @csrf
                        <div class="lms-form-grid">
                            <div><label>Minggu / modul ke</label><input name="section_number" type="number" min="1" value="{{ old('section_number', $nextSectionNumber) }}" required></div>
                            <div><label>Nama minggu / modul</label><input name="section_title" value="{{ old('section_title') }}" placeholder="Contoh: Minggu 1 — Dasar" required></div>
                            <div><label>Urutan materi</label><input name="position" type="number" min="0" value="{{ old('position', 0) }}"></div>
                        </div>
                        <label>Judul materi</label>
                        <input name="title" value="{{ old('title') }}" maxlength="180" required>
                        <label>Deskripsi / isi materi</label>
                        <textarea name="body" rows="4" placeholder="Ringkasan atau catatan materi (opsional bila ada file, video, atau tautan)">{{ old('body') }}</textarea>
                        <div class="lms-form-grid">
                            <div>
                                <label>Unggah dokumen / file (PDF, DOCX, PPTX, XLSX, ZIP; maks. 50 MB)</label>
                                <input name="attachment" type="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.txt,.csv,.mp4,.webm,.mov,.m4v">
                            </div>
                            <div>
                                <label>Unggah video pembelajaran (MP4, WEBM, MOV, MKV, AVI; maks. 100 MB)</label>
                                <input name="video" type="file" accept=".mp4,.webm,.mov,.m4v,.mkv,.avi">
                            </div>
                        </div>
                        <label>Tautan video / sumber eksternal (YouTube, Google Drive, dll — opsional)</label>
                        <input name="source_url" type="url" value="{{ old('source_url') }}" placeholder="https://...">
                        <div class="actions">
                            <button class="btn">Simpan materi</button>
                            <button type="button" class="btn secondary" id="lms-add-material-cancel">Batal</button>
                        </div>
                    </form>
                </section>
            @endif

            @if($sections->isEmpty())
                <div class="card"><p class="muted">Belum ada materi untuk {{ $isBootcamp ? 'bootcamp' : 'kursus' }} ini.</p></div>
            @else
                @foreach($sections as $number => $items)
                    <details class="lms-section-card" open data-lms-section="{{ $number }}">
                        <summary class="lms-section-head">
                            <div>
                                <span class="pill">Minggu / Modul {{ $number }}</span>
                                <h2 class="lms-section-title" style="margin-top:6px">{{ $items->first()->section_title ?: 'Minggu / Modul '.$number }}</h2>
                            </div>
                            <span class="muted">{{ $items->count() }} materi ▾</span>
                        </summary>
                        <div class="lms-section-body">
                            @foreach($items as $material)
                                @php
                                    $ext = strtolower(pathinfo($material->file_name ?? '', PATHINFO_EXTENSION));
                                    $isAttachmentVideo = in_array($ext, ['mp4', 'webm', 'mov', 'm4v'], true);
                                    $isPdf = $ext === 'pdf';
                                    $youtubeId = $extractYoutubeId($material->source_url ?? null);
                                    $updateRoute = $isBootcamp
                                        ? route('bootcamp.material.update', [$program->id, $material->id])
                                        : route('course.material.update', [$program->id, $material->id]);
                                    $destroyRoute = $isBootcamp
                                        ? route('bootcamp.material.destroy', [$program->id, $material->id])
                                        : route('course.material.destroy', [$program->id, $material->id]);
                                    $completeRoute = $isBootcamp
                                        ? route('bootcamp.material.complete', [$program->id, $material->id])
                                        : route('course.material.complete', [$program->id, $material->id]);
                                @endphp
                                <article class="lms-material-item" id="materi-{{ $material->id }}">
                                    <div class="lms-material-top">
                                        <div style="flex:1;min-width:240px">
                                            <div class="lms-material-badges">
                                                @if($material->is_completed)
                                                    <span class="pill lms-badge-done">✓ Selesai</span>
                                                @elseif($material->is_unlocked)
                                                    <span class="pill">Materi {{ $material->position }}</span>
                                                @else
                                                    <span class="pill lms-badge-locked">🔒 Terkunci</span>
                                                @endif
                                                @if($material->file_path)
                                                    <span class="pill lms-badge-media">File: {{ strtoupper($ext ?: 'BERKAS') }}</span>
                                                @endif
                                                @if(!empty($material->video_path) || $isAttachmentVideo || $youtubeId)
                                                    <span class="pill lms-badge-media">Video</span>
                                                @endif
                                                @if($material->source_url)
                                                    <span class="pill lms-badge-media">Tautan</span>
                                                @endif
                                            </div>
                                            <h3 style="margin:4px 0 8px">{{ $material->title }}</h3>

                                            @if($material->is_unlocked)
                                                @if($material->body)
                                                    <p style="white-space:pre-line;margin:0 0 12px">{{ $material->body }}</p>
                                                @endif

                                                <div class="lms-media-stack">
                                                    @if(!empty($material->video_path))
                                                        <div>
                                                            <video class="lms-video-frame" controls preload="metadata" src="{{ route('material.file', $material->id) }}?kind=video&inline=1"></video>
                                                            <p style="margin:6px 0 0"><a class="btn secondary" href="{{ route('material.file', $material->id) }}?kind=video">Unduh video ({{ $material->video_name ?: 'video.mp4' }})</a></p>
                                                        </div>
                                                    @elseif($material->file_path && $isAttachmentVideo)
                                                        <video class="lms-video-frame" controls preload="metadata" src="{{ route('material.file', $material->id) }}?inline=1"></video>
                                                    @endif

                                                    @if($youtubeId)
                                                        <div class="lms-embed-wrap">
                                                            <iframe src="https://www.youtube.com/embed/{{ $youtubeId }}" title="Video {{ $material->title }}" allowfullscreen loading="lazy"></iframe>
                                                        </div>
                                                    @endif

                                                    @if($material->file_path)
                                                        <div>
                                                            <div class="actions">
                                                                <a class="btn secondary" href="{{ route('material.file', $material->id) }}">Unduh {{ $material->file_name ?: 'berkas' }}</a>
                                                                @if($material->source_url)
                                                                    <a class="btn secondary" href="{{ $material->source_url }}" target="_blank" rel="noopener">Buka tautan materi/video ↗</a>
                                                                @endif
                                                                <a class="btn secondary" href="/materi/{{ $material->id }}">Ruang Belajar & Catatan →</a>
                                                            </div>
                                                            @if($isPdf)
                                                                <details style="margin-top:8px">
                                                                    <summary style="cursor:pointer;color:#1d67ad;font-weight:600">Pratinjau PDF di halaman</summary>
                                                                    <iframe class="lms-pdf-frame" src="{{ route('material.file', $material->id) }}?inline=1" title="Pratinjau {{ $material->file_name }}"></iframe>
                                                                </details>
                                                            @endif
                                                        </div>
                                                    @else
                                                        <div class="actions">
                                                            @if($material->source_url)
                                                                <a class="btn secondary" href="{{ $material->source_url }}" target="_blank" rel="noopener">Buka tautan materi/video ↗</a>
                                                            @endif
                                                            <a class="btn secondary" href="/materi/{{ $material->id }}">Ruang Belajar & Catatan →</a>
                                                        </div>
                                                    @endif
                                                </div>

                                                @if(auth()->user()->role === 'pelajar' && !$material->is_completed)
                                                    <form method="post" action="{{ $completeRoute }}" style="margin-top:12px">
                                                        @csrf
                                                        <button class="btn">Tandai selesai</button>
                                                    </form>
                                                @endif
                                            @else
                                                <p class="muted" style="margin:6px 0 0">Selesaikan materi sebelumnya untuk membuka materi ini.</p>
                                            @endif
                                        </div>
                                    </div>

                                    @if($canManage)
                                        <details class="lms-edit-box">
                                            <summary style="cursor:pointer;color:#1d67ad;font-weight:700">Ubah / hapus materi</summary>
                                            <form method="post" action="{{ $updateRoute }}" enctype="multipart/form-data" style="margin-top:14px">
                                                @csrf
                                                @method('PUT')
                                                <div class="lms-form-grid">
                                                    <div><label>Minggu / modul ke</label><input name="section_number" type="number" min="1" value="{{ $material->section_number }}" required></div>
                                                    <div><label>Nama minggu / modul</label><input name="section_title" value="{{ $material->section_title }}" required></div>
                                                    <div><label>Urutan</label><input name="position" type="number" min="0" value="{{ $material->position }}"></div>
                                                </div>
                                                <label>Judul</label><input name="title" value="{{ $material->title }}" required>
                                                <label>Deskripsi / isi</label><textarea name="body" rows="3">{{ $material->body }}</textarea>
                                                <div class="lms-form-grid">
                                                    <div>
                                                        <label>Ganti file dokumen (opsional)</label>
                                                        <input name="attachment" type="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.txt,.csv,.mp4,.webm,.mov,.m4v">
                                                        @if($material->file_path)
                                                            <label style="font-weight:500"><input type="checkbox" name="remove_attachment" value="1" style="display:inline;width:auto;margin:0 6px 0 0">Hapus file saat ini ({{ $material->file_name }})</label>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <label>Ganti video pembelajaran (opsional)</label>
                                                        <input name="video" type="file" accept=".mp4,.webm,.mov,.m4v,.mkv,.avi">
                                                        @if(!empty($material->video_path))
                                                            <label style="font-weight:500"><input type="checkbox" name="remove_video" value="1" style="display:inline;width:auto;margin:0 6px 0 0">Hapus video saat ini ({{ $material->video_name }})</label>
                                                        @endif
                                                    </div>
                                                </div>
                                                <label>Tautan video/sumber</label><input name="source_url" type="url" value="{{ $material->source_url }}">
                                                <button class="btn">Simpan perubahan</button>
                                            </form>
                                            <form method="post" action="{{ $destroyRoute }}" onsubmit="return confirm('Hapus materi ini?')" style="margin-top:10px">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn" style="background:#b42318">Hapus materi</button>
                                            </form>
                                        </details>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    </details>
                @endforeach
            @endif
        </section>
    </div>
</div>

<div class="lms-right-backdrop" id="lms-right-backdrop" hidden></div>
<aside class="lms-right-drawer" id="lms-right-drawer" aria-label="Navigasi Kursus dan Bootcamp" hidden>
    <div class="lms-right-head">
        <h2>Kursus &amp; Bootcamp</h2>
        <button type="button" class="lms-icon-btn" id="lms-right-close" aria-label="Tutup navigasi">×</button>
    </div>
    <div class="lms-right-search-wrap">
        <input type="search" id="lms-right-search" placeholder="Cari kursus atau bootcamp..." aria-label="Cari kursus atau bootcamp">
    </div>
    <div class="lms-right-body">
        <section>
            <h3 class="lms-right-group-title">
                <span>Kursus</span>
                <span class="pill">{{ $navCourses->count() }}</span>
            </h3>
            @if($navCourses->isEmpty())
                <p class="muted" style="margin:0;font-size:.88rem">Belum ada kursus yang sedang berjalan.</p>
            @else
                <div class="lms-nav-card-grid" data-nav-grid="course">
                    @foreach($navCourses as $navCourse)
                        @php($isCurrent = $programType === 'course' && (int) $program->id === (int) $navCourse->id)
                        <a class="lms-program-card {{ $isCurrent ? 'is-current' : '' }}" href="{{ route('course.show', $navCourse->id) }}" data-nav-card="course" data-search="{{ mb_strtolower($navCourse->title.' '.$navCourse->institution_name.' '.($navCourse->category_name ?? '')) }}">
                            <div class="lms-program-banner">
                                <div class="lms-program-pills">
                                    <span class="lms-program-pill">{{ $isCurrent ? 'Sedang dibuka' : 'Sedang berjalan' }}</span>
                                    @if(!empty($navCourse->category_name))
                                        <span class="lms-program-pill">{{ $navCourse->category_name }}</span>
                                    @endif
                                </div>
                                <h3 title="{{ $navCourse->title }}">{{ $navCourse->title }}</h3>
                            </div>
                            <div class="lms-program-body">
                                <p class="lms-program-meta">{{ $navCourse->institution_name }}</p>
                                <p class="lms-program-meta">{{ $navCourse->section_count }} modul · {{ $navCourse->material_count }} materi</p>
                                @if(auth()->user()->role === 'pelajar')
                                    <div class="lms-progress-wrap">
                                        <div class="lms-progress-track"><div class="lms-progress-fill" style="width:{{ $navCourse->progress_percent }}%"></div></div>
                                        <div class="lms-progress-label"><span>{{ $navCourse->completed_count }}/{{ $navCourse->material_count }}</span><span>{{ $navCourse->progress_percent }}%</span></div>
                                    </div>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
                <p class="muted" id="lms-right-courses-empty" style="margin:8px 0 0;font-size:.86rem" hidden>Tidak ada kursus yang cocok.</p>
            @endif
        </section>

        <section>
            <h3 class="lms-right-group-title">
                <span>Bootcamp</span>
                <span class="pill">{{ $navBootcamps->count() }}</span>
            </h3>
            @if($navBootcamps->isEmpty())
                <p class="muted" style="margin:0;font-size:.88rem">Belum ada bootcamp yang sedang berjalan.</p>
            @else
                <div class="lms-nav-card-grid" data-nav-grid="bootcamp">
                    @foreach($navBootcamps as $navBootcamp)
                        @php($isCurrent = $programType === 'bootcamp' && (int) $program->id === (int) $navBootcamp->id)
                        <a class="lms-program-card {{ $isCurrent ? 'is-current' : '' }}" href="{{ route('bootcamp.show', $navBootcamp->id) }}" data-nav-card="bootcamp" data-search="{{ mb_strtolower($navBootcamp->title.' '.$navBootcamp->institution_name.' '.($navBootcamp->category_name ?? '')) }}">
                            <div class="lms-program-banner lms-program-banner--bootcamp">
                                <div class="lms-program-pills">
                                    <span class="lms-program-pill">{{ $isCurrent ? 'Sedang dibuka' : 'Sedang berjalan' }}</span>
                                    @if(!empty($navBootcamp->category_name))
                                        <span class="lms-program-pill">{{ $navBootcamp->category_name }}</span>
                                    @endif
                                </div>
                                <h3 title="{{ $navBootcamp->title }}">{{ $navBootcamp->title }}</h3>
                            </div>
                            <div class="lms-program-body">
                                <p class="lms-program-meta">{{ $navBootcamp->institution_name }}</p>
                                <p class="lms-program-meta">{{ $navBootcamp->section_count }} minggu/modul · {{ $navBootcamp->material_count }} materi</p>
                                @if(auth()->user()->role === 'pelajar')
                                    <div class="lms-progress-wrap">
                                        <div class="lms-progress-track"><div class="lms-progress-fill" style="width:{{ $navBootcamp->progress_percent }}%"></div></div>
                                        <div class="lms-progress-label"><span>{{ $navBootcamp->completed_count }}/{{ $navBootcamp->material_count }}</span><span>{{ $navBootcamp->progress_percent }}%</span></div>
                                    </div>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
                <p class="muted" id="lms-right-bootcamps-empty" style="margin:8px 0 0;font-size:.86rem" hidden>Tidak ada bootcamp yang cocok.</p>
            @endif
        </section>
    </div>
</aside>

<script>
(() => {
    const shell = document.getElementById('lms-shell');
    const toggleBtn = document.getElementById('lms-sidebar-toggle');
    const closeBtn = document.getElementById('lms-sidebar-close');
    const setCollapsed = (collapsed) => {
        if (!shell) return;
        shell.classList.toggle('is-sidebar-collapsed', collapsed);
        if (toggleBtn) {
            toggleBtn.hidden = !collapsed;
            toggleBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
        }
    };
    setCollapsed(false);
    toggleBtn?.addEventListener('click', () => setCollapsed(false));
    closeBtn?.addEventListener('click', () => setCollapsed(true));

    const participantsToggle = document.getElementById('lms-participants-toggle');
    const participantsPanel = document.getElementById('lms-participants-panel');
    const participantsClose = document.getElementById('lms-participants-close');
    const materiSection = document.getElementById('lms-materi-section');
    const participantsSearch = document.getElementById('lms-participants-search');
    const participantsEmpty = document.getElementById('lms-participants-empty');
    const participantRows = document.querySelectorAll('[data-participant-row]');

    const setParticipantsOpen = (open) => {
        if (!participantsPanel) return;
        participantsPanel.hidden = !open;
        if (materiSection) materiSection.hidden = open;
        participantsToggle?.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) participantsSearch?.focus();
    };

    participantsToggle?.addEventListener('click', () => {
        if (!participantsPanel) return;
        setParticipantsOpen(participantsPanel.hidden);
    });
    participantsClose?.addEventListener('click', () => setParticipantsOpen(false));
    document.querySelector('.lms-nav-primary')?.addEventListener('click', () => setParticipantsOpen(false));

    participantsSearch?.addEventListener('input', () => {
        const keyword = participantsSearch.value.trim().toLowerCase();
        let visibleCount = 0;
        participantRows.forEach((row) => {
            const matched = !keyword || (row.dataset.search || '').includes(keyword);
            row.hidden = !matched;
            if (matched) visibleCount++;
        });
        if (participantsEmpty) participantsEmpty.hidden = visibleCount > 0;
    });

    const sections = document.querySelectorAll('[data-lms-section]');
    const menuGroups = document.querySelectorAll('[data-lms-menu-section]');
    const menuItems = document.querySelectorAll('[data-jump-material]');
    const materialItems = document.querySelectorAll('#lms-materi-section [id^="materi-"]');

    const updateActiveMenu = () => {
        if (materiSection?.hidden || sections.length === 0) return;

        const threshold = 180;
        let activeSectionNumber = sections[0]?.dataset.lmsSection || null;
        sections.forEach((sec) => {
            if (sec.getBoundingClientRect().top <= threshold) {
                activeSectionNumber = sec.dataset.lmsSection;
            }
        });

        let activeMaterialId = null;
        materialItems.forEach((item) => {
            const rect = item.getBoundingClientRect();
            if (rect.height > 0 && rect.top <= threshold + 40) {
                activeMaterialId = item.id.replace('materi-', '');
            }
        });

        menuGroups.forEach((group) => {
            group.classList.toggle('is-active', group.dataset.lmsMenuSection === activeSectionNumber);
        });
        menuItems.forEach((link) => {
            link.classList.toggle('is-active', activeMaterialId !== null && link.dataset.jumpMaterial === activeMaterialId);
        });
    };

    let scrollTicking = false;
    const scheduleMenuSync = () => {
        if (scrollTicking) return;
        scrollTicking = true;
        window.requestAnimationFrame(() => {
            updateActiveMenu();
            scrollTicking = false;
        });
    };

    window.addEventListener('scroll', scheduleMenuSync, { passive: true });
    updateActiveMenu();

    document.getElementById('lms-expand-all')?.addEventListener('click', () => {
        sections.forEach((s) => { s.open = true; });
        scheduleMenuSync();
    });
    document.getElementById('lms-collapse-all')?.addEventListener('click', () => {
        sections.forEach((s) => { s.open = false; });
        scheduleMenuSync();
    });

    menuItems.forEach((link) => {
        link.addEventListener('click', () => {
            setParticipantsOpen(false);
            const target = document.getElementById('materi-' + link.dataset.jumpMaterial);
            const parentSection = target?.closest('[data-lms-section]');
            if (parentSection) parentSection.open = true;
            window.setTimeout(updateActiveMenu, 60);
        });
    });

    const addToggle = document.getElementById('lms-add-material-toggle');
    const addPanel = document.getElementById('lms-add-material-panel');
    const addCancel = document.getElementById('lms-add-material-cancel');
    addToggle?.addEventListener('click', () => {
        if (!addPanel) return;
        addPanel.hidden = !addPanel.hidden;
        addToggle.setAttribute('aria-expanded', addPanel.hidden ? 'false' : 'true');
    });
    addCancel?.addEventListener('click', () => {
        if (!addPanel) return;
        addPanel.hidden = true;
        addToggle?.setAttribute('aria-expanded', 'false');
    });

    const rightDrawer = document.getElementById('lms-right-drawer');
    const rightBackdrop = document.getElementById('lms-right-backdrop');
    const rightToggle = document.getElementById('lms-right-toggle');
    const rightClose = document.getElementById('lms-right-close');
    const rightSearch = document.getElementById('lms-right-search');
    const navCards = document.querySelectorAll('[data-nav-card]');
    const emptyCourses = document.getElementById('lms-right-courses-empty');
    const emptyBootcamps = document.getElementById('lms-right-bootcamps-empty');

    const setRightDrawerOpen = (open) => {
        if (!rightDrawer) return;
        rightDrawer.hidden = !open;
        if (rightBackdrop) rightBackdrop.hidden = !open;
        rightToggle?.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) rightSearch?.focus();
    };

    rightToggle?.addEventListener('click', () => setRightDrawerOpen(true));
    rightClose?.addEventListener('click', () => setRightDrawerOpen(false));
    rightBackdrop?.addEventListener('click', () => setRightDrawerOpen(false));
    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && rightDrawer && !rightDrawer.hidden) setRightDrawerOpen(false);
    });

    rightSearch?.addEventListener('input', () => {
        const keyword = rightSearch.value.trim().toLowerCase();
        const counts = { course: 0, bootcamp: 0 };
        navCards.forEach((card) => {
            const matched = !keyword || (card.dataset.search || '').includes(keyword);
            card.hidden = !matched;
            if (matched) counts[card.dataset.navCard]++;
        });
        if (emptyCourses) emptyCourses.hidden = counts.course > 0;
        if (emptyBootcamps) emptyBootcamps.hidden = counts.bootcamp > 0;
    });
})();
</script>
@endsection
