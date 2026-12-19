{{--
    PBI 15 - Bagian "Catatan Belajar" di halaman materi (Ruang Belajar).
    Dipisah dari materi/show.blade.php agar perubahan tampilan catatan tidak menyentuh bagian materi lain.
    Variabel dari halaman materi: $material, $notes.
--}}
<section class="note-panel" id="catatan" aria-labelledby="catatan-title">
    <div class="note-panel-head">
        <div>
            <span class="auth-eyebrow">Ruang belajar pribadi</span>
            <h2 id="catatan-title">Catatan Belajar</h2>
            @auth
            @if(auth()->user()->role==='pelajar')
            <p>Catatan di bawah ini hanya dapat dilihat oleh Anda.</p>
            @endif
            @endauth
        </div>
        @auth
        @if(auth()->user()->role==='pelajar')
        <a class="note-link" href="/catatan">Lihat semua catatan saya →</a>
        @endif
        @endauth
    </div>

    @auth
    @if(auth()->user()->role==='pelajar')
    {{-- Penanda agar layout tidak menampilkan pesan ganda: pesan hasil catatan tampil di sini. --}}
    @section('note_feedback', '1')
    @include('catatan.partials.feedback')

    <div class="note-panel-body">
        <div class="note-surface">
            <p class="note-kicker">Tulis catatan</p>
            @include('catatan.partials.form', [
                'action' => '/materi/'.$material->id.'/catatan',
                'id' => 'note-new',
                'label' => 'Tambah catatan',
                'value' => '',
                'original' => '',
                'formKey' => 'baru',
                'submit' => 'Simpan Catatan',
                // Draft autosave per pengguna & per materi (catatan baru).
                'draftKey' => 'm'.$material->id.':baru',
            ])
        </div>

        <div class="note-surface">
            <div class="note-surface-head">
                <p class="note-kicker">Catatan materi ini</p>
                <span class="cert-count">{{ $notes->count() }} catatan</span>
            </div>
            @if($notes->isEmpty())
            <div class="cert-empty">
                <span class="cert-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 4h7l4 4v12H7a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M14 4v4h4M9.5 13h5M9.5 16.5h3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                <p><strong>Belum ada catatan untuk materi ini.</strong>Tulis poin penting atau pertanyaanmu selagi belajar, nanti mudah dibaca ulang.</p>
            </div>
            @else
            <div class="note-list">
                @foreach($notes as $note)
                @include('catatan.partials.note-card', ['note' => $note])
                @endforeach
            </div>
            @endif
        </div>
    </div>
    @include('catatan.partials.script')
    @else
    <div class="note-surface">
        <div class="cert-empty">
            <span class="cert-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="5" y="10" width="14" height="10" rx="3" stroke="currentColor" stroke-width="1.7"/><path d="M8.5 10V7.5a3.5 3.5 0 1 1 7 0V10" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
            <p>Catatan belajar hanya tersedia untuk akun pelajar.</p>
        </div>
    </div>
    @endif
    @endauth

    @guest
    <div class="note-surface">
        <div class="cert-empty">
            <span class="cert-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="5" y="10" width="14" height="10" rx="3" stroke="currentColor" stroke-width="1.7"/><path d="M8.5 10V7.5a3.5 3.5 0 1 1 7 0V10" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
            <p><a href="/login">Masuk</a> sebagai pelajar untuk membuat catatan.</p>
        </div>
    </div>
    @endguest
</section>
