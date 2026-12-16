@extends('layout',['title'=>'Bookmark Saya · LearnBridge','theme'=>'bookmark'])
@section('content')
<section class="cert-intro auth-copy">
    <a class="cert-back" href="/dashboard">← Kembali ke Dashboard</a>
    <span class="auth-eyebrow">Bookmark saya</span>
    <h1>Kursus <span>Tersimpan</span></h1>
    <p>Daftar kursus yang Anda simpan. Daftar ini hanya dapat dilihat oleh Anda.</p>
    <p style="margin-top:10px"><span class="cert-count" data-bookmark-total>{{ $totalBookmarks }} bookmark tersimpan</span></p>
</section>

<section class="cert-board" aria-label="Daftar kursus tersimpan">
    <div class="cert-board-head auth-heading">
        <div><p class="kicker">Koleksi kursus</p><h2>Siap kamu lanjutkan kapan saja</h2></div>
        <span class="cert-count">{{ $bookmarks->total() }} kursus</span>
    </div>

    <div class="bm-tools" style="padding:20px;display:grid;gap:20px">
        <form method="get" action="/bookmark" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px;align-items:end">
            <label>Kata kunci
                <input type="search" name="q" maxlength="100" value="{{ $filters['q'] ?? '' }}" placeholder="Kursus, penyedia, catatan">
            </label>
            <label>Urutkan
                <select name="sort">
                    <option value="recent" @selected(($filters['sort'] ?? 'recent') === 'recent')>Terbaru disimpan</option>
                    <option value="oldest" @selected(($filters['sort'] ?? '') === 'oldest')>Terlama</option>
                    <option value="title" @selected(($filters['sort'] ?? '') === 'title')>Nama kursus A-Z</option>
                </select>
            </label>
            <label>Folder
                <select name="folder">
                    <option value="">Semua folder</option>
                    <option value="none" @selected(($filters['folder'] ?? '') === 'none')>Tanpa Folder</option>
                    @foreach($folders as $folder)
                    <option value="{{ $folder->id }}" @selected((string) ($filters['folder'] ?? '') === (string) $folder->id)>{{ $folder->nama }}</option>
                    @endforeach
                </select>
            </label>
            <div style="display:flex;gap:8px;flex-wrap:wrap"><button class="cert-btn is-primary" type="submit">Terapkan</button><a class="cert-btn" href="/bookmark">Reset</a></div>
        </form>

        <div style="border-top:1px solid #e3eaf0;padding-top:16px">
            <h3 style="margin:0 0 12px">Kelola folder</h3>
            <form method="post" action="/bookmark/folder" style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px">
                @csrf <input name="nama" maxlength="50" required placeholder="Nama folder baru" aria-label="Nama folder baru">
                <button class="cert-btn is-primary" type="submit">Buat Folder</button>
            </form>
            @foreach($folders as $folder)
            <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin:8px 0">
                <strong>{{ $folder->nama }}</strong>
                <form method="post" action="/bookmark/folder/{{ $folder->id }}" style="display:flex;gap:6px;flex-wrap:wrap">
                    @csrf @method('PUT') <input name="nama" maxlength="50" required value="{{ $folder->nama }}" aria-label="Nama baru folder {{ $folder->nama }}">
                    <button class="cert-btn" type="submit">Ganti Nama</button>
                </form>
                <form method="post" action="/bookmark/folder/{{ $folder->id }}" onsubmit="return confirm('Hapus folder ini? Bookmark tetap tersimpan tanpa folder.')">
                    @csrf @method('DELETE') <button class="cert-btn is-danger" type="submit">Hapus Folder</button>
                </form>
            </div>
            @endforeach
        </div>
    </div>

    @if($bookmarks->isEmpty())
    <div class="cert-empty">
        @if(($filters['q'] ?? '') !== '' || ($filters['folder'] ?? '') !== '')
        <p><strong>Tidak ada kursus yang cocok</strong></p>
        <p><a class="cert-btn is-primary" href="/bookmark">Reset</a></p>
        @else
        <span class="cert-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 4h10a1 1 0 0 1 1 1v15l-6-3.8L6 20V5a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></span>
        <p><strong>Belum ada bookmark.</strong> Jelajahi katalog dan simpan kursus yang menarik minatmu, nanti semuanya terkumpul di sini.</p>
        <p style="margin-top:16px"><a class="cert-btn is-primary" href="/katalog">Jelajahi Kursus →</a></p>
        @endif
    </div>
    @else
    <p style="padding:0 20px">Menampilkan {{ $bookmarks->firstItem() }}-{{ $bookmarks->lastItem() }} dari {{ $bookmarks->total() }} kursus</p>
    {{-- Hapus massal: checkbox di kartu terhubung ke form ini lewat atribut form, karena kartu sudah berisi form lain. --}}
    <form id="bm-bulk-form" method="post" action="/bookmark" data-bm-bulk
        style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;justify-content:space-between;margin:0 20px 16px;padding:12px 16px;border:1px solid #e3eaf0;border-radius:12px;background:#fbfdff">
        @csrf @method('DELETE')
        <label style="display:flex;gap:8px;align-items:center;margin:0;cursor:pointer">
            <input type="checkbox" data-bm-select-all style="width:18px;height:18px;margin:0"> Pilih semua di halaman ini
        </label>
        <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
            <span class="muted" data-bm-selected-count aria-live="polite">0 dipilih</span>
            <button class="cert-btn is-danger" type="submit" data-bm-bulk-submit disabled style="background:#fdf0ef">Hapus Terpilih</button>
        </div>
    </form>
    <div class="bm-grid">
        @foreach($bookmarks as $row)
        <article class="bm-card">
            <label style="display:flex;gap:8px;align-items:center;margin:0;padding:10px 16px;border-bottom:1px solid #eef2f6;cursor:pointer;font-weight:600">
                <input type="checkbox" name="ids[]" value="{{ $row->bookmark_id }}" form="bm-bulk-form" data-bm-select style="width:18px;height:18px;margin:0" aria-label="Pilih bookmark {{ $row->title }}"> Pilih
            </label>
            <div class="bm-cover">
                <div class="bm-cover-row"><span class="bm-category">{{ $row->category_name ?? 'Tanpa kategori' }}</span><span class="bm-saved-chip" title="Tersimpan"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 4h10a1 1 0 0 1 1 1v15l-6-3.8L6 20V5a1 1 0 0 1 1-1Z" fill="white" stroke="white" stroke-width="1.6" stroke-linejoin="round"/></svg></span></div>
                <span class="bm-cover-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6.5C4 5.7 4.7 5 5.5 5H10c.8 0 1.5.3 2 .9.5-.6 1.2-.9 2-.9h4.5c.8 0 1.5.7 1.5 1.5V18l-.9.4c-1.2-.4-2.5-.6-3.7-.6-1.1 0-2 .3-2.9.9-.9-.6-1.8-.9-2.9-.9-1.2 0-2.5.2-3.7.6L4 18V6.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M12 6v12" stroke="currentColor" stroke-width="1.6"/></svg></span>
            </div>
            <div class="bm-card-body">
                <h3 class="bm-card-title">{{ $row->title }}</h3>
                <p class="bm-provider">Penyedia: {{ $row->institution_name }}</p>
                @if($row->review_count)<span class="bm-rating">★ {{ number_format((float) $row->rating, 1).' / 5.0' }}</span>@else<span class="bm-rating is-empty">★ Belum ada rating</span>@endif
                @if($row->catatan)<p><strong>Catatan pribadi:</strong> {{ $row->catatan }}</p>@endif
            </div>
            <div style="padding:0 16px 12px">
                <form method="post" action="/bookmark/{{ $row->bookmark_id }}/folder" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
                    @csrf @method('PATCH') <label>Folder
                        <select name="folder_id" onchange="this.form.submit()"><option value="">Tanpa Folder</option>@foreach($folders as $folder)<option value="{{ $folder->id }}" @selected((int) $row->folder_id === $folder->id)>{{ $folder->nama }}</option>@endforeach</select>
                    </label>
                </form>
                <form method="post" action="/bookmark/{{ $row->bookmark_id }}/catatan" style="display:grid;gap:8px;margin-top:12px">
                    @csrf @method('PUT') <label>Catatan pribadi
                        <textarea name="catatan" maxlength="500" rows="3" placeholder="Tulis catatan singkat (maksimal 500 karakter)">{{ $row->catatan }}</textarea>
                    </label><button class="cert-btn" type="submit">Simpan Catatan</button>
                </form>
            </div>
            <div class="bm-card-foot">
                <a class="cert-btn is-primary" href="/kursus/{{ $row->course_id }}">Lihat Detail →</a>
                <form method="post" action="/bookmark/{{ $row->bookmark_id }}">@csrf @method('DELETE')<button class="cert-btn is-danger" type="submit">Hapus Bookmark</button></form>
            </div>
        </article>
        @endforeach
    </div>
    <div style="padding:20px">{{ $bookmarks->links() }}</div>
    <script>
        (() => {
            const form = document.querySelector('[data-bm-bulk]');
            if (!form) return;
            const items = Array.from(document.querySelectorAll('[data-bm-select]'));
            const selectAll = form.querySelector('[data-bm-select-all]');
            const submit = form.querySelector('[data-bm-bulk-submit]');
            const counter = form.querySelector('[data-bm-selected-count]');
            const sync = () => {
                const checked = items.filter(item => item.checked).length;
                submit.disabled = checked === 0;
                submit.style.opacity = checked === 0 ? '.55' : '1';
                submit.style.cursor = checked === 0 ? 'not-allowed' : 'pointer';
                counter.textContent = checked + ' dipilih';
                selectAll.checked = checked > 0 && checked === items.length;
                selectAll.indeterminate = checked > 0 && checked < items.length;
            };
            selectAll.addEventListener('change', () => { items.forEach(item => item.checked = selectAll.checked); sync(); });
            items.forEach(item => item.addEventListener('change', sync));
            form.addEventListener('submit', event => {
                const checked = items.filter(item => item.checked).length;
                if (checked === 0 || !confirm('Hapus ' + checked + ' bookmark terpilih? Kursusnya tidak ikut terhapus.')) event.preventDefault();
            });
            sync();
        })();
    </script>
    @endif
</section>
@endsection
