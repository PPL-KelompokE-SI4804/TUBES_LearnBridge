@extends('layout', ['title' => 'Profil Publik · LearnBridge', 'theme' => 'cert'])

@section('content')
<style>
    .public-profile-intro{width:min(100%,1040px)}
    .public-profile-hero{display:flex;align-items:center;gap:22px;margin:18px 0 12px}
    .public-profile-avatar{width:104px;height:104px;display:grid;place-items:center;flex:0 0 104px;overflow:hidden;border:3px solid #ffffff44;border-radius:50%;background:#ffffff16;color:#9cebdc;box-shadow:0 12px 34px #06142655}
    .public-profile-avatar img{width:100%;height:100%;object-fit:cover}
    .public-profile-avatar svg{width:48px;height:48px}
    .public-profile-identity{min-width:0}
    .public-profile-identity h1{margin:0;color:#fff;font-size:clamp(2rem,4vw,3.3rem);line-height:1.06;letter-spacing:-.055em;overflow-wrap:anywhere}
    .public-profile-identity .public-profile-headline{margin:8px 0 0;color:#a8ecdf;font-size:1.08rem;font-weight:650}
    .public-profile-bio{max-width:760px;margin:14px 0 0!important;color:#d1dce8!important;line-height:1.7!important;white-space:pre-line}
    .public-profile-board .cert-board-head{align-items:center}
    .public-profile-board .cert-board-head p:not(.kicker){margin-top:8px}
    .public-profile-skills{display:flex;flex-wrap:wrap;gap:10px}
    .public-profile-skill{display:inline-flex;align-items:center;padding:9px 14px;border:1px solid #cceee7;border-radius:999px;background:#effaf7;color:#117f7a;font-size:.9rem;font-weight:700}
    .public-profile-empty{margin:0;color:#718096}
    .public-profile-divider{height:1px;margin:28px 0;border:0;background:#e7edf3}
    .public-profile-certificates{display:grid;gap:12px}
    .public-profile-certificate{display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;padding:16px 18px;border:1px solid #e5edf3;border-radius:15px;background:#f9fbfd}
    .public-profile-certificate h3{margin:0 0 5px;color:#18324d;font-size:1rem}
    .public-profile-certificate p{margin:0;color:#718096;font-size:.85rem}
    .public-profile-certificate a{color:#108c88;font-weight:750;text-decoration:none}
    .public-profile-certificate a:hover{text-decoration:underline}
    @media(max-width:600px){.public-profile-hero{align-items:flex-start;gap:15px}.public-profile-avatar{width:76px;height:76px;flex-basis:76px}.public-profile-avatar svg{width:38px;height:38px}.public-profile-board{padding:22px 16px!important}.public-profile-certificate{align-items:flex-start}}
</style>

<section class="cert-intro auth-copy public-profile-intro">
    <a class="cert-back" href="/login">← Kembali</a>
    <span class="auth-eyebrow">Profil pelajar publik</span>
    <div class="public-profile-hero">
        <span class="public-profile-avatar" aria-hidden="true">
            @if($user->profile_photo_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->profile_photo_path))
                <img src="{{ route('public.profile.photo', $user->id) }}" alt="">
            @else
                <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.5"/><path d="M4.5 20c.7-3.5 3.2-5.3 7.5-5.3s6.8 1.8 7.5 5.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            @endif
        </span>
        <div class="public-profile-identity">
            <h1>{{ $user->name }}</h1>
            @if($user->headline)<p class="public-profile-headline">{{ $user->headline }}</p>@endif
        </div>
    </div>
    @if($user->bio)<p class="public-profile-bio">{{ $user->bio }}</p>@endif
</section>

<section class="cert-board public-profile-board" aria-label="Informasi profil publik {{ $user->name }}">
    <div class="cert-board-head auth-heading">
        <div>
            <p class="kicker">Profil profesional</p>
            <h2>Keterampilan</h2>
            <p class="muted">Kemampuan yang dicantumkan pada profil ini.</p>
        </div>
        <span class="cert-count">{{ $skills->count() }} keterampilan</span>
    </div>

    @if($skills->isEmpty())
        <p class="public-profile-empty">Belum ada keterampilan yang ditampilkan.</p>
    @else
        <div class="public-profile-skills">
            @foreach($skills as $skill)
                <span class="public-profile-skill">{{ $skill->name }}</span>
            @endforeach
        </div>
    @endif

    @if($user->certificates_public)
        <hr class="public-profile-divider">
        <div class="cert-board-head auth-heading">
            <div>
                <p class="kicker">Pencapaian belajar</p>
                <h2>Sertifikat</h2>
                <p class="muted">Sertifikat yang diizinkan pemilik profil untuk ditampilkan.</p>
            </div>
            <span class="cert-count">{{ $certificates->count() }} sertifikat</span>
        </div>

        @if($certificates->isEmpty())
            <p class="public-profile-empty">Belum ada sertifikat publik.</p>
        @else
            <div class="public-profile-certificates">
                @foreach($certificates as $certificate)
                    <article class="public-profile-certificate">
                        <div>
                            <h3>{{ $certificate->program_title ?: 'Program LearnBridge' }}</h3>
                            <p>Diterbitkan {{ $certificate->issued_at ? \Illuminate\Support\Carbon::parse($certificate->issued_at)->format('d M Y') : '—' }}</p>
                        </div>
                        <a href="{{ route('certificate.verify', $certificate->verification_code) }}" target="_blank" rel="noopener">Verifikasi sertifikat ↗</a>
                    </article>
                @endforeach
            </div>
        @endif
    @endif
</section>
@endsection
