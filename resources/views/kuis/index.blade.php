@extends('layout', ['title' => 'Kuis · LearnBridge', 'theme' => 'bookmark'])

@section('content')
<style>
    .lear12-board { padding: clamp(18px, 4vw, 36px); }
    .lear12-heading { display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap; margin-bottom:24px; }
    .lear12-heading h2 { margin:5px 0 0; color:#14263d; }
    .lear12-kicker { color:#087e82; font-size:12px; font-weight:800; letter-spacing:1.5px; text-transform:uppercase; margin:0; }
    .lear12-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(min(100%,260px),1fr)); gap:20px; }
    .lear12-card { border:1px solid #dce7ec; border-radius:16px; overflow:hidden; background:#fff; display:flex; flex-direction:column; box-shadow:0 8px 24px #14263d0a; }
    .lear12-cover { padding:24px; background:linear-gradient(125deg,#14243c,#164c59); color:white; min-height:130px; overflow-wrap:anywhere; }
    .lear12-cover h3 { color:white; margin:16px 0 0; font-size:21px; }
    .lear12-status { display:inline-block; border-radius:30px; padding:5px 11px; font-size:11px; font-weight:700; background:#ffffff24; color:#fff; }
    .lear12-status.is-active { background:#d9f5ef; color:#086b70; }
    .lear12-body { padding:22px; display:flex; flex-direction:column; gap:14px; flex:1; color:#172b42; }
    .lear12-material { color:#52677b; margin:0; overflow-wrap:anywhere; }
    .lear12-meta { display:grid; gap:0; margin:0; }
    .lear12-meta div { display:flex; justify-content:space-between; gap:12px; padding:11px 0; border-bottom:1px solid #e5edf1; font-size:14px; }
    .lear12-meta dt { color:#52677b; }
    .lear12-meta dd { margin:0; font-weight:700; text-align:right; }
    .lear12-link { display:block; margin-top:auto; padding:12px 16px; border-radius:9px; background:#087e82; color:white!important; text-decoration:none; text-align:center; font-weight:700; }
    .lear12-link:hover { background:#08676c; }
    .lear12-link:focus-visible { outline:3px solid #24b7aa; outline-offset:3px; }
    .lear12-empty { padding:40px 16px; text-align:center; border:1px dashed #c9dce2; border-radius:14px; color:#52677b; }
    .lear12-empty h3 { color:#14263d; }
</style>
@php
    $isStudent = auth()->user()->role === 'pelajar';
@endphp
<section class="cert-intro auth-copy">
    <a class="cert-back" href="/dashboard">← Kembali ke Dashboard</a>
    <span class="auth-eyebrow">{{ $isStudent ? 'Evaluasi pembelajaran' : 'Pengelolaan kuis' }}</span>
    <h1>{{ $isStudent ? 'Uji pemahaman' : 'Kelola kuis' }} <span>pembelajaran.</span></h1>
    <p>{{ $isStudent ? 'Lihat kuis yang tersedia dan informasi evaluasi pembelajaranmu.' : 'Tinjau informasi kuis dan kelola evaluasi pembelajaran dalam satu tempat.' }}</p>
</section>
<section class="cert-board lear12-board" aria-label="Daftar kuis">
    <div class="lear12-heading">
        <div><p class="lear12-kicker">Evaluasi belajar</p><h2>Daftar kuis</h2></div>
        <span class="cert-count">{{ $quizzes->count() }} kuis</span>
    </div>
    @if(in_array(auth()->user()->role, ['admin', 'institusi'], true))
        @if($canCreate && $materials->isNotEmpty())
            <details {{ ($errors->any() || request()->boolean('create')) ? 'open' : '' }} style="margin-bottom:24px;border:1px solid #dce7ec;border-radius:12px;padding:18px;color:#172b42">
                <summary style="cursor:pointer;color:#087e82;font-weight:700">+ Buat Kuis Baru</summary>
                <form class="auth-form" method="POST" action="{{ route('kuis.store') }}" style="margin-top:16px;max-width:none">
                    @csrf
                    @if(request()->filled('program_type') && request()->filled('program_id'))
                        <input type="hidden" name="program_type" value="{{ request('program_type') }}">
                        <input type="hidden" name="program_id" value="{{ request('program_id') }}">
                    @endif
                    <label>Program dan materi
                        <select name="material_id" required>
                            <option value="">Pilih materi kursus atau bootcamp</option>
                            @foreach($materials as $material)
                                <option value="{{ $material->id }}" @selected(old('material_id') == $material->id)>{{ $material->program_type === 'bootcamp' ? 'Bootcamp' : 'Kursus' }} · {{ $material->program_title }} · {{ $material->title }}</option>
                            @endforeach
                        </select>
                    </label>
                    @include('kuis.partials.fields', ['editingQuiz' => null])
                    <button class="btn" style="background:#087e82;color:white" type="submit">Simpan Kuis</button>
                </form>
            </details>
        @else
            <p class="lear12-empty">{{ !$canCreate ? 'Institusi harus diverifikasi sebelum membuat kuis.' : 'Tambahkan materi pada kursus atau bootcamp terlebih dahulu.' }}</p>
        @endif
    @endif
    <div class="lear12-grid">
        @forelse($quizzes as $quiz)
            <article class="lear12-card">
                <div class="lear12-cover">
                    <span class="lear12-status {{ $quiz->status === 'active' ? 'is-active' : '' }}">{{ ucfirst($quiz->status) }}</span>
                    <h3>{{ $quiz->title }}</h3>
                </div>
                <div class="lear12-body">
                    <p class="lear12-material">{{ $quiz->material?->title ?? 'Materi tidak tersedia' }}</p>
                    <dl class="lear12-meta">
                        <div><dt>Jumlah soal</dt><dd>{{ $quiz->questions_count }} soal</dd></div>
                        <div><dt>Nilai lulus</dt><dd>{{ $quiz->passing_score }}</dd></div>
                        <div><dt>Durasi</dt><dd>{{ $quiz->duration_minutes ? $quiz->duration_minutes . ' menit' : 'Tanpa batas' }}</dd></div>
                    </dl>
                    <a class="lear12-link" href="{{ route('kuis.show', $quiz->id) }}">Lihat Detail →</a>
                </div>
            </article>
        @empty
            <div class="lear12-empty"><h3>Belum ada kuis</h3><p>Belum ada kuis yang tersedia untuk akun Anda.</p></div>
        @endforelse
    </div>
</section>
@endsection
