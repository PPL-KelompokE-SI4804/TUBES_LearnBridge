{{--
    PBI 15 - Form catatan. Form tulis dan form edit memakai tampilan yang sama.
    Parameter: action, id, label, submit, value (opsional), placeholder (opsional), editing (bool, untuk mode edit),
    draftKey (opsional: kunci autosave draft di localStorage), original (opsional: isi tersimpan, default = value).
--}}
@php($noteValue = $value ?? '')
@php($noteMax = \App\Models\MaterialNote::BODY_MAX_LENGTH)
@once
<style>
    .note-char-count{font-variant-numeric:tabular-nums;transition:color .2s}
    .note-char-count.is-near{color:#d26b63;font-weight:700}
    .note-char-count.is-over{color:#c2413a;font-weight:800}
</style>
@endonce
<form class="auth-form note-form" method="post" action="{{ $action }}" @if(!empty($editing)) data-note-form hidden @endif @if(!empty($draftKey)) data-draft-key="{{ $draftKey }}" @endif>
    @csrf
    @if(!empty($editing)) @method('PUT') @endif
    <label for="{{ $id }}">{{ $label }}</label>
    <textarea id="{{ $id }}" name="body" rows="6" maxlength="{{ $noteMax }}" required placeholder="{{ $placeholder ?? 'Tulis catatan belajar Anda di sini...' }}" data-note-input data-original="{{ $original ?? $noteValue }}">{{ $noteValue }}</textarea>
    <div class="note-form-meta">
        <span>Hanya dapat dilihat oleh Anda<span class="note-draft-status" data-draft-status hidden></span></span>
        @php($noteLength = mb_strlen($noteValue))
        <span class="note-char-count{{ $noteLength > $noteMax ? ' is-over' : ($noteLength >= $noteMax * 0.9 ? ' is-near' : '') }}" data-note-count data-note-max="{{ $noteMax }}" aria-live="polite">{{ $noteLength }} / {{ $noteMax }} karakter</span>
    </div>
    <div class="note-form-actions">
        @if(!empty($draftKey))<button class="cert-btn is-danger" type="button" data-draft-discard hidden>Buang Draft</button>@endif
        @if(!empty($editing))<button class="cert-btn" type="button" data-note-cancel>Batal</button>@endif
        <button class="auth-submit" type="submit">
            {{ $submit }}
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
    </div>
</form>
