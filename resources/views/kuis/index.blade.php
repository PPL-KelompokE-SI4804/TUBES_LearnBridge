
@extends('layout', ['title' => 'Kuis · LearnBridge'])

@section('content')

<style>
    .quiz-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
        margin-top: 24px;
    }

    .quiz-card {
        background: white;
        border: 1px solid #e4eaf2;
        border-radius: 14px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .quiz-card h2 {
        margin: 0;
        font-size: 21px;
    }

    .quiz-icon {
        background: #e9f1fa;
        color: #1d67ad;
        border-radius: 12px;
        padding: 14px;
        width: fit-content;
        font-size: 24px;
    }

    .quiz-info {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #e8edf3;
        font-size: 14px;
    }

    .quiz-button {
        margin-top: auto;
        text-align: center;
    }
</style>

<p><a href="/dashboard">← Dashboard</a></p>

<h1>
    {{ auth()->user()->role === 'pelajar'
        ? 'Kuis Pembelajaran'
        : 'Pengelolaan Kuis' }}
</h1>

<p class="muted">
    {{ auth()->user()->role === 'pelajar'
        ? 'Uji pemahaman Anda melalui kuis pembelajaran.'
        : 'Lihat informasi dan kelola kuis pembelajaran.' }}
</p>

<div class="quiz-grid">

    @forelse($quizzes as $quiz)

        <div class="quiz-card">

            <div class="quiz-icon">☷</div>

            <div>
                <span class="pill">{{ ucfirst($quiz->status) }}</span>
            </div>

            <h2>{{ $quiz->title }}</h2>

            <span class="muted">
                {{ $quiz->material?->title ?? 'Materi tidak tersedia' }}
            </span>

            <div class="quiz-info">
                <span class="muted">Jumlah soal</span>
                <strong>{{ $quiz->questions_count }} soal</strong>
            </div>

            <div class="quiz-info">
                <span class="muted">Nilai lulus</span>
                <strong>{{ $quiz->passing_score }}</strong>
            </div>

            <div class="quiz-info">
                <span class="muted">Durasi</span>
                <strong>
                    {{ $quiz->duration_minutes
                        ? $quiz->duration_minutes . ' menit'
                        : 'Tanpa batas' }}
                </strong>
            </div>

            <a class="btn quiz-button"
               href="{{ route('kuis.show', $quiz->id) }}">
                Lihat Detail →
            </a>

        </div>

    @empty

        <div class="card">
            <h2>Belum ada kuis</h2>
            <p class="muted">
                Belum ada kuis yang tersedia untuk akun Anda.
            </p>
        </div>

    @endforelse

</div>

@endsection
