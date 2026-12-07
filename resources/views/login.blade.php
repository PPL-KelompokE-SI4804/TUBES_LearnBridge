@extends('layout',['title'=>'Masuk · LearnBridge'])

@section('content')
<section class="auth-shell" aria-label="Masuk ke LearnBridge">
    <aside class="auth-visual">
        <div>
            <a class="auth-brand" href="/" aria-label="LearnBridge beranda">
                <span class="auth-logo" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none"><path d="M6 8.5c0-1.1.9-2 2-2h6.2c1.4 0 2.8.5 3.8 1.5 1-1 2.4-1.5 3.8-1.5H24c1.1 0 2 .9 2 2V23c0 .8-.8 1.4-1.6 1.1-1.5-.6-3.1-.9-4.7-.9-1.4 0-2.7.4-3.7 1.2-1-.8-2.3-1.2-3.7-1.2-1.6 0-3.2.3-4.7.9C6.8 24.4 6 23.8 6 23V8.5Z" stroke="white" stroke-width="1.8" stroke-linejoin="round"/><path d="M16 8v16M9.5 11h3.2M19.3 11h3.2M9.5 15h3.2M19.3 15h3.2" stroke="white" stroke-width="1.6" stroke-linecap="round"/></svg>
                </span>
                <span>LearnBridge</span>
            </a>

            <div class="auth-copy">
                <span class="auth-eyebrow">Ruang tumbuh bersama</span>
                <h2>Belajar hari ini,<br><span>siap untuk esok.</span></h2>
                <p>Temukan kelas, bangun keterampilan, dan hubungkan setiap langkah belajarmu dengan peluang baru.</p>
            </div>
        </div>

        <svg class="auth-art" viewBox="0 0 480 300" role="img" aria-label="Ilustrasi perjalanan belajar dan pencapaian">
            <defs>
                <linearGradient id="artCard" x1="73" y1="47" x2="398" y2="266" gradientUnits="userSpaceOnUse"><stop stop-color="#fff" stop-opacity=".18"/><stop offset="1" stop-color="#fff" stop-opacity=".06"/></linearGradient>
                <linearGradient id="bookFill" x1="165" y1="155" x2="315" y2="250" gradientUnits="userSpaceOnUse"><stop stop-color="#75ead4"/><stop offset="1" stop-color="#27b8b1"/></linearGradient>
                <filter id="softShadow" x="100" y="45" width="330" height="240" color-interpolation-filters="sRGB" filterUnits="userSpaceOnUse"><feGaussianBlur stdDeviation="12"/></filter>
            </defs>
            <ellipse cx="263" cy="242" rx="137" ry="23" fill="#07182B" fill-opacity=".45" filter="url(#softShadow)"/>
            <circle cx="368" cy="75" r="29" fill="#F8C977" fill-opacity=".95"/>
            <path d="M367 59v32M351 75h32M356 64l22 22M378 64l-22 22" stroke="#fff" stroke-opacity=".72" stroke-width="2" stroke-linecap="round"/>
            <rect x="62" y="58" width="350" height="185" rx="22" fill="url(#artCard)" stroke="#D8F6F0" stroke-opacity=".25"/>
            <rect x="82" y="78" width="120" height="137" rx="14" fill="#0D263F" fill-opacity=".55" stroke="#A9E8DE" stroke-opacity=".18"/>
            <rect x="99" y="95" width="86" height="9" rx="4.5" fill="#E4F7F4" fill-opacity=".84"/>
            <rect x="99" y="113" width="62" height="6" rx="3" fill="#B5CEDB" fill-opacity=".5"/>
            <rect x="99" y="132" width="86" height="48" rx="9" fill="#1C9C9A" fill-opacity=".32"/>
            <path d="m110 164 17-14 14 9 20-18 14 12" stroke="#68E2C9" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="333" cy="117" r="31" fill="#122F4B" stroke="#D8F6F0" stroke-opacity=".2"/>
            <path d="M333 99v19l13 8" stroke="#70E4CF" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="333" cy="117" r="22" stroke="#70E4CF" stroke-opacity=".38" stroke-width="2"/>
            <path d="M204 222c21-18 39-27 57-27s37 9 59 27v23c-22-15-41-22-59-22s-36 7-57 22v-23Z" fill="url(#bookFill)" stroke="#B5FFF0" stroke-width="2" stroke-linejoin="round"/>
            <path d="M261 197v48M220 224c14-8 27-12 41-12M277 212c14 0 27 4 41 12" stroke="#E9FFFA" stroke-opacity=".8" stroke-width="2" stroke-linecap="round"/>
            <path d="m259 58 5-11 5 11 11 5-11 5-5 11-5-11-11-5 11-5Z" fill="#8CEED8"/>
            <circle cx="93" cy="43" r="5" fill="#F6C979"/><circle cx="395" cy="203" r="6" fill="#74E5D0"/>
            <path d="m393 191 2 8 8 4-8 2-2 8-3-8-7-2 7-4 3-8Z" fill="#F8C977"/>
        </svg>

        <div class="auth-footnote">Satu langkah kecil hari ini, satu peluang besar esok.</div>
    </aside>

    <div class="auth-panel">
        <a class="auth-brand auth-mobile-brand" href="/" aria-label="LearnBridge beranda">
            <span class="auth-logo" aria-hidden="true">
                <svg viewBox="0 0 32 32" fill="none"><path d="M6 8.5c0-1.1.9-2 2-2h6.2c1.4 0 2.8.5 3.8 1.5 1-1 2.4-1.5 3.8-1.5H24c1.1 0 2 .9 2 2V23c0 .8-.8 1.4-1.6 1.1-1.5-.6-3.1-.9-4.7-.9-1.4 0-2.7.4-3.7 1.2-1-.8-2.3-1.2-3.7-1.2-1.6 0-3.2.3-4.7.9C6.8 24.4 6 23.8 6 23V8.5Z" stroke="white" stroke-width="1.8" stroke-linejoin="round"/><path d="M16 8v16M9.5 11h3.2M19.3 11h3.2M9.5 15h3.2M19.3 15h3.2" stroke="white" stroke-width="1.6" stroke-linecap="round"/></svg>
            </span>
            <span>LearnBridge</span>
        </a>

        <div class="auth-heading">
            <p class="kicker">Selamat datang kembali</p>
            <h1>Masuk ke akunmu</h1>
            <p>Lanjutkan perjalanan belajar dan kelola kompetensimu.</p>
        </div>

        <form class="auth-form" method="post" action="{{ url('/login') }}">
            @csrf
            <label for="email">Alamat email</label>
            <div class="auth-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required autofocus>
            </div>

            <label for="password">Kata sandi</label>
            <div class="auth-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="3" stroke="currentColor" stroke-width="1.7"/><path d="M8 10V7a4 4 0 1 1 8 0v3M12 14v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                <input id="password" name="password" type="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                <button class="auth-password-toggle" type="button" id="toggle-password" aria-controls="password" aria-pressed="false">Tampilkan</button>
            </div>

            <div class="auth-options">
                <label class="auth-remember"><input type="checkbox" name="remember" value="1" @checked(old('remember'))><span>Ingat saya</span></label>
            </div>

            <button class="auth-submit" type="submit">
                Masuk ke LearnBridge
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
        </form>

        <div class="auth-divider">Mulai belajar bersama</div>
        <p class="auth-register">Belum punya akun? <a href="/register">Daftar sekarang</a></p>
        <p class="auth-security">
            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 2.5 4 5v4.2c0 3.8 2.6 6.7 6 8.3 3.4-1.6 6-4.5 6-8.3V5l-6-2.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="m7.5 10 1.7 1.7 3.4-3.6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            Akses aman untuk perjalanan belajarmu
        </p>
    </div>
</section>
<script>
    (() => {
        const password = document.getElementById('password');
        const toggle = document.getElementById('toggle-password');
        if (!password || !toggle) return;

        toggle.addEventListener('click', () => {
            const isVisible = password.type === 'text';
            password.type = isVisible ? 'password' : 'text';
            toggle.textContent = isVisible ? 'Tampilkan' : 'Sembunyikan';
            toggle.setAttribute('aria-pressed', String(!isVisible));
        });
    })();
</script>
@endsection
