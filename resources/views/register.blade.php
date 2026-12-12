@extends('layout',['title'=>'Daftar · LearnBridge'])

@section('content')
@php($selectedRole = in_array(old('role', 'pelajar'), ['pelajar', 'institusi'], true) ? old('role', 'pelajar') : 'pelajar')
<section class="auth-shell auth-shell-register" aria-label="Buat akun LearnBridge">
    <aside class="auth-visual">
        <div>
            <a class="auth-brand" href="/" aria-label="LearnBridge beranda">
                <span class="auth-logo" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none"><path d="M6 8.5c0-1.1.9-2 2-2h6.2c1.4 0 2.8.5 3.8 1.5 1-1 2.4-1.5 3.8-1.5H24c1.1 0 2 .9 2 2V23c0 .8-.8 1.4-1.6 1.1-1.5-.6-3.1-.9-4.7-.9-1.4 0-2.7.4-3.7 1.2-1-.8-2.3-1.2-3.7-1.2-1.6 0-3.2.3-4.7.9C6.8 24.4 6 23.8 6 23V8.5Z" stroke="white" stroke-width="1.8" stroke-linejoin="round"/><path d="M16 8v16M9.5 11h3.2M19.3 11h3.2M9.5 15h3.2M19.3 15h3.2" stroke="white" stroke-width="1.6" stroke-linecap="round"/></svg>
                </span>
                <span>LearnBridge</span>
            </a>

            <div class="auth-copy">
                <span class="auth-eyebrow">Mulai dari sini</span>
                <h2>Ruang baru untuk<br><span>bertumbuh.</span></h2>
                <p>Buat akun untuk menemukan kelas, berbagi pengetahuan, dan membangun keterampilan bersama komunitas LearnBridge.</p>
            </div>
        </div>

        <svg class="auth-art" viewBox="0 0 480 300" role="img" aria-label="Ilustrasi komunitas belajar">
            <defs>
                <linearGradient id="registerCard" x1="80" y1="40" x2="390" y2="260" gradientUnits="userSpaceOnUse"><stop stop-color="#fff" stop-opacity=".18"/><stop offset="1" stop-color="#fff" stop-opacity=".06"/></linearGradient>
                <linearGradient id="registerBook" x1="168" y1="170" x2="320" y2="245" gradientUnits="userSpaceOnUse"><stop stop-color="#75ead4"/><stop offset="1" stop-color="#27b8b1"/></linearGradient>
            </defs>
            <circle cx="365" cy="70" r="28" fill="#F8C977"/><path d="M365 54v32M349 70h32" stroke="white" stroke-width="2" stroke-linecap="round"/>
            <rect x="62" y="55" width="350" height="190" rx="22" fill="url(#registerCard)" stroke="#D8F6F0" stroke-opacity=".3"/>
            <circle cx="157" cy="119" r="27" fill="#49cbb5"/><path d="M110 190c4-28 21-42 47-42s43 14 47 42" fill="#49cbb5" fill-opacity=".75"/>
            <circle cx="321" cy="119" r="27" fill="#F0B96C"/><path d="M274 190c4-28 21-42 47-42s43 14 47 42" fill="#F0B96C" fill-opacity=".75"/>
            <path d="M181 222c20-17 38-25 57-25s37 8 58 25v20c-21-13-40-20-58-20s-37 7-57 20v-20Z" fill="url(#registerBook)" stroke="#B5FFF0" stroke-width="2" stroke-linejoin="round"/><path d="M238 198v44" stroke="#E9FFFA" stroke-width="2"/>
            <path d="m258 55 5-11 5 11 11 5-11 5-5 11-5-11-11-5 11-5Z" fill="#8CEED8"/>
        </svg>

        <div class="auth-footnote">Satu langkah kecil hari ini, satu peluang besar esok.</div>
    </aside>

    <div class="auth-panel auth-register-panel">
        <a class="auth-brand auth-mobile-brand" href="/" aria-label="LearnBridge beranda">
            <span class="auth-logo" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><path d="M6 8.5c0-1.1.9-2 2-2h6.2c1.4 0 2.8.5 3.8 1.5 1-1 2.4-1.5 3.8-1.5H24c1.1 0 2 .9 2 2V23c0 .8-.8 1.4-1.6 1.1-1.5-.6-3.1-.9-4.7-.9-1.4 0-2.7.4-3.7 1.2-1-.8-2.3-1.2-3.7-1.2-1.6 0-3.2.3-4.7.9C6.8 24.4 6 23.8 6 23V8.5Z" stroke="white" stroke-width="1.8" stroke-linejoin="round"/><path d="M16 8v16M9.5 11h3.2M19.3 11h3.2M9.5 15h3.2M19.3 15h3.2" stroke="white" stroke-width="1.6" stroke-linecap="round"/></svg></span>
            <span>LearnBridge</span>
        </a>

        <div class="auth-heading">
            <p class="kicker">Selamat datang</p>
            <h1>Buat akun baru</h1>
            <p>Isi data berikut untuk memulai perjalanan belajarmu.</p>
        </div>

        <form class="auth-form auth-register-form" method="post" action="{{ url('/register') }}">
            @csrf
            <label for="register-name">Nama lengkap</label>
            <div class="auth-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.7"/><path d="M4.5 20c.7-3.5 3.2-5.3 7.5-5.3s6.8 1.8 7.5 5.3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                <input id="register-name" name="name" type="text" value="{{ old('name') }}" placeholder="Nama Anda" autocomplete="name" maxlength="120" required autofocus>
            </div>

            <label for="register-email">Alamat email</label>
            <div class="auth-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <input id="register-email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required>
            </div>

            <label for="register-role">Jenis akun</label>
            <div class="auth-input-wrap auth-select-wrap" data-role-picker>
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="9" cy="8" r="3" stroke="currentColor" stroke-width="1.7"/><path d="M3.5 19c.5-2.8 2.3-4.2 5.5-4.2 1.5 0 2.7.3 3.6 1M16 11v8m-4-4h8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                <input type="hidden" name="role" id="register-role" value="{{ $selectedRole }}">
                <button class="auth-select-trigger" type="button" id="register-role-trigger" aria-haspopup="listbox" aria-expanded="false" aria-controls="register-role-options"><span data-role-label>{{ $selectedRole === 'institusi' ? 'Institusi / penyedia' : 'Pelajar' }}</span></button>
                <div class="auth-select-options" id="register-role-options" role="listbox" aria-label="Pilih jenis akun">
                    <button class="auth-select-option" type="button" role="option" data-role-option="pelajar" aria-selected="{{ $selectedRole === 'pelajar' ? 'true' : 'false' }}">Pelajar</button>
                    <button class="auth-select-option" type="button" role="option" data-role-option="institusi" aria-selected="{{ $selectedRole === 'institusi' ? 'true' : 'false' }}">Institusi / penyedia</button>
                </div>
            </div>

            <label for="register-password">Kata sandi</label>
            <div class="auth-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="3" stroke="currentColor" stroke-width="1.7"/><path d="M8 10V7a4 4 0 1 1 8 0v3M12 14v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                <input id="register-password" name="password" type="password" placeholder="Minimal 8 karakter" autocomplete="new-password" minlength="8" required>
                <button class="auth-password-toggle" type="button" data-password-toggle="register-password" aria-controls="register-password" aria-pressed="false">Tampilkan</button>
            </div>

            <label for="register-password-confirmation">Ulangi kata sandi</label>
            <div class="auth-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="3" stroke="currentColor" stroke-width="1.7"/><path d="M8 10V7a4 4 0 1 1 8 0v3M12 14v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                <input id="register-password-confirmation" name="password_confirmation" type="password" placeholder="Ketik ulang kata sandi" autocomplete="new-password" minlength="8" required>
                <button class="auth-password-toggle" type="button" data-password-toggle="register-password-confirmation" aria-controls="register-password-confirmation" aria-pressed="false">Tampilkan</button>
            </div>

            <button class="auth-submit" type="submit">Buat akun LearnBridge <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
        </form>

        <p class="auth-register-note">Akun institusi perlu diverifikasi admin sebelum dapat menerbitkan program.</p>
        <div class="auth-divider">Bergabunglah bersama kami</div>
        <p class="auth-register">Sudah punya akun? <a href="/login">Masuk sekarang</a></p>
    </div>
</section>
<script>
    (() => {
        const picker = document.querySelector('[data-role-picker]');
        if (!picker) return;

        const value = picker.querySelector('#register-role');
        const trigger = picker.querySelector('#register-role-trigger');
        const label = picker.querySelector('[data-role-label]');
        const options = [...picker.querySelectorAll('[data-role-option]')];

        const closePicker = (restoreFocus = false) => {
            picker.classList.remove('is-open');
            trigger.setAttribute('aria-expanded', 'false');
            if (restoreFocus) trigger.focus();
        };

        const openPicker = () => {
            picker.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            (options.find((option) => option.dataset.roleOption === value.value) || options[0])?.focus();
        };

        const chooseOption = (option) => {
            value.value = option.dataset.roleOption;
            label.textContent = option.textContent.trim();
            options.forEach((item) => item.setAttribute('aria-selected', String(item === option)));
            closePicker(true);
        };

        trigger.addEventListener('click', () => {
            picker.classList.contains('is-open') ? closePicker() : openPicker();
        });
        trigger.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                event.preventDefault();
                openPicker();
            }
        });
        options.forEach((option, index) => {
            option.addEventListener('click', () => chooseOption(option));
            option.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    event.preventDefault();
                    closePicker(true);
                } else if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                    event.preventDefault();
                    const offset = event.key === 'ArrowDown' ? 1 : -1;
                    options[(index + offset + options.length) % options.length].focus();
                } else if (event.key === 'Home' || event.key === 'End') {
                    event.preventDefault();
                    options[event.key === 'Home' ? 0 : options.length - 1].focus();
                }
            });
        });
        document.addEventListener('click', (event) => {
            if (!picker.contains(event.target)) closePicker();
        });
    })();

    document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
        const password = document.getElementById(toggle.dataset.passwordToggle);
        if (!password) return;

        toggle.addEventListener('click', () => {
            const isVisible = password.type === 'text';
            password.type = isVisible ? 'password' : 'text';
            toggle.textContent = isVisible ? 'Tampilkan' : 'Sembunyikan';
            toggle.setAttribute('aria-pressed', String(!isVisible));
        });
    });
</script>
@endsection
