@extends('layout', ['title' => 'Pendaftaran Program · LearnBridge', 'theme' => 'cert'])

@section('note_feedback', 'inline')

@section('content')
<section class="cert-intro auth-copy">
    <a class="cert-back" href="/dashboard">← Kembali ke Dashboard</a>
    <span class="auth-eyebrow">{{ $user->role === 'pelajar' ? 'Pendaftaran Program' : 'Peserta Program' }}</span>
    <h2>Kelola perjalanan belajarmu,<br><span>mulai dari sini.</span></h2>
    <p>{{ $user->role === 'pelajar'
        ? 'Temukan kursus atau bootcamp yang sesuai, lalu pantau semua pendaftaran dan progres belajarmu di satu tempat.'
        : 'Pantau peserta yang mengikuti kursus dan bootcamp yang tersedia di LearnBridge.' }}</p>
</section>

<section class="cert-board" aria-label="Pendaftaran program">
    @if(session('success') || $errors->any())
        <div class="auth-alerts">
            @if(session('success'))
                <p class="success">{{ session('success') }}</p>
            @endif
            @if($errors->any())
                <div class="card error">
                    <strong>Periksa kembali isian:</strong>
                    <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
        </div>
    @endif

    <div class="cert-privacy">
        <div class="cert-privacy-info">
            <span class="cert-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3.5 19 6v5.2c0 4.3-2.9 7.6-7 9.3-4.1-1.7-7-5-7-9.3V6l7-2.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m8.5 12 2.2 2.2 4.8-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            <div>
                <p><strong>{{ $user->role === 'pelajar' ? 'Mulai belajar dengan mendaftar ke program.' : 'Pantau keikutsertaan peserta pada program Anda.' }}</strong></p>
                <p>{{ $user->role === 'pelajar'
                    ? 'Pendaftaran aktif memberi akses ke materi program. Anda dapat melihat status dan membatalkan pendaftaran dari daftar di bawah.'
                    : 'Daftar ini hanya menampilkan peserta pada program yang dikelola institusi Anda.' }}</p>
            </div>
        </div>
        <a class="cert-btn is-primary" href="/katalog">Jelajahi Katalog →</a>
    </div>

    <div class="cert-board-head auth-heading">
        <div>
            <p class="kicker">Kursus &amp; Bootcamp</p>
            <h2>Daftar &amp; Kelola Program</h2>
        </div>
        <span class="cert-count">{{ $user->role === 'pelajar' ? $activeCount . ' program aktif' : $rows->count() . ' pendaftaran' }}</span>
    </div>

    @if($user->role === 'pelajar')
        <form class="auth-form cert-form cert-verify-inline" method="post" action="/pendaftaran">
            @csrf
            <p><strong>Ingin mengikuti program baru? Pilih jenis dan program yang tersedia</strong></p>
            <div class="cert-form-fields">
                <label for="enroll-program-type">Jenis program</label>
                <select id="enroll-program-type" name="program_type" required>
                    <option value="course" @selected(old('program_type', 'course') === 'course')>Kursus</option>
                    <option value="bootcamp" @selected(old('program_type') === 'bootcamp')>Bootcamp</option>
                </select>
                <label for="enroll-program-id">Program</label>
                <select id="enroll-program-id" name="program_id" required>
                    <option value="">Pilih program</option>
                    @foreach($availableCourses as $program)
                        <option data-program-type="course" value="{{ $program->id }}" @selected((string) old('program_id') === (string) $program->id && old('program_type', 'course') === 'course')>{{ $program->title }} — {{ $program->institution_name }}</option>
                    @endforeach
                    @foreach($availableBootcamps as $program)
                        <option data-program-type="bootcamp" value="{{ $program->id }}" @selected((string) old('program_id') === (string) $program->id && old('program_type') === 'bootcamp')>{{ $program->title }} — {{ $program->institution_name }}</option>
                    @endforeach
                </select>
                <button class="cert-btn is-primary" type="submit">Daftar Program →</button>
            </div>
        </form>

        <h3 class="cert-section-title">Pendaftaran Saya</h3>
        @if($rows->isEmpty())
            <div class="cert-empty">
                <span class="cert-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M4.5 5.5h15v14h-15zM8 3.5v4M16 3.5v4M4.5 10h15" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><path d="m9 15 2 2 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                <strong>Belum ada pendaftaran</strong>
                <p>Pilih kursus atau bootcamp di atas untuk memulai perjalanan belajarmu.</p>
            </div>
        @else
            <div class="cert-table-wrap">
                <table class="cert-table">
                    <thead><tr><th>Program</th><th>Jenis</th><th>Institusi</th><th>Status</th><th>Tanggal daftar</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach($rows as $row)
                            <tr>
                                <td data-label="Program">{{ $row->program_title ?? 'Program tidak tersedia' }}</td>
                                <td data-label="Jenis"><span class="cert-card-type">{{ $row->program_type === 'bootcamp' ? 'Bootcamp' : 'Kursus' }}</span></td>
                                <td data-label="Institusi">{{ $row->institution_name ?? '—' }}</td>
                                <td data-label="Status"><span class="cert-badge {{ $row->status === 'cancelled' ? 'is-revoked' : 'is-valid' }}">{{ match($row->status) { 'active' => 'Aktif', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan', default => ucfirst($row->status) } }}</span></td>
                                <td data-label="Tanggal daftar">{{ $row->enrolled_at ? \Illuminate\Support\Carbon::parse($row->enrolled_at)->translatedFormat('d F Y') : '—' }}</td>
                                <td class="cert-actions" data-label="Aksi">
                                    @if($row->program_type === 'bootcamp')
                                        <a class="cert-btn is-primary" href="{{ route('bootcamp.show', $row->program_id) }}">Lanjut Belajar →</a>
                                    @else
                                        <a class="cert-btn is-primary" href="{{ route('course.show', $row->program_id) }}">Lanjut Belajar →</a>
                                    @endif
                                    @if($row->status === 'active')
                                        <form method="post" action="/modul/pendaftaran/{{ $row->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="cert-btn is-danger" type="submit">Batalkan</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @else
        <h3 class="cert-section-title">Daftar Peserta</h3>
        @if($rows->isEmpty())
            <div class="cert-empty">
                <span class="cert-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="9" cy="8" r="3.5" stroke="currentColor" stroke-width="1.7"/><path d="M2.8 19c.6-3.1 2.7-4.8 6.2-4.8 2.1 0 3.8.8 4.9 2.3M16 8.5h5M18.5 6v5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                <strong>Belum ada peserta terdaftar</strong>
                <p>Peserta yang mendaftar pada program akan muncul di sini.</p>
            </div>
        @else
            <div class="cert-table-wrap">
                <table class="cert-table">
                    <thead><tr><th>Peserta</th><th>Program</th><th>Jenis</th><th>Status</th><th>Tanggal daftar</th></tr></thead>
                    <tbody>
                        @foreach($rows as $row)
                            <tr>
                                <td data-label="Peserta">{{ $row->participant_name ?? '—' }}</td>
                                <td data-label="Program">{{ $row->program_title ?? 'Program tidak tersedia' }}</td>
                                <td data-label="Jenis"><span class="cert-card-type">{{ $row->program_type === 'bootcamp' ? 'Bootcamp' : 'Kursus' }}</span></td>
                                <td data-label="Status"><span class="cert-badge {{ $row->status === 'cancelled' ? 'is-revoked' : 'is-valid' }}">{{ match($row->status) { 'active' => 'Aktif', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan', default => ucfirst($row->status) } }}</span></td>
                                <td data-label="Tanggal daftar">{{ $row->enrolled_at ? \Illuminate\Support\Carbon::parse($row->enrolled_at)->translatedFormat('d F Y') : '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @endif
</section>

@if($user->role === 'pelajar')
<script>
    (() => {
        const type = document.getElementById('enroll-program-type');
        const program = document.getElementById('enroll-program-id');
        const options = Array.from(program.options).slice(1);
        const updatePrograms = () => {
            const selected = program.value;
            options.forEach((option) => {
                option.hidden = option.dataset.programType !== type.value;
                option.disabled = option.hidden;
            });
            if (!options.some((option) => option.value === selected && !option.hidden)) program.value = '';
        };
        type.addEventListener('change', updatePrograms);
        updatePrograms();
    })();
</script>
@endif
@endsection
