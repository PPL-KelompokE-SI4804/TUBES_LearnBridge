@extends('layout',['title'=>'Ruang Belajar · LearnBridge'])
@section('content')
<p><a href="/dashboard">← Dashboard</a></p>
<div class="card">
<span class="pill">{{ ($material->program_type === 'bootcamp' ? 'Bootcamp' : 'Kursus').($program ? ' · '.$program->title : '') }}</span>
<h1>{{ $material->title }}</h1>
<p class="muted">Penyedia: {{ $program->institution_name ?? '-' }}@if($program->category_name ?? null) · Kategori: {{ $program->category_name }}@endif</p>
<p style="white-space:pre-wrap">{{ $material->body ?: 'Materi ini belum memiliki deskripsi.' }}</p>
@if($material->source_url || $material->file_path)<div class="actions">
@if($material->source_url)<a class="btn secondary" href="{{ $material->source_url }}" target="_blank" rel="noopener">Buka tautan materi</a>@endif
@if($material->file_path)<a class="btn secondary" href="{{ route('material.file', $material->id) }}">Unduh berkas materi</a>@endif
</div>@endif
</div>
<style>
#catatan .study-note {background:#fff7df;border:1px solid #eadfbc;border-radius:12px;padding:18px;margin:14px 0;overflow-wrap:anywhere;}
#catatan .study-note p {line-height:1.7;}
#catatan .note-compose {background:#f4f7fb;border:1px solid #e4eaf2;border-radius:12px;padding:18px;margin-top:20px;}
#catatan textarea {resize:vertical;line-height:1.6;}
#catatan summary {cursor:pointer;color:#1d67ad;font-weight:600;}
</style>
<div class="card" id="catatan">
<h2>Catatan Belajar</h2>
@auth
@if(auth()->user()->role==='pelajar')
<p class="muted">Catatan di bawah ini hanya dapat dilihat oleh Anda. <a href="/catatan">Lihat semua catatan saya</a></p>
@forelse($notes as $note)
<div class="study-note">
<span class="pill">Catatan pribadi</span>
<p style="white-space:pre-wrap">{{ $note->body }}</p>
<div class="actions">
<details><summary>Edit</summary><form method="post" action="/catatan/{{ $note->id }}">@csrf @method('PUT')<label>Isi catatan</label><textarea name="body" rows="4" maxlength="5000" required>{{ $note->body }}</textarea><button class="btn">Perbarui Catatan</button></form></details>
<form method="post" action="/catatan/{{ $note->id }}" onsubmit="return confirm('Yakin ingin menghapus catatan ini?')">@csrf @method('DELETE')<button class="btn secondary">Hapus Catatan</button></form>
</div>
</div>
@empty
<p class="muted">Belum ada catatan untuk materi ini.</p>
@endforelse
<form class="note-compose" method="post" action="/materi/{{ $material->id }}/catatan">@csrf
<label>Tambah catatan</label>
<textarea name="body" rows="4" maxlength="5000" required placeholder="Tulis catatan belajar Anda di sini...">{{ old('body') }}</textarea>
<p class="muted" style="font-size:12px">Maksimal 5.000 karakter.</p>
<button class="btn">Simpan Catatan</button>
</form>
@else
<p class="muted">Catatan belajar hanya tersedia untuk akun pelajar.</p>
@endif
@endauth
@guest<p class="muted"><a href="/login">Masuk</a> sebagai pelajar untuk membuat catatan.</p>@endguest
</div>
@endsection
