@extends('layout', ['title' => $institution->name.' · LearnBridge'])
@section('content')
@include('institutions._styles')
@php
    $verificationLabel = ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$institution->verification_status] ?? $institution->verification_status;
    $verificationClass = ['pending' => 'is-pending', 'approved' => 'is-approved', 'rejected' => 'is-rejected'][$institution->verification_status] ?? '';
    $isActive = $institution->is_active ?? true;
@endphp
<div class="institution-admin">
    <a class="ia-back" href="/admin/institusi"><span aria-hidden="true">←</span> Kembali ke daftar institusi</a>
    <header class="ia-hero">
        <div>
            <p class="ia-kicker">Detail institusi · #{{ $institution->id }}</p>
            <h1>{{ $institution->name }}</h1>
            <p class="ia-hero-copy">Informasi profil, akun pengelola, dan program yang dimiliki institusi ini.</p>
            <div class="ia-actions ia-status-row">
                <span class="ia-badge {{ $verificationClass }}">{{ $verificationLabel }}</span>
                <span class="ia-badge {{ $isActive ? 'is-active' : 'is-inactive' }}">{{ $isActive ? 'Aktif' : 'Nonaktif' }}</span>
            </div>
        </div>
        <div class="ia-hero-mark" aria-hidden="true">LB</div>
    </header>
    <section class="ia-card">
        <div class="ia-card-head">
            <h2>Profil institusi</h2>
            <div class="ia-actions">
                <a class="ia-btn ia-btn-light" href="/admin/verifikasi-institusi/{{ $institution->id }}">Lihat verifikasi</a>
                <a class="ia-btn" href="/admin/institusi/{{ $institution->id }}/ubah">Ubah profil</a>
            </div>
        </div>
        <dl class="ia-detail-grid">
            <div class="ia-detail"><dt>Jenis</dt><dd>{{ $institution->type ?: 'Belum diisi' }}</dd></div>
            <div
                class="ia-detail"><dt>Pemilik akun</dt><dd>{{ $owner->name ?? 'Belum ditautkan' }}@if($owner)<br><span
                class="ia-sub">{{ $owner->email }}</span>@endif</dd></div>
            <div class="ia-detail"><dt>Alamat</dt><dd>{{ $institution->address ?: 'Belum diisi' }}</dd></div>
            <div class="ia-detail"><dt>Kontak</dt><dd>{{ $institution->contact ?: 'Belum diisi' }}</dd></div>
            <div
                class="ia-detail"><dt>Situs web</dt><dd>@if($institution->website)<a
                href="{{ $institution->website }}"
                target="_blank"
                rel="noopener noreferrer">{{ $institution->website }} <span
                aria-hidden="true">↗</span></a>@else Belum diisi @endif</dd></div>
            <div class="ia-detail"><dt>Program</dt><dd>{{ $courseCount }} kursus · {{ $bootcampCount }} bootcamp</dd></div>
            <div class="ia-detail ia-detail-wide"><dt>Deskripsi</dt><dd>{{ $institution->description ?: 'Belum ada deskripsi.' }}</dd></div>
        </dl>
    </section>
</div>
@endsection
