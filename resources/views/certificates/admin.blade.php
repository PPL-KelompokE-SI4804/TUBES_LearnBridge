@extends('layout',['title'=>'Penerbitan Sertifikat · LearnBridge'])
@section('content')
<p><a href="/dashboard">← Dashboard</a></p>
<h1>Penerbitan Sertifikat</h1>
<p class="muted">Dropdown hanya menampilkan pendaftaran yang memenuhi syarat kelulusan: seluruh materi selesai, seluruh kuis lulus (jika ada), dan belum memiliki sertifikat aktif.</p>
<div class="card"><h2>Terbitkan sertifikat</h2>
@if($qualified->isEmpty())
<p class="muted">Belum ada pendaftaran yang memenuhi syarat kelulusan.</p>
@else
<form method="post" action="/admin/sertifikat">@csrf
<label>Pendaftaran memenuhi syarat</label>
<select name="enrollment" required>
<option value="">Pilih pendaftaran...</option>
@foreach($qualified as $item)
<option value="{{ $item['value'] }}">{{ $item['learner'] }} — {{ $item['program'] }} ({{ $item['institution'] }}) · {{ ucfirst($item['type']) }} · terdaftar {{ $item['enrolled_at'] ? \Illuminate\Support\Carbon::parse($item['enrolled_at'])->format('d M Y') : '-' }}</option>
@endforeach
</select>
<button class="btn">Terbitkan Sertifikat</button>
</form>
@endif
</div>
<div class="card"><h2>Daftar sertifikat</h2>
@if($certificates->isEmpty())
<p class="muted">Belum ada sertifikat yang diterbitkan.</p>
@else
<div style="overflow:auto"><table>
<thead><tr><th>Kode</th><th>Pelajar</th><th>Program</th><th>Institusi</th><th>Diterbitkan</th><th>Status</th><th>Aksi</th></tr></thead>
<tbody>
@foreach($certificates as $certificate)
<tr>
<td><strong>{{ $certificate->verification_code }}</strong></td>
<td>{{ $certificate->learner_name }}</td>
<td>{{ $certificate->program_title }} <span class="muted">({{ ucfirst($certificate->program_type) }})</span></td>
<td>{{ $certificate->institution_name }}</td>
<td>{{ \Illuminate\Support\Carbon::parse($certificate->issued_at)->format('d M Y') }}</td>
<td>@if($certificate->revoked_at)<span class="pill" style="background:#fdeaea;color:#b42318">Dicabut</span><br><small class="muted">Alasan: {{ $certificate->revocation_reason }}</small>@else<span class="pill" style="background:#e8f7ef;color:#17633c">Terbit</span>@endif</td>
<td class="actions">
<a class="btn secondary" href="/sertifikat/{{ $certificate->id }}/cetak" target="_blank">Cetak</a>
<a class="btn secondary" href="/certificates/verify/{{ $certificate->verification_code }}" target="_blank">Verifikasi</a>
@if(!$certificate->revoked_at)<details><summary>Cabut</summary><form method="post" action="/admin/sertifikat/{{ $certificate->id }}/cabut" onsubmit="return confirm('Yakin ingin mencabut sertifikat ini?')">@csrf<label>Alasan pencabutan</label><textarea name="reason" rows="3" required placeholder="Tuliskan alasan pencabutan..."></textarea><button class="btn">Cabut Sertifikat</button></form></details>@endif
</td>
</tr>
@endforeach
</tbody>
</table></div>
@endif
</div>
@endsection
