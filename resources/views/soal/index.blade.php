@extends('layout', ['title' => 'Soal & Jawaban · LearnBridge', 'theme' => 'bookmark'])

@section('content')

<style>
    .question-form {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .question-option {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border: 1px solid #dce4ee;
        border-radius: 8px;
        margin-bottom: 10px;
    }

    .question-option input[type="radio"] {
        width: auto;
        margin: 0;
    }

    .question-option input[type="text"] {
        flex: 1;
        min-width: 0;
    }

    .question-answer {
        padding: 12px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
        margin: 8px 0;
    }

    .question-correct {
        background: #e8f7ef;
        border-color: #86cba2;
        color: #17633c;
    }

    .question-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .question-fields {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .question-delete {
        background: #fee2e2;
        color: #b91c1c;
    }

    .question-error {
        background: #fee2e2;
        color: #991b1b;
        padding: 16px;
        border-radius: 8px;
        margin-bottom: 16px;
    }

    .lear13-workspace { background:#fff; color:#172b42; border-radius:24px; padding:clamp(16px,4vw,32px); box-shadow:0 18px 50px #07132430; }
    .lear13-workspace h2,.lear13-workspace h3 { color:#14263d; overflow-wrap:anywhere; }
    .lear13-workspace .muted { color:#52677b; }
    .lear13-card { border:1px solid #dce7ec; border-radius:15px; margin-bottom:18px; overflow:hidden; background:#fff; }
    .lear13-card:has(.question-form),.lear13-card:not(:has(.question-header)) { padding:20px; }
    .lear13-list-heading { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin:28px 0 16px; }
    .lear13-list-heading h2 { margin:4px 0; }
    .lear13-kicker { color:#087e82; font-size:12px; font-weight:800; letter-spacing:1.5px; text-transform:uppercase; margin:0; }
    .lear13-count { background:#d9f5ef; color:#086b70; border-radius:30px; padding:6px 12px; font-size:12px; font-weight:700; }
    .lear13-workspace .question-header { background:linear-gradient(125deg,#14243c,#164c59); color:white; padding:16px 20px; }
    .lear13-workspace .question-header .pill { background:#d9f5ef; color:#086b70; }
    .lear13-question-body { padding:20px; overflow-wrap:anywhere; }
    .lear13-workspace .btn,.lear13-workspace button:not(.question-delete) { background:#087e82; color:white; border:0; border-radius:9px; padding:10px 15px; font-weight:700; text-decoration:none; }
    .lear13-workspace .btn:hover,.lear13-workspace button:not(.question-delete):hover { background:#08676c; }
    .lear13-workspace .actions { flex-wrap:wrap; }
    .lear13-workspace .question-delete { background:#fee2e2; color:#b91c1c; border:0; border-radius:8px; padding:10px 14px; }
    .lear13-workspace .question-answer { overflow-wrap:anywhere; display:flow-root; }
    .lear13-workspace a:focus-visible,.lear13-workspace button:focus-visible { outline:3px solid #24b7aa; outline-offset:3px; }
    @media(max-width:600px) { .lear13-workspace .question-fields { grid-template-columns:1fr; } .lear13-question-body { padding:14px; } }
    .lear13-form-panel { border:1px solid #dce7ec; border-radius:16px; background:#f8fbfc; margin-bottom:24px; }
    .lear13-form-panel > summary { display:flex; align-items:center; justify-content:space-between; gap:12px; cursor:pointer; padding:20px; color:#14263d; font-weight:800; list-style:none; }
    .lear13-form-panel > summary::-webkit-details-marker { display:none; }
    .lear13-form-panel > summary::after { content:'+'; color:#087e82; font-size:24px; }
    .lear13-form-panel[open] > summary::after { content:'−'; }
    .lear13-form-panel > summary:focus-visible { outline:3px solid #24b7aa; outline-offset:2px; }
    .lear13-form-content { padding:0 20px 20px; }
    .lear13-form-content .question-form { gap:22px; }
    .lear13-form-content label { display:block; margin-bottom:7px; font-weight:700; }
    .lear13-form-content select,.lear13-form-content textarea,.lear13-form-content input:not([type=radio]) { width:100%; box-sizing:border-box; min-height:42px; border:1px solid #cbdbe3; border-radius:9px; padding:10px; background:white; color:#14263d; }
    .lear13-form-content textarea { resize:vertical; }
    .lear13-form-content .question-option { background:white; margin-bottom:8px; }
    .lear13-form-content .question-option.is-correct { background:#e8f7ef; border-color:#86cba2; }
    .lear13-form-content input[type=radio] { accent-color:#087e82; flex-shrink:0; width:18px; height:18px; }
    .lear13-form-content .question-form > .actions { justify-content:flex-end; border-top:1px solid #dce7ec; padding-top:16px; }
    .lear13-form-content #addOption[hidden] { display:none !important; }
    .lear13-form-content .question-option button { flex-shrink:0; }
    @media(max-width:600px) { .lear13-form-content { padding:0 12px 12px; } .lear13-form-content .question-option { gap:6px; padding:8px; } }
</style>

@php
    $isInstitution = in_array(auth()->user()->role, ['admin', 'institusi'], true);
@endphp

<section class="cert-intro auth-copy">
<a class="cert-back" href="{{ route('kuis.index') }}">← Kembali ke daftar kuis</a>
<span class="auth-eyebrow">Evaluasi pembelajaran</span>

<h1>Kelola soal <span>&amp; jawaban.</span></h1>

<p>
    {{ $isInstitution
        ? 'Kelola pertanyaan dan opsi jawaban kuis pembelajaran.'
        : 'Tinjau pertanyaan dan jawaban dari seluruh kuis.' }}
</p>
</section>
<div class="cert-board lear13-workspace">

@if($errors->any())
    <div class="question-error">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

@if($isInstitution)

<details class="lear13-form-panel" @if($editing || $errors->any()) open @endif>
    <summary>{{ $editing ? 'Edit soal' : 'Tambah soal baru' }}</summary>
    <div class="lear13-form-content">
    <p class="muted">Isi pertanyaan, tentukan opsi jawaban, lalu pilih satu kunci jawaban yang benar.</p>

    @if($quizzes->isEmpty())

        <p>Belum ada kuis. Buat kuis terlebih dahulu.</p>

        <a class="btn" href="{{ route('kuis.index') }}">
            Lihat daftar kuis
        </a>

    @else

    <form class="question-form"
          method="POST"
          action="{{ $editing
              ? route('soal.update', $editing->id)
              : route('soal.store') }}">

        @csrf

        @if($editing)
            @method('PATCH')
        @endif

        <div>
            <label>Kuis</label>

            <select name="quiz_id"
                    required
                    @disabled($editing)>

                <option value="">Pilih kuis</option>

                @foreach($quizzes as $quiz)
                    <option value="{{ $quiz->id }}"
                        @selected(
                            old('quiz_id', $editing?->quiz_id
                                ?? request('quiz_id')) == $quiz->id
                        )>
                        {{ $quiz->title }}
                        — {{ $quiz->material?->title }}
                    </option>
                @endforeach

            </select>
        </div>

        <div>
            <label>Tipe soal</label>

            <select name="type" id="questionType">
                <option value="multiple_choice"
                    @selected(old('type', $editing?->type)
                        !== 'true_false')>
                    Pilihan ganda
                </option>

                <option value="true_false"
                    @selected(old('type', $editing?->type)
                        === 'true_false')>
                    Benar / Salah
                </option>
            </select>
        </div>

        <div>
            <label>Pertanyaan</label>

            <textarea name="prompt"
                      rows="4"
                      required
                      placeholder="Masukkan pertanyaan...">{{ old('prompt', $editing?->prompt) }}</textarea>
        </div>

        <div>
            <label>Opsi jawaban</label>

            <p class="muted">
                Pilih lingkaran pada opsi jawaban yang benar.
            </p>

            <div id="answerOptions"></div>

            <button type="button"
                    id="addOption"
                    onclick="addAnswerOption()">
                + Tambah opsi jawaban
            </button>
        </div>

        <div class="question-fields">

            <div>
                <label>Bobot poin</label>

                <input type="number"
                       name="points"
                       min="1"
                       max="100"
                       value="{{ old('points', $editing?->points ?? 1) }}"
                       required>
            </div>

            <div>
                <label>Urutan soal</label>

                <input type="number"
                       name="sort_order"
                       min="0"
                       value="{{ old('sort_order', $editing?->sort_order) }}"
                       placeholder="Otomatis">
            </div>

        </div>

        <div class="actions">

            @if($editing)
                <a href="{{ route('soal.index') }}">
                    Batal
                </a>
            @endif

            <button type="submit">
                {{ $editing ? 'Simpan perubahan' : 'Simpan soal' }}
            </button>

        </div>

    </form>

    @endif

    </div>
</details>

@endif

<div class="lear13-list-heading"><div><p class="lear13-kicker">Bank soal</p><h2>Daftar Soal &amp; Jawaban</h2></div><span class="lear13-count">{{ $questions->count() }} soal</span></div>

@forelse($questions as $question)

    <div class="lear13-card">

        <div class="question-header">

            <div class="actions">

                <span class="pill">
                    Soal #{{ $question->id }}
                </span>

                <span class="pill">
                    {{ $question->type === 'true_false'
                        ? 'Benar / Salah'
                        : 'Pilihan Ganda' }}
                </span>

            </div>

            <strong>{{ $question->points }} poin</strong>

        </div>

        <div class="lear13-question-body">
        <p class="muted">
            Kuis:
            {{ $quizzes->firstWhere('id', $question->quiz_id)?->title }}
            · Urutan {{ $question->sort_order }}
        </p>

        <h3>{{ $question->prompt }}</h3>

        @foreach($question->options as $index => $option)

            <div class="question-answer
                {{ $index == $question->correct_option
                    ? 'question-correct' : '' }}">

                <strong>{{ chr(65 + $index) }}.</strong>

                {{ $option }}

                @if($index == $question->correct_option)
                    <strong style="float:right">
                        ✓ Jawaban benar
                    </strong>
                @endif

            </div>

        @endforeach

        <div class="actions" style="margin-top:18px">

            <a class="btn"
               href="{{ route('kuis.show', $question->quiz_id) }}">
                Detail kuis
            </a>

            @if($isInstitution)

                <a class="btn"
                   href="{{ route('soal.index', ['edit' => $question->id]) }}">
                    Edit soal
                </a>

                <form method="POST"
                      action="{{ route('soal.destroy', $question->id) }}"
                      onsubmit="return confirm('Yakin ingin menghapus soal ini?')">

                    @csrf
                    @method('DELETE')

                    <button class="question-delete">
                        Hapus
                    </button>

                </form>

            @endif

        </div>

        </div>
    </div>

@empty

    <div class="lear13-card">
        <p class="muted">Belum ada soal yang tersedia.</p>
    </div>

@endforelse

</div>

@if($isInstitution && $quizzes->isNotEmpty())

<script>
    const container = document.getElementById('answerOptions');
    const typeSelect = document.getElementById('questionType');
    const addButton = document.getElementById('addOption');

    @php
        $initialOptions = old('options', $editing?->options ?? ['', '', '', '']);
        $initialCorrect = old('correct_option', $editing?->correct_option ?? 0);
    @endphp

    let options = @json($initialOptions);
    let correct = Number(@json($initialCorrect));

    function renderOptions() {
        container.innerHTML = '';

        options.forEach((value, index) => {
            const row = document.createElement('div');
            row.className = 'question-option' + (index === correct ? ' is-correct' : '');

            const radio = document.createElement('input');
            radio.type = 'radio';
            radio.name = 'correct_option';
            radio.value = index;
            radio.checked = index === correct;
            radio.required = true;

            radio.setAttribute(
                'aria-label',
                'Tandai opsi ' + (index + 1) + ' sebagai jawaban benar'
            );

            radio.addEventListener('change', () => {
                correct = index;
                container.querySelectorAll('.question-option').forEach((item, i) => {
                    item.classList.toggle('is-correct', i === correct);
                });
            });

            const label = document.createElement('strong');
            label.textContent = String.fromCharCode(65 + index) + '.';

            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'options[]';
            input.value = value;
            input.required = true;
            input.maxLength = 1000;
            input.placeholder = 'Masukkan opsi jawaban';
            input.readOnly = typeSelect.value === 'true_false';

            input.addEventListener('input', () => {
                options[index] = input.value;
            });

            row.append(radio, label, input);

            if (options.length > 2 &&
                typeSelect.value !== 'true_false') {

                const remove = document.createElement('button');
                remove.type = 'button';
                remove.textContent = '×';
                remove.setAttribute('aria-label', 'Hapus opsi ' + String.fromCharCode(65 + index));
                remove.className = 'question-delete';

                remove.addEventListener('click', () => {
                    options.splice(index, 1);

                    if (correct === index) {
                        correct = 0;
                    } else if (correct > index) {
                        correct--;
                    }

                    renderOptions();
                });

                row.appendChild(remove);
            }

            container.appendChild(row);
        });

        addButton.hidden =
            typeSelect.value === 'true_false' ||
            options.length >= 6;
    }

    function addAnswerOption() {
        if (options.length < 6) {
            options.push('');
            renderOptions();
        }
    }

    typeSelect.addEventListener('change', () => {
        options = typeSelect.value === 'true_false'
            ? ['Benar', 'Salah']
            : ['', '', '', ''];

        correct = 0;
        renderOptions();
    });

    if (typeSelect.value === 'true_false' && options.length !== 2) {
        options = ['Benar', 'Salah'];
        correct = 0;
    }

    renderOptions();
</script>

@endif

@endsection