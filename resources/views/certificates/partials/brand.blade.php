{{-- Logo LearnBridge seperti di halaman login. $mobile = true untuk versi panel kanan (layar kecil). --}}
<a class="auth-brand{{ !empty($mobile) ? ' auth-mobile-brand' : '' }}" href="/" aria-label="LearnBridge beranda">
    @include('certificates.partials.logo')
    <span>LearnBridge</span>
</a>
