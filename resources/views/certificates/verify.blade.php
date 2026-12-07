@extends('layout',['title'=>'Verifikasi Sertifikat · LearnBridge'])
@section('content')
<h1>Verifikasi Sertifikat</h1>
@if(!$certificate)
<div class="card">
<p class="error"><strong>Sertifikat tidak ditemukan.</strong></p>
<p class="muted">Kode <strong>{{ $code }}</strong> tidak terdaftar di LearnBridge. Pastikan kode yang dimasukkan atau yang tertera pada QR Code benar.</p>
</div>
@elseif($certificate->revoked_at)
<div class="card">
<p><span class="pill" style="background:#fdeaea;color:#b42318">Dicabut</span></p>
<p>Sertifikat dengan kode <strong>{{ $certificate->verification_code }}</strong> telah dicabut dan tidak lagi dianggap valid.</p>
<p><strong>Alasan pencabutan:</strong> {{ $certificate->revocation_reason }}</p>
<table>
<tr><th>Nama pemilik</th><td>{{ $certificate->learner_name }}</td></tr>
<tr><th>Program</th><td>{{ $certificate->program_title }} ({{ ucfirst($certificate->program_type) }})</td></tr>
<tr><th>Institusi</th><td>{{ $certificate->institution_name }}</td></tr>
<tr><th>Tanggal penerbitan</th><td>{{ \Illuminate\Support\Carbon::parse($certificate->issued_at)->format('d M Y') }}</td></tr>
<tr><th>Certificate Code</th><td>{{ $certificate->verification_code }}</td></tr>
</table>
</div>
@else
<div class="card">
<p><span class="pill" style="background:#e8f7ef;color:#17633c">Valid / Terbit</span></p>
<p>Sertifikat ini asli dan tercatat di LearnBridge.</p>
<table>
<tr><th>Nama pemilik</th><td>{{ $certificate->learner_name }}</td></tr>
<tr><th>Program</th><td>{{ $certificate->program_title }} ({{ ucfirst($certificate->program_type) }})</td></tr>
<tr><th>Institusi</th><td>{{ $certificate->institution_name }}</td></tr>
<tr><th>Tanggal penerbitan</th><td>{{ \Illuminate\Support\Carbon::parse($certificate->issued_at)->format('d M Y') }}</td></tr>
<tr><th>Certificate Code</th><td>{{ $certificate->verification_code }}</td></tr>
</table>
</div>
@endif
@endsection
