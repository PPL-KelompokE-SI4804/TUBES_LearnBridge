@extends('layout',['title'=>'Profil publik · LearnBridge'])
@section('content')
<p><a href="/dashboard">← Dashboard</a></p>
<div class="card">
    <h1>{{ $user->name }}</h1>
    @if($user->headline)<p>{{ $user->headline }}</p>@endif
    @if($user->bio)<p>{{ $user->bio }}</p>@endif
    <h2>Keterampilan</h2>
    @forelse($skills as $skill)
        <span class="pill">{{ $skill->name }}</span>
    @empty
        <p class="muted">Belum ada keterampilan yang ditampilkan.</p>
    @endforelse
    @if($user->certificates_public)
        <h2>Sertifikat</h2>
        @forelse($certificates as $certificate)
            <p>{{ $certificate->program_title }} · <a href="{{ route('certificate.verify', $certificate->verification_code) }}" target="_blank">Verifikasi sertifikat</a></p>
        @empty
            <p class="muted">Belum ada sertifikat publik.</p>
        @endforelse
    @endif
</div>
@endsection
