@extends('layout',['title'=>'Catatan Belajar Saya · LearnBridge'])
@section('content')
<p><a href="/dashboard">← Dashboard</a></p>
<h1>Catatan Belajar Saya</h1>
<p class="muted">Seluruh catatan belajar milik Anda. Catatan pengguna lain tidak dapat dilihat dari halaman ini.</p>
<div class="card">
<h2>Filter</h2>
<form method="get" action="/catatan">
<label>Kursus</label>
<select name="kursus">
<option value="">Semua kursus</option>
@foreach($programs as $program)
<option value="{{ $program['type'].'-'.$program['id'] }}" @selected($programType === $program['type'] && (string) $programId === (string) $program['id'])>{{ ucfirst($program['type']) }} · {{ $program['title'] }}</option>
@endforeach
</select>
<label>Materi</label>
<select name="materi">
<option value="">Semua materi</option>
@foreach($materials as $materialOption)
<option value="{{ $materialOption->id }}" @selected((string) $materialId === (string) $materialOption->id)>{{ $materialOption->title }}</option>
@endforeach
</select>
<div class="actions"><button class="btn">Terapkan Filter</button><a class="btn secondary" href="/catatan">Reset Filter</a></div>
</form>
</div>
@if($notes->isEmpty())
<div class="card">
<p class="muted">@if($programType || $materialId) Tidak ada catatan yang cocok dengan filter yang dipilih. @else Belum ada catatan belajar. Buka materi di Ruang Belajar untuk mulai membuat catatan. @endif</p>
@if(!$programType && !$materialId)<a class="btn" href="/modul/materi">Buka Modul Materi</a>@endif
</div>
@else
<div class="card"><div style="overflow:auto"><table>
<thead><tr><th>Kursus</th><th>Materi</th><th>Catatan</th><th>Aksi</th></tr></thead>
<tbody>
@foreach($notes as $note)
<tr>
<td><strong>{{ $note->program_title }}</strong><br><span class="muted">{{ $note->institution_name }} · {{ ucfirst($note->program_type) }}</span></td>
<td>{{ $note->material_title }}</td>
<td>{{ Str::limit($note->body, 140) }}<br><span class="muted">Dibuat: {{ \Illuminate\Support\Carbon::parse($note->created_at)->format('d M Y') }}</span></td>
<td class="actions">
<details><summary>Edit</summary><form method="post" action="/catatan/{{ $note->id }}">@csrf @method('PUT')<label>Isi catatan</label><textarea name="body" rows="4" required>{{ $note->body }}</textarea><button class="btn">Perbarui Catatan</button></form></details>
<form method="post" action="/catatan/{{ $note->id }}" onsubmit="return confirm('Yakin ingin menghapus catatan ini?')">@csrf @method('DELETE')<button class="btn secondary">Hapus Catatan</button></form>
</td>
</tr>
@endforeach
</tbody>
</table></div></div>
@endif
@endsection
