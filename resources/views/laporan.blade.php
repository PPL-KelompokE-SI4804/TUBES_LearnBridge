@extends('layout', ['title' => 'Pelaporan & Moderasi · LearnBridge', 'theme' => 'cert'])

@section('note_feedback', 'inline')

@section('content')
<section class="cert-intro auth-copy">
    <a class="cert-back" href="/dashboard">← Kembali ke Dashboard</a>
    <span class="auth-eyebrow">• PELAPORAN &amp; MODERASI</span>
    <h2>Jaga kualitas platform,<br><span>laporkan kendala.</span></h2>
    <p>{{ $user->isAdmin() ? 'Tinjau laporan komunitas dan catat tindak lanjut moderasi dengan transparan.' : 'Laporkan konten yang bermasalah dan pantau tindak lanjutnya di sini.' }}</p>
</section>

<style>
    .report-board { max-width: 1120px; }
    .report-banner { display:flex; align-items:center; justify-content:space-between; gap:18px; padding:18px 20px; margin-bottom:28px; border:1px solid #c6e9e4; border-radius:16px; background:#f0fdfa; }
    .report-banner-copy { display:flex; align-items:center; gap:13px; color:#475569; line-height:1.55; }
    .report-icon { display:grid; place-items:center; flex:0 0 42px; width:42px; height:42px; border-radius:50%; background:#ccfbf1; color:#0d9488; font-size:21px; font-weight:800; }
    .report-banner-copy strong { display:block; margin-bottom:2px; color:#10243b; }
    .report-form { padding:22px; margin-bottom:28px; border:1px solid #e2e8f0; border-radius:18px; background:#f8fafc; }
    .report-form h3 { margin:0 0 5px; color:#10243b; font-size:19px; font-weight:800; }
    .report-form > p { margin:0 0 18px; color:#64748b; }
    .report-prefill { display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; padding:12px 14px; margin:0 0 16px; border:1px solid #b9e5df; border-radius:12px; background:#effcf9; color:#315b56; font-size:13px; }
    .report-prefill strong { color:#0f766e; }
    .report-prefill a { color:#0f766e; font-weight:800; text-decoration:underline; text-underline-offset:2px; }
    .report-form-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:14px; }
    .report-field { display:grid; gap:7px; min-width:0; }
    .report-field.is-wide { grid-column:1/-1; }
    .report-field label { color:#334155; font-size:13px; font-weight:750; }
    .report-field input,.report-field select,.report-field textarea,.report-moderation textarea { width:100%; box-sizing:border-box; padding:11px 13px; border:1px solid #d8e1e8; border-radius:11px; background:#fff; color:#10243b; font:inherit; }
    .report-field textarea,.report-moderation textarea { min-height:115px; resize:vertical; }
    .report-form-actions { display:flex; align-items:center; gap:12px; flex-wrap:wrap; margin-top:16px; }
    .report-form-actions small { color:#718096; }
    .report-list-head { display:flex; align-items:flex-end; justify-content:space-between; gap:14px; flex-wrap:wrap; margin:0 0 16px; }
    .report-list-head h3 { margin:0; color:#10243b; font-size:21px; font-weight:800; }
    .report-count { padding:7px 12px; border-radius:999px; background:#e8f7f2; color:#13795b; font-size:12px; font-weight:800; }
    .report-filters { display:flex; flex-wrap:wrap; gap:8px; margin:0 0 16px; }
    .report-filter { padding:8px 13px; border:1px solid #dce6eb; border-radius:999px; background:#fff; color:#526277; font:inherit; font-size:13px; font-weight:700; cursor:pointer; }
    .report-filter.is-active { border-color:#0d9488; background:#0d9488; color:#fff; }
    .report-list { display:grid; gap:14px; }
    .report-card { overflow:hidden; border:1px solid #e3ebef; border-radius:17px; background:#fff; box-shadow:0 5px 18px #12304a0a; }
    .report-card-head { display:flex; align-items:flex-start; justify-content:space-between; gap:14px; padding:18px 20px; border-bottom:1px solid #edf1f3; }
    .report-card-head h4 { margin:0 0 7px; color:#10243b; font-size:17px; font-weight:800; line-height:1.4; overflow-wrap:anywhere; }
    .report-meta { display:flex; flex-wrap:wrap; gap:5px 10px; color:#718096; font-size:12px; line-height:1.5; }
    .report-meta span+span:before { content:'•'; margin-right:10px; color:#0d9488; }
    .report-status { flex:0 0 auto; display:inline-flex; align-items:center; padding:7px 11px; border-radius:999px; background:#fff4d6; color:#9a6700; font-size:11px; font-weight:850; letter-spacing:.04em; text-transform:uppercase; }
    .report-status.is-resolved { background:#e7f7ef; color:#14734c; }
    .report-status.is-dismissed { background:#eef1f4; color:#64748b; }
    .report-status.is-review { background:#eaf2ff; color:#315d9b; }
    .report-card-body { display:grid; grid-template-columns:minmax(0,1.15fr) minmax(230px,.85fr); gap:20px; padding:18px 20px; }
    .report-detail-label { display:block; margin-bottom:5px; color:#8090a0; font-size:11px; font-weight:800; letter-spacing:.08em; text-transform:uppercase; }
    .report-detail { margin:0 0 14px; color:#405168; line-height:1.6; overflow-wrap:anywhere; white-space:pre-line; }
    .report-detail:last-child { margin-bottom:0; }
    .report-notes { padding:13px 14px; border:1px solid #d8eee8; border-radius:12px; background:#f2fbf8; color:#3f5c57; line-height:1.55; white-space:pre-line; }
    .report-notes.is-empty { border-color:#e8edf0; background:#f8fafb; color:#8391a0; }
    .report-moderation { display:grid; gap:9px; padding:15px; border:1px solid #e4ebef; border-radius:13px; background:#f8fafb; }
    .report-moderation label { color:#334155; font-size:12px; font-weight:750; }
    .report-moderation textarea { min-height:76px; background:white; font-size:13px; }
    .report-moderation-actions { display:flex; gap:8px; flex-wrap:wrap; }
    .report-btn-dismiss { border-color:#d7dee5!important; background:#fff!important; color:#526277!important; }
    .report-empty { padding:44px 20px; border:1px dashed #d4e0e5; border-radius:17px; color:#718096; text-align:center; }
    .report-empty strong { display:block; margin-bottom:6px; color:#334155; font-size:16px; }
    @media(max-width:760px) { .report-form-grid,.report-card-body { grid-template-columns:1fr; } .report-banner { align-items:flex-start; flex-direction:column; } }
</style>

<section class="cert-board report-board" aria-label="Pelaporan konten dan moderasi">
    @if(session('success') || $errors->any())
        <div class="auth-alerts">
            @if(session('success'))<p class="success" role="status">{{ session('success') }}</p>@endif
            @if($errors->any())
                <div class="card error" role="alert"><strong>Periksa kembali isian:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
        </div>
    @endif

    <div class="report-banner">
        <div class="report-banner-copy">
            <span class="report-icon" aria-hidden="true">{{ $user->isAdmin() ? '✓' : '!' }}</span>
            <div><strong>{{ $user->isAdmin() ? 'Antrean moderasi terpusat' : 'Laporan ditinjau oleh tim LearnBridge' }}</strong><span>{{ $user->isAdmin() ? 'Tindak lanjuti laporan tanpa menghapus riwayatnya.' : 'Kirim laporan dengan konteks yang jelas dan cek statusnya secara berkala.' }}</span></div>
        </div>
        @if(!$user->isAdmin())<a class="cert-btn is-primary" href="/katalog">Jelajahi Program →</a>@endif
    </div>

    @if(!$user->isAdmin())
        <form class="report-form" method="post" action="/modul/laporan">
            @csrf
            <h3>Kirim Laporan</h3>
            <p>Pilih konten yang ingin dilaporkan, lalu jelaskan alasan laporanmu.</p>
            <div class="report-form-grid">
                <div class="report-field">
                    <label for="report-target-type">Jenis Konten</label>
                    <select id="report-target-type" name="target_type" required>
                        <option value="">Pilih jenis konten</option>
                        @foreach($reportTargets as $type => $group)
                            <option value="{{ $type }}" @selected(old('target_type', $prefillTargetType) === $type)>{{ $group['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="report-field">
                    <label for="report-target-id">Target Konten</label>
                    <select id="report-target-id" name="target_id" required disabled>
                        <option value="">Pilih jenis konten terlebih dahulu</option>
                    </select>
                </div>
                <div class="report-field">
                    <label for="report-category">Kategori laporan</label>
                    <select id="report-category" name="category" required>
                        <option value="inappropriate" @selected(old('category') === 'inappropriate')>Konten tidak pantas</option>
                        <option value="spam" @selected(old('category') === 'spam')>Spam</option>
                        <option value="plagiarism" @selected(old('category') === 'plagiarism')>Plagiarisme</option>
                        <option value="misleading" @selected(old('category') === 'misleading')>Informasi menyesatkan</option>
                        <option value="other" @selected(old('category') === 'other')>Lainnya</option>
                    </select>
                </div>
                <div class="report-field is-wide">
                    <label for="report-description">Alasan / Deskripsi Laporan</label>
                    <textarea id="report-description" name="description" maxlength="5000" required placeholder="Jelaskan bagian konten yang perlu ditinjau dan alasannya.">{{ old('description') }}</textarea>
                </div>
            </div>
            <div class="report-prefill" id="report-prefill-banner" hidden>
                <span><strong>Template laporan aktif:</strong> <span id="report-prefill-label"></span></span>
                <a href="/modul/laporan">Reset pilihan</a>
            </div>
            <div class="report-form-actions"><button class="cert-btn is-primary" type="submit">Kirim Laporan →</button><small>Laporan aktif yang sama tidak dapat dikirim berulang.</small></div>
        </form>
    @endif

    <div class="report-list-head">
        <h3>{{ $user->isAdmin() ? 'Antrean Laporan Masuk' : 'Riwayat Laporan Saya' }}</h3>
        <span class="report-count">{{ $rows->count() }} laporan</span>
    </div>

    @if($user->isAdmin())
        <div class="report-filters" role="group" aria-label="Filter status laporan">
            <button class="report-filter is-active" type="button" data-report-filter="all">Semua</button>
            <button class="report-filter" type="button" data-report-filter="pending">Menunggu</button>
            <button class="report-filter" type="button" data-report-filter="resolved">Selesai</button>
            <button class="report-filter" type="button" data-report-filter="dismissed">Ditutup</button>
        </div>
    @endif

    @if($rows->isNotEmpty())
        <div class="report-list">
            @foreach($rows as $row)
                @php
                    $statusLabel = ['pending' => 'Menunggu', 'under_review' => 'Ditinjau', 'resolved' => 'Selesai', 'dismissed' => 'Ditutup'][$row->status] ?? ucfirst($row->status);
                    $statusClass = ['resolved' => 'is-resolved', 'dismissed' => 'is-dismissed', 'under_review' => 'is-review'][$row->status] ?? '';
                    $typeLabel = ['course' => 'Kursus', 'bootcamp' => 'Bootcamp', 'material' => 'Materi', 'announcement' => 'Pengumuman', 'discussion' => 'Diskusi Forum', 'comment' => 'Komentar Forum'][$row->content_type] ?? ucfirst($row->content_type);
                    $handlingNote = $row->admin_notes ?: ($row->resolution_action ?: ($row->dismissal_reason ?: $row->resolution_note));
                    $handledAt = $row->resolved_at ?: ($row->handled_by ? $row->updated_at : null);
                @endphp
                <article class="report-card" data-report-status="{{ $row->status }}">
                    <header class="report-card-head">
                        <div>
                            <h4>{{ $row->target_title ?? 'Konten sudah tidak tersedia' }}</h4>
                            <div class="report-meta">
                                @if($user->isAdmin())<span>{{ optional($row->reporter)->name ?? 'Pelapor tidak tersedia' }}</span>@endif
                                <span>{{ $typeLabel }}</span>
                                <span>{{ $row->created_at?->translatedFormat('d F Y, H:i') }}</span>
                            </div>
                        </div>
                        <span class="report-status {{ $statusClass }}">{{ $statusLabel }}</span>
                    </header>
                    <div class="report-card-body">
                        <div>
                            <span class="report-detail-label">Alasan laporan · {{ ucfirst($row->category) }}</span>
                            <p class="report-detail">{{ $row->description }}</p>
                            @if($user->isAdmin())
                                <span class="report-detail-label">Penanganan</span>
                                <p class="report-detail">{{ optional($row->handler)->name ? 'Ditangani oleh ' . $row->handler->name : 'Belum ditangani' }}{{ $handledAt ? ' · ' . \Illuminate\Support\Carbon::parse($handledAt)->translatedFormat('d F Y, H:i') : '' }}</p>
                            @else
                                <span class="report-detail-label">Catatan tindak lanjut admin</span>
                                <div class="report-notes {{ $handlingNote ? '' : 'is-empty' }}">{{ $handlingNote ?: 'Belum ada catatan tindak lanjut.' }}</div>
                            @endif
                        </div>
                        @if($user->isAdmin())
                            @if(in_array($row->status, ['pending', 'under_review'], true))
                                <div class="report-moderation">
                                    <label for="report-note-{{ $row->id }}">Catatan / alasan tindak lanjut</label>
                                    <textarea id="report-note-{{ $row->id }}" form="resolve-report-{{ $row->id }}" name="resolution_note" required placeholder="Catat tindakan atau alasan penutupan laporan."></textarea>
                                    <label for="report-admin-note-{{ $row->id }}">Catatan internal (opsional)</label>
                                    <textarea id="report-admin-note-{{ $row->id }}" form="resolve-report-{{ $row->id }}" name="admin_notes" placeholder="Catatan untuk riwayat moderasi."></textarea>
                                    <div class="report-moderation-actions">
                                        <form id="resolve-report-{{ $row->id }}" method="post" action="/admin/laporan/{{ $row->id }}/tindak-lanjut">
                                            @csrf<input type="hidden" name="status" value="resolved">
                                            <button class="cert-btn is-primary" type="submit">Selesaikan</button>
                                        </form>
                                        <form method="post" action="/admin/laporan/{{ $row->id }}/tindak-lanjut">
                                            @csrf<input type="hidden" name="status" value="dismissed">
                                            <input type="hidden" name="resolution_note" value="" data-dismiss-note="{{ $row->id }}">
                                            <button class="cert-btn report-btn-dismiss" type="submit" onclick="return copyDismissNote({{ $row->id }})">Tutup Laporan</button>
                                        </form>
                                    </div>
                                </div>
                            @else
                                <div class="report-notes {{ $handlingNote ? '' : 'is-empty' }}">{{ $handlingNote ?: 'Tidak ada catatan tindak lanjut.' }}</div>
                            @endif
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="report-empty"><strong>{{ $user->isAdmin() ? 'Belum ada laporan masuk' : 'Belum ada laporan' }}</strong><span>{{ $user->isAdmin() ? 'Laporan yang dikirim komunitas akan muncul di antrean ini.' : 'Laporan yang kamu kirim akan tercatat dan bisa dipantau di sini.' }}</span></div>
    @endif
</section>

@if(!$user->isAdmin())
    <script>
        (() => {
            const targets = @json($reportTargets);
            const typeSelect = document.getElementById('report-target-type');
            const targetSelect = document.getElementById('report-target-id');
            const preferredType = @json(old('target_type', $prefillTargetType));
            const preferredTarget = @json(old('target_id', $prefillTargetId));
            const prefillBanner = document.getElementById('report-prefill-banner');
            const prefillLabel = document.getElementById('report-prefill-label');
            const description = document.getElementById('report-description');
            const refreshTargets = (selectedId = null) => {
                const group = targets[typeSelect.value];
                targetSelect.replaceChildren();
                const placeholder = document.createElement('option');
                placeholder.value = '';
                placeholder.textContent = group ? 'Pilih target konten' : 'Pilih jenis konten terlebih dahulu';
                targetSelect.append(placeholder);
                targetSelect.disabled = !group || !group.items.length;
                if (group) group.items.forEach((item) => {
                    const option = document.createElement('option');
                    option.value = item.id;
                    option.textContent = item.title;
                    if (selectedId !== null && String(item.id) === String(selectedId)) option.selected = true;
                    targetSelect.append(option);
                });
                if (group && !group.items.length) placeholder.textContent = 'Belum ada konten pada jenis ini';
            };
            document.addEventListener('DOMContentLoaded', () => {
                if (preferredType && targets[preferredType]) typeSelect.value = preferredType;
                refreshTargets(preferredTarget);
                const selected = targetSelect.selectedOptions[0];
                if (preferredType && preferredTarget && targets[preferredType] && selected && selected.value) {
                    prefillLabel.textContent = targets[preferredType].label + ' — ' + selected.textContent;
                    prefillBanner.hidden = false;
                    description.focus({ preventScroll: true });
                }
            });
            typeSelect.addEventListener('change', () => refreshTargets());
        })();
    </script>
@endif

@if($user->isAdmin())
    <script>
        (() => {
            const buttons = document.querySelectorAll('[data-report-filter]');
            const cards = document.querySelectorAll('[data-report-status]');
            buttons.forEach((button) => button.addEventListener('click', () => {
                buttons.forEach((item) => item.classList.toggle('is-active', item === button));
                const status = button.dataset.reportFilter;
                cards.forEach((card) => {
                    const rowStatus = card.dataset.reportStatus;
                    const isPending = status === 'pending' && ['pending', 'under_review'].includes(rowStatus);
                    card.hidden = status !== 'all' && !isPending && rowStatus !== status;
                });
            }));
        })();
        function copyDismissNote(id) {
            const source = document.getElementById('report-note-' + id);
            const target = document.querySelector('[data-dismiss-note="' + id + '"]');
            if (!source.value.trim()) { source.reportValidity(); return false; }
            target.value = source.value;
            return true;
        }
    </script>
@endif
@endsection
