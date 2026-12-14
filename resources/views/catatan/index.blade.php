@extends('layout',['title'=>'Catatan Belajar Saya · LearnBridge','theme'=>'note'])
@section('content')
<style>
.lear11-stats {display:grid;grid-template-columns:repeat(auto-fit,minmax(120px,1fr));gap:12px;margin:20px 0;}
.lear11-stat {border:1px solid #dce4ed;border-radius:12px;padding:16px;}
.lear11-stat strong {display:block;font-size:26px;}
.lear11-new {margin:16px 0;}
.lear11-new textarea,.lear11-new select {width:100%;}
</style>
<section class="cert-intro auth-copy">
    <a class="cert-back" href="/dashboard">← Kembali ke Dashboard</a>
    <span class="auth-eyebrow">Catatan belajar</span>
    <h2>Semua catatanmu,<br><span>tersimpan rapi.</span></h2>
    <p>Seluruh catatan belajar milik Anda. Catatan pengguna lain tidak dapat dilihat dari halaman ini.</p>
</section>

<section class="cert-board" aria-label="Daftar catatan belajar">
    <div class="lear11-stats">
        @foreach(['notes'=>'Total catatan','programs'=>'Program belajar','materials'=>'Materi tercatat'] as $key => $label)
        <div class="lear11-stat">{{ $label }}<strong>{{ $stats[$key] }}</strong></div>
        @endforeach
    </div>
    <details class="lear11-new">
        <summary>+ Catatan baru</summary>
        @if($availableMaterials->isEmpty())
        <p>Belum ada materi dari program yang kamu ikuti.</p><a href="/katalog">Buka katalog</a>
        @else
        <form class="auth-form" id="lear11-new-form" method="post">
            @csrf
            <label for="lear11-material">Materi</label>
            <select id="lear11-material" required><option value="">Pilih materi</option>
                @foreach($availableMaterials as $option)
                <option value="{{ $option->id }}">{{ $option->title }} ({{ $option->program_type }} #{{ $option->program_id }})</option>
                @endforeach
            </select>
            <label for="lear11-body">Isi catatan</label>
            <textarea id="lear11-body" name="body" rows="6" maxlength="5000" required>{{ old('body') }}</textarea>
            <button class="cert-btn is-primary" type="submit">Simpan catatan</button>
        </form>
        @endif
    </details>
    <form class="auth-form cert-form note-filter" method="get" action="/catatan">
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
                    @foreach($availableMaterials as $materialOption)
                    <option data-program="{{ $materialOption->program_type.'-'.$materialOption->program_id }}" value="{{ $materialOption->id }}" @selected((string) $materialId === (string) $materialOption->id)>{{ $materialOption->title }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div><label for="lear11-q">Cari catatan</label><input id="lear11-q" name="q" value="{{ $search }}" maxlength="100" placeholder="Cari isi catatan atau materi"></div>
        <div><label for="lear11-sort">Urutkan</label><select id="lear11-sort" name="sort">
            <option value="newest" @selected($sort === 'newest')>Terbaru</option>
            <option value="oldest" @selected($sort === 'oldest')>Terlama</option>
            <option value="updated" @selected($sort === 'updated')>Terakhir diedit</option>
        </select></div>
        <div class="note-filter-actions">
            <button class="cert-btn is-primary" type="submit">Terapkan Filter</button>
            <a class="cert-btn" href="/catatan">Reset Filter</a>
        </div>
    </form>

    <div class="cert-board-head auth-heading">
        <div>
            <p class="kicker">Daftar catatan</p>
            <h1>Catatan Belajar Saya</h1>
        </div>
        <span class="cert-count">{{ $notes->count() }} catatan</span>
    </div>

    @if($notes->isEmpty())
    <div class="cert-empty">
        <span class="cert-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 4h7l4 4v12H7a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M14 4v4h4M9.5 13h5M9.5 16.5h3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
        @if($programType || $materialId || $search)
        <p><strong>Tidak ada catatan yang cocok dengan filter yang dipilih.</strong>Coba pilih kursus atau materi lain, atau reset filter.</p>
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
<script>
(() => {
    const program = document.getElementById('filter-kursus');
    const material = document.getElementById('filter-materi');
    function filterMaterials() {
        for (const option of material.options) {
            option.hidden = option.disabled = Boolean(option.value && program.value && option.dataset.program !== program.value);
        }
        if (material.selectedOptions[0]?.disabled) material.value = '';
    }
    program.addEventListener('change', filterMaterials);
    filterMaterials();
    const form = document.getElementById('lear11-new-form');
    if (form) form.addEventListener('submit', event => {
        const id = document.getElementById('lear11-material').value;
        if (!/^\d+$/.test(id)) { event.preventDefault(); return; }
        form.action = '/materi/' + id + '/catatan';
    });
})();
</script>
@endsection