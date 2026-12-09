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
<label for="enrollment_id">Pendaftaran memenuhi syarat ({{ $qualified->count() }})</label>
<select id="enrollment_id" name="enrollment_id" required>
<option value="">Pilih pendaftaran...</option>
@foreach($qualified as $item)
<option value="{{ $item['value'] }}" @selected((string) old('enrollment_id') === (string) $item['value'])>{{ $item['learner'] }} — {{ $item['program'] }} ({{ $item['institution'] }}) · {{ $item['type'] === 'bootcamp' ? 'Bootcamp' : 'Kursus' }} · Pendaftaran #{{ $item['value'] }} · terdaftar {{ $item['enrolled_at'] ? \Illuminate\Support\Carbon::parse($item['enrolled_at'])->format('d M Y') : '-' }}</option>
@endforeach
</select>
<p class="muted" style="margin-top:0">Kode sertifikat (format LB-{{ now()->format('Y') }}-XXXXX) dan QR Code verifikasi dibuat otomatis saat sertifikat diterbitkan.</p>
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
@if(!$certificate->revoked_at)<details><summary>Cabut</summary><form method="post" action="/admin/sertifikat/{{ $certificate->id }}/cabut" onsubmit="return confirm(@js('Cabut sertifikat '.$certificate->verification_code.' milik '.$certificate->learner_name.'? Tindakan ini tidak dapat dibatalkan.'))">@csrf<p class="muted" style="margin:6px 0">Sertifikat <strong>{{ $certificate->verification_code }}</strong> akan berstatus Dicabut dan tidak lagi valid. Data sertifikat tetap tersimpan.</p><label for="reason-{{ $certificate->id }}">Alasan pencabutan (wajib)</label><textarea id="reason-{{ $certificate->id }}" name="reason" rows="3" maxlength="2000" required placeholder="Tuliskan alasan pencabutan..."></textarea><button class="btn" style="background:#b42318">Konfirmasi Pencabutan</button></form></details>@endif
</td>
</tr>
@endforeach
</tbody>
</table></div>
@endif
</div>
@endsection
