@extends('layout',['title'=>'Detail Kursus · LearnBridge'])
@section('content')
<p><a href="/katalog">← Katalog Kursus</a></p>
<div class="card">
@if($course->thumbnail)<img src="{{ asset('storage/'.$course->thumbnail) }}" alt="Thumbnail {{ $course->title }}" style="max-width:100%;border-radius:8px;margin-bottom:12px">@endif
<span class="pill">{{ $course->category_name ?? 'Tanpa kategori' }}</span>
<h1>{{ $course->title }}</h1>
<p class="muted">Penyedia: {{ $course->institution_name }}</p>
<p><strong>Rating:</strong> {{ $rating->total ? number_format((float) $rating->average, 1).' / 5.0 ('.$rating->total.' ulasan)' : 'Belum ada rating' }}</p>
<p>{{ $course->description ?: 'Kursus ini belum memiliki deskripsi.' }}</p>
<div class="actions">
@auth
@if(auth()->user()->role==='pelajar')
@if($bookmarkId)
<form method="post" action="/bookmark/{{ $bookmarkId }}">@csrf @method('DELETE')<button class="btn secondary">Hapus Bookmark</button></form>
@else
<form method="post" action="/bookmark">@csrf<input type="hidden" name="course_id" value="{{ $course->id }}"><button class="btn">Bookmark</button></form>
@endif
@else
<span class="muted">Bookmark hanya tersedia untuk akun pelajar.</span>
@endif
@endauth
@guest<a class="btn secondary" href="/login">Masuk untuk bookmark</a>@endguest
</div>
</div>
@endsection
