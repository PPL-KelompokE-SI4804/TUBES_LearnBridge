@extends('layout', ['title' => 'Detail verifikasi · LearnBridge'])

@section('content')
<div class="verification-admin">
    @include('verifications._styles')

    <a class="va-back" href="/admin/verifikasi-institusi">
        <span aria-hidden="true">←</span>
        <span>Kembali ke daftar verifikasi</span>
    </a>

    <section class="va-detail-hero">
        <div class="va-detail-heading">
            <span class="va-avatar va-avatar-large" aria-hidden="true">{{ mb_strtoupper(mb_substr($institution->name, 0, 1)) }}</span>
            <div class="va-detail-title-wrap">
                <p class="va-eyebrow"><span class="va-eyebrow-dot"></span> Pemeriksaan institusi</p>
                <h1>{{ $institution->name }}</h1>
                <div class="va-detail-meta">
                    <span>Pengajuan #{{ $institution->id }}</span>
                    <span class="va-meta-divider">·</span>
                    <span>{{ $institution->type ?: 'Jenis belum diisi' }}</span>
                </div>
            </div>
        </div>
        <div class="va-current-status">
            <span class="va-status-label">Status saat ini</span>
            <span class="va-status va-status-{{ $institution->verification_status }}">
                <span class="va-status-dot"></span>
                {{ ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$institution->verification_status] ?? ucfirst($institution->verification_status) }}
            </span>
        </div>
    </section>

    @if(session('success'))
        <div class="va-alert va-alert-success" role="status">
            <span class="va-alert-symbol" aria-hidden="true">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="va-alert va-alert-error" role="alert">
            <span class="va-alert-symbol" aria-hidden="true">!</span>
            <div>
                <strong>Keputusan belum dapat disimpan</strong>
                <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        </div>
    @endif

    <div class="va-detail-layout">
        <div class="va-detail-main">
            <section class="va-panel">
                <div class="va-panel-heading">
                    <span class="va-panel-icon va-icon-blue" aria-hidden="true">▤</span>
                    <div>
                        <p class="va-section-kicker">Profil pengajuan</p>
                        <h2>Informasi institusi</h2>
                    </div>
                </div>
                <dl class="va-info-grid">
                    <div class="va-info-item">
                        <dt>Nama institusi</dt>
                        <dd>{{ $institution->name ?: '—' }}</dd>
                    </div>
                    <div class="va-info-item">
                        <dt>Jenis institusi</dt>
                        <dd>{{ $institution->type ?: 'Belum diisi' }}</dd>
                    </div>
                    <div class="va-info-item">
                        <dt>Pemilik akun</dt>
                        <dd>{{ $owner?->name ?? '—' }}</dd>
                    </div>
                    <div class="va-info-item">
                        <dt>Email pemilik</dt>
                        <dd>{{ $owner?->email ?? '—' }}</dd>
                    </div>
                    <div class="va-info-item va-info-wide">
                        <dt>Situs web</dt>
                        <dd>
                            @if($institution->website)
                                <span class="va-inline-link">{{ $institution->website }}</span>
                            @else
                                <span class="va-dash">Belum dicantumkan</span>
                            @endif
                        </dd>
                    </div>
                    <div class="va-info-item va-info-wide">
                        <dt>Deskripsi</dt>
                        <dd class="va-description">{{ $institution->description ?: 'Belum ada deskripsi dari institusi.' }}</dd>
                    </div>
                </dl>
                <div class="va-review-tip">
                    <span class="va-tip-icon" aria-hidden="true">i</span>
                    <p>Pastikan informasi profil cukup untuk mengenali institusi sebelum mencatat keputusan verifikasi.</p>
                </div>
            </section>

            <section class="va-panel va-history-panel">
                <div class="va-panel-heading va-history-heading">
                    <span class="va-panel-icon va-icon-teal" aria-hidden="true">◷</span>
                    <div>
                        <p class="va-section-kicker">Jejak keputusan</p>
                        <h2>Riwayat verifikasi</h2>
                    </div>
                    <span class="va-count">{{ $history->count() }} catatan</span>
                </div>
                @if($history->isEmpty())
                    <div class="va-history-empty">
                        <span class="va-history-empty-icon" aria-hidden="true">◷</span>
                        <div>
                            <strong>Belum ada keputusan</strong>
                            <p>Aktivitas verifikasi institusi akan tercatat di sini.</p>
                        </div>
                    </div>
                @else
                    <div class="va-history-list">
                        @foreach($history as $row)
                            <article class="va-history-item">
                                <span
                                    class="va-history-marker va-history-marker-{{ $row->status }}"
                                    aria-hidden="true">{{ $row->status === 'approved' ? '✓' : '!' }}</span>
                                <div class="va-history-content">
                                    <div class="va-history-topline">
                                        <span class="va-status va-status-{{ $row->status }}">
                                            <span class="va-status-dot"></span>
                                            {{ $row->status === 'approved' ? 'Disetujui' : 'Ditolak' }}
                                        </span>
                                        <time class="va-history-time">{{ $row->verified_at }}</time>
                                    </div>
                                    <p class="va-history-admin">Diproses oleh <strong>{{ $row->admin_name ?: 'Admin' }}</strong></p>
                                    <div class="va-history-note">
                                        <span class="va-note-label">Catatan</span>
                                        <p>{{ $row->notes ?: 'Tidak ada catatan tambahan.' }}</p>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <aside class="va-decision-column" aria-label="Tindakan verifikasi">
            <section class="va-decision-card va-approve-card">
                <div class="va-decision-top">
                    <span class="va-decision-icon" aria-hidden="true">✓</span>
                    <span class="va-decision-step">KEPUTUSAN</span>
                </div>
                <h2>Setujui institusi</h2>
                <p>Konfirmasi bahwa informasi pengajuan telah ditinjau dan dapat diterima.</p>
                @if($institution->verification_status === 'approved')
                    <div class="va-already-approved" role="status">
                        <span aria-hidden="true">✓</span>
                        <span>Institusi ini sudah disetujui. Keputusan persetujuan tidak dapat dicatat ulang.</span>
                    </div>
                @else
                    <form method="post" action="/admin/verifikasi-institusi/{{ $institution->id }}/setujui">
                        @csrf
                        <label for="approval-notes">Catatan <span>(opsional)</span></label>
                        <textarea
                            id="approval-notes"
                            name="notes"
                            rows="4"
                            maxlength="2000"
                            placeholder="Tambahkan konteks untuk riwayat keputusan…">{{ old('notes') }}</textarea>
                        <div class="va-field-hint">Maksimal 2.000 karakter</div>
                        <button class="va-button va-button-approve" type="submit">
                            <span>Setujui institusi</span>
                            <span aria-hidden="true">→</span>
                        </button>
                    </form>
                @endif
            </section>

            <section class="va-decision-card va-reject-card">
                <div class="va-decision-top">
                    <span class="va-decision-icon" aria-hidden="true">!</span>
                    <span class="va-decision-step">KEPUTUSAN</span>
                </div>
                <h2>Tolak pengajuan</h2>
                <p>Berikan alasan yang jelas agar pemilik memahami hasil peninjauan.</p>
                <form method="post" action="/admin/verifikasi-institusi/{{ $institution->id }}/tolak">
                    @csrf
                    <label for="rejection-notes">Alasan penolakan <span class="va-required">Wajib</span></label>
                    <textarea
                        id="rejection-notes"
                        name="notes"
                        rows="4"
                        maxlength="2000" required
                        placeholder="Jelaskan alasan pengajuan ditolak…">{{ old('notes') }}</textarea>
                    <div class="va-field-hint">Alasan akan tersimpan di riwayat verifikasi</div>
                    <button class="va-button va-button-reject" type="submit">
                        <span>Tolak pengajuan</span>
                        <span aria-hidden="true">→</span>
                    </button>
                </form>
            </section>
            <div class="va-decision-footnote"><span aria-hidden="true">ⓘ</span> Keputusan dicatat ke dalam riwayat verifikasi.</div>
        </aside>
    </div>
</div>
@endsection
