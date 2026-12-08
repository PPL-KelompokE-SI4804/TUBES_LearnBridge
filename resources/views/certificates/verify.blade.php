@extends('layout',['title'=>'Verifikasi Sertifikat · LearnBridge'])
@section('content')
<h1>Verifikasi Sertifikat</h1>
<p class="muted">Halaman ini memeriksa keaslian dan status sertifikat LearnBridge berdasarkan Certificate Code.</p>
@if(!$certificate)
<div class="card">
<p><span class="pill" style="background:#fdeaea;color:#b42318">Tidak Ditemukan</span></p>
<p class="error"><strong>Sertifikat tidak ditemukan.</strong></p>
<p class="muted">Kode <strong>{{ $code }}</strong> tidak terdaftar di LearnBridge. Pastikan kode yang dimasukkan atau yang tertera pada QR Code benar, termasuk huruf kapitalnya.</p>
</div>
@elseif($certificate->revoked_at)
<div class="card">
<p><span class="pill" style="background:#fdeaea;color:#b42318">Dicabut</span></p>
<p>Sertifikat dengan kode <strong>{{ $certificate->verification_code }}</strong> telah dicabut dan <strong>tidak lagi dianggap valid</strong>.</p>
<p><strong>Alasan pencabutan:</strong> {{ $certificate->revocation_reason }}</p>
<div style="overflow:auto"><table>
<tr><th>Status</th><td>Dicabut</td></tr>
<tr><th>Nama pemilik</th><td>{{ $certificate->learner_name }}</td></tr>
<tr><th>Kursus / Program</th><td>{{ $certificate->program_title }} ({{ $certificate->program_type === 'bootcamp' ? 'Bootcamp' : 'Kursus' }})</td></tr>
<tr><th>Institusi</th><td>{{ $certificate->institution_name }}</td></tr>
<tr><th>Tanggal penerbitan</th><td>{{ \Illuminate\Support\Carbon::parse($certificate->issued_at)->translatedFormat('d F Y') }}</td></tr>
<tr><th>Tanggal pencabutan</th><td>{{ \Illuminate\Support\Carbon::parse($certificate->revoked_at)->translatedFormat('d F Y') }}</td></tr>
<tr><th>Certificate Code</th><td>{{ $certificate->verification_code }}</td></tr>
<tr><th>Alasan pencabutan</th><td>{{ $certificate->revocation_reason }}</td></tr>
</table></div>
</div>
@else
<div class="card">
<p><span class="pill" style="background:#e8f7ef;color:#17633c">Valid / Terbit</span></p>
<p>Sertifikat ini <strong>asli</strong> dan tercatat di LearnBridge.</p>
<div style="overflow:auto"><table>
<tr><th>Status</th><td>Valid / Terbit</td></tr>
<tr><th>Nama pemilik</th><td>{{ $certificate->learner_name }}</td></tr>
<tr><th>Kursus / Program</th><td>{{ $certificate->program_title }} ({{ $certificate->program_type === 'bootcamp' ? 'Bootcamp' : 'Kursus' }})</td></tr>
<tr><th>Institusi</th><td>{{ $certificate->institution_name }}</td></tr>
<tr><th>Tanggal penerbitan</th><td>{{ \Illuminate\Support\Carbon::parse($certificate->issued_at)->translatedFormat('d F Y') }}</td></tr>
<tr><th>Certificate Code</th><td>{{ $certificate->verification_code }}</td></tr>
</table></div>
</div>
@endif
<div class="card">
<h2>Periksa kode lain</h2>
<form onsubmit="event.preventDefault(); var c=this.code.value.trim(); if(c) location.href='/certificates/verify/'+encodeURIComponent(c);">
<label for="code">Certificate Code</label>
<input id="code" name="code" placeholder="Contoh: LB-{{ now()->format('Y') }}-AB12C" required>
<button class="btn">Periksa Keaslian</button>
</form>
</div>
@endsection
