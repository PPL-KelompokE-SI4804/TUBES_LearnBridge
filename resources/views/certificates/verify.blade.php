@extends('layout',['title'=>'Verifikasi Sertifikat · LearnBridge','theme'=>'cert'])
@section('content')
<section class="auth-shell cert-shell" aria-label="Verifikasi sertifikat">
    <aside class="auth-visual">
        <div>
            @include('certificates.partials.brand')
            <div class="auth-copy">
                <span class="auth-eyebrow">Verifikasi publik</span>
                <h2>Keaslian sertifikat,<br><span>terbukti seketika.</span></h2>
                <p>Setiap sertifikat LearnBridge memiliki kode unik dan QR Code yang dapat diperiksa siapa saja, kapan saja.</p>
            </div>
        </div>
        @include('certificates.partials.art')
        <div class="auth-footnote">Data verifikasi bersumber langsung dari catatan resmi LearnBridge.</div>
    </aside>

    <div class="auth-panel">
        @include('certificates.partials.brand', ['mobile' => true])

        <div class="auth-heading">
            <p class="kicker">Verifikasi sertifikat</p>
            <h1>Cek keaslian sertifikat</h1>
            <p>Halaman ini memeriksa keaslian dan status sertifikat LearnBridge berdasarkan Certificate Code.</p>
        </div>

        @if(!empty($formatError))
        <div class="cert-result is-invalid" role="alert">
            <div class="cert-result-head">
                <span class="cert-result-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 7.5v5.5M12 16.5v.01" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg></span>
                <div>
                    <span class="cert-badge is-revoked">Kode Tidak Valid</span>
                    <h2>Kode sertifikat tidak dapat diperiksa</h2>
                    <p>{{ $formatError }}</p>
                </div>
            </div>
        </div>
        @elseif($code === null)
        {{-- Belum ada kode yang diperiksa: hanya tampilkan form di bawah. --}}
        @elseif(!$certificate)
        <div class="cert-result is-invalid" role="status">
            <div class="cert-result-head">
                <span class="cert-result-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m7 7 10 10M17 7 7 17" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg></span>
                <div>
                    <span class="cert-badge is-revoked">Tidak Ditemukan</span>
                    <h2>Sertifikat tidak ditemukan</h2>
                    <p>Kode <strong>{{ $code }}</strong> tidak terdaftar di LearnBridge. Pastikan kode yang dimasukkan atau yang tertera pada QR Code benar, termasuk huruf kapitalnya.</p>
                </div>
            </div>
        </div>
        @elseif($certificate->revoked_at)
        <div class="cert-result is-invalid" role="status">
            <div class="cert-result-head">
                <span class="cert-result-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="2"/><path d="m6.5 17.5 11-11" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></span>
                <div>
                    <span class="cert-badge is-revoked">Dicabut</span>
                    <h2>Sertifikat telah dicabut</h2>
                    <p>Sertifikat dengan kode <strong>{{ $certificate->verification_code }}</strong> telah dicabut dan <strong>tidak lagi dianggap valid</strong>.</p>
                </div>
            </div>
            <dl class="cert-meta">
                <div><dt>Status</dt><dd>Dicabut</dd></div>
                <div><dt>Nama pemilik</dt><dd>{{ $certificate->learner_name }}</dd></div>
                <div class="is-wide"><dt>Kursus / Program</dt><dd>{{ $certificate->program_title }} ({{ $certificate->program_type === 'bootcamp' ? 'Bootcamp' : 'Kursus' }})</dd></div>
                <div><dt>Institusi</dt><dd>{{ $certificate->institution_name }}</dd></div>
                <div><dt>Certificate Code</dt><dd><span class="cert-code">{{ $certificate->verification_code }}</span></dd></div>
                <div><dt>Tanggal penerbitan</dt><dd>{{ \Illuminate\Support\Carbon::parse($certificate->issued_at)->translatedFormat('d F Y') }}</dd></div>
                <div><dt>Tanggal pencabutan</dt><dd>{{ \Illuminate\Support\Carbon::parse($certificate->revoked_at)->translatedFormat('d F Y') }}</dd></div>
                <div class="is-wide"><dt>Alasan pencabutan</dt><dd>{{ $certificate->revocation_reason }}</dd></div>
            </dl>
        </div>
        @else
        <div class="cert-result is-valid" role="status">
            <div class="cert-result-head">
                <span class="cert-result-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 12.5 4 4 8-9" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                <div>
                    <span class="cert-badge is-valid">Valid / Terbit</span>
                    <h2>Sertifikat valid</h2>
                    <p>Sertifikat ini <strong>asli</strong> dan tercatat di LearnBridge.</p>
                </div>
            </div>
            <dl class="cert-meta">
                <div><dt>Status</dt><dd>Valid / Terbit</dd></div>
                <div><dt>Nama pemilik</dt><dd>{{ $certificate->learner_name }}</dd></div>
                <div class="is-wide"><dt>Kursus / Program</dt><dd>{{ $certificate->program_title }} ({{ $certificate->program_type === 'bootcamp' ? 'Bootcamp' : 'Kursus' }})</dd></div>
                <div><dt>Institusi</dt><dd>{{ $certificate->institution_name }}</dd></div>
                <div><dt>Tanggal penerbitan</dt><dd>{{ \Illuminate\Support\Carbon::parse($certificate->issued_at)->translatedFormat('d F Y') }}</dd></div>
                <div class="is-wide"><dt>Certificate Code</dt><dd><span class="cert-code">{{ $certificate->verification_code }}</span></dd></div>
            </dl>
        </div>
        @endif

        <h2 class="cert-section-title">{{ $code === null ? 'Masukkan kode sertifikat' : 'Periksa kode lain' }}</h2>
        <form class="auth-form" method="get" action="/certificates/verify">
            <label for="code">Certificate Code</label>
            <div class="auth-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3" stroke="currentColor" stroke-width="1.7"/><path d="M7 10h4M7 14h7M16.5 10v.01" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                <input id="code" name="code" type="text" placeholder="Contoh: LB-{{ now()->format('Y') }}-AB12C" autocomplete="off" required maxlength="{{ \App\Models\Certificate::CODE_MAX_LENGTH }}" pattern="\s*[A-Za-z0-9\-]+\s*" title="Kode hanya berisi huruf, angka, dan tanda hubung." @if(!empty($formatError)) value="{{ $code }}" aria-invalid="true" aria-describedby="code-error" @endif>
            </div>
            @if(!empty($formatError))<p id="code-error" role="alert" style="margin:6px 0 0;color:#c2413a;font-weight:600">{{ $formatError }}</p>@endif
            <button class="auth-submit" type="submit">
                Periksa Keaslian
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
        </form>

        <p class="auth-security">
            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 2.5 4 5v4.2c0 3.8 2.6 6.7 6 8.3 3.4-1.6 6-4.5 6-8.3V5l-6-2.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="m7.5 10 1.7 1.7 3.4-3.6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            Verifikasi terbuka untuk publik tanpa perlu masuk
        </p>
    </div>
</section>
@endsection
