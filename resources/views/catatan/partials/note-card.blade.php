{{--
    PBI 15 - Kartu satu catatan beserta form edit-nya.
    Parameter: note, context (bool: tampilkan kursus & materi, dipakai di halaman Catatan Belajar Saya).
--}}
@php
    $noteCreated = \Illuminate\Support\Carbon::parse($note->created_at);
    $noteUpdated = isset($note->updated_at) && $note->updated_at ? \Illuminate\Support\Carbon::parse($note->updated_at) : null;
    // Edit yang gagal divalidasi: form edit langsung terbuka dengan isian terakhir.
    $noteEditFailed = old('form_key') === 'n'.$note->id;
@endphp
<article class="note-card{{ !empty($note->is_pinned) ? ' is-pinned' : '' }}{{ $noteEditFailed ? ' is-editing' : '' }}" data-note>
    <div data-note-view @if($noteEditFailed) hidden @endif>
        @if(!empty($note->is_pinned))
        <span class="note-pin-flag">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 4h6l-1 5 3 3v2h-4v6l-1 1-1-1v-6H7v-2l3-3-1-5Z" fill="currentColor" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg>
            Di-pin
        </span>
        @endif
        @if(!empty($context))
        <div class="note-context">
            <span class="note-tag">{{ $note->program_type === 'bootcamp' ? 'Bootcamp' : 'Kursus' }}</span>
            <span class="note-program">{{ $note->program_title }}</span>
        </div>
        <a class="note-material" href="/materi/{{ $note->material_id }}#catatan">{{ $note->material_title }} →</a>
        <span class="note-institution">{{ $note->institution_name }}</span>
        @endif
        <p class="note-body">{{ $note->body }}</p>
        <div class="note-foot">
            <span class="note-time">
                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="10" cy="10" r="7.25" stroke="currentColor" stroke-width="1.5"/><path d="M10 6v4.2l2.8 1.8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>Dibuat {{ $noteCreated->translatedFormat('d M Y, H:i') }}@if($noteUpdated && $noteUpdated->gt($noteCreated)) · Diubah {{ $noteUpdated->translatedFormat('d M Y, H:i') }}@endif</span>
            </span>
            <div class="note-actions">
                <form method="post" action="/catatan/{{ $note->id }}/pin" data-submit-once>
                    @csrf @method('PATCH')
                    <input type="hidden" name="pinned" value="{{ !empty($note->is_pinned) ? 0 : 1 }}">
                    <button class="cert-btn{{ !empty($note->is_pinned) ? ' is-primary' : '' }}" type="submit" aria-pressed="{{ !empty($note->is_pinned) ? 'true' : 'false' }}">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 4h6l-1 5 3 3v2h-4v6l-1 1-1-1v-6H7v-2l3-3-1-5Z" @if(!empty($note->is_pinned)) fill="currentColor" @endif stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
                        {{ !empty($note->is_pinned) ? 'Lepas Pin' : 'Pin' }}
                    </button>
                </form>
                <button class="cert-btn" type="button" data-note-edit>
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 20h4L18.5 9.5a2.1 2.1 0 0 0-3-3L5 17v3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m14 8 3 3" stroke="currentColor" stroke-width="1.7"/></svg>
                    Edit
                </button>
                <form method="post" action="/catatan/{{ $note->id }}" onsubmit="return confirm('Yakin ingin menghapus catatan ini?')" data-submit-once>
                    @csrf @method('DELETE')
                    <button class="cert-btn is-danger" type="submit">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 7h14M10 11v6M14 11v6M6.5 7l.8 11.2A2 2 0 0 0 9.3 20h5.4a2 2 0 0 0 2-1.8L17.5 7M9.5 7V5a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Hapus Catatan
                    </button>
                </form>
            </div>
        </div>
    </div>
    @include('catatan.partials.form', [
        'editing' => true,
        'action' => '/catatan/'.$note->id,
        'id' => 'note-edit-'.$note->id,
        'label' => 'Edit catatan',
        'value' => $note->body,
        'formKey' => 'n'.$note->id,
        'submit' => 'Perbarui Catatan',
        // Draft autosave per pengguna, per materi, per catatan.
        'draftKey' => 'm'.$note->material_id.':n'.$note->id,
    ])
</article>
