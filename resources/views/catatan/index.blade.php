@extends('layout',['title'=>'Catatan Belajar Saya · LearnBridge','theme'=>'note'])
@section('content')
<section class="cert-intro auth-copy">
    <a class="cert-back" href="/dashboard">← Kembali ke Dashboard</a>
    <span class="auth-eyebrow">Catatan belajar</span>
    <h2>Semua catatanmu,<br><span>tersimpan rapi.</span></h2>
    <p>Seluruh catatan belajar milik Anda. Catatan pengguna lain tidak dapat dilihat dari halaman ini.</p>
</section>

<section class="cert-board" aria-label="Daftar catatan belajar">
    @php($noteFiltered = $search !== '' || $programType || ($materialId !== null && $materialId !== ''))
    @php($exportQuery = http_build_query(array_filter(['q' => $search, 'kursus' => request('kursus'), 'materi' => request('materi')], fn ($value) => $value !== null && $value !== '')))
    <form class="auth-form cert-form note-filter" method="get" action="/catatan" role="search">
        <div class="note-filter-search">
            <label for="filter-q">Cari catatan</label>
            <div class="auth-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.7"/><path d="m16 16 4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                <input id="filter-q" name="q" type="search" value="{{ $search }}" maxlength="100" placeholder="Cari isi catatan atau judul materi">
            </div>
        </div>
        <div>
            <label for="filter-kursus">Kursus</label>
            <div class="auth-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6.5C4 5.7 4.7 5 5.5 5H10c.8 0 1.5.3 2 .9.5-.6 1.2-.9 2-.9h4.5c.8 0 1.5.7 1.5 1.5V18l-.9.4c-1.2-.4-2.5-.6-3.7-.6-1.1 0-2 .3-2.9.9-.9-.6-1.8-.9-2.9-.9-1.2 0-2.5.2-3.7.6L4 18V6.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M12 6v12" stroke="currentColor" stroke-width="1.6"/></svg>
                <select id="filter-kursus" name="kursus">
                    <option value="">Semua kursus</option>
                    @foreach($programs as $program)
                    <option value="{{ $program['type'].'-'.$program['id'] }}" @selected($programType === $program['type'] && (string) $programId === (string) $program['id'])>{{ ucfirst($program['type']) }} · {{ $program['title'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label for="filter-materi">Materi</label>
            <div class="auth-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 4h7l4 4v12H7a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M14 4v4h4M9.5 13h5M9.5 16.5h3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                <select id="filter-materi" name="materi">
                    <option value="">Semua materi</option>
                    @foreach($materials as $materialOption)
                    <option value="{{ $materialOption->id }}" @selected((string) $materialId === (string) $materialOption->id)>{{ $materialOption->title }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="note-filter-actions">
            <button class="cert-btn is-primary" type="submit">Terapkan Filter</button>
            <a class="cert-btn" href="/catatan">Reset</a>
        </div>
    </form>

    <div class="cert-board-head auth-heading">
        <div>
            <p class="kicker">Daftar catatan</p>
            <h1>Catatan Belajar Saya</h1>
        </div>
        <div class="note-export">
            <span class="cert-count">{{ $notes->count() }} catatan</span>
            @if($notes->isNotEmpty())
            <a class="cert-btn" href="/catatan/ekspor/txt{{ $exportQuery ? '?'.$exportQuery : '' }}">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 4v11m0 0-4.5-4.5M12 15l4.5-4.5M5 19h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Unduh TXT
            </a>
            <a class="cert-btn is-primary" href="/catatan/ekspor/pdf{{ $exportQuery ? '?'.$exportQuery : '' }}">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 4v11m0 0-4.5-4.5M12 15l4.5-4.5M5 19h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Unduh PDF
            </a>
            @endif
        </div>
    </div>
    @if($noteFiltered && $notes->isNotEmpty())
    <p class="note-export-hint">Ekspor mengikuti pencarian dan filter yang sedang aktif.</p>
    @endif

    @if($notes->isEmpty())
    <div class="cert-empty">
        <span class="cert-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 4h7l4 4v12H7a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M14 4v4h4M9.5 13h5M9.5 16.5h3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
        @if($noteFiltered)
        <p><strong>Tidak ada catatan yang cocok.</strong>@if($search !== '')Tidak ada catatan yang memuat "{{ $search }}". @endif Coba kata kunci, kursus, atau materi lain.</p>
        <p style="margin-top:16px"><a class="cert-btn" href="/catatan">Reset</a></p>
        @else
        <p>Belum ada catatan belajar. Buka materi di Ruang Belajar untuk mulai membuat catatan.</p>
        <p style="margin-top:16px"><a class="cert-btn is-primary" href="/modul/materi">Buka Modul Materi</a></p>
        @endif
    </div>
    @else
    <div class="note-grid">
        @foreach($notes as $note)
        @include('catatan.partials.note-card', ['note' => $note, 'context' => true])
        @endforeach
    </div>
    @include('catatan.partials.script')
    @endif
</section>
@endsection
