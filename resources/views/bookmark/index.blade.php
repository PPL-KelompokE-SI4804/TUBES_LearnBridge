@extends('layout',['title'=>'Bookmark Saya · LearnBridge'])
@section('content')
<p><a href="/dashboard">← Dashboard</a></p>
<h1>Bookmark Saya</h1>
<p class="muted">Daftar kursus yang Anda simpan. Daftar ini hanya dapat dilihat oleh Anda.</p>
@if($bookmarks->isEmpty())
<div class="card">
<p class="muted">Belum ada bookmark. Jelajahi katalog kursus untuk menyimpan kursus yang diminati.</p>
<a class="btn" href="/katalog">Buka Katalog Kursus</a>
</div>
@else
<div class="card"><div style="overflow:auto"><table>
<thead><tr><th>Kursus</th><th>Kategori</th><th>Institusi</th><th>Rating</th><th>Aksi</th></tr></thead>
<tbody>
@foreach($bookmarks as $row)
<tr>
<td><strong>{{ $row->title }}</strong></td>
<td>{{ $row->category_name ?? 'Tanpa kategori' }}</td>
<td>{{ $row->institution_name }}</td>
<td>{{ $row->review_count ? number_format((float) $row->rating, 1).' / 5.0' : 'Belum ada rating' }}</td>
<td class="actions">
<a class="btn secondary" href="/kursus/{{ $row->course_id }}">Lihat Detail</a>
<form method="post" action="/bookmark/{{ $row->bookmark_id }}">@csrf @method('DELETE')<button class="btn secondary">Hapus Bookmark</button></form>
</td>
</tr>
@endforeach
</tbody>
</table></div></div>
@endif
@endsection
