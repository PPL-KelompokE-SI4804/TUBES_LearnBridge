@extends('layout',['title'=>'Penerbitan Sertifikat · LearnBridge','theme'=>'cert'])
@section('content')
{{-- PBI 14 - Penerbitan sertifikat dalam satu kartu (tanpa panel dekoratif dua kolom). --}}
<style>
    .cert-issue .cert-back{margin-bottom:14px}
    .cert-issue .auth-heading h1{font-size:clamp(1.6rem,2.6vw,2.1rem)}
    .cert-issue .auth-heading p{margin:8px 0 16px}
    .cert-issue .cert-hint{margin-bottom:16px}
    .cert-issue .cert-issue-row{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:12px;align-items:start}
    .cert-issue .cert-issue-row .auth-input-wrap{margin-bottom:0}
    .cert-issue .cert-issue-row .auth-submit{width:auto;padding:0 26px;white-space:nowrap}
    .cert-issue .cert-field-note{margin:8px 0 0}
    .cert-issue .auth-security{justify-content:flex-start;margin-top:14px}
    @media (max-width:760px){
        .cert-issue .cert-issue-row{grid-template-columns:1fr}
        .cert-issue .cert-issue-row .auth-submit{width:100%}
    }
</style>
<section class="cert-board cert-issue" aria-label="Penerbitan sertifikat">
        <a class="cert-back" href="/dashboard">← Kembali ke Dashboard</a>

        <div class="auth-heading">
            <p class="kicker">Panel admin</p>
            <h1>Terbitkan Sertifikat</h1>
            <p>Pilih pendaftaran yang memenuhi syarat untuk menerbitkan sertifikatnya.</p>
        </div>

        <div class="cert-hint">
            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="10" cy="10" r="7.5" stroke="currentColor" stroke-width="1.5"/><path d="M10 9v4.5M10 6.5v.01" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
            <span>Daftar hanya menampilkan pendaftaran yang memenuhi syarat kelulusan: seluruh materi selesai, seluruh kuis lulus (jika ada), dan belum memiliki sertifikat aktif.</span>
        </div>

        @if($qualified->isEmpty())
        <div class="cert-empty">
            <span class="cert-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 4h7l4 4v12H7a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M14 4v4h4M9.5 13h5M9.5 16.5h3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
            <p><strong>Belum ada pendaftaran yang memenuhi syarat kelulusan.</strong>Pendaftaran akan muncul di sini setelah pelajar menuntaskan programnya.</p>
        </div>
        @else
        <form class="auth-form cert-form" method="post" action="/admin/sertifikat" data-submit-once>
            @csrf
            <label for="enrollment_id">Pendaftaran memenuhi syarat ({{ $qualified->count() }})</label>
            <div class="cert-issue-row">
            <div class="auth-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="9" cy="8" r="3.5" stroke="currentColor" stroke-width="1.7"/><path d="M3 19c.8-3.2 3.1-5 6-5s5.2 1.8 6 5M16 5.5c1.6.4 2.7 1.7 2.7 3.3S17.6 11.7 16 12M18 14.5c1.6.6 2.6 2.2 3 4.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                <select id="enrollment_id" name="enrollment_id" required>
                    <option value="">Pilih peserta dan programnya...</option>
                    @foreach($qualified as $item)
                    <option value="{{ $item['value'] }}" @selected((string) old('enrollment_id') === (string) $item['value'])>{{ $item['learner'] }} — {{ $item['program'] }} ({{ $item['institution'] }}) · {{ $item['type'] === 'bootcamp' ? 'Bootcamp' : 'Kursus' }} · Pendaftaran #{{ $item['value'] }} · terdaftar {{ $item['enrolled_at'] ? \Illuminate\Support\Carbon::parse($item['enrolled_at'])->format('d M Y') : '-' }}</option>
                    @endforeach
                </select>
            </div>
            <button class="auth-submit" type="submit">
                Terbitkan Sertifikat
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
            </div>
            @error('enrollment_id')<p class="cert-field-error" role="alert" style="margin:8px 0 0;color:#c2413a;font-weight:600">{{ $message }}</p>@enderror
            <p class="cert-field-note">Kode sertifikat (format LB-{{ now()->format('Y') }}-XXXXX) dan QR Code verifikasi dibuat otomatis saat sertifikat diterbitkan.</p>
        </form>
        @endif

        <p class="auth-security">
            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 2.5 4 5v4.2c0 3.8 2.6 6.7 6 8.3 3.4-1.6 6-4.5 6-8.3V5l-6-2.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="m7.5 10 1.7 1.7 3.4-3.6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            Persyaratan kelulusan diperiksa ulang saat penerbitan
        </p>
</section>

<section class="cert-board" aria-label="Daftar sertifikat">
    <div class="cert-board-head auth-heading">
        <div>
            <p class="kicker">Arsip penerbitan</p>
            <h2>Daftar sertifikat</h2>
            <p>Semua sertifikat yang pernah diterbitkan, termasuk yang telah dicabut.</p>
        </div>
        <span class="cert-count">{{ $certificates->total() }} sertifikat</span>
    </div>

    {{-- Pencarian & filter status; nilai terpilih tetap terbawa saat berpindah halaman. --}}
    <form class="auth-form cert-form cert-filter" method="get" action="/admin/sertifikat" role="search">
        <div>
            <label for="filter-q">Cari sertifikat</label>
            <div class="auth-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.7"/><path d="m16 16 4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                <input id="filter-q" name="q" type="search" value="{{ $search }}" maxlength="100" placeholder="Nama peserta, nama kursus, atau kode sertifikat">
            </div>
        </div>
        <div>
            <label for="filter-status">Status</label>
            <div class="auth-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                <select id="filter-status" name="status">
                    <option value="semua" @selected($status === 'semua')>Semua status</option>
                    <option value="aktif" @selected($status === 'aktif')>Aktif</option>
                    <option value="dicabut" @selected($status === 'dicabut')>Dicabut</option>
                </select>
            </div>
        </div>
        <div class="cert-filter-actions">
            <button class="cert-btn is-primary" type="submit">Terapkan</button>
            @if($search !== '' || $status !== 'semua')<a class="cert-btn" href="/admin/sertifikat">Reset</a>@endif
        </div>
    </form>

    @if($certificates->isEmpty())
    <div class="cert-empty">
        <span class="cert-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="10" r="5" stroke="currentColor" stroke-width="1.7"/><path d="m9.5 14.5-1.5 6 4-2 4 2-1.5-6" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></span>
        @if($search !== '' || $status !== 'semua')
        <p><strong>Tidak ada sertifikat yang cocok.</strong>Coba kata kunci lain atau ubah filter status.</p>
        @else
        <p>Belum ada sertifikat yang diterbitkan.</p>
        @endif
    </div>
    @else
    <div class="cert-table-wrap"><table class="cert-table">
        <thead><tr><th>Kode</th><th>Pelajar</th><th>Program</th><th>Institusi</th><th>Diterbitkan</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @foreach($certificates as $certificate)
        <tr>
            <td data-label="Kode"><div><span class="cert-code">{{ $certificate->verification_code }}</span></div></td>
            <td data-label="Pelajar"><div><strong>{{ $certificate->learner_name }}</strong></div></td>
            <td data-label="Program"><div>{{ $certificate->program_title }}<span class="cert-sub">{{ ucfirst($certificate->program_type) }}</span></div></td>
            <td data-label="Institusi"><div>{{ $certificate->institution_name }}</div></td>
            <td data-label="Diterbitkan"><div>{{ \Illuminate\Support\Carbon::parse($certificate->issued_at)->format('d M Y') }}</div></td>
            <td data-label="Status"><div>
                @if($certificate->revoked_at || $certificate->status === \App\Models\Certificate::STATUS_REVOKED)
                <span class="cert-badge is-revoked">Dicabut</span>
                <p class="cert-reason">Alasan: {{ $certificate->revocation_reason }}</p>
                @else
                <span class="cert-badge is-valid">Aktif</span>
                @endif
            </div></td>
            <td class="cert-actions" data-label="Aksi">
                <a class="cert-btn" href="/sertifikat/{{ $certificate->id }}/cetak" target="_blank">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 9V4h10v5M7 17H5a1 1 0 0 1-1-1v-6a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v6a1 1 0 0 1-1 1h-2M7 14h10v6H7z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
                    Cetak
                </a>
                <a class="cert-btn" href="/certificates/verify/{{ $certificate->verification_code }}" target="_blank">
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 2.5 4 5v4.2c0 3.8 2.6 6.7 6 8.3 3.4-1.6 6-4.5 6-8.3V5l-6-2.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="m7.5 10 1.7 1.7 3.4-3.6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Verifikasi
                </a>
                @if(!$certificate->revoked_at && $certificate->status !== \App\Models\Certificate::STATUS_REVOKED)
                <a class="cert-btn" href="/sertifikat/{{ $certificate->id }}/pdf">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 4v11m0 0-4.5-4.5M12 15l4.5-4.5M5 19h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    PDF
                </a>
                @php($revokeFailed = (string) old('certificate_id') === (string) $certificate->id)
                <details class="cert-revoke" @if($revokeFailed && $errors->has('reason')) open @endif>
                    <summary class="cert-btn is-danger">Cabut Sertifikat</summary>
                    <form class="cert-revoke-panel auth-form cert-form" method="post" action="/admin/sertifikat/{{ $certificate->id }}/cabut" onsubmit="return confirm(@js('Cabut sertifikat '.$certificate->verification_code.' milik '.$certificate->learner_name.'? Tindakan ini tidak dapat dibatalkan.'))" data-submit-once>
                        @csrf
                        <input type="hidden" name="certificate_id" value="{{ $certificate->id }}">
                        <p>Sertifikat <strong>{{ $certificate->verification_code }}</strong> akan berstatus Dicabut dan tidak lagi valid. Data sertifikat tetap tersimpan.</p>
                        <label for="reason-{{ $certificate->id }}">Alasan pencabutan (wajib)</label>
                        <textarea id="reason-{{ $certificate->id }}" name="reason" rows="3" maxlength="2000" required placeholder="Tuliskan alasan pencabutan..." @if($revokeFailed && $errors->has('reason')) aria-invalid="true" aria-describedby="reason-error-{{ $certificate->id }}" @endif>{{ $revokeFailed ? old('reason') : '' }}</textarea>
                        @if($revokeFailed)
                        @error('reason')<p id="reason-error-{{ $certificate->id }}" role="alert" style="margin:0;color:#c2413a;font-weight:600">{{ $message }}</p>@enderror
                        @endif
                        <button class="cert-danger-submit" type="submit">Konfirmasi Pencabutan</button>
                    </form>
                </details>
                @endif
            </td>
        </tr>
        @endforeach
        </tbody>
    </table></div>
    {{ $certificates->links('certificates.partials.pagination') }}
    @endif
</section>
@include('partials.submit-once')
@endsection
