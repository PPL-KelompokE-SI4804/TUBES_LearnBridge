{{--
    PBI 15 - Interaksi tampilan catatan: buka/tutup mode edit, penghitung karakter, gulir ke pesan hasil,
    dan autosave draft ke localStorage browser (tidak pernah dikirim ke server).
--}}
@once
<script>
    (() => {
        // Batas dibaca dari data-note-max (berasal dari aturan validasi server).
        // Hitungan meniru server: baris baru terkirim sebagai \r\n (2 karakter) dan emoji dihitung 1.
        const updateCount = (input) => {
            const counter = input.form && input.form.querySelector('[data-note-count]');
            if (!counter) return;
            const max = parseInt(counter.dataset.noteMax, 10) || 0;
            const length = Array.from(input.value.replace(/\r?\n/g, '\r\n')).length;
            counter.textContent = length + ' / ' + max + ' karakter';
            counter.classList.toggle('is-over', max > 0 && length > max);
            counter.classList.toggle('is-near', max > 0 && length <= max && length >= max * 0.9);
        };
        document.querySelectorAll('[data-note-input]').forEach(updateCount);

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

        // ===== Autosave draft (per pengguna, per materi; kunci dari data-draft-key) =====
        const draftPrefix = @json('lb:catatan-draft:u'.auth()->id().':');
        const pendingKey = 'lb:catatan-draft-pending';
        const lastSaveSucceeded = @json(session()->has('success') && ! $errors->any());
        const storage = (() => {
            try {
                const probe = '__lb_probe__';
                window.localStorage.setItem(probe, probe);
                window.localStorage.removeItem(probe);
                return window.localStorage;
            } catch (error) {
                console.warn('Autosave draft catatan dinonaktifkan: localStorage tidak tersedia.', error);
                return null; // Mode privat / storage diblokir: autosave dinonaktifkan.
            }
        })();

        // Draft dari form yang baru dikirim dihapus hanya jika penyimpanan berhasil;
        // bila validasi gagal, draft tetap ada untuk dipulihkan.
        try {
            const pending = window.sessionStorage.getItem(pendingKey);
            if (pending && storage && lastSaveSucceeded) storage.removeItem(pending);
            window.sessionStorage.removeItem(pendingKey);
        } catch (error) { console.warn('sessionStorage tidak tersedia untuk draft catatan.', error); }

        const setDraftUi = (form, text) => {
            const status = form.querySelector('[data-draft-status]');
            const discard = form.querySelector('[data-draft-discard]');
            if (status) {
                status.textContent = text || '';
                status.hidden = !text;
            }
            if (discard) discard.hidden = !text;
            const card = form.closest('[data-note]');
            if (card) card.classList.toggle('has-draft', Boolean(text));
        };

        if (storage) {
            document.querySelectorAll('form[data-draft-key]').forEach((form) => {
                const key = draftPrefix + form.dataset.draftKey;
                const input = form.querySelector('[data-note-input]');
                if (!input) return;
                let timer = null;

                let saved = null;
                try { saved = JSON.parse(storage.getItem(key) || 'null'); } catch (error) { console.warn('Draft catatan rusak dan dibuang.', error); storage.removeItem(key); }
                if (saved && typeof saved.body === 'string' && saved.body !== input.value) {
                    input.value = saved.body;
                    updateCount(input);
                    setDraftUi(form, 'Draft dipulihkan');
                } else if (saved && saved.body === input.value && saved.body !== input.dataset.original) {
                    setDraftUi(form, 'Draft dipulihkan');
                }

                input.addEventListener('input', () => {
                    clearTimeout(timer);
                    timer = setTimeout(() => {
                        const value = input.value;
                        // Kosong atau sama dengan isi tersimpan: tidak ada draft yang perlu disimpan.
                        if (value.trim() === '' || value === input.dataset.original) {
                            storage.removeItem(key);
                            setDraftUi(form, '');
                            return;
                        }
                        storage.setItem(key, JSON.stringify({ body: value, savedAt: Date.now() }));
                        setDraftUi(form, 'Draft tersimpan otomatis');
                    }, 1000);
                });

                form.addEventListener('submit', () => {
                    clearTimeout(timer);
                    if (input.value.trim() !== '') storage.setItem(key, JSON.stringify({ body: input.value, savedAt: Date.now() }));
                    try { window.sessionStorage.setItem(pendingKey, key); } catch (error) { console.warn('sessionStorage tidak tersedia untuk draft catatan.', error); }
                });

                form.querySelector('[data-draft-discard]')?.addEventListener('click', () => {
                    clearTimeout(timer);
                    storage.removeItem(key);
                    input.value = input.dataset.original || '';
                    updateCount(input);
                    setDraftUi(form, '');
                    input.focus();
                });

                // "Batal" pada mode edit mengembalikan isi semula; draft tetap tersimpan
                // sampai pengguna menekan "Buang Draft" atau berhasil menyimpan.
                form.addEventListener('reset', () => {
                    setTimeout(() => {
                        try {
                            const draft = JSON.parse(storage.getItem(key) || 'null');
                            if (draft && typeof draft.body === 'string') {
                                input.value = draft.body;
                                updateCount(input);
                                setDraftUi(form, 'Draft dipulihkan');
                            }
                        } catch (error) { console.warn('sessionStorage tidak tersedia untuk draft catatan.', error); }
                    });
                });
            });
        }

        const feedback = document.querySelector('.note-panel [data-note-feedback]');
        if (feedback) feedback.scrollIntoView({ block: 'center' });
    })();
</script>
@endonce
