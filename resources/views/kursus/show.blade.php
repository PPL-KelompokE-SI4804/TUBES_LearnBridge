@extends('layout',['title'=>'Detail Kursus · LearnBridge','theme'=>'course'])
@section('content')
<section class="auth-shell course-shell" aria-label="Detail kursus">
    <aside class="auth-visual">
        <div>
            @include('certificates.partials.brand')
            <div class="auth-copy">
                <span class="auth-eyebrow">{{ $course->category_name ?? 'Tanpa kategori' }}</span>
                <h2>Kembangkan<br><span>keterampilan barumu.</span></h2>
                <p>Diselenggarakan oleh {{ $course->institution_name }}, institusi mitra LearnBridge.</p>
            </div>
        </div>
        <div class="course-media">
            @if($course->thumbnail)
            <img class="course-thumb" src="{{ asset('storage/'.$course->thumbnail) }}" alt="Thumbnail {{ $course->title }}">
            @else
            <div class="course-thumb-fallback" aria-hidden="true">
                <span class="bm-cover-icon"><svg viewBox="0 0 24 24" fill="none"><path d="M4 6.5C4 5.7 4.7 5 5.5 5H10c.8 0 1.5.3 2 .9.5-.6 1.2-.9 2-.9h4.5c.8 0 1.5.7 1.5 1.5V18l-.9.4c-1.2-.4-2.5-.6-3.7-.6-1.1 0-2 .3-2.9.9-.9-.6-1.8-.9-2.9-.9-1.2 0-2.5.2-3.7.6L4 18V6.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M12 6v12" stroke="currentColor" stroke-width="1.6"/></svg></span>
            </div>
            @endif
        </div>
        <div class="auth-footnote">Satu langkah kecil hari ini, satu peluang besar esok.</div>
    </aside>

    <div class="auth-panel">
        @include('certificates.partials.brand', ['mobile' => true])
        <a class="cert-back" href="/katalog">← Katalog Kursus</a>

        @if($course->thumbnail)
        <div class="course-mobile-thumb">
            <img class="course-thumb" src="{{ asset('storage/'.$course->thumbnail) }}" alt="Thumbnail {{ $course->title }}">
        </div>
        @endif

        <div class="auth-heading">
            <p class="kicker">Detail kursus</p>
            <h1>{{ $course->title }}</h1>
            <p>Penyedia: {{ $course->institution_name }}</p>
        </div>

        <div class="course-meta">
            <span class="note-tag">{{ $course->category_name ?? 'Tanpa kategori' }}</span>
            @if($rating->total)
            <span class="bm-rating"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m12 3.5 2.6 5.3 5.9.9-4.3 4.1 1 5.8-5.2-2.8-5.2 2.8 1-5.8-4.3-4.1 5.9-.9L12 3.5Z"/></svg>{{ number_format((float) $rating->average, 1).' / 5.0' }} <span class="course-rating-count">({{ $rating->total }} ulasan)</span></span>
            @else
            <span class="bm-rating is-empty"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m12 3.5 2.6 5.3 5.9.9-4.3 4.1 1 5.8-5.2-2.8-5.2 2.8 1-5.8-4.3-4.1 5.9-.9L12 3.5Z"/></svg>Belum ada rating</span>
            @endif
        </div>

        <div class="course-about">
            <p class="note-kicker">Tentang kursus</p>
            <p class="course-about-text">{{ $course->description ?: 'Kursus ini belum memiliki deskripsi.' }}</p>
        </div>

        <div class="course-actions">
            @auth
            @if(auth()->user()->isAdmin() || (auth()->user()->isInstitution() && $course->institution_id === (optional(auth()->user()->institution)->id ?? 0)))
            <a class="auth-submit" href="{{ route('course.show', $course->id) }}">Kelola Materi LMS →</a>
            @endif
            @if(auth()->user()->role==='pelajar')
            @if($isEnrolled)
            <a class="auth-submit" href="{{ route('course.show', $course->id) }}">Buka Ruang Belajar LMS →</a>
            @else
            <form method="post" action="/pendaftaran">
                @csrf
                <input type="hidden" name="program_type" value="course">
                <input type="hidden" name="program_id" value="{{ $course->id }}">
                <button class="auth-submit" type="submit">
                    Daftar Kursus
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
            </form>
            @endif
            @include('bookmark.partials.button', ['courseId' => $course->id, 'bookmarkId' => $bookmarkId])
            @else
            <p class="course-role-note">Bookmark hanya tersedia untuk akun pelajar.</p>
            @endif
            @endauth
            @guest @include('bookmark.partials.button', ['guest' => true]) @endguest
        </div>
    </div>
</section>
@endsection
