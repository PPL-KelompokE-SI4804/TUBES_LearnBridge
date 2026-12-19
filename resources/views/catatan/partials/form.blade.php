{{--
    PBI 15 - Form catatan. Form tulis dan form edit memakai tampilan yang sama.
    Parameter: action, id, label, submit, value (opsional), placeholder (opsional), editing (bool, untuk mode edit),
    draftKey (opsional: kunci autosave draft di localStorage), original (opsional: isi tersimpan, default = value),
    formKey (penanda form agar isian lama & pesan error hanya muncul di form yang dikirim).
--}}
@php($noteFailed = isset($formKey) && old('form_key') === $formKey)
@php($noteValue = $noteFailed ? (string) old('body', '') : ($value ?? ''))
@php($noteMax = \App\Models\MaterialNote::BODY_MAX_LENGTH)
@once
<style>
    .note-char-count{font-variant-numeric:tabular-nums;transition:color .2s}
    .note-char-count.is-near{color:#d26b63;font-weight:700}
    .note-char-count.is-over{color:#c2413a;font-weight:800}
</style>
@endonce
<form class="auth-form note-form" method="post" action="{{ $action }}" data-submit-once @if(!empty($editing)) data-note-form @if(!$noteFailed) hidden @endif @endif @if(!empty($draftKey)) data-draft-key="{{ $draftKey }}" @endif>
    @csrf
    @isset($formKey)<input type="hidden" name="form_key" value="{{ $formKey }}">@endisset
    @if(!empty($editing)) @method('PUT') @endif
    <label for="{{ $id }}">{{ $label }}</label>
    <textarea id="{{ $id }}" name="body" rows="6" maxlength="{{ $noteMax }}" required placeholder="{{ $placeholder ?? 'Tulis catatan belajar Anda di sini...' }}" data-note-input data-original="{{ $original ?? ($value ?? '') }}" @if($noteFailed && $errors->has('body')) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif>{{ $noteValue }}</textarea>
    @if($noteFailed)
    @error('body')<p class="note-field-error" id="{{ $id }}-error" role="alert" style="margin:6px 0 0;color:#c2413a;font-weight:600">{{ $message }}</p>@enderror
    @endif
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
@include('partials.submit-once')
