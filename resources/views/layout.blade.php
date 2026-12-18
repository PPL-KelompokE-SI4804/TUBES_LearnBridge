@php
    $isAuthPage = request()->routeIs('login') || request()->is('register');
    $isProfilePage = request()->is('profil');
    $isCertPage = $isProfilePage || in_array($theme ?? null, ['cert', 'note', 'bookmark', 'course'], true);
    $isBlueModulePage = request()->is(
        'dashboard',
        'katalog',
        'course/*',
        'bootcamp/*',
        'modul/akun',
        'modul/institusi',
        'modul/progres',
        'modul/kursus',
        'modul/kursus/*',
        'modul/bootcamp',
        'modul/bootcamp/*',
        'modul/materi',
        'modul/materi/*'
    );
    $useAuthAlerts = $isAuthPage || $isCertPage;

    $profilePhotoPath = auth()->check() ? auth()->user()->profile_photo_path : null;
    $profilePhotoUrl = $profilePhotoPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($profilePhotoPath)
        ? route('profile.photo')
        : null;

    $isPbiAdminPage = request()->is('admin/institusi', 'admin/institusi/*', 'admin/verifikasi-institusi', 'admin/verifikasi-institusi/*', 'admin/kategori', 'admin/kategori/*');

    $bodyClass = match (true) {
        $isAuthPage => 'auth-screen',
        $isCertPage => 'auth-screen cert-screen',
        $isPbiAdminPage => 'blue-panel-screen',
        $isBlueModulePage => 'blue-panel-screen',
        default => '',
    };

    $mainClass = match (true) {
        $isAuthPage => 'auth-main',
        $isCertPage => 'auth-main cert-main',
        default => 'wrap',
    };

    $noteFeedbackInline = $__env->hasSection('note_feedback') || $__env->hasSection('bookmark_feedback');
    $hasAlerts = session('success') || $errors->any();
@endphp
<!doctype html>
<html lang="id" class="{{ $bodyClass }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'LearnBridge' }}</title>
    <style>
        /* =========================================================
           Base & Global Layout
        ========================================================= */
        :root {
            font-family: Inter, Segoe UI, Arial, sans-serif;
            color: #1c2841;
            background: #f4f7fb;
        }

        html {
            min-height: 100%;
            background: #f4f7fb;
        }

        html.auth-screen,
        html.cert-screen,
        html.blue-panel-screen {
            background-color: #101d37;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
        }

        h1 {
            margin-top: 0;
        }

        .top {
            background: #163b67;
            color: white;
            padding: 15px 5vw;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top a {
            color: white;
            text-decoration: none;
            font-weight: 700;
        }

        .wrap {
            max-width: 1100px;
            margin: 32px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border: 1px solid #e4eaf2;
            border-radius: 12px;
            padding: 20px;
            margin: 14px 0;
            box-shadow: 0 4px 14px #14345b0a;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 14px;
        }

        .grid .card {
            margin: 0;
        }

        .btn {
            display: inline-block;
            border: 0;
            border-radius: 8px;
            padding: 10px 14px;
            background: #1d67ad;
            color: #fff;
            text-decoration: none;
            cursor: pointer;
            font-weight: 600;
        }

        .btn.secondary {
            background: #e9f1fa;
            color: #164a7b;
        }

        input,
        textarea,
        select {
            display: block;
            width: 100%;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            margin: 6px 0 14px;
            font: inherit;
        }

        label {
            font-weight: 600;
            font-size: .92rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: .9rem;
        }

        th,
        td {
            text-align: left;
            padding: 10px;
            border-bottom: 1px solid #e8edf3;
            vertical-align: top;
        }

        th {
            color: #40556d;
        }

        .muted {
            color: #64748b;
        }

        .success {
            padding: 12px;
            background: #e8f7ef;
            color: #17633c;
            border-radius: 8px;
        }

        .error {
            color: #b42318;
        }

        .actions {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .pill {
            display: inline-block;
            padding: 4px 9px;
            border-radius: 20px;
            background: #e9f1fa;
            color: #164a7b;
            font-size: .8rem;
        }

        /* Topbar Profile & Identity */
        .top-actions {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .top-identity {
            color: #ffffffd9;
            font-size: .9rem;
        }

        .top-profile {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border: 1px solid #ffffff38;
            border-radius: 10px;
            color: #fff !important;
            background: #ffffff12;
            transition: background .18s, border-color .18s;
        }

        .top-profile:hover {
            background: #ffffff24;
            border-color: #ffffff70;
        }

        .top-profile svg {
            width: 19px;
            height: 19px;
            flex: 0 0 19px;
        }

        .top-profile-avatar {
            display: block;
            width: 32px;
            height: 32px;
            flex: 0 0 32px;
            object-fit: cover;
            border: 2px solid #ffffffb3;
            border-radius: 50%;
        }

        .top-profile-fallback {
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            flex: 0 0 32px;
            border: 1px solid #ffffff5c;
            border-radius: 50%;
            background: #ffffff20;
        }

        .top-profile-fallback svg {
            width: 19px;
            height: 19px;
        }

        .top-profile:focus-visible {
            outline: 3px solid #8eeedc;
            outline-offset: 3px;
        }

        @media (max-width: 600px) {
            .top {
                padding: 12px 4vw;
            }

            .top-actions {
                gap: 8px;
            }

            .top-identity,
            .top-profile-label {
                display: none;
            }

            .top-profile {
                width: 40px;
                height: 40px;
                justify-content: center;
                padding: 0;
            }
        }

        /* =========================================================
           Login & Register Pages (auth-*)
        ========================================================= */
        .auth-screen {
            min-height: 100vh;
            background: #101d37;
            color: #18243b;
        }

        .auth-main {
            min-height: 100vh;
            padding: clamp(20px, 5vw, 72px);
            display: grid;
            place-items: center;
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 12% 15%, #1c416b 0, transparent 34%),
                radial-gradient(ellipse at 91% 88%, #163b5b 0, transparent 35%),
                #101d37;
            background-attachment: fixed;
            background-repeat: no-repeat;
        }

        .auth-main:before,
        .auth-main:after {
            content: "";
            position: absolute;
            border: 1px solid #ffffff12;
            border-radius: 50%;
            pointer-events: none;
        }

        .auth-main:before {
            width: 570px;
            height: 570px;
            top: -360px;
            right: -110px;
        }

        .auth-main:after {
            width: 440px;
            height: 440px;
            bottom: -320px;
            left: -180px;
        }

        .auth-alerts {
            width: min(100%, 1040px);
            position: relative;
            z-index: 2;
        }

        .auth-alerts .success,
        .auth-alerts .card.error {
            margin: 0 0 18px;
            border-radius: 14px;
        }

        .auth-shell {
            position: relative;
            z-index: 1;
            width: min(100%, 1040px);
            min-height: 620px;
            display: grid;
            grid-template-columns: 1.06fr .94fr;
            background: #fff;
            border: 1px solid #ffffff22;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 35px 100px #050b18aa;
        }

        .auth-visual {
            position: relative;
            isolation: isolate;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: clamp(30px, 5vw, 58px);
            overflow: hidden;
            color: white;
            background: linear-gradient(145deg, #143b63 0%, #102b4a 48%, #10243e 100%);
        }

        .auth-visual:before {
            content: "";
            position: absolute;
            z-index: -1;
            width: 380px;
            height: 380px;
            border-radius: 50%;
            background: #2dd4bf18;
            filter: blur(2px);
            top: 18%;
            left: 19%;
        }

        .auth-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: white;
            text-decoration: none;
            font-size: 1.1rem;
            font-weight: 800;
            letter-spacing: -.03em;
        }

        .auth-logo {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border: 1px solid #b3f1e34d;
            border-radius: 14px;
            background: linear-gradient(145deg, #56dfc4, #1faeaa);
            box-shadow: 0 8px 24px #26c9b536;
        }

        .auth-logo svg {
            width: 25px;
            height: 25px;
        }

        .auth-copy {
            max-width: 430px;
            margin-top: 22px;
        }

        .auth-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border: 1px solid #ffffff24;
            border-radius: 999px;
            color: #b4f3e8;
            background: #ffffff0c;
            font-size: .76rem;
            font-weight: 700;
            letter-spacing: .09em;
            text-transform: uppercase;
        }

        .auth-eyebrow:before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #50dfc1;
            box-shadow: 0 0 12px #50dfc1;
        }

        .auth-copy h2 {
            max-width: 440px;
            margin: 20px 0 14px;
            font-size: clamp(2.2rem, 4vw, 3.35rem);
            line-height: 1.06;
            letter-spacing: -.055em;
        }

        .auth-copy h2 span {
            color: #61dec5;
        }

        .auth-copy p {
            max-width: 390px;
            margin: 0;
            color: #c2d1e1;
            font-size: 1rem;
            line-height: 1.75;
        }

        .auth-art {
            width: min(100%, 430px);
            align-self: center;
            margin: 10px 0 -8px;
            filter: drop-shadow(0 22px 36px #08152566);
        }

        .auth-footnote {
            color: #a9bdcf;
            font-size: .78rem;
            letter-spacing: .02em;
        }

        .auth-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: clamp(32px, 5.3vw, 66px);
            background: linear-gradient(165deg, #fff 0%, #fbfdff 100%);
        }

        .auth-mobile-brand {
            display: none;
        }

        .auth-heading .kicker {
            margin: 0 0 10px;
            color: #169b91;
            font-size: .78rem;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .auth-heading h1 {
            margin: 0;
            color: #15243b;
            font-size: clamp(2rem, 3vw, 2.55rem);
            letter-spacing: -.05em;
            line-height: 1.1;
        }

        .auth-heading p {
            margin: 12px 0 30px;
            color: #718096;
            font-size: .95rem;
            line-height: 1.6;
        }

        .auth-form label {
            display: block;
            margin: 0 0 8px;
            color: #253650;
            font-size: .86rem;
            font-weight: 700;
        }

        .auth-input-wrap {
            position: relative;
            margin-bottom: 19px;
        }

        .auth-input-wrap svg {
            position: absolute;
            top: 16px;
            left: 15px;
            width: 18px;
            height: 18px;
            color: #8a9bb0;
            pointer-events: none;
        }

        .auth-form input[type=email],
        .auth-form input[type=password],
        .auth-form input[type=text] {
            height: 52px;
            margin: 0;
            padding: 0 15px 0 45px;
            border: 1px solid #dce5ef;
            border-radius: 13px;
            background: #fbfdff;
            color: #192b45;
            font-size: .94rem;
            transition: border-color .18s, box-shadow .18s, background .18s;
        }

        .auth-form input[type=email]:focus,
        .auth-form input[type=password]:focus,
        .auth-form input[type=text]:focus {
            outline: none;
            border-color: #35bcae;
            background: white;
            box-shadow: 0 0 0 4px #36c6b31c;
        }

        .auth-form input#password,
        .auth-form input#password_confirmation {
            padding-right: 92px;
        }

        /* Custom Select Dropdown */
        .auth-select-wrap {
            z-index: 2;
        }

        .auth-select-wrap.is-open {
            z-index: 5;
        }

        .auth-select-trigger {
            width: 100%;
            height: 52px;
            display: flex;
            align-items: center;
            text-align: left;
            margin: 0;
            padding: 0 48px 0 45px;
            border: 1px solid #dce5ef;
            border-radius: 13px;
            background: #fbfdff;
            color: #192b45;
            font: inherit;
            font-size: .94rem;
            cursor: pointer;
            transition: border-color .18s, box-shadow .18s, background .18s;
        }

        .auth-select-trigger:focus {
            outline: none;
            border-color: #35bcae;
            background: white;
            box-shadow: 0 0 0 4px #36c6b31c;
        }

        .auth-select-wrap:after {
            content: "";
            position: absolute;
            z-index: 1;
            top: 22px;
            right: 18px;
            width: 8px;
            height: 8px;
            border-right: 1.8px solid #75869b;
            border-bottom: 1.8px solid #75869b;
            transform: rotate(45deg);
            transition: transform .2s ease, border-color .2s ease;
            pointer-events: none;
        }

        .auth-select-wrap.is-open:after {
            top: 26px;
            border-color: #159c92;
            transform: rotate(225deg);
        }

        .auth-select-options {
            position: absolute;
            z-index: 6;
            top: calc(100% + 8px);
            left: 0;
            right: 0;
            padding: 6px;
            border: 1px solid #dce5ef;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 16px 32px #142c4a24;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translateY(-6px) scale(.985);
            transform-origin: top center;
            transition: opacity .18s ease, transform .18s ease, visibility .18s;
        }

        .auth-select-wrap.is-open .auth-select-options {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translateY(0) scale(1);
        }

        .auth-select-option {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 12px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            color: #34465e;
            font: inherit;
            font-size: .9rem;
            text-align: left;
            cursor: pointer;
            transition: background .15s ease, color .15s ease;
        }

        .auth-select-option:hover,
        .auth-select-option:focus-visible {
            outline: none;
            background: #eff9f7;
            color: #127f7b;
        }

        .auth-select-option[aria-selected=true] {
            background: #e8f7f4;
            color: #117f7a;
            font-weight: 700;
        }

        .auth-select-option[aria-selected=true]:after {
            content: "✓";
            font-size: .9rem;
        }

        .auth-password-toggle {
            position: absolute;
            top: 10px;
            right: 10px;
            height: 32px;
            padding: 0 8px;
            border: 0;
            border-radius: 7px;
            background: transparent;
            color: #138d88;
            font: inherit;
            font-size: .76rem;
            font-weight: 750;
            cursor: pointer;
        }

        .auth-password-toggle:hover {
            background: #e9f8f5;
        }

        .auth-password-toggle:focus-visible {
            outline: 3px solid #36c6b366;
            outline-offset: 2px;
        }

        .auth-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 0 0 24px;
            color: #65758a;
            font-size: .84rem;
        }

        .auth-form label.auth-remember {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 0;
            cursor: pointer;
            font-weight: 500;
            color: #65758a;
        }

        .auth-form label.auth-remember input {
            display: inline-block;
            flex: 0 0 16px;
            width: 16px;
            height: 16px;
            padding: 0;
            border: 0;
            margin: 0;
            accent-color: #159c92;
        }

        .auth-shell-register {
            min-height: 700px;
        }

        .auth-register-panel {
            padding-top: 38px;
            padding-bottom: 38px;
        }

        .auth-register-panel .auth-heading p {
            margin-bottom: 22px;
        }

        .auth-register-form .auth-input-wrap {
            margin-bottom: 14px;
        }

        .auth-register-form .auth-input-wrap svg {
            top: 17px;
        }

        .auth-register-form .auth-password-toggle {
            top: 10px;
        }

        .auth-register-note {
            margin: 18px 0 0;
            color: #9aa7b7;
            font-size: .75rem;
            line-height: 1.5;
            text-align: center;
        }

        .auth-submit {
            width: 100%;
            height: 53px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: 0;
            border-radius: 13px;
            background: linear-gradient(100deg, #137f89, #1cac9d);
            box-shadow: 0 10px 22px #109b9140;
            color: white;
            font: inherit;
            font-weight: 750;
            cursor: pointer;
            transition: transform .18s, box-shadow .18s;
        }

        .auth-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 27px #109b914d;
        }

        .auth-submit svg {
            width: 18px;
            height: 18px;
        }

        .auth-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 25px 0;
            color: #9aa7b7;
            font-size: .76rem;
        }

        .auth-divider:before,
        .auth-divider:after {
            content: "";
            height: 1px;
            flex: 1;
            background: #e7edf3;
        }

        .auth-register {
            margin: 0;
            text-align: center;
            color: #718096;
            font-size: .88rem;
        }

        .auth-register a {
            color: #108c88;
            text-decoration: none;
            font-weight: 750;
        }

        .auth-register a:hover {
            text-decoration: underline;
        }

        .auth-security {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            margin: 28px 0 0;
            color: #9aa7b7;
            font-size: .75rem;
        }

        .auth-security svg {
            width: 15px;
            height: 15px;
            color: #23a695;
        }

        @media (max-width: 760px) {
            .auth-main {
                padding: 18px;
            }

            .auth-shell {
                grid-template-columns: 1fr;
                min-height: 0;
                max-width: 490px;
                border-radius: 24px;
            }

            .auth-visual {
                display: none;
            }

            .auth-panel {
                padding: 34px 28px 30px;
            }

            .auth-mobile-brand {
                display: inline-flex;
                margin-bottom: 34px;
                color: #17354c;
            }

            .auth-mobile-brand .auth-logo {
                width: 38px;
                height: 38px;
            }

            .auth-mobile-brand .auth-logo svg {
                width: 22px;
                height: 22px;
            }

            .auth-heading p {
                margin-bottom: 25px;
            }

            .auth-security {
                margin-top: 24px;
            }

            .auth-shell-register {
                min-height: 0;
            }

            .auth-register-panel {
                padding-top: 30px;
                padding-bottom: 28px;
            }

            .auth-register-panel .auth-mobile-brand {
                margin-bottom: 25px;
            }
        }

        @media (max-width: 380px) {
            .auth-main {
                padding: 12px;
            }

            .auth-panel {
                padding: 28px 21px 25px;
            }

            .auth-options {
                font-size: .78rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *:before,
            *:after {
                scroll-behavior: auto !important;
                transition: none !important;
            }
        }

        /* =========================================================
           PBI 14 - Halaman Sertifikat (cert-*)
        ========================================================= */
        .cert-screen .top {
            position: relative;
            z-index: 3;
            background: #0c1a30e6;
            border-bottom: 1px solid #ffffff14;
        }

        .cert-main {
            min-height: calc(100vh - 64px);
            place-items: start center;
            align-content: start;
            gap: 26px;
            padding-top: clamp(24px, 4vw, 48px);
        }

        .cert-main > .cert-board,
        .cert-main > .cert-intro {
            position: relative;
            z-index: 1;
            width: min(100%, 1040px);
        }

        .cert-shell {
            min-height: 560px;
        }

        .cert-back {
            display: flex;
            width: max-content;
            align-items: center;
            gap: 6px;
            margin: 0 0 22px;
            color: #108c88;
            font-size: .84rem;
            font-weight: 700;
            text-decoration: none;
        }

        .cert-back:hover {
            text-decoration: underline;
        }

        .cert-intro {
            max-width: none;
            margin: 0;
            color: white;
        }

        .cert-intro .cert-back {
            color: #8eeedc;
        }

        .cert-intro h2 {
            max-width: none;
            margin: 18px 0 10px;
            font-size: clamp(1.9rem, 3.4vw, 2.7rem);
        }

        .cert-intro p {
            max-width: 620px;
        }

        .cert-hint {
            display: flex;
            gap: 10px;
            margin: 0 0 24px;
            padding: 13px 15px;
            border: 1px solid #d3efe9;
            border-radius: 13px;
            background: #f1faf8;
            color: #3f6f74;
            font-size: .83rem;
            line-height: 1.55;
        }

        .cert-hint svg {
            flex: 0 0 18px;
            width: 18px;
            height: 18px;
            margin-top: 1px;
            color: #159c92;
        }

        .cert-field-note {
            margin: -8px 0 24px;
            color: #8494a7;
            font-size: .8rem;
            line-height: 1.5;
        }

        .cert-form select {
            height: 52px;
            margin: 0;
            padding: 0 44px 0 45px;
            border: 1px solid #dce5ef;
            border-radius: 13px;
            background: #fbfdff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none'%3E%3Cpath d='m6 9 6 6 6-6' stroke='%2375869b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E") no-repeat right 16px center/16px;
            color: #192b45;
            font-size: .94rem;
            text-overflow: ellipsis;
            cursor: pointer;
            -webkit-appearance: none;
            appearance: none;
            transition: border-color .18s, box-shadow .18s, background-color .18s;
        }

        .cert-form select:focus,
        .cert-form textarea:focus {
            outline: none;
            border-color: #35bcae;
            background-color: white;
            box-shadow: 0 0 0 4px #36c6b31c;
        }

        .cert-form textarea {
            margin: 0 0 12px;
            padding: 12px 14px;
            border: 1px solid #dce5ef;
            border-radius: 13px;
            background: #fbfdff;
            color: #192b45;
            font-size: .88rem;
            line-height: 1.5;
            resize: vertical;
            transition: border-color .18s, box-shadow .18s, background-color .18s;
        }

        .cert-empty {
            padding: 28px 22px;
            border: 1px dashed #cfe0ea;
            border-radius: 18px;
            background: #f8fbfd;
            color: #718096;
            font-size: .9rem;
            line-height: 1.6;
            text-align: center;
        }

        .cert-empty p {
            margin: 0;
        }

        .cert-empty strong {
            display: block;
            margin-bottom: 4px;
            color: #253650;
        }

        .cert-icon {
            flex: 0 0 44px;
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            margin: 0 auto 12px;
            border-radius: 14px;
            background: #e8f7f4;
            color: #159c92;
        }

        .cert-icon svg {
            width: 22px;
            height: 22px;
        }

        .cert-board {
            padding: clamp(24px, 4vw, 44px);
            border: 1px solid #ffffff22;
            border-radius: 28px;
            background: linear-gradient(165deg, #fff 0%, #fbfdff 100%);
            box-shadow: 0 35px 100px #050b18aa;
        }

        .cert-board-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 22px;
        }

        .cert-board-head .kicker {
            margin: 0 0 8px;
        }

        .cert-board-head h2 {
            margin: 0;
            color: #15243b;
            font-size: clamp(1.45rem, 2.4vw, 1.85rem);
            letter-spacing: -.04em;
            line-height: 1.15;
        }

        .cert-board-head p:not(.kicker) {
            margin: 8px 0 0;
        }

        .cert-count {
            padding: 7px 13px;
            border-radius: 999px;
            background: #e8f7f4;
            color: #117f7a;
            font-size: .78rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .cert-table-wrap {
            overflow-x: auto;
            border: 1px solid #e7edf3;
            border-radius: 18px;
        }

        .cert-table {
            min-width: 820px;
            font-size: .88rem;
        }

        .cert-table th {
            padding: 13px 16px;
            border-bottom: 1px solid #e7edf3;
            background: #f6f9fc;
            color: #718096;
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: .09em;
            text-transform: uppercase;
        }

        .cert-table td {
            padding: 16px;
            border-bottom: 1px solid #eef2f6;
            color: #253650;
            vertical-align: top;
        }

        .cert-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .cert-table tbody tr:hover {
            background: #fbfefe;
        }

        .cert-sub {
            display: block;
            margin-top: 3px;
            color: #8494a7;
            font-size: .78rem;
        }

        .cert-code {
            display: inline-flex;
            padding: 6px 10px;
            border: 1px solid #e2eaf3;
            border-radius: 9px;
            background: #f1f6fb;
            color: #15243b;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: .8rem;
            font-weight: 700;
            letter-spacing: .04em;
            white-space: nowrap;
        }

        .cert-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 11px;
            border-radius: 999px;
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: .07em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .cert-badge:before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .cert-badge.is-valid {
            border: 1px solid #bfeae1;
            background: #e8f7f4;
            color: #117f7a;
        }

        .cert-badge.is-revoked {
            border: 1px solid #f6d2cf;
            background: #fdf0ef;
            color: #c2413a;
        }

        .cert-reason {
            margin: 8px 0 0;
            color: #8a5a57;
            font-size: .78rem;
            line-height: 1.5;
        }

        .cert-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            gap: 8px;
        }

        .cert-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 38px;
            padding: 0 14px;
            border: 1px solid #cfe9e4;
            border-radius: 11px;
            background: white;
            color: #108c88;
            font: inherit;
            font-size: .82rem;
            font-weight: 750;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            transition: background .18s, border-color .18s, transform .18s, box-shadow .18s;
        }

        .cert-btn:hover {
            border-color: #9fdcd1;
            background: #eff9f7;
            transform: translateY(-1px);
        }

        .cert-btn svg {
            width: 16px;
            height: 16px;
        }

        .cert-btn.is-primary {
            border: 0;
            background: linear-gradient(100deg, #137f89, #1cac9d);
            color: white;
            box-shadow: 0 8px 18px #109b9133;
        }

        .cert-btn.is-primary:hover {
            box-shadow: 0 12px 22px #109b9147;
        }

        .cert-btn.is-danger {
            border-color: #f3cfcb;
            color: #c2413a;
        }

        .cert-btn.is-danger:hover {
            border-color: #eab3ad;
            background: #fdf0ef;
        }

        .cert-revoke summary {
            list-style: none;
        }

        .cert-revoke summary::-webkit-details-marker {
            display: none;
        }

        .cert-revoke[open] {
            flex-basis: 100%;
        }

        .cert-revoke-panel {
            width: min(320px, 100%);
            margin-top: 10px;
            padding: 16px;
            border: 1px solid #f3dcd9;
            border-radius: 16px;
            background: #fffafa;
        }

        .cert-revoke-panel p {
            margin: 0 0 12px;
            color: #65758a;
            font-size: .8rem;
            line-height: 1.55;
        }

        .cert-danger-submit {
            width: 100%;
            height: 44px;
            border: 0;
            border-radius: 12px;
            background: linear-gradient(100deg, #c2413a, #de5f57);
            box-shadow: 0 8px 18px #c2413a33;
            color: white;
            font: inherit;
            font-size: .86rem;
            font-weight: 750;
            cursor: pointer;
            transition: transform .18s;
        }

        .cert-danger-submit:hover {
            transform: translateY(-1px);
        }

        .cert-privacy {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 30px;
            padding: 18px 20px;
            border: 1px solid #e3eaf2;
            border-radius: 18px;
            background: #f8fbfd;
        }

        .cert-privacy-info {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            max-width: 620px;
        }

        .cert-privacy-info .cert-icon {
            margin: 0;
        }

        .cert-privacy-info p {
            margin: 0;
            color: #65758a;
            font-size: .84rem;
            line-height: 1.55;
        }

        .cert-privacy-info p + p {
            margin-top: 6px;
        }

        .cert-privacy-info p strong {
            color: #15243b;
        }

        .cert-privacy-info a {
            color: #108c88;
            font-weight: 750;
            text-decoration: none;
        }

        .cert-privacy-info a:hover {
            text-decoration: underline;
        }

        .cert-privacy form {
            margin: 0;
        }

        .cert-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
            gap: 18px;
        }

        .cert-card {
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid #e3eaf2;
            border-radius: 22px;
            background: white;
            box-shadow: 0 12px 30px #142c4a12;
            transition: transform .18s, box-shadow .18s;
        }

        .cert-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 38px #142c4a1f;
        }

        .cert-card-top {
            position: relative;
            overflow: hidden;
            padding: 20px 22px;
            color: white;
            background: linear-gradient(145deg, #143b63 0%, #102b4a 55%, #10243e 100%);
        }

        .cert-card-top:after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            right: -60px;
            bottom: -90px;
            border-radius: 50%;
            background: #2dd4bf1f;
        }

        .cert-card.is-revoked .cert-card-top {
            background: linear-gradient(145deg, #3a4659, #28303f);
        }

        .cert-card-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .cert-card-brand {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: .86rem;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .cert-card-brand .auth-logo {
            width: 28px;
            height: 28px;
            border-radius: 9px;
        }

        .cert-card-brand .auth-logo svg {
            width: 17px;
            height: 17px;
        }

        .cert-card-label {
            margin: 18px 0 4px;
            color: #b4f3e8;
            font-size: .68rem;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .cert-card-name {
            position: relative;
            z-index: 1;
            margin: 0;
            font-size: 1.22rem;
            font-weight: 800;
            letter-spacing: -.03em;
        }

        .cert-card-body {
            flex: 1;
            display: grid;
            align-content: start;
            gap: 16px;
            padding: 20px 22px;
        }

        .cert-card-type {
            color: #169b91;
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .cert-card-program {
            margin: 4px 0 0;
            color: #15243b;
            font-size: 1.05rem;
            letter-spacing: -.02em;
            line-height: 1.35;
        }

        .cert-card-foot {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            padding: 16px 22px;
            border-top: 1px solid #eef2f6;
            background: #fbfdff;
        }

        .cert-meta {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px 18px;
            margin: 0;
        }

        .cert-meta .is-wide {
            grid-column: 1 / -1;
        }

        .cert-meta dt {
            color: #8494a7;
            font-size: .68rem;
            font-weight: 800;
            letter-spacing: .09em;
            text-transform: uppercase;
        }

        .cert-meta dd {
            margin: 4px 0 0;
            color: #253650;
            font-size: .87rem;
            font-weight: 600;
            line-height: 1.45;
            overflow-wrap: anywhere;
        }

        .cert-result {
            margin: 0 0 28px;
            padding: 20px;
            border-radius: 18px;
        }

        .cert-result.is-valid {
            border: 1px solid #bfeae1;
            background: linear-gradient(160deg, #f1fbf8, #e5f6f2);
        }

        .cert-result.is-invalid {
            border: 1px solid #f6d2cf;
            background: linear-gradient(160deg, #fff8f7, #fdeeed);
        }

        .cert-result-head {
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .cert-result-icon {
            flex: 0 0 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 15px;
            color: white;
        }

        .cert-result-icon svg {
            width: 24px;
            height: 24px;
        }

        .is-valid .cert-result-icon {
            background: linear-gradient(145deg, #56dfc4, #1faeaa);
            box-shadow: 0 8px 20px #26c9b540;
        }

        .is-invalid .cert-result-icon {
            background: linear-gradient(145deg, #f08a83, #d9534c);
            box-shadow: 0 8px 20px #d9534c33;
        }

        .cert-result h2 {
            margin: 8px 0 4px;
            font-size: 1.12rem;
            letter-spacing: -.02em;
        }

        .is-valid h2 {
            color: #0f6f6b;
        }

        .is-invalid h2 {
            color: #b03a33;
        }

        .cert-result-head p {
            margin: 0;
            color: #5b6b80;
            font-size: .86rem;
            line-height: 1.6;
        }

        .cert-result .cert-meta {
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #0f2a4a12;
        }

        .cert-section-title {
            margin: 0 0 14px;
            color: #15243b;
            font-size: 1rem;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        @media (max-width: 760px) {
            .cert-main {
                padding-top: 20px;
            }

            .cert-board {
                padding: 24px 18px;
                border-radius: 24px;
            }

            .cert-table-wrap {
                overflow: visible;
                border: 0;
                border-radius: 0;
            }

            .cert-table {
                min-width: 0;
            }

            .cert-table thead {
                display: none;
            }

            .cert-table,
            .cert-table tbody,
            .cert-table tr,
            .cert-table td {
                display: block;
                width: 100%;
            }

            .cert-table tr {
                margin-bottom: 14px;
                padding: 6px 16px;
                border: 1px solid #e7edf3;
                border-radius: 16px;
                background: white;
            }

            .cert-table td {
                display: flex;
                justify-content: space-between;
                gap: 14px;
                padding: 11px 0;
                text-align: right;
            }

            .cert-table td:before {
                content: attr(data-label);
                flex: 0 0 auto;
                color: #8494a7;
                font-size: .68rem;
                font-weight: 800;
                letter-spacing: .09em;
                text-transform: uppercase;
                text-align: left;
            }

            .cert-table td.cert-actions {
                justify-content: flex-start;
                text-align: left;
            }

            .cert-table td.cert-actions:before {
                display: none;
            }

            .cert-meta {
                grid-template-columns: 1fr;
            }

            .cert-result-head {
                flex-direction: column;
            }
        }

        /* Notifikasi di halaman bertema (sertifikat/catatan) */
        .cert-screen .auth-alerts .success {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 16px;
            border: 1px solid #bfeae1;
            background: #e8f7f4;
            color: #0f6f6b;
            font-weight: 600;
        }

        .cert-screen .auth-alerts .success:before {
            content: "✓";
            flex: 0 0 24px;
            height: 24px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            background: linear-gradient(145deg, #56dfc4, #1faeaa);
            color: white;
            font-size: .8rem;
            font-weight: 800;
        }

        .cert-screen .auth-alerts .card.error {
            padding: 14px 18px;
            border: 1px solid #f6d2cf;
            background: #fdf0ef;
            color: #b03a33;
            box-shadow: none;
        }

        .cert-screen .auth-alerts .card.error ul {
            margin: 6px 0 0;
            padding-left: 20px;
        }

        /* =========================================================
           PBI 15 - Catatan Belajar (note-*)
        ========================================================= */
        .note-panel {
            position: relative;
            overflow: hidden;
            margin: 22px 0;
            padding: clamp(22px, 4vw, 38px);
            border: 1px solid #ffffff22;
            border-radius: 28px;
            color: white;
            background:
                radial-gradient(ellipse at 8% 0%, #1c416b 0, transparent 45%),
                linear-gradient(145deg, #143b63 0%, #102b4a 48%, #10243e 100%);
            box-shadow: 0 24px 60px #0b1a3033;
        }

        .note-panel:before {
            content: "";
            position: absolute;
            width: 440px;
            height: 440px;
            top: -280px;
            right: -120px;
            border: 1px solid #ffffff12;
            border-radius: 50%;
            pointer-events: none;
        }

        .note-panel-head {
            position: relative;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .note-panel-head h2 {
            margin: 16px 0 6px;
            color: white;
            font-size: clamp(1.6rem, 2.8vw, 2.1rem);
            letter-spacing: -.045em;
            line-height: 1.1;
        }

        .note-panel-head p {
            margin: 0;
            max-width: 520px;
            color: #c2d1e1;
            font-size: .92rem;
            line-height: 1.65;
        }

        .note-panel-head p a {
            color: #8eeedc;
            font-weight: 700;
        }

        .note-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 42px;
            padding: 0 16px;
            border: 1px solid #ffffff24;
            border-radius: 13px;
            background: #ffffff0c;
            color: #b4f3e8;
            font-size: .84rem;
            font-weight: 750;
            text-decoration: none;
            transition: background .18s;
        }

        .note-link:hover {
            background: #ffffff1a;
        }

        .note-panel-body {
            position: relative;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.2fr);
            align-items: start;
            gap: 20px;
        }

        .note-surface {
            position: relative;
            padding: clamp(20px, 3vw, 28px);
            border-radius: 22px;
            background: linear-gradient(165deg, #fff 0%, #fbfdff 100%);
            color: #18243b;
            box-shadow: 0 18px 40px #050b1833;
        }

        .note-kicker {
            margin: 0 0 14px;
            color: #169b91;
            font-size: .74rem;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .note-surface-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
        }

        .note-surface-head .note-kicker {
            margin: 0;
        }

        .note-form textarea {
            min-height: 150px;
            margin: 0;
            padding: 14px 16px;
            border: 1px solid #dce5ef;
            border-radius: 13px;
            background: #fbfdff;
            color: #192b45;
            font-size: .94rem;
            line-height: 1.6;
            resize: vertical;
            transition: border-color .18s, box-shadow .18s, background-color .18s;
        }

        .note-form textarea:focus {
            outline: none;
            border-color: #35bcae;
            background: white;
            box-shadow: 0 0 0 4px #36c6b31c;
        }

        .note-form-meta {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin: 8px 0 16px;
            color: #9aa7b7;
            font-size: .76rem;
        }

        .note-form-actions {
            display: flex;
            gap: 10px;
        }

        .note-form-actions .auth-submit {
            flex: 1;
        }

        .note-form-actions .cert-btn {
            height: 53px;
            padding: 0 20px;
            border-radius: 13px;
        }

        .note-list {
            display: grid;
            gap: 14px;
        }

        .note-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 16px;
        }

        .note-card {
            padding: 18px 20px;
            border: 1px solid #e3eaf2;
            border-radius: 18px;
            background: white;
            box-shadow: 0 10px 24px #142c4a0f;
            transition: border-color .18s, box-shadow .18s;
        }

        .note-card:hover {
            border-color: #cfe9e4;
            box-shadow: 0 14px 30px #142c4a17;
        }

        .note-card.is-editing {
            border-color: #9fdcd1;
            box-shadow: 0 0 0 4px #36c6b314;
        }

        .note-card [hidden],
        .note-form [hidden] {
            display: none !important;
        }

        .note-context {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px 10px;
            margin-bottom: 8px;
        }

        .note-tag {
            display: inline-flex;
            padding: 5px 10px;
            border-radius: 999px;
            background: #e8f7f4;
            color: #117f7a;
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .note-program {
            color: #65758a;
            font-size: .82rem;
            font-weight: 600;
        }

        .note-material {
            display: inline-block;
            margin-bottom: 2px;
            color: #15243b;
            font-size: 1rem;
            font-weight: 800;
            letter-spacing: -.02em;
            text-decoration: none;
        }

        .note-material:hover {
            color: #108c88;
        }

        .note-institution {
            display: block;
            margin-bottom: 12px;
            color: #8494a7;
            font-size: .78rem;
        }

        .note-body {
            margin: 0;
            color: #253650;
            font-size: .93rem;
            line-height: 1.7;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .note-grid .note-body {
            display: -webkit-box;
            -webkit-line-clamp: 6;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .note-foot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 14px;
            padding-top: 14px;
            border-top: 1px solid #eef2f6;
        }

        .note-time {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #8494a7;
            font-size: .78rem;
            line-height: 1.4;
        }

        .note-time svg {
            flex: 0 0 15px;
            width: 15px;
            height: 15px;
            color: #23a695;
        }

        .note-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .note-actions form {
            margin: 0;
        }

        .note-alert {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 0 0 18px;
            padding: 13px 15px;
            border-radius: 14px;
            font-size: .88rem;
            line-height: 1.5;
        }

        .note-alert svg {
            flex: 0 0 20px;
            width: 20px;
            height: 20px;
        }

        .note-alert.is-success {
            border: 1px solid #bfeae1;
            background: #e8f7f4;
            color: #0f6f6b;
            font-weight: 600;
        }

        .note-alert.is-error {
            border: 1px solid #f6d2cf;
            background: #fdf0ef;
            color: #b03a33;
        }

        .note-alert ul {
            margin: 4px 0 0;
            padding-left: 18px;
        }

        .note-filter {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) auto;
            align-items: end;
            gap: 14px 16px;
            margin-bottom: 30px;
            padding: 20px;
            border: 1px solid #e3eaf2;
            border-radius: 18px;
            background: #f8fbfd;
        }

        .note-filter .auth-input-wrap {
            margin-bottom: 0;
        }

        .note-filter-actions {
            display: flex;
            gap: 8px;
        }

        .note-filter-actions .cert-btn {
            height: 52px;
            padding: 0 18px;
            border-radius: 13px;
        }

        .cert-empty a:not(.cert-btn) {
            color: #108c88;
            font-weight: 750;
        }

        .cert-board-head h1 {
            margin: 0;
            color: #15243b;
            font-size: clamp(1.45rem, 2.4vw, 1.85rem);
            letter-spacing: -.04em;
            line-height: 1.15;
        }

        .note-filter-search {
            grid-column: 1 / -1;
        }

        .note-filter input[type=search] {
            height: 52px;
            margin: 0;
            padding: 0 15px 0 45px;
            border: 1px solid #dce5ef;
            border-radius: 13px;
            background: #fbfdff;
            color: #192b45;
            font-size: .94rem;
            -webkit-appearance: none;
            appearance: none;
            transition: border-color .18s, box-shadow .18s, background .18s;
        }

        .note-filter input[type=search]:focus {
            outline: none;
            border-color: #35bcae;
            background: white;
            box-shadow: 0 0 0 4px #36c6b31c;
        }

        .note-export {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .note-export-hint {
            margin: -12px 0 20px;
            color: #8494a7;
            font-size: .8rem;
        }

        .note-card.is-pinned {
            border-color: #bfeae1;
            border-left: 4px solid #1cac9d;
            background: linear-gradient(165deg, #f6fcfb 0%, #fff 60%);
        }

        .note-pin-flag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 10px;
            padding: 4px 10px;
            border-radius: 999px;
            background: #e8f7f4;
            color: #117f7a;
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .note-pin-flag svg {
            width: 13px;
            height: 13px;
        }

        .note-draft-status {
            margin-left: 8px;
            padding: 2px 8px;
            border-radius: 999px;
            background: #e8f7f4;
            color: #117f7a;
            font-weight: 700;
        }

        .note-card.has-draft .note-time:after {
            content: "· Ada draft belum disimpan";
            margin-left: 4px;
            color: #117f7a;
            font-weight: 700;
        }

        @media (max-width: 860px) {
            .note-panel-body {
                grid-template-columns: 1fr;
            }

            .note-filter {
                grid-template-columns: 1fr;
            }

            .note-filter-actions .cert-btn {
                flex: 1;
            }
        }

        @media (max-width: 520px) {
            .note-panel {
                padding: 22px 16px;
                border-radius: 24px;
            }

            .note-surface {
                padding: 18px 16px;
                border-radius: 18px;
            }

            .note-grid {
                grid-template-columns: 1fr;
            }

            .note-foot {
                flex-direction: column;
                align-items: flex-start;
            }

            .note-form-actions {
                flex-direction: column-reverse;
            }
        }

        /* =========================================================
           PBI 16 - Bookmark Kursus & Halaman Kursus Tersimpan (bm-*)
        ========================================================= */
        .bm-form {
            display: inline-flex;
            margin: 0;
        }

        .bm-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 40px;
            padding: 0 15px;
            border: 1px solid #cfe9e4;
            border-radius: 11px;
            background: white;
            color: #108c88;
            font: inherit;
            font-size: .86rem;
            font-weight: 750;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            transition: background .18s, border-color .18s, color .18s, transform .18s, box-shadow .18s;
        }

        .bm-btn svg {
            flex: 0 0 17px;
            width: 17px;
            height: 17px;
        }

        .bm-btn:hover {
            border-color: #9fdcd1;
            background: #eff9f7;
            transform: translateY(-1px);
        }

        .bm-btn:focus-visible {
            outline: 3px solid #36c6b366;
            outline-offset: 2px;
        }

        .bm-btn.is-saved {
            border-color: transparent;
            background: linear-gradient(100deg, #137f89, #1cac9d);
            box-shadow: 0 8px 18px #109b9133;
            color: white;
        }

        .bm-btn.is-saved:hover,
        .bm-btn.is-saved:focus-visible {
            border-color: #f3cfcb;
            background: #fdf0ef;
            box-shadow: none;
            color: #c2413a;
        }

        .bm-label-remove {
            display: none;
        }

        .bm-btn.is-saved:hover .bm-label-saved,
        .bm-btn.is-saved:focus-visible .bm-label-saved {
            display: none;
        }

        .bm-btn.is-saved:hover .bm-label-remove,
        .bm-btn.is-saved:focus-visible .bm-label-remove {
            display: inline;
        }

        .bm-btn[data-tip]:after {
            content: attr(data-tip);
            position: absolute;
            z-index: 5;
            left: 50%;
            bottom: calc(100% + 8px);
            padding: 6px 10px;
            border-radius: 8px;
            background: #15243b;
            box-shadow: 0 8px 18px #050b1833;
            color: white;
            font-size: .72rem;
            font-weight: 700;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transform: translate(-50%, 4px);
            transition: opacity .15s, transform .15s;
        }

        .bm-btn[data-tip]:hover:after,
        .bm-btn[data-tip]:focus-visible:after {
            opacity: 1;
            transform: translate(-50%, 0);
        }

        .bm-toast {
            position: fixed;
            z-index: 60;
            top: 84px;
            right: clamp(12px, 3vw, 28px);
            display: flex;
            align-items: flex-start;
            gap: 10px;
            width: min(380px, calc(100vw - 24px));
            padding: 14px 12px 14px 16px;
            border-radius: 16px;
            box-shadow: 0 18px 40px #0b1a3033;
            font-size: .88rem;
            font-weight: 600;
            line-height: 1.5;
            animation: bm-toast-in .25s ease-out;
            transition: opacity .3s, transform .3s;
        }

        .bm-toast.is-success {
            border: 1px solid #bfeae1;
            background: #e8f7f4;
            color: #0f6f6b;
        }

        .bm-toast.is-error {
            border: 1px solid #f6d2cf;
            background: #fdf0ef;
            color: #b03a33;
        }

        .bm-toast svg {
            flex: 0 0 20px;
            width: 20px;
            height: 20px;
        }

        .bm-toast-text {
            flex: 1;
        }

        .bm-toast-close {
            padding: 0 4px;
            border: 0;
            background: transparent;
            color: inherit;
            font: inherit;
            font-size: 1.25rem;
            line-height: 1;
            opacity: .7;
            cursor: pointer;
        }

        .bm-toast-close:hover {
            opacity: 1;
        }

        .bm-toast.is-hiding {
            opacity: 0;
            pointer-events: none;
            transform: translateY(-8px);
        }

        @keyframes bm-toast-in {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }
        }

        .cert-intro h1 {
            margin: 18px 0 10px;
            color: white;
            font-size: clamp(1.9rem, 3.4vw, 2.7rem);
            line-height: 1.06;
            letter-spacing: -.055em;
        }

        .cert-intro h1 span {
            color: #61dec5;
        }

        .bm-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
            gap: 18px;
        }

        .bm-card {
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid #e3eaf2;
            border-radius: 22px;
            background: white;
            box-shadow: 0 12px 30px #142c4a12;
            transition: transform .18s, box-shadow .18s;
        }

        .bm-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 38px #142c4a1f;
        }

        .bm-cover {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 148px;
            padding: 18px 20px;
            color: white;
            background:
                radial-gradient(ellipse at 12% 0%, #1c416b 0, transparent 55%),
                linear-gradient(145deg, #143b63 0%, #102b4a 55%, #10243e 100%);
        }

        .bm-cover:after {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            right: -60px;
            bottom: -100px;
            border-radius: 50%;
            background: #2dd4bf1f;
        }

        .bm-cover-row {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
        }

        .bm-category {
            max-width: 75%;
            overflow: hidden;
            padding: 6px 11px;
            border: 1px solid #ffffff24;
            border-radius: 999px;
            background: #ffffff12;
            color: #b4f3e8;
            font-size: .68rem;
            font-weight: 800;
            letter-spacing: .08em;
            text-overflow: ellipsis;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .bm-saved-chip {
            flex: 0 0 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: linear-gradient(145deg, #56dfc4, #1faeaa);
            box-shadow: 0 8px 20px #26c9b536;
        }

        .bm-saved-chip svg {
            width: 17px;
            height: 17px;
        }

        .bm-cover-icon {
            position: relative;
            z-index: 1;
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            border: 1px solid #ffffff24;
            border-radius: 16px;
            background: #ffffff12;
            color: #8eeedc;
        }

        .bm-cover-icon svg {
            width: 27px;
            height: 27px;
        }

        .bm-card-body {
            flex: 1;
            display: grid;
            align-content: start;
            gap: 8px;
            padding: 20px 22px;
        }

        .bm-card-title {
            margin: 0;
            color: #15243b;
            font-size: 1.08rem;
            letter-spacing: -.02em;
            line-height: 1.35;
        }

        .bm-provider {
            margin: 0;
            color: #718096;
            font-size: .84rem;
        }

        .bm-rating {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 4px;
            color: #253650;
            font-size: .82rem;
            font-weight: 700;
        }

        .bm-rating svg {
            width: 16px;
            height: 16px;
            color: #f2b84b;
        }

        .bm-rating.is-empty {
            color: #9aa7b7;
            font-weight: 600;
        }

        .bm-rating.is-empty svg {
            color: #cbd5e1;
        }

        .bm-card-foot {
            display: flex;
            gap: 8px;
            padding: 16px 22px;
            border-top: 1px solid #eef2f6;
            background: #fbfdff;
        }

        .bm-card-foot > .cert-btn,
        .bm-card-foot > form {
            flex: 1;
        }

        .bm-card-foot form {
            display: flex;
            margin: 0;
        }

        .bm-card-foot form .cert-btn {
            flex: 1;
        }

        @media (max-width: 420px) {
            .bm-card-foot {
                flex-direction: column;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .bm-toast {
                animation: none;
            }
        }

        /* Filter, Pagination & Inline Verify */
        .cert-filter {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr) auto;
            align-items: end;
            gap: 14px 16px;
            margin-bottom: 24px;
            padding: 20px;
            border: 1px solid #e3eaf2;
            border-radius: 18px;
            background: #f8fbfd;
        }

        .cert-filter .auth-input-wrap {
            margin-bottom: 0;
        }

        .cert-filter input[type=search] {
            height: 52px;
            margin: 0;
            padding: 0 15px 0 45px;
            border: 1px solid #dce5ef;
            border-radius: 13px;
            background: #fbfdff;
            color: #192b45;
            font-size: .94rem;
            -webkit-appearance: none;
            appearance: none;
            transition: border-color .18s, box-shadow .18s, background .18s;
        }

        .cert-filter input[type=search]:focus {
            outline: none;
            border-color: #35bcae;
            background: white;
            box-shadow: 0 0 0 4px #36c6b31c;
        }

        .cert-filter-actions {
            display: flex;
            gap: 8px;
        }

        .cert-filter-actions .cert-btn {
            height: 52px;
            padding: 0 18px;
            border-radius: 13px;
        }

        .cert-pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 20px;
            color: #8494a7;
            font-size: .82rem;
        }

        .cert-pagination p {
            margin: 0;
        }

        .cert-pages {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .cert-page {
            min-width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 12px;
            border: 1px solid #dce5ef;
            border-radius: 11px;
            background: white;
            color: #253650;
            font-weight: 700;
            text-decoration: none;
            transition: background .18s, border-color .18s, color .18s;
        }

        .cert-page:hover {
            border-color: #9fdcd1;
            background: #eff9f7;
            color: #108c88;
        }

        .cert-page.is-current {
            border-color: transparent;
            background: linear-gradient(100deg, #137f89, #1cac9d);
            box-shadow: 0 6px 14px #109b9133;
            color: white;
        }

        .cert-page.is-disabled {
            background: #f6f9fc;
            color: #b8c3cf;
            cursor: not-allowed;
        }

        .cert-page.is-gap {
            min-width: 0;
            padding: 0 4px;
            border: 0;
            background: transparent;
        }

        .cert-verify-inline {
            margin: 0 0 26px;
            padding: 18px 20px;
            border: 1px solid #e3eaf2;
            border-radius: 18px;
            background: #f8fbfd;
        }

        .cert-verify-row {
            display: flex;
            gap: 10px;
        }

        .cert-verify-row .auth-input-wrap {
            flex: 1;
            margin: 0;
        }

        .cert-verify-row .cert-btn {
            height: 52px;
            padding: 0 20px;
            border-radius: 13px;
        }

        @media (max-width: 860px) {
            .cert-filter {
                grid-template-columns: 1fr;
            }

            .cert-filter-actions .cert-btn {
                flex: 1;
            }
        }

        @media (max-width: 520px) {
            .cert-verify-row {
                flex-direction: column;
            }
        }

        /* =========================================================
           Detail Kursus (course-*)
        ========================================================= */
        .course-shell {
            min-height: 600px;
        }

        .course-media {
            margin: 26px 0 8px;
        }

        .course-thumb {
            display: block;
            width: 100%;
            max-height: 270px;
            object-fit: cover;
            border: 1px solid #ffffff22;
            border-radius: 20px;
            box-shadow: 0 22px 36px #08152566;
        }

        .course-thumb-fallback {
            height: 200px;
            display: grid;
            place-items: center;
            border: 1px solid #ffffff1f;
            border-radius: 20px;
            background: #ffffff0c;
        }

        .course-thumb-fallback .bm-cover-icon {
            width: 84px;
            height: 84px;
            border-radius: 24px;
        }

        .course-thumb-fallback .bm-cover-icon svg {
            width: 42px;
            height: 42px;
        }

        .course-mobile-thumb {
            display: none;
        }

        .course-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px 14px;
            margin: 0 0 24px;
        }

        .course-meta .bm-rating {
            margin: 0;
        }

        .course-rating-count {
            color: #9aa7b7;
            font-weight: 600;
        }

        .course-about {
            margin: 0 0 26px;
            padding: 18px 20px;
            border: 1px solid #e3eaf2;
            border-radius: 18px;
            background: #f8fbfd;
        }

        .course-about .note-kicker {
            margin: 0 0 8px;
        }

        .course-about-text {
            margin: 0;
            color: #4a5a70;
            font-size: .93rem;
            line-height: 1.75;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .course-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .course-actions > form:not(.bm-form),
        .course-actions > a.auth-submit {
            flex: 1 1 220px;
            margin: 0;
        }

        .course-actions a.auth-submit {
            text-decoration: none;
        }

        .course-actions .bm-btn {
            height: 53px;
            padding: 0 18px;
            border-radius: 13px;
        }

        .course-role-note {
            flex: 1 1 100%;
            margin: 4px 0 0;
            color: #8494a7;
            font-size: .84rem;
        }

        @media (max-width: 760px) {
            .course-mobile-thumb {
                display: block;
                margin: 0 0 22px;
            }

            .course-mobile-thumb .course-thumb {
                max-height: 200px;
                border-color: #e3eaf2;
                box-shadow: 0 12px 24px #142c4a1f;
            }
        }

        /* =========================================================
           Dark-Blue Management Panel Theme (Kursus & Bootcamp)
        ========================================================= */
        body.blue-panel-screen {
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
            color: #f8fafc;
            background:
                radial-gradient(ellipse at 12% 15%, #1c416b 0, transparent 34%),
                radial-gradient(ellipse at 91% 88%, #163b5b 0, transparent 35%),
                #101d37;
            background-attachment: fixed;
            background-repeat: no-repeat;
        }

        body.blue-panel-screen:before,
        body.blue-panel-screen:after {
            content: "";
            position: fixed;
            border: 1px solid #ffffff12;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }

        body.blue-panel-screen:before {
            width: 570px;
            height: 570px;
            top: -320px;
            right: -110px;
        }

        body.blue-panel-screen:after {
            width: 440px;
            height: 440px;
            bottom: -280px;
            left: -160px;
        }

        body.blue-panel-screen .top {
            position: relative;
            z-index: 2;
            background: #0c1a30e6;
            border-bottom: 1px solid #ffffff14;
            backdrop-filter: blur(8px);
        }

        body.blue-panel-screen .top .btn.secondary {
            background: #ffffff;
            color: #15243b;
        }

        body.blue-panel-screen .wrap {
            position: relative;
            z-index: 1;
        }

        body.blue-panel-screen .wrap > p > a {
            color: #8eeedc;
            font-weight: 600;
            text-decoration: none;
        }

        body.blue-panel-screen .wrap > p > a:hover {
            text-decoration: underline;
        }

        body.blue-panel-screen .wrap > h1 {
            color: #ffffff;
        }

        body.blue-panel-screen .wrap > .muted {
            color: #bfd0e4;
        }

        body.blue-panel-screen .card {
            color: #1c2841;
            border-radius: 20px;
            border: 1px solid #ffffff26;
            padding: 28px;
            box-shadow: 0 24px 60px #050b1866;
        }

        body.blue-panel-screen .card input,
        body.blue-panel-screen .card select,
        body.blue-panel-screen .card textarea {
            border: 1px solid #dce5ef;
            border-radius: 10px;
            background: #fbfdff;
        }

        body.blue-panel-screen .card input:focus,
        body.blue-panel-screen .card select:focus,
        body.blue-panel-screen .card textarea:focus {
            outline: none;
            border-color: #35bcae;
            background: #fff;
            box-shadow: 0 0 0 4px #36c6b31c;
        }
    </style>
</head>
<body class="{{ $bodyClass }}">
    @unless($isAuthPage)
        <header class="top">
            <a href="/dashboard">LearnBridge</a>

            <div class="top-actions">
                @auth
                    <span class="top-identity">{{ auth()->user()->name }} · {{ ucfirst(auth()->user()->role) }}</span>

                    <a class="top-profile" href="{{ route('profile.edit') }}" aria-label="Buka menu profil" title="Menu Profil">
                        @if($profilePhotoUrl)
                            <img class="top-profile-avatar" src="{{ $profilePhotoUrl }}" alt="Foto profil {{ auth()->user()->name }}">
                        @else
                            <span class="top-profile-fallback" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.7"/>
                                    <circle cx="12" cy="9" r="3" stroke="currentColor" stroke-width="1.7"/>
                                    <path d="M6.8 19c.8-2.8 2.5-4.2 5.2-4.2s4.4 1.4 5.2 4.2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                                </svg>
                            </span>
                        @endif
                        <span class="top-profile-label">Profil</span>
                    </a>

                    @if(request()->routeIs('profile.edit'))
                        <form style="display:inline" method="post" action="/logout">
                            @csrf
                            <button class="btn secondary" type="submit">Keluar</button>
                        </form>
                    @endif
                @else
                    <a href="/login">Masuk</a>
                @endauth
            </div>
        </header>
    @endunless

    <main class="{{ $mainClass }}">
        @if($useAuthAlerts && $hasAlerts)
            <div class="auth-alerts">
        @endif

        @if(session('success') && !$noteFeedbackInline)
            <p class="success">{{ session('success') }}</p>
        @endif

        @if($errors->any() && !$noteFeedbackInline)
            <div class="card error">
                <strong>Periksa kembali isian:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($useAuthAlerts && $hasAlerts)
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
