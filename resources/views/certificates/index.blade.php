@extends('layout',['title'=>'Sertifikat Saya · LearnBridge'])
@section('content')
<p><a href="/dashboard">← Dashboard</a></p>
<h1>Sertifikat Saya</h1>
<p class="muted">Seluruh sertifikat milik Anda, termasuk yang telah dicabut. Daftar ini hanya dapat dilihat oleh Anda.</p>
<div class="card">
<h2>Privasi sertifikat</h2>
@if($publicVisibility)
<p>Sertifikat Anda yang belum dicabut <strong>tampil</strong> di profil publik Anda.</p>
@else
<p>Sertifikat Anda saat ini <strong>tidak tampil</strong> di profil publik Anda.</p>
@endif
<form method="post" action="/sertifikat-saya/visibilitas">@csrf
<input type="hidden" name="certificates_public" value="{{ $publicVisibility ? 0 : 1 }}">
<button class="btn {{ $publicVisibility ? 'secondary' : '' }}">{{ $publicVisibility ? 'Sembunyikan dari profil publik' : 'Tampilkan di profil publik' }}</button>
</form>
@if(!auth()->user()->profile_public)
<p class="muted">Profil publik Anda sedang nonaktif. Aktifkan "Profil dapat dilihat publik" di Dashboard agar sertifikat dapat dilihat orang lain.</p>
@else
<p><a href="/profil/publik/{{ auth()->id() }}" target="_blank">Lihat profil publik</a></p>
@endif
<p class="muted">Pengaturan ini tidak memengaruhi halaman Sertifikat Saya maupun hasil verifikasi publik sertifikat.</p>
</div>
@if($certificates->isEmpty())
<div class="card">
<p class="muted">Belum ada sertifikat yang diterbitkan untuk Anda. Selesaikan seluruh materi dan kuis pada program yang Anda daftari, lalu sertifikat akan diterbitkan oleh admin.</p>
</div>
@else
<div class="card"><div style="overflow:auto"><table>
<thead><tr><th>Kursus</th><th>Penyedia</th><th>Diterbitkan</th><th>Kode Sertifikat</th><th>Status</th><th>Aksi</th></tr></thead>
<tbody>
@foreach($certificates as $certificate)
<tr>
<td><strong>{{ $certificate->program_title }}</strong> <span class="muted">({{ ucfirst($certificate->program_type) }})</span></td>
<td>{{ $certificate->institution_name }}</td>
<td>{{ \Illuminate\Support\Carbon::parse($certificate->issued_at)->translatedFormat('d F Y') }}</td>
<td><strong>{{ $certificate->verification_code }}</strong></td>
<td>@if($certificate->revoked_at)<span class="pill" style="background:#fdeaea;color:#b42318">Dicabut</span><br><small class="muted">Alasan: {{ $certificate->revocation_reason }}</small>@else<span class="pill" style="background:#e8f7ef;color:#17633c">Terbit</span>@endif</td>
<td class="actions">
<a class="btn" href="/sertifikat/{{ $certificate->id }}/cetak" target="_blank">Unduh / Cetak</a>
<a class="btn secondary" href="/certificates/verify/{{ $certificate->verification_code }}" target="_blank">Verifikasi</a>
</td>
</tr>
@endforeach
</tbody>
</table></div></div>
@endif
@endsection
