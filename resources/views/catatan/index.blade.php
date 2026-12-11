@extends('layout',['title'=>'Catatan Belajar Saya · LearnBridge'])
@section('content')
<style>
.notes-page {--ink:#17365c;--soft:#64748b;}
.notes-page a {color:#1d67ad;}
.notes-page .btn {color:white;}
.notes-page .btn.secondary {color:#164a7b;}
.notes-heading {display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin:22px 0;}
.notes-heading h1 {margin:0 0 8px;}
.notes-heading p {margin:0;}
.note-stats {display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;}
.note-stat {background:white;border:1px solid #e4eaf2;border-radius:14px;padding:20px;}
.note-stat strong {display:block;font-size:30px;color:var(--ink);margin-top:8px;}
.note-filter {display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;}
.note-search {grid-column:1/-1;}
.note-grid {display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px;}
.note-tile {border:1px solid #dce4ed;border-radius:16px;padding:22px;display:flex;flex-direction:column;min-width:0;}
.note-tile h2 {font-size:20px;margin:12px 0 8px;overflow-wrap:anywhere;}
.note-preview {white-space:pre-wrap;overflow-wrap:anywhere;line-height:1.65;flex:1;}
.note-meta {font-size:12px;color:#52637a;}
.note-footer {border-top:1px solid #17365c20;padding-top:14px;margin-top:12px;}
.note-footer form {margin:0;}
.note-dialog {border:1px solid #dce4ed;border-radius:16px;padding:26px;width:min(620px,92vw);max-height:85vh;color:#1c2841;}
.note-dialog::backdrop {background:#10233d88;}
.note-dialog h2 {margin-top:0;}
.note-dialog textarea {resize:vertical;}
.note-full {white-space:pre-wrap;overflow-wrap:anywhere;line-height:1.7;}
.note-empty {text-align:center;padding:44px 20px;}
.note-danger {background:#fff0ef!important;color:#a52828!important;}
@media(max-width:650px){.note-grid,.note-filter{grid-template-columns:1fr}.note-stats{gap:6px}.note-stat{padding:12px}.note-stat strong{font-size:24px}}
</style>
<div class="notes-page">
<a href="/dashboard">← Dashboard</a>
<header class="notes-heading">
<div><h1>Catatan Belajar Saya</h1><p class="muted">Rangkum pemahamanmu, satu catatan setiap hari.</p></div>
<button type="button" class="btn" data-dialog="new-note">+ Catatan baru</button>
</header>
<div class="note-stats">
@foreach(['notes'=>'Total catatan','programs'=>'Program belajar','materials'=>'Materi tercatat'] as $key => $label)
<div class="note-stat"><span class="muted">{{ $label }}</span><strong>{{ $stats[$key] }}</strong></div>
@endforeach
</div>
<div class="card">
<form method="get" action="/catatan">
<div class="note-filter">
<div class="note-search"><label for="q">Cari catatan</label><input id="q" name="q" value="{{ $search }}" maxlength="100" placeholder="Cari isi catatan, materi, atau program..."></div>
<div><label for="kursus">Program</label><select id="kursus" name="kursus"><option value="">Semua program</option>
@foreach($programs as $program)
<option value="{{ $program['type'].'-'.$program['id'] }}" @selected($programType === $program['type'] && (string)$programId === (string)$program['id'])>{{ ucfirst($program['type']) }} · {{ $program['title'] }}</option>
@endforeach
</select></div>
<div><label for="materi">Materi</label><select id="materi" name="materi"><option value="">Semua materi</option>
@foreach($availableMaterials as $option)
<option data-program="{{ $option->program_type.'-'.$option->program_id }}" value="{{ $option->id }}" @selected((string)$materialId === (string)$option->id)>{{ $option->title }}</option>
@endforeach
</select></div>
<div><label for="sort">Urutkan</label><select id="sort" name="sort"><option value="newest" @selected($sort==='newest')>Terbaru</option><option value="oldest" @selected($sort==='oldest')>Terlama</option><option value="updated" @selected($sort==='updated')>Terakhir diedit</option></select></div>
</div><div class="actions"><button class="btn">Terapkan filter</button><a class="btn secondary" href="/catatan">Reset</a></div>
</form></div>
<div class="notes-heading"><h2 style="margin:0">Catatan saya</h2><span class="muted">{{ $notes->count() }} catatan ditemukan · Pribadi</span></div>
<div class="note-grid">
@forelse($notes as $note)
@php($colors = ['#fff4d5','#e2edff','#e3f2e7','#eee6fa'])
<article class="note-tile" style="background:{{ $colors[$note->id % count($colors)] }}">
<span class="note-meta">{{ ucfirst($note->program_type) }} · {{ $note->program_title }}</span>
<h2>{{ $note->material_title }}</h2><span class="note-meta">{{ $note->institution_name }}</span>
<p class="note-preview">{{ \Illuminate\Support\Str::limit($note->body, 240) }}</p>
<div class="note-footer"><p class="note-meta">Dibuat {{ \Illuminate\Support\Carbon::parse($note->created_at)->format('d M Y') }}</p>
<div class="actions"><button type="button" class="btn secondary" data-dialog="read-{{ $note->id }}">Baca</button><button type="button" class="btn secondary" data-dialog="edit-{{ $note->id }}">Edit</button>
<form method="post" action="/catatan/{{ $note->id }}" onsubmit="return confirm('Hapus catatan ini?')">@csrf @method('DELETE')<button class="btn note-danger">Hapus</button></form></div></div>
</article>
<dialog class="note-dialog" id="read-{{ $note->id }}"><h2>{{ $note->material_title }}</h2><p class="muted">{{ $note->program_title }}</p><p class="note-full">{{ $note->body }}</p><div class="actions"><a class="btn" href="/materi/{{ $note->material_id }}#catatan">Buka materi</a><button type="button" class="btn secondary" data-close>Tutup</button></div></dialog>
<dialog class="note-dialog" id="edit-{{ $note->id }}"><h2>Edit catatan</h2><p class="muted">{{ $note->material_title }}</p><form method="post" action="/catatan/{{ $note->id }}">@csrf @method('PUT')<label for="body-{{ $note->id }}">Isi catatan</label><textarea id="body-{{ $note->id }}" name="body" rows="8" maxlength="5000" required>{{ $note->body }}</textarea><div class="actions"><button class="btn">Simpan perubahan</button><button type="button" class="btn secondary" data-close>Batal</button></div></form></dialog>
@empty
<div class="card note-empty" style="grid-column:1/-1"><h2>{{ $search || $programType || $materialId ? 'Tidak ada hasil' : 'Belum ada catatan' }}</h2><p class="muted">{{ $search || $programType || $materialId ? 'Coba kata kunci atau filter lain.' : 'Mulai rangkum materi yang sedang kamu pelajari.' }}</p><a class="btn secondary" href="{{ $search || $programType || $materialId ? '/catatan' : '/modul/materi' }}">{{ $search || $programType || $materialId ? 'Reset filter' : 'Buka materi' }}</a></div>
@endforelse
</div>
<dialog class="note-dialog" id="new-note"><h2>Catatan baru</h2><p class="muted">Pilih materi yang ingin kamu rangkum.</p>
@if($availableMaterials->isEmpty())<p>Belum ada materi dari program yang kamu ikuti.</p><a class="btn" href="/katalog">Buka katalog</a>
@else
<form id="new-note-form" method="post">@csrf<label for="new-material">Materi</label><select id="new-material" required><option value="">Pilih materi</option>@foreach($availableMaterials as $option)<option value="{{ $option->id }}">{{ $option->title }} ({{ $option->program_type }} #{{ $option->program_id }})</option>@endforeach</select><label for="new-body">Isi catatan</label><textarea id="new-body" name="body" rows="7" maxlength="5000" required placeholder="Tulis rangkumanmu..."></textarea><div class="actions"><button class="btn">Simpan catatan</button><button type="button" class="btn secondary" data-close>Batal</button></div></form>
@endif
<button type="button" class="btn secondary" data-close style="margin-top:10px">Tutup</button></dialog>
</div>
<script>
(() => {
 const page = document.querySelector('.notes-page');
 page.querySelectorAll('[data-dialog]').forEach(button => button.addEventListener('click', () => document.getElementById(button.dataset.dialog).showModal()));
 page.querySelectorAll('[data-close]').forEach(button => button.addEventListener('click', () => button.closest('dialog').close()));
 const program = document.getElementById('kursus'), material = document.getElementById('materi');
 function filterMaterials(){Array.from(material.options).forEach(option => {option.hidden = !!(option.value && program.value && option.dataset.program !== program.value);option.disabled = option.hidden;});if(material.selectedOptions[0]?.disabled) material.value='';}
 program.addEventListener('change',filterMaterials);filterMaterials();
 const form = document.getElementById('new-note-form');
 if(form) form.addEventListener('submit', event => {const id=document.getElementById('new-material').value;if(!/^\d+$/.test(id)){event.preventDefault();return;}form.action='/materi/'+id+'/catatan';});
})();
</script>
@endsection
