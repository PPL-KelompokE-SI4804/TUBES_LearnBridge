@extends('layout', ['title' => 'Progres Belajar · LearnBridge', 'theme' => 'bookmark'])
@section('content')
<style>
.lb-progress {color:#15243b}
.lb-progress .lp-stats {display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin:22px 0}
.lb-progress .lp-stat {background:#f2f8f9;border:1px solid #dce9ec;border-radius:16px;padding:20px}
.lb-progress .lp-stat strong {display:block;font-size:30px;color:#087f80;margin-top:8px}
.lb-progress .lp-grid {display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
.lb-progress .lp-card {border:1px solid #dce7ed;border-radius:18px;overflow:hidden;background:white;box-shadow:0 8px 22px #132b4210}
.lb-progress .lp-cover {background:linear-gradient(125deg,#14243e,#17495a);color:white;padding:22px}
.lb-progress .lp-cover h3 {color:white;margin:12px 0 0;font-size:20px;overflow-wrap:anywhere}
.lb-progress .lp-chip {display:inline-block;border-radius:20px;background:#d9f5ef;color:#096b69;padding:5px 10px;font-size:12px;font-weight:700}
.lb-progress .lp-body {padding:22px}
.lb-progress .lp-line {display:flex;justify-content:space-between;gap:12px;align-items:center;margin:12px 0;color:#33475d}
.lb-progress .lp-bar {height:10px;border-radius:20px;background:#e3edf0;overflow:hidden}
.lb-progress .lp-bar span {display:block;height:100%;background:linear-gradient(90deg,#087f80,#37c4b3);border-radius:20px}
.lb-progress .lp-button {display:inline-block;background:#087f80;color:white;text-decoration:none;border-radius:9px;padding:11px 16px;font-weight:700;margin-top:14px}
.lb-progress .lp-button:hover {background:#086969;color:white}
.lb-progress .lp-filter {display:flex;gap:10px;flex-wrap:wrap;margin:24px 0}
.lb-progress .lp-filter a {padding:8px 14px;border:1px solid #cbdde1;border-radius:20px;color:#176366;text-decoration:none;font-weight:700}
.lb-progress .lp-filter a[aria-current=true] {background:#087f80;color:white}
.lb-progress .lp-empty {padding:30px;text-align:center;color:#526579;background:#f4f8fa;border-radius:16px}
.lb-progress [hidden] {display:none!important}
@media(max-width:650px){.lb-progress .lp-grid,.lb-progress .lp-stats{grid-template-columns:1fr}}
</style>
<section class="cert-intro auth-copy">
    <a class="cert-back" href="/dashboard">← Kembali ke Dashboard</a>
    <span class="auth-eyebrow">Progres belajar saya</span>
    <h1>Setiap langkah,<br><span>semakin berkembang.</span></h1>
    <p>Pantau perjalanan belajarmu dan lanjutkan materi dari kursus maupun bootcamp yang kamu ikuti.</p>
</section>
<section class="cert-board lb-progress" aria-label="Ringkasan progres belajar">
    <div class="cert-board-head auth-heading"><div><p class="kicker">Perjalanan belajar</p><h2>Ringkasan progres kamu</h2></div><span class="cert-count">{{ $programs->count() }} program</span></div>
    <div class="lp-stats">
        <div class="lp-stat">Program diikuti<strong>{{ $programs->count() }}</strong></div>
        <div class="lp-stat">Materi selesai<strong>{{ $completed }} / {{ $total }}</strong></div>
        <div class="lp-stat">Progres keseluruhan<strong>{{ $overall }}%</strong></div>
    </div>
    <div class="lp-bar" role="progressbar" aria-label="Progres keseluruhan" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $overall }}"><span style="width:{{ $overall }}%"></span></div>
    <nav class="lp-filter" aria-label="Filter program">
        @foreach(['all'=>'Semua program','course'=>'Kursus','bootcamp'=>'Bootcamp'] as $key=>$label)
        <a href="?jenis={{ $key }}" aria-current="{{ request('jenis','all') === $key ? 'true' : 'false' }}">{{ $label }}</a>
        @endforeach
    </nav>
    @php($visible = $programs->filter(fn ($p) => !in_array(request('jenis'), ['course','bootcamp'], true) || $p->type === request('jenis')))
    <div class="lp-grid">
        @foreach($visible as $program)
        <article class="lp-card">
            <div class="lp-cover"><span class="lp-chip">{{ $program->type === 'course' ? 'Kursus' : 'Bootcamp' }}</span><h3>{{ $program->title }}</h3></div>
            <div class="lp-body">
                <span class="lp-chip">{{ $program->finished ? 'Materi selesai' : ($program->total === 0 ? 'Belum ada materi' : ($program->completed ? 'Sedang berjalan' : 'Belum dimulai')) }}</span>
                <div class="lp-line"><span>{{ $program->completed }} dari {{ $program->total }} materi</span><strong>{{ $program->percent }}%</strong></div>
                <div class="lp-bar" role="progressbar" aria-label="Progres {{ $program->title }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $program->percent }}"><span style="width:{{ $program->percent }}%"></span></div>
                <a class="lp-button" href="{{ $program->url }}">{{ $program->finished ? 'Lihat kembali' : 'Lanjutkan belajar' }} →</a>
            </div>
        </article>
        @endforeach
    </div>
    @if($visible->isEmpty())<div class="lp-empty"><h3>Belum ada program di sini.</h3><p>Jelajahi katalog atau pilih jenis program lainnya.</p><a class="lp-button" href="/katalog">Jelajahi katalog →</a></div>@endif
</section>
@endsection