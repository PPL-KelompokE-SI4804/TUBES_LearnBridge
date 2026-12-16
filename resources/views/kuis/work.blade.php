@extends('layout', ['title' => 'Kerjakan Kuis · LearnBridge', 'theme' => 'bookmark'])
@section('content')
<style>
.qwork{padding:32px;color:#14263d}.qwork fieldset{border:1px solid #dce7ec;border-radius:14px;padding:20px;margin:20px 0;min-width:0}.qwork legend{font-weight:700;color:#087e82;padding:0 8px}.qwork label{display:flex;align-items:center;gap:12px;padding:14px;background:#f4f8fa;border:1px solid #dce7ec;border-radius:10px;margin:10px 0;cursor:pointer}.qwork label:has(input:checked){background:#d9f5ef;border-color:#087e82}.qwork input[type=radio]{width:auto;accent-color:#087e82}.qwork button{background:#087e82;color:white;border:0;border-radius:9px;padding:14px 20px;font-weight:700;cursor:pointer}.qwork-head{display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;align-items:center}.qwork-time{background:#e5f5f3;padding:12px;border-radius:9px;color:#087e82;font-weight:700}
</style>
<section class="cert-intro auth-copy"><a class="cert-back" href="{{ route('kuis.show',$quiz->id) }}">← Detail kuis</a><span class="auth-eyebrow">Evaluasi pembelajaran</span><h1>{{ $quiz->title }}</h1><p>{{ $quiz->material->title }}</p></section>
<section class="cert-board qwork">
<div class="qwork-head"><h2>Kerjakan kuis</h2><span class="qwork-time" id="quiz-clock">{{ $state['deadline'] ? 'Menghitung waktu…' : 'Tanpa batas waktu' }}</span></div>
<p>{{ $quiz->instructions }}</p><p id="quiz-progress">0 / {{ $quiz->questions->count() }} soal dijawab</p>
@if($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
<form id="quiz-work-form" method="POST" action="{{ route('kuis.submit',$quiz->id) }}">@csrf
@foreach($quiz->questions as $question)
<fieldset><legend>Soal {{ $loop->iteration }} · {{ $question->points }} poin</legend><h3>{{ $question->prompt }}</h3>
@foreach($question->options as $index => $option)
<label><input type="radio" name="answers[{{ $question->id }}]" value="{{ $index }}" @checked((string)old('answers.'.$question->id,'') === (string)$index)> <span>{{ chr(65+$index) }}. {{ $option }}</span></label>
@endforeach
</fieldset>
@endforeach
<button type="submit">Kumpulkan Jawaban →</button>
</form></section>
<script>
(()=>{const form=document.getElementById('quiz-work-form');const total={{ $quiz->questions->count() }};const progress=document.getElementById('quiz-progress');const update=()=>progress.textContent=form.querySelectorAll('input[type=radio]:checked').length+' / '+total+' soal dijawab';form.addEventListener('change',update);update();form.addEventListener('submit',e=>{if(!confirm('Kumpulkan jawaban sekarang? Soal kosong bernilai 0.'))e.preventDefault();});const deadline=@json($state['deadline']);if(deadline!==null){const end=performance.now()+Math.max(0,deadline-{{ now()->timestamp }})*1000;let sent=false;const tick=()=>{const left=Math.max(0,Math.ceil((end-performance.now())/1000));document.getElementById('quiz-clock').textContent=Math.floor(left/60)+':'+String(left%60).padStart(2,'0');if(left===0&&!sent){sent=true;form.submit();}};setInterval(tick,250);tick();}})();
</script>
@endsection
