{{--
    PBI 16 - Toast hasil menambah/menghapus bookmark di halaman katalog & detail kursus.
    Hanya muncul untuk pesan bookmark; pesan fitur lain tetap ditampilkan layout seperti biasa.
--}}
@once
@php
    $bookmarkSuccess = session('success') && stripos(session('success'), 'bookmark') !== false;
    $bookmarkError = $errors->has('course_id');
@endphp
@if($bookmarkSuccess || $bookmarkError)
{{-- Penanda agar layout tidak menampilkan pesan yang sama dua kali. --}}
@section('bookmark_feedback', '1')
<div class="bm-toast {{ $bookmarkError ? 'is-error' : 'is-success' }}" role="{{ $bookmarkError ? 'alert' : 'status' }}" data-bm-toast>
    @if($bookmarkError)
    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><path d="M12 7.5v5.5M12 16.5v.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
    <span class="bm-toast-text">{{ implode(' ', $errors->all()) }}</span>
    @else
    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><path d="m8 12.3 2.7 2.7L16 9.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>
    <span class="bm-toast-text">{{ session('success') }}</span>
    @endif
    <button class="bm-toast-close" type="button" aria-label="Tutup pesan" onclick="this.parentElement.remove()">×</button>
</div>
<script>
    setTimeout(() => {
        const toast = document.querySelector('[data-bm-toast]');
        if (!toast) return;
        toast.classList.add('is-hiding');
        setTimeout(() => toast.remove(), 400);
    }, 5000);
</script>
@endif
@endonce
