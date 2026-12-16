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
.lms-topbar{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:14px}
.lms-shell{display:grid;grid-template-columns:290px minmax(0,1fr);gap:22px;align-items:start}
.lms-shell.is-sidebar-collapsed{grid-template-columns:minmax(0,1fr)}
.lms-shell.is-sidebar-collapsed .lms-sidebar{display:none}
.lms-sidebar{position:sticky;top:18px;background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:16px;box-shadow:0 6px 18px #14345b0a;max-height:calc(100vh - 36px);overflow:auto}
.lms-sidebar-head{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:12px}
.lms-sidebar-head h2{margin:0;font-size:1.05rem}
.lms-icon-btn{border:1px solid #dbe4f0;background:#f8fafc;color:#334155;border-radius:8px;padding:5px 10px;cursor:pointer;font-weight:700;font-size:.85rem}
.lms-menu-group{border:1px solid #f1d9d9;border-radius:10px;background:#fff9f8;margin-bottom:10px;overflow:hidden}
.lms-menu-group summary{list-style:none;cursor:pointer;padding:10px 12px;font-weight:700;font-size:.82rem;letter-spacing:.02em;text-transform:uppercase;color:#3b4859;display:flex;align-items:center;justify-content:space-between;gap:8px;background:#fdf3f2}
.lms-menu-group summary::-webkit-details-marker{display:none}
.lms-menu-items{display:grid;background:#fff;border-top:1px solid #f1e3e2}
.lms-menu-item{display:flex;align-items:flex-start;gap:9px;padding:9px 12px;text-decoration:none;color:#1e293b;font-size:.87rem;border-top:1px solid #f8fafc}
.lms-menu-item:hover{background:#f1f7fd}
.lms-menu-item.is-locked{color:#94a3b8}
.lms-status-dot{flex:0 0 18px;width:18px;height:18px;border-radius:50%;display:grid;place-items:center;font-size:.72rem;font-weight:800;margin-top:1px}
.lms-status-dot.done{background:#dcfce7;color:#15803d;border:1px solid #86efac}
.lms-status-dot.open{border:1.8px solid #94a3b8;color:#64748b}
.lms-status-dot.locked{background:#f1f5f9;color:#64748b;border:1px solid #cbd5e1}
.lms-banner{position:relative;overflow:hidden;border-radius:16px;padding:28px;color:#fff;background:radial-gradient(circle at 86% 18%,#ffffff1a 0 42px,transparent 43px),radial-gradient(circle at 74% 74%,#ffffff12 0 64px,transparent 65px),linear-gradient(135deg,#2a2868,#4b479c 55%,#3b82b8)}
.lms-banner-pills{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px}
.lms-banner-pill{display:inline-flex;align-items:center;padding:4px 11px;border-radius:999px;background:#ffffff24;border:1px solid #ffffff3d;color:#fff;font-size:.78rem;font-weight:700}
.lms-banner h1{margin:0 0 8px;font-size:clamp(1.45rem,2.4vw,2rem);line-height:1.2;color:#fff}
.lms-banner-desc{margin:0 0 16px;color:#e2e8f0;max-width:780px;line-height:1.55}
.lms-banner-foot{display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap}
.lms-instructor{display:inline-flex;align-items:center;gap:10px}
.lms-avatar{width:34px;height:34px;border-radius:50%;background:#fff;color:#2a2868;display:grid;place-items:center;font-weight:800;font-size:.82rem}
.lms-tabs{display:flex;gap:22px;border-bottom:1px solid #dbe4f0;margin:18px 0 16px;padding:0 4px;flex-wrap:wrap}
.lms-tab{background:none;border:0;border-bottom:2.5px solid transparent;padding:10px 2px;font:inherit;font-weight:600;color:#64748b;cursor:pointer}
.lms-tab.is-active{color:#991b1b;border-bottom-color:#991b1b}
.lms-tab-panel[hidden]{display:none}
.lms-section-toolbar{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:14px}
.lms-section-card{background:#fff;border:1px solid #e2e8f0;border-radius:14px;margin-bottom:16px;overflow:hidden;box-shadow:0 4px 14px #14345b08}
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
.lms-form-panel{border:1px solid #dbe4f0;border-radius:14px;background:#f8fbff;padding:20px;margin-bottom:18px}
.lms-form-panel[hidden]{display:none}
.lms-form-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px}
.lms-edit-box{margin-top:12px;padding:14px;border:1px solid #e2e8f0;border-radius:10px;background:#f8fafc}
@media(max-width:900px){.lms-shell{grid-template-columns:1fr}.lms-sidebar{position:static;max-height:none}}
</style>

<div class="lms-topbar">
    <div class="actions">
        <a href="/dashboard">← Kembali ke dashboard</a>
        <span class="muted">·</span>
        <a href="{{ $isBootcamp ? '/modul/bootcamp' : '/modul/kursus' }}">Daftar {{ $isBootcamp ? 'Bootcamp' : 'Kursus' }}</a>
    </div>
    <button type="button" class="lms-icon-btn" id="lms-sidebar-toggle">☰ Toggle Course Menu</button>
</div>

<div class="lms-shell" id="lms-shell">
    <aside class="lms-sidebar" aria-label="Course Menu">
        <div class="lms-sidebar-head">
            <h2>Course Menu</h2>
            <button type="button" class="lms-icon-btn" id="lms-sidebar-close" aria-label="Tutup Course Menu">×</button>
        </div>
        @if($sections->isEmpty())
            <p class="muted" style="font-size:.88rem">Belum ada minggu atau modul.</p>
        @else
            @foreach($sections as $number => $items)
                <details class="lms-menu-group" open>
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
            <div class="lms-banner-pills">
                <span class="lms-banner-pill">{{ $isBootcamp ? 'Bootcamp' : 'Kursus' }}</span>
                <span class="lms-banner-pill">{{ $program->category_name ?? 'Umum' }}</span>
                <span class="lms-banner-pill">{{ $program->status === 'published' ? 'Sedang berjalan' : ucfirst($program->status) }}</span>
                @if(auth()->user()->role === 'pelajar')
                    <span class="lms-banner-pill">{{ $completedCount }}/{{ $totalCount }} selesai ({{ $progressPercent }}%)</span>
                @endif
            </div>
            <h1>{{ $program->title }}</h1>
            <p class="lms-banner-desc">{{ $program->description ?: ($isBootcamp ? 'Materi bootcamp disusun bertahap berdasarkan minggu atau modul.' : 'Materi kursus tersusun rapi berdasarkan modul pembelajaran.') }}</p>
            <div class="lms-banner-foot">
                <div class="lms-instructor">
                    <span class="lms-avatar">{{ $initials ?: 'LB' }}</span>
                    <strong>{{ $program->institution_name }}</strong>
                </div>
                @if(auth()->user()->role === 'pelajar' && $nextMaterial)
                    <a class="btn" style="background:#ffffff29;border:1px solid #ffffff52" href="#materi-{{ $nextMaterial->id }}" data-jump-material="{{ $nextMaterial->id }}">Lanjutkan: {{ Str::limit($nextMaterial->title, 36) }} →</a>
                @endif
            </div>
        </header>

        <nav class="lms-tabs" role="tablist">
            <button type="button" class="lms-tab is-active" data-tab="materi" role="tab" aria-selected="true">{{ $isBootcamp ? 'Bootcamp' : 'Course' }}</button>
            @if($isOwner)
                <button type="button" class="lms-tab" data-tab="peserta" role="tab" aria-selected="false">Participants ({{ $participants->count() }})</button>
            @endif
            <button type="button" class="lms-tab" data-tab="info" role="tab" aria-selected="false">Grades & Progress</button>
        </nav>

        <section class="lms-tab-panel" data-tab-panel="materi">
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

        @if($isOwner)
            <section class="lms-tab-panel" data-tab-panel="peserta" hidden>
                <div class="card">
                    <h2 style="margin-top:0">Peserta Terdaftar ({{ $participants->count() }})</h2>
                    @if($participants->isEmpty())
                        <p class="muted">Belum ada pelajar yang terdaftar pada {{ $isBootcamp ? 'bootcamp' : 'kursus' }} ini.</p>
                    @else
                        <div style="overflow:auto">
                            <table>
                                <thead><tr><th>Nama</th><th>Email</th><th>Terdaftar</th><th>Progres Materi</th></tr></thead>
                                <tbody>
                                    @foreach($participants as $participant)
                                        <tr>
                                            <td>{{ $participant->name }}</td>
                                            <td>{{ $participant->email }}</td>
                                            <td>{{ $participant->enrolled_at ? \Illuminate\Support\Carbon::parse($participant->enrolled_at)->format('d M Y') : '—' }}</td>
                                            <td>{{ $participant->completed_count }} / {{ $totalCount }} ({{ $participant->progress_percent }}%)</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </section>
        @endif

        <section class="lms-tab-panel" data-tab-panel="info" hidden>
            <div class="card">
                <h2 style="margin-top:0">Ringkasan {{ $isBootcamp ? 'Bootcamp' : 'Kursus' }}</h2>
                <p><strong>Penyelenggara:</strong> {{ $program->institution_name }}</p>
                <p><strong>Kategori:</strong> {{ $program->category_name ?? 'Umum' }}</p>
                <p><strong>Nilai minimum kelulusan:</strong> {{ $program->passing_score ?? 70 }}</p>
                <p><strong>Total modul / minggu:</strong> {{ $sections->count() }} · <strong>Total materi:</strong> {{ $totalCount }}</p>
                @if(auth()->user()->role === 'pelajar')
                    <p><strong>Progres Anda:</strong> {{ $completedCount }} dari {{ $totalCount }} materi selesai ({{ $progressPercent }}%)</p>
                @endif
            </div>
        </section>
    </div>
</div>

<script>
(() => {
    const shell = document.getElementById('lms-shell');
    const toggleBtn = document.getElementById('lms-sidebar-toggle');
    const closeBtn = document.getElementById('lms-sidebar-close');
    toggleBtn?.addEventListener('click', () => shell?.classList.toggle('is-sidebar-collapsed'));
    closeBtn?.addEventListener('click', () => shell?.classList.add('is-sidebar-collapsed'));

    const tabs = document.querySelectorAll('[data-tab]');
    const panels = document.querySelectorAll('[data-tab-panel]');
    const activateTab = (name) => {
        tabs.forEach((tab) => {
            const active = tab.dataset.tab === name;
            tab.classList.toggle('is-active', active);
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        panels.forEach((panel) => {
            panel.hidden = panel.dataset.tabPanel !== name;
        });
    };
    tabs.forEach((tab) => tab.addEventListener('click', () => activateTab(tab.dataset.tab)));

    const sections = document.querySelectorAll('[data-lms-section]');
    document.getElementById('lms-expand-all')?.addEventListener('click', () => sections.forEach((s) => { s.open = true; }));
    document.getElementById('lms-collapse-all')?.addEventListener('click', () => sections.forEach((s) => { s.open = false; }));

    document.querySelectorAll('[data-jump-material]').forEach((link) => {
        link.addEventListener('click', () => {
            activateTab('materi');
            const target = document.getElementById('materi-' + link.dataset.jumpMaterial);
            const parentSection = target?.closest('[data-lms-section]');
            if (parentSection) parentSection.open = true;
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
})();
</script>
@endsection
