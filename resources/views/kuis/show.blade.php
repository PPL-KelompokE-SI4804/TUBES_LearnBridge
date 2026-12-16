@extends('layout', ['title' => $quiz->title . ' · LearnBridge', 'theme' => 'bookmark'])

@section('content')
<style>
    .lear12-detail { padding:clamp(18px,4vw,36px); color:#172b42; }
    .lear12-detail + .lear12-detail { margin-top:24px; }
    .lear12-detail h2,.lear12-detail h3 { color:#14263d; }
    .lear12-detail h2 { margin:5px 0 18px; }
    .lear12-detail .qd-kicker { color:#087e82; font-size:12px; font-weight:800; letter-spacing:1.5px; text-transform:uppercase; margin:0; }
    .qd-stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(min(100%,150px),1fr)); gap:12px; }
    .qd-stat { background:#f0f7f8; border:1px solid #dcebed; border-radius:14px; padding:18px; }
    .qd-stat span { color:#52677b; font-size:13px; }
    .qd-stat strong { display:block; color:#087e82; font-size:24px; margin-top:6px; overflow-wrap:anywhere; }
    .qd-instructions { margin-top:24px; padding:20px; border-left:4px solid #087e82; background:#f5f9fa; border-radius:10px; }
    .qd-instructions h3 { margin:0 0 10px; }
    .qd-instructions p { white-space:pre-line; overflow-wrap:anywhere; margin:0; }
    .qd-heading { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:18px; }
    .qd-heading h2 { margin:5px 0 0; }
    .qd-btn { display:inline-block; background:#087e82; color:white!important; text-decoration:none; padding:12px 16px; border-radius:9px; font-weight:700; }
    .qd-btn:hover { background:#08676c; }
    .qd-btn:focus-visible { outline:3px solid #24b7aa; outline-offset:3px; }
    .qd-question { border:1px solid #dce7ec; border-radius:14px; overflow:hidden; margin-top:16px; }
    .qd-question-head { background:linear-gradient(125deg,#14243c,#164c59); color:white; padding:16px 20px; display:flex; align-items:center; flex-wrap:wrap; gap:10px; }
    .qd-tag { background:#d9f5ef; color:#086b70; padding:5px 11px; border-radius:30px; font-size:12px; font-weight:700; }
    .qd-points { margin-left:auto; font-size:13px; }
    .qd-question-body { padding:20px; overflow-wrap:anywhere; }
    .qd-question-body h3 { margin:0 0 16px; }
    .qd-option { display:flex; align-items:center; flex-wrap:wrap; gap:12px; padding:12px; border:1px solid #e0e9ef; border-radius:9px; background:#f8fafc; margin-top:10px; }
    .qd-letter { flex:none; width:30px; height:30px; display:grid; place-items:center; background:#e8eff4; border-radius:8px; }
    .qd-option-text { flex:1; min-width:100px; }
    .qd-correct { background:#e8f7ef; border-color:#86cba2; color:#17633c; }
    .qd-correct .qd-letter { background:#ccebdd; }
    .qd-correct-label { font-size:12px; font-weight:700; }
    .qd-empty { padding:24px; border:1px dashed #c9dce2; border-radius:12px; color:#52677b; text-align:center; }
</style>
<section class="cert-intro auth-copy">
    <a class="cert-back" href="{{ route('kuis.index') }}">← Kembali ke daftar kuis</a>
    <span class="auth-eyebrow">Detail kuis · {{ ucfirst($quiz->status) }}</span>
    <h1>{{ $quiz->title }}</h1>
    <p>Materi: {{ $quiz->material?->title ?? 'Materi tidak tersedia' }}</p>
</section>
<section class="cert-board lear12-detail">
    <p class="qd-kicker">Evaluasi belajar</p>
    <h2>Informasi kuis</h2>
    <div class="qd-stats">
        <div class="qd-stat"><span>Jumlah soal</span><strong>{{ $quiz->questions->count() }}</strong></div>
        <div class="qd-stat"><span>Nilai lulus</span><strong>{{ $quiz->passing_score }}</strong></div>
        <div class="qd-stat"><span>Durasi</span><strong>{{ $quiz->duration_minutes ? $quiz->duration_minutes . ' menit' : 'Tanpa batas' }}</strong></div>
        <div class="qd-stat"><span>Batas percobaan</span><strong>{{ $quiz->attempt_limit ?? 'Tanpa batas' }}</strong></div>
    </div>
    @if(in_array(auth()->user()->role, ['admin', 'institusi'], true))
        <details {{ $errors->any() ? 'open' : '' }} style="margin-top:24px;border:1px solid #dce7ec;border-radius:12px;padding:18px">
            <summary style="cursor:pointer;color:#087e82;font-weight:700">Edit Kuis</summary>
            <form class="auth-form" method="POST" action="{{ route('kuis.update', $quiz->id) }}" style="margin-top:16px;max-width:none">
                @csrf @method('PATCH')
                @include('kuis.partials.fields', ['editingQuiz' => $quiz])
                <button class="btn" style="background:#087e82;color:white">Simpan Perubahan</button>
            </form>
        </details>
        <form method="POST" action="{{ route('kuis.destroy', $quiz->id) }}" onsubmit="return confirm('Hapus kuis beserta seluruh soalnya?')" style="margin-top:12px">
            @csrf @method('DELETE')
            <button type="submit" class="btn" style="background:#fee2e2;color:#991b1b">Hapus Kuis</button>
        </form>
    @endif
    <div class="qd-instructions">
        <h3>Instruksi pengerjaan</h3>
        <p>{{ $quiz->instructions ?: 'Belum ada instruksi khusus.' }}</p>
    </div>
    @if(auth()->user()->role === 'pelajar')
        @if($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
        @if(session('success'))<p role="status">{{ session('success') }}</p>@endif
        @if($quiz->questions->isEmpty())
            <p>Kuis belum memiliki soal.</p>
        @elseif($quiz->attempt_limit !== null && $attempts->count() >= $quiz->attempt_limit)
            <p>Batas percobaan telah tercapai.</p>
        @else
            <form method="POST" action="{{ route('kuis.start', $quiz->id) }}" style="margin-top:20px">@csrf
                <button class="qd-btn" type="submit">{{ session()->has('learner_quiz_'.auth()->id().'_'.$quiz->id) ? 'Lanjutkan Kuis' : 'Mulai Kuis' }} →</button>
            </form>
        @endif
    @endif
</section>
@if(auth()->user()->role !== 'pelajar')
    <section class="cert-board lear12-detail">
        <div class="qd-heading">
            <div><p class="qd-kicker">Bank soal</p><h2>Daftar Soal &amp; Jawaban</h2></div>
            @if(in_array(auth()->user()->role, ['admin', 'institusi'], true))
                <a class="qd-btn" href="{{ route('soal.index', ['quiz_id' => $quiz->id]) }}">+ Kelola Soal &amp; Jawaban</a>
            @endif
        </div>
        @forelse($quiz->questions as $question)
            <article class="qd-question">
                <div class="qd-question-head">
                    <strong>Soal {{ $loop->iteration }}</strong>
                    <span class="qd-tag">{{ $question->type === 'true_false' ? 'Benar / Salah' : 'Pilihan Ganda' }}</span>
                    <span class="qd-points">{{ $question->points }} poin</span>
                </div>
                <div class="qd-question-body">
                    <h3>{{ $question->prompt }}</h3>
                    @foreach($question->options as $index => $option)
                        <div class="qd-option {{ $index == $question->correct_option ? 'qd-correct' : '' }}">
                            <strong class="qd-letter">{{ chr(65 + $index) }}.</strong>
                            <span class="qd-option-text">{{ $option }}</span>
                            @if($index == $question->correct_option)
                                <span class="qd-correct-label">✓ Jawaban benar</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </article>
        @empty
            <div class="qd-empty">Kuis ini belum memiliki soal.</div>
        @endforelse
    </section>
@else
    <section class="cert-board lear12-detail">
        <p class="qd-kicker">Aktivitas belajar</p>
        <h2>Riwayat Pengerjaan</h2>
        <div class="qd-stats">
            <div class="qd-stat"><span>Jumlah percobaan</span><strong>{{ $attempts->count() }}</strong></div>
            <div class="qd-stat"><span>Nilai terbaik</span><strong>{{ $attempts->max('score') ?? '-' }}</strong></div>
        </div>
        @forelse($attempts as $attempt)
            <div class="qd-option"><span class="qd-option-text">{{ \Illuminate\Support\Carbon::parse($attempt->submitted_at)->format('d M Y, H:i') }}</span><strong>{{ $attempt->score }}/100</strong><span class="qd-tag">{{ $attempt->score >= $quiz->passing_score ? 'Lulus' : 'Belum lulus' }}</span></div>
        @empty
            <div class="qd-empty" style="margin-top:18px">Belum ada riwayat pengerjaan.</div>
        @endforelse
    </section>
@endif
@endsection
