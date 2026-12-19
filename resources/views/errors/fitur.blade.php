{{-- PBI 14, 15, 16 - Halaman 403/404 fitur sertifikat, catatan, dan bookmark (lihat FeatureErrorPages). --}}
@extends('layout', ['title' => ($status === 403 ? 'Akses Ditolak' : 'Tidak Ditemukan').' · LearnBridge', 'theme' => 'cert'])
@section('content')
<section class="cert-board" aria-label="Pesan kesalahan">
    <div class="cert-empty" role="alert">
        <span class="cert-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><path d="M12 7.5v5.5M12 16.5v.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></span>
        <p><strong>{{ $status === 403 ? 'Akses ditolak' : 'Data tidak ditemukan' }} ({{ $status }})</strong>{{ $message }}</p>
        <p style="margin-top:16px;display:flex;gap:8px;justify-content:center;flex-wrap:wrap">
            <a class="cert-btn" href="{{ url()->previous() !== url()->current() ? url()->previous() : '/dashboard' }}">← Kembali</a>
            <a class="cert-btn is-primary" href="/dashboard">Ke Dashboard</a>
        </p>
    </div>
</section>
@endsection
