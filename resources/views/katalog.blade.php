@extends('layout', ['title' => 'Katalog Kursus · LearnBridge'])

@section('content')
    @auth
        <p><a href="/dashboard">← Dashboard</a></p>
    @endauth

    <h1>Katalog Kursus</h1>
    <p class="muted">Jelajahi kursus yang diterbitkan institusi mitra LearnBridge.</p>

    @guest
        <div class="card">
            <p class="muted">Masuk sebagai pelajar untuk menyimpan kursus ke daftar bookmark Anda.</p>
            <a class="btn secondary" href="/login">Masuk</a>
        </div>
    @endguest

    @if ($courses->isEmpty())
        <div class="card">
            <p class="muted">Belum ada kursus yang diterbitkan.</p>
        </div>
    @else
        <div class="grid">
            @foreach ($courses as $course)
                <div class="card">
                    <span class="pill">{{ $course->category_name ?? 'Tanpa kategori' }}</span>
                    <h2>{{ $course->title }}</h2>
                    <p class="muted">Penyedia: {{ $course->institution_name }}</p>

                    @if ($course->description)
                        <p>{{ Str::limit($course->description, 140) }}</p>
                    @endif

                    <div class="actions">
                        <a class="btn secondary" href="/kursus/{{ $course->id }}">Lihat Detail</a>

                        @auth
                            @if (auth()->user()->role === 'pelajar')
                                @include('bookmark.partials.button', [
                                    'courseId' => $course->id,
                                    'bookmarkId' => $bookmarkedIds[$course->id] ?? null,
                                ])
                            @endif
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection