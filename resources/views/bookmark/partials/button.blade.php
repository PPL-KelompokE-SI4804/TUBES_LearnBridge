{{--
    PBI 16 - Tombol bookmark kursus (dipakai di katalog dan detail kursus).
    Parameter: courseId, bookmarkId (null = belum disimpan), guest (bool: tautan masuk untuk tamu).
    Teks "Bookmark" pada tombol simpan dan "Hapus Bookmark" pada tombol hapus dipertahankan (diuji di BookmarkTest).
--}}
@if(!empty($guest))
<a class="bm-btn" href="/login" data-tip="Masuk sebagai pelajar untuk menyimpan">
    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 4h10a1 1 0 0 1 1 1v15l-6-3.8L6 20V5a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
    Masuk untuk bookmark
</a>
@elseif(!empty($bookmarkId))
<form class="bm-form" data-submit-once method="post" action="/bookmark/{{ $bookmarkId }}">
    @csrf @method('DELETE')
    <button class="bm-btn is-saved" type="submit" data-tip="Tersimpan · klik untuk menghapus" aria-label="Hapus Bookmark (kursus ini sudah tersimpan)" aria-pressed="true">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 4h10a1 1 0 0 1 1 1v15l-6-3.8L6 20V5a1 1 0 0 1 1-1Z" fill="currentColor" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
        <span class="bm-label-saved">Tersimpan</span><span class="bm-label-remove">Hapus</span>
    </button>
</form>
@else
<form class="bm-form" data-submit-once method="post" action="/bookmark">
    @csrf
    <input type="hidden" name="course_id" value="{{ $courseId }}">
    <button class="bm-btn" type="submit" data-tip="Simpan" aria-pressed="false"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 4h10a1 1 0 0 1 1 1v15l-6-3.8L6 20V5a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>Bookmark</button>
</form>
@endif
@include('bookmark.partials.feedback')
@include('partials.submit-once')
