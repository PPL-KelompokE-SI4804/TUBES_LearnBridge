@extends('layout', ['title' => 'Soal & Jawaban · LearnBridge'])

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
</style>

@php
    $isInstitution = auth()->user()->role === 'institusi';
@endphp

<p><a href="/dashboard">← Dashboard</a></p>

<h1>Soal & Jawaban</h1>

<p class="muted">
    {{ $isInstitution
        ? 'Kelola pertanyaan dan opsi jawaban kuis pembelajaran.'
        : 'Tinjau pertanyaan dan jawaban dari seluruh kuis.' }}
</p>

@if($errors->any())
    <div class="question-error">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

@if($isInstitution)

<div class="card">

    <h2>{{ $editing ? 'Edit soal' : 'Tambah soal baru' }}</h2>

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

@endif

<h2>Daftar Soal & Jawaban</h2>

@forelse($questions as $question)

    <div class="card">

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

@empty

    <div class="card">
        <p class="muted">Belum ada soal yang tersedia.</p>
    </div>

@endforelse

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
            row.className = 'question-option';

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