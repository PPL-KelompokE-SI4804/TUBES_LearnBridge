@extends('layout',['title'=>'Ruang Belajar · LearnBridge'])
@section('content')
<p class="actions"><a href="/dashboard">← Dashboard</a> <a href="{{ $material->program_type === 'bootcamp' ? route('bootcamp.show', $material->program_id) : route('course.show', $material->program_id) }}">← Kembali ke {{ $material->program_type === 'bootcamp' ? 'Bootcamp' : 'Kursus' }}</a></p>
<div class="card">
<span class="pill">{{ ($material->program_type === 'bootcamp' ? 'Bootcamp' : 'Kursus').($program ? ' · '.$program->title : '') }}</span>
<h1>{{ $material->title }}</h1>
<p class="muted">Penyedia: {{ $program->institution_name ?? '-' }}@if($program->category_name ?? null) · Kategori: {{ $program->category_name }}@endif</p>
<p style="white-space:pre-wrap">{{ $material->body ?: 'Materi ini belum memiliki deskripsi.' }}</p>
@if(!empty($material->video_path))
<div style="margin:12px 0"><video controls preload="metadata" style="width:min(100%,760px);border-radius:10px" src="{{ route('material.file', $material->id) }}?kind=video&inline=1"></video></div>
@endif
@if($material->source_url || $material->file_path || !empty($material->video_path))<div class="actions">
@if($material->source_url)<a class="btn secondary" href="{{ $material->source_url }}" target="_blank" rel="noopener">Buka tautan materi</a>@endif
@if($material->file_path)<a class="btn secondary" href="{{ route('material.file', $material->id) }}">Unduh {{ $material->file_name ?: 'berkas materi' }}</a>@endif
@if(!empty($material->video_path))<a class="btn secondary" href="{{ route('material.file', $material->id) }}?kind=video">Unduh video</a>@endif
</div>@endif
</div>
<div class="card" id="catatan">
<h2>Catatan Belajar</h2>
@auth
@if(auth()->user()->role==='pelajar')
<p class="muted">Catatan di bawah ini hanya dapat dilihat oleh Anda. <a href="/catatan">Lihat semua catatan saya</a></p>
@forelse($notes as $note)
<div class="card">
<p style="white-space:pre-wrap">{!! nl2br(e($note->body)) !!}</p>
<div class="actions">
<details><summary>Edit</summary><form method="post" action="/catatan/{{ $note->id }}">@csrf @method('PUT')<label>Isi catatan</label><textarea name="body" rows="4" required>{{ $note->body }}</textarea><button class="btn">Perbarui Catatan</button></form></details>
<form method="post" action="/catatan/{{ $note->id }}" onsubmit="return confirm('Yakin ingin menghapus catatan ini?')">@csrf @method('DELETE')<button class="btn secondary">Hapus Catatan</button></form>
</div>
</div>
@empty
<p class="muted">Belum ada catatan untuk materi ini.</p>
@endforelse
<form method="post" action="/materi/{{ $material->id }}/catatan">@csrf
<label>Tambah catatan</label>
<textarea name="body" rows="4" required placeholder="Tulis catatan belajar Anda di sini...">{{ old('body') }}</textarea>
<button class="btn">Simpan Catatan</button>
</form>
@else
<p class="muted">Catatan belajar hanya tersedia untuk akun pelajar.</p>
@endif
@endauth
@guest<p class="muted"><a href="/login">Masuk</a> sebagai pelajar untuk membuat catatan.</p>@endguest
</div>
@endsection
