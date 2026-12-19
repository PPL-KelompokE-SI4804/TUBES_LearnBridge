@extends('layout',['title'=>'Sertifikat Saya · LearnBridge','theme'=>'cert'])
@section('content')
<section class="cert-intro auth-copy">
    <a class="cert-back" href="/dashboard">← Kembali ke Dashboard</a>
    <span class="auth-eyebrow">Sertifikat saya</span>
    <h2>Sertifikat<br><span>Pembelajaran</span></h2>
    <p>Daftar seluruh sertifikat yang Anda peroleh, termasuk yang telah dicabut. Informasi ini bersifat pribadi dan hanya dapat diakses oleh Anda.</p>
</section>

<section class="cert-board" aria-label="Daftar sertifikat saya">
    <div class="cert-privacy">
        <div class="cert-privacy-info">
            <span class="cert-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.7"/></svg></span>
            <div>
                <p>
                    @if($publicVisibility)
                    Sertifikat Anda yang belum dicabut <strong>tampil</strong> di profil publik Anda.
                    @else
                    Sertifikat Anda saat ini <strong>tidak tampil</strong> di profil publik Anda.
                    @endif
                </p>
                @if(!auth()->user()->profile_public)
                <p>Profil publik Anda sedang nonaktif. Aktifkan "Profil dapat dilihat publik" di Dashboard agar sertifikat dapat dilihat orang lain.</p>
                @else
                <p><a href="/profil/publik/{{ auth()->id() }}" target="_blank">Lihat profil publik →</a></p>
                @endif
                <p>Pengaturan ini tidak memengaruhi halaman Sertifikat Saya maupun hasil verifikasi publik sertifikat.</p>
            </div>
        </div>
        <form method="post" action="/sertifikat-saya/visibilitas" data-submit-once>
            @csrf
            <input type="hidden" name="certificates_public" value="{{ $publicVisibility ? 0 : 1 }}">
            <button class="cert-btn {{ $publicVisibility ? '' : 'is-primary' }}" type="submit">{{ $publicVisibility ? 'Sembunyikan dari profil publik' : 'Tampilkan di profil publik' }}</button>
        </form>
    </div>

    <div class="cert-board-head auth-heading">
        <div>
            <p class="kicker">Koleksi sertifikat</p>
            <h2>Daftar sertifikat</h2>
        </div>
        <span class="cert-count">{{ $certificates->count() }} sertifikat</span>
    </div>

    {{-- Periksa kode sertifikat lain (dipindah dari dashboard). Membuka halaman verifikasi publik kode tersebut. --}}
    <form class="auth-form cert-verify-inline" method="get" action="/certificates/verify">
        <label for="verify-code">Punya kode sertifikat lain? Periksa keasliannya</label>
        <div class="cert-verify-row">
            <div class="auth-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3" stroke="currentColor" stroke-width="1.7"/><path d="M7 10h4M7 14h7M16.5 10v.01" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                <input id="verify-code" name="code" type="text" placeholder="Contoh: LB-{{ now()->format('Y') }}-AB12C" autocomplete="off" required maxlength="{{ \App\Models\Certificate::CODE_MAX_LENGTH }}" pattern="\s*[A-Za-z0-9\-]+\s*" title="Kode hanya berisi huruf, angka, dan tanda hubung.">
            </div>
            <button class="cert-btn is-primary" type="submit">Periksa Keaslian →</button>
        </div>
    </form>

    @if($certificates->isEmpty())
    <div class="cert-empty">
        <span class="cert-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="10" r="5" stroke="currentColor" stroke-width="1.7"/><path d="m9.5 14.5-1.5 6 4-2 4 2-1.5-6" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></span>
        <p>Belum ada sertifikat yang diterbitkan untuk Anda. Selesaikan seluruh materi dan kuis pada program yang Anda daftari, lalu sertifikat akan diterbitkan oleh admin.</p>
    </div>
    @else
    <div class="cert-grid">
        @foreach($certificates as $certificate)
        <article class="cert-card{{ $certificate->revoked_at ? ' is-revoked' : '' }}">
            <div class="cert-card-top">
                <div class="cert-card-row">
                    <span class="cert-card-brand">@include('certificates.partials.logo') LearnBridge</span>
                    @if($certificate->revoked_at)
                    <span class="cert-badge is-revoked">Dicabut</span>
                    @else
                    <span class="cert-badge is-valid">Terbit</span>
                    @endif
                </div>
                <p class="cert-card-label">Diberikan kepada</p>
                <p class="cert-card-name">{{ $certificate->learner_name }}</p>
            </div>
            <div class="cert-card-body">
                <div>
                    <span class="cert-card-type">{{ $certificate->program_type === 'bootcamp' ? 'Bootcamp' : 'Kursus' }}</span>
                    <h3 class="cert-card-program">{{ $certificate->program_title }}</h3>
                </div>
                <dl class="cert-meta">
                    <div><dt>Penyedia</dt><dd>{{ $certificate->institution_name }}</dd></div>
                    <div><dt>Diterbitkan</dt><dd>{{ \Illuminate\Support\Carbon::parse($certificate->issued_at)->translatedFormat('d F Y') }}</dd></div>
                    <div class="is-wide"><dt>Kode sertifikat</dt><dd><span class="cert-code">{{ $certificate->verification_code }}</span></dd></div>
                </dl>
                @if($certificate->revoked_at)
                <p class="cert-reason"><strong>Alasan pencabutan:</strong> {{ $certificate->revocation_reason }}</p>
                @endif
            </div>
            <div class="cert-card-foot">
                @if(!$certificate->revoked_at)
                <a class="cert-btn is-primary" href="/sertifikat/{{ $certificate->id }}/pdf">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 4v11m0 0-4.5-4.5M12 15l4.5-4.5M5 19h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Unduh PDF
                </a>
                @endif
                <a class="cert-btn" href="/sertifikat/{{ $certificate->id }}/cetak" target="_blank">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 9V4h10v5M7 17H5a1 1 0 0 1-1-1v-6a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v6a1 1 0 0 1-1 1h-2M7 14h10v6H7z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
                    Lihat / Cetak
                </a>
                <a class="cert-btn" href="/certificates/verify/{{ $certificate->verification_code }}" target="_blank">
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 2.5 4 5v4.2c0 3.8 2.6 6.7 6 8.3 3.4-1.6 6-4.5 6-8.3V5l-6-2.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="m7.5 10 1.7 1.7 3.4-3.6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Verifikasi
                </a>
            </div>
        </article>
        @endforeach
    </div>
    @endif
</section>
@include('partials.submit-once')
@endsection
