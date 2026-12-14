
@extends('layout', ['title' => $quiz->title . ' · LearnBridge'])

@section('content')

<style>
    .quiz-stat {
        background: #f4f7fb;
        border-radius: 10px;
        padding: 18px;
    }

    .quiz-stat h2 {
        margin: 8px 0 0;
    }

    .answer-option {
        padding: 14px;
        border: 1px solid #e4eaf2;
        background: #f8fafc;
        border-radius: 8px;
        margin: 10px 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .answer-correct {
        background: #e8f7ef;
        border-color: #86cba2;
        color: #17633c;
    }

    .answer-option input {
        width: auto;
        margin: 0;
    }
</style>

<p><a href="{{ route('kuis.index') }}">← Kembali ke daftar kuis</a></p>

<div class="card">

    <span class="pill">{{ ucfirst($quiz->status) }}</span>

    <h1 style="margin-top:16px">{{ $quiz->title }}</h1>

    <p class="muted">
        Materi: {{ $quiz->material?->title }}
    </p>

    <div class="grid">

        <div class="quiz-stat">
            <span class="muted">Jumlah soal</span>
            <h2>{{ $quiz->questions->count() }}</h2>
        </div>

        <div class="quiz-stat">
            <span class="muted">Nilai lulus</span>
            <h2>{{ $quiz->passing_score }}</h2>
        </div>

        <div class="quiz-stat">
            <span class="muted">Durasi</span>
            <h2>
                {{ $quiz->duration_minutes
                    ? $quiz->duration_minutes . ' menit'
                    : 'Bebas' }}
            </h2>
        </div>

        <div class="quiz-stat">
            <span class="muted">Batas percobaan</span>
            <h2>{{ $quiz->attempt_limit ?? 'Bebas' }}</h2>
        </div>

    </div>

    <h3>Instruksi pengerjaan</h3>

    <p style="white-space:pre-line">{{ $quiz->instructions ?: 'Belum ada instruksi khusus.' }}</p>

</div>

@if(auth()->user()->role !== 'pelajar')

    <h2>Daftar Soal & Jawaban</h2>

    @if(auth()->user()->role === 'institusi')

        <p>
            <a class="btn"
            href="{{ route('soal.index', ['quiz_id' => $quiz->id]) }}">
                + Kelola Soal & Jawaban
            </a>
        </p>

    @endif

    @forelse($quiz->questions as $question)

        <div class="card">

            <div class="actions">
                <span class="pill">Soal {{ $loop->iteration }}</span>

                <span class="pill">
                    {{ $question->type === 'true_false'
                        ? 'Benar / Salah'
                        : 'Pilihan Ganda' }}
                </span>

                <span class="muted">
                    {{ $question->points }} poin
                </span>
            </div>

            <h3>{{ $question->prompt }}</h3>

            @foreach($question->options as $index => $option)

                <div class="answer-option
                    {{ $index == $question->correct_option
                        ? 'answer-correct' : '' }}">

                    <strong>{{ chr(65 + $index) }}.</strong>

                    <span>{{ $option }}</span>

                    @if($index == $question->correct_option)
                        <strong style="margin-left:auto">
                            ✓ Jawaban benar
                        </strong>
                    @endif

                </div>

            @endforeach

        </div>

    @empty

        <div class="card">
            <p class="muted">Kuis ini belum memiliki soal.</p>
        </div>

    @endforelse

@else

    <div class="card">

        <h2>Riwayat Pengerjaan</h2>

        <p>Jumlah percobaan: {{ $attempts->count() }}</p>

        <p>Nilai terbaik: {{ $attempts->max('score') ?? '-' }}</p>

        <p class="muted">
            Halaman pengerjaan akan dihubungkan pada tahap berikutnya.
        </p>

    </div>

@endif

@endsection
