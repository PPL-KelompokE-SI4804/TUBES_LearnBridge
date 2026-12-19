{{--
    PBI 14, 15, 16 - Mencegah kirim ganda: tombol submit pada form ber-atribut data-submit-once
    dinonaktifkan setelah form benar-benar terkirim (tidak dibatalkan confirm() atau validasi browser).
--}}
@once
<script>
    (() => {
        document.addEventListener('submit', (event) => {
            const form = event.target;
            if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-submit-once') || event.defaultPrevented) return;
            // Ditunda satu tick agar data form terkumpul sebelum tombol dinonaktifkan.
            setTimeout(() => {
                form.querySelectorAll('button[type="submit"], button:not([type])').forEach((button) => {
                    button.disabled = true;
                    button.setAttribute('aria-busy', 'true');
                });
            }, 0);
        });
        // Halaman yang dipulihkan dari cache riwayat (tombol Kembali) harus bisa dipakai lagi.
        window.addEventListener('pageshow', (event) => {
            if (!event.persisted) return;
            document.querySelectorAll('form[data-submit-once] button[aria-busy="true"]').forEach((button) => {
                button.disabled = false;
                button.removeAttribute('aria-busy');
            });
        });
    })();
</script>
@endonce
