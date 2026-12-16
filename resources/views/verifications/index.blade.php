@extends('layout', ['title' => 'Verifikasi institusi · LearnBridge'])

@section('content')
<div class="verification-admin">
    @include('verifications._styles')

    <a class="va-back" href="/dashboard">
        <span aria-hidden="true">←</span>
        <span>Kembali ke dashboard</span>
    </a>

    <section class="va-hero" aria-labelledby="verification-title">
        <div class="va-hero-content">
            <p class="va-eyebrow"><span class="va-eyebrow-dot"></span> Ruang kerja admin</p>
            <h1 id="verification-title">Verifikasi institusi</h1>
            <p class="va-hero-description">
                Tinjau pengajuan, periksa informasi institusi, dan simpan keputusan dengan riwayat yang jelas.
            </p>
            <div class="va-hero-meta">
                <span class="va-meta-icon" aria-hidden="true">✓</span>
                <span>Setiap keputusan tercatat pada halaman detail institusi</span>
            </div>
        </div>
        <div class="va-hero-art" aria-hidden="true">
            <div class="va-orbit va-orbit-one"></div>
            <div class="va-orbit va-orbit-two"></div>
            <div class="va-hero-icon">
                <span class="va-building-icon">▥</span>
                <span class="va-check-icon">✓</span>
            </div>
            <span class="va-floating-dot va-floating-dot-one"></span>
            <span class="va-floating-dot va-floating-dot-two"></span>
        </div>
    </section>

    <section class="va-filter-card" aria-label="Filter pengajuan institusi">
        <div class="va-filter-intro">
            <span class="va-filter-icon" aria-hidden="true">⌕</span>
            <div>
                <h2>Temukan pengajuan</h2>
                <p>Pilih status untuk menampilkan daftar yang ingin ditinjau.</p>
            </div>
        </div>
        <form class="va-filter-form" method="get" action="/admin/verifikasi-institusi">
            <div class="va-field">
                <label for="status">Status verifikasi</label>
                <div class="va-select-wrap">
                    <select id="status" name="status">
                        <option value="pending" @selected($status === 'pending')>Menunggu verifikasi</option>
                        <option value="approved" @selected($status === 'approved')>Disetujui</option>
                        <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
                    </select>
                    <span class="va-select-chevron" aria-hidden="true">⌄</span>
                </div>
            </div>
            <button class="va-button va-button-primary" type="submit">
                <span aria-hidden="true">⌕</span>
                <span>Tampilkan daftar</span>
            </button>
        </form>
    </section>

    <section class="va-list-card" aria-labelledby="list-title">
        <div class="va-list-header">
            <div>
                <p class="va-section-kicker">Daftar pengajuan</p>
                <h2
                    id="list-title">{{ ['pending' => 'Menunggu verifikasi', 'approved' => 'Institusi disetujui', 'rejected' => 'Institusi ditolak'][$status] }}</h2>
                <p class="va-list-subtitle">Buka detail untuk memeriksa data dan mengambil keputusan.</p>
            </div>
            <span class="va-count"><strong>{{ $institutions->count() }}</strong> institusi</span>
        </div>

        @if($institutions->isEmpty())
            <div class="va-empty-state">
                <div class="va-empty-art" aria-hidden="true">
                    <span class="va-empty-paper"></span>
                    <span class="va-empty-check">✓</span>
                </div>
                <h3>Belum ada pengajuan di sini</h3>
                <p>Daftar akan terisi saat ada institusi dengan status ini.</p>
            </div>
        @else
            <div class="va-table-wrap">
                <table class="va-table">
                    <thead>
                        <tr>
                            <th scope="col">Institusi</th>
                            <th scope="col">Jenis</th>
                            <th scope="col">Situs web</th>
                            <th scope="col">Status</th>
                            <th scope="col"><span class="va-sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($institutions as $institution)
                            <tr>
                                <td data-label="Institusi">
                                    <div class="va-institution-cell">
                                        <span class="va-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($institution->name, 0, 1)) }}</span>
                                        <span class="va-institution-info">
                                            <strong>{{ $institution->name }}</strong>
                                            <small>Nomor pengajuan #{{ $institution->id }}</small>
                                        </span>
                                    </div>
                                </td>
                                <td data-label="Jenis">
                                    <span class="va-type-chip">{{ $institution->type ?: 'Belum diisi' }}</span>
                                </td>
                                <td data-label="Situs web">
                                    @if($institution->website)
                                        <span class="va-website-text">{{ $institution->website }}</span>
                                    @else
                                        <span class="va-dash">Belum dicantumkan</span>
                                    @endif
                                </td>
                                <td data-label="Status">
                                    <span class="va-status va-status-{{ $institution->verification_status }}">
                                        <span class="va-status-dot"></span>
                                        {{ [
                                            'pending' => 'Menunggu',
                                            'approved' => 'Disetujui',
                                            'rejected' => 'Ditolak',
                                        ][$institution->verification_status] ?? ucfirst($institution->verification_status) }}
                                    </span>
                                </td>
                                <td class="va-action-cell" data-label="Aksi">
                                    <a class="va-button va-button-light" href="/admin/verifikasi-institusi/{{ $institution->id }}">
                                        <span>Lihat detail</span>
                                        <span aria-hidden="true">→</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
        <div class="va-list-footer">
            <span><span class="va-footer-check">✓</span> Data pengajuan ditampilkan berdasarkan status terpilih</span>
            <span class="va-footer-total">Jumlah: {{ $institutions->count() }}</span>
        </div>
    </section>
</div>
@endsection
