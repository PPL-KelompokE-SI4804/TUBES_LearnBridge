@extends('layout',['title'=>'Bookmark Saya · LearnBridge','theme'=>'bookmark'])
@section('content')
<section class="cert-intro auth-copy">
    <a class="cert-back" href="/dashboard">← Kembali ke Dashboard</a>
    <span class="auth-eyebrow">Bookmark saya</span>
    <h1>Kursus <span>Tersimpan</span></h1>
    <p>Daftar kursus yang Anda simpan. Daftar ini hanya dapat dilihat oleh Anda.</p>
</section>

<section class="cert-board" aria-label="Daftar kursus tersimpan">
    <div class="cert-board-head auth-heading">
        <div>
            <p class="kicker">Koleksi kursus</p>
            <h2>Siap kamu lanjutkan kapan saja</h2>
        </div>
        <span class="cert-count">{{ $bookmarks->count() }} kursus</span>
    </div>

    @if($bookmarks->isEmpty())
    <div class="cert-empty">
        <span class="cert-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 4h10a1 1 0 0 1 1 1v15l-6-3.8L6 20V5a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></span>
        <p><strong>Belum ada bookmark.</strong>Jelajahi katalog dan simpan kursus yang menarik minatmu, nanti semuanya terkumpul di sini.</p>
        <p style="margin-top:16px"><a class="cert-btn is-primary" href="/katalog">Jelajahi Kursus →</a></p>
    </div>
    @else
    <div class="bm-grid">
        @foreach($bookmarks as $row)
        <article class="bm-card">
            <div class="bm-cover">
                <div class="bm-cover-row">
                    <span class="bm-category">{{ $row->category_name ?? 'Tanpa kategori' }}</span>
                    <span class="bm-saved-chip" title="Tersimpan"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 4h10a1 1 0 0 1 1 1v15l-6-3.8L6 20V5a1 1 0 0 1 1-1Z" fill="white" stroke="white" stroke-width="1.6" stroke-linejoin="round"/></svg></span>
                </div>
                <span class="bm-cover-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6.5C4 5.7 4.7 5 5.5 5H10c.8 0 1.5.3 2 .9.5-.6 1.2-.9 2-.9h4.5c.8 0 1.5.7 1.5 1.5V18l-.9.4c-1.2-.4-2.5-.6-3.7-.6-1.1 0-2 .3-2.9.9-.9-.6-1.8-.9-2.9-.9-1.2 0-2.5.2-3.7.6L4 18V6.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M12 6v12" stroke="currentColor" stroke-width="1.6"/></svg></span>
            </div>
            <div class="bm-card-body">
                <h3 class="bm-card-title">{{ $row->title }}</h3>
                <p class="bm-provider">Penyedia: {{ $row->institution_name }}</p>
                @if($row->review_count)
                <span class="bm-rating"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m12 3.5 2.6 5.3 5.9.9-4.3 4.1 1 5.8-5.2-2.8-5.2 2.8 1-5.8-4.3-4.1 5.9-.9L12 3.5Z"/></svg>{{ number_format((float) $row->rating, 1).' / 5.0' }}</span>
                @else
                <span class="bm-rating is-empty"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m12 3.5 2.6 5.3 5.9.9-4.3 4.1 1 5.8-5.2-2.8-5.2 2.8 1-5.8-4.3-4.1 5.9-.9L12 3.5Z"/></svg>Belum ada rating</span>
                @endif
            </div>
            <div class="bm-card-foot">
                <a class="cert-btn is-primary" href="/kursus/{{ $row->course_id }}">Lihat Detail →</a>
                <form method="post" action="/bookmark/{{ $row->bookmark_id }}">
                    @csrf @method('DELETE')
                    <button class="cert-btn is-danger" type="submit">Hapus Bookmark</button>
                </form>
            </div>
        </article>
        @endforeach
    </div>
    @endif
</section>
@endsection
