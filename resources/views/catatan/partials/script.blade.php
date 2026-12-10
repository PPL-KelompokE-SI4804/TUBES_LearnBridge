{{-- PBI 15 - Interaksi tampilan catatan: buka/tutup mode edit, penghitung karakter, gulir ke pesan hasil. --}}
@once
<script>
    (() => {
        const updateCount = (input) => {
            const counter = input.form && input.form.querySelector('[data-note-count]');
            if (counter) counter.textContent = input.value.length + '/5000';
        };

        document.addEventListener('click', (event) => {
            const trigger = event.target.closest('[data-note-edit], [data-note-cancel]');
            if (!trigger) return;
            const card = trigger.closest('[data-note]');
            const view = card.querySelector('[data-note-view]');
            const form = card.querySelector('[data-note-form]');
            const editing = trigger.hasAttribute('data-note-edit');

            view.hidden = editing;
            form.hidden = !editing;
            card.classList.toggle('is-editing', editing);

            const input = form.querySelector('[data-note-input]');
            if (editing) {
                input.focus();
                input.setSelectionRange(input.value.length, input.value.length);
            } else {
                form.reset();
                updateCount(input);
                card.querySelector('[data-note-edit]').focus();
            }
        });

        document.addEventListener('input', (event) => {
            if (event.target.matches('[data-note-input]')) updateCount(event.target);
        });

        const feedback = document.querySelector('.note-panel [data-note-feedback]');
        if (feedback) feedback.scrollIntoView({ block: 'center' });
    })();
</script>
@endonce
