@extends('layout', ['title' => 'Tambah institusi · LearnBridge'])
@section('content')
@include('institutions._styles')
<div class="institution-admin">
    <a class="ia-back" href="/admin/institusi"><span aria-hidden="true">←</span> Kembali ke daftar institusi</a>
    <header class="ia-hero">
        <div>
            <p class="ia-kicker">Administrasi</p>
            <h1>Tambah institusi</h1>
            <p class="ia-hero-copy">Lengkapi profil institusi dan tentukan akun yang akan mengelolanya.</p>
        </div>
        <div class="ia-hero-mark" aria-hidden="true">＋</div>
    </header>
    @php($ownerMode = old('owner_mode', $owners->isEmpty() ? 'new' : 'existing'))
    <section class="ia-card ia-form-card">
        <form class="ia-form" method="post" action="/admin/institusi">
            @csrf
            <div class="ia-form-grid">
                <div class="ia-section-title">Akun pengelola</div>
                <div class="ia-field ia-field-full">
                    <label for="owner_mode">Pilih cara menghubungkan akun <span aria-hidden="true">*</span></label>
                    <select id="owner_mode" name="owner_mode" onchange="toggleOwnerFields()" required>
                        <option
                            value="existing" @selected($ownerMode === 'existing') @disabled($owners->isEmpty())>Gunakan akun institusi yang sudah ada</option>
                        <option value="new" @selected($ownerMode === 'new')>Buat akun institusi baru</option>
                    </select>
                    <span class="ia-help">Akun institusi hanya dapat mengelola program milik institusinya sendiri.</span>
                </div>
                <div id="existing-owner-fields" class="ia-field ia-field-full" @if($ownerMode !== 'existing') hidden @endif>
                    <label for="user_id">Akun pemilik</label>
                    <select id="user_id" name="user_id" @if($ownerMode !== 'existing') disabled @endif>
                        <option value="">— Pilih akun institusi —</option>
                        @foreach($owners as $owner)
                            <option
                                value="{{ $owner->id }}" @selected((string) old('user_id') === (string) $owner->id)>{{ $owner->name }} · {{ $owner->email }}</option>
                        @endforeach
                    </select>
                </div>
                <div id="new-owner-fields" class="ia-field ia-field-full" @if($ownerMode !== 'new') hidden @endif>
                    <div class="ia-form-grid">
                        <div class="ia-field">
                            <label for="owner_name">Nama pemilik akun</label>
                            <input
                                id="owner_name"
                                name="owner_name"
                                value="{{ old('owner_name') }}"
                                maxlength="120"
                                autocomplete="name" @if($ownerMode !== 'new') disabled @endif>
                        </div>
                        <div class="ia-field">
                            <label for="owner_email">Email pemilik akun</label>
                            <input
                                id="owner_email"
                                name="owner_email"
                                type="email"
                                value="{{ old('owner_email') }}"
                                maxlength="255"
                                autocomplete="email" @if($ownerMode !== 'new') disabled @endif>
                        </div>
                        <div class="ia-field ia-field-full">
                            <label for="owner_password">Kata sandi awal</label>
                            <input
                                id="owner_password"
                                name="owner_password"
                                type="password" minlength="8"
                                autocomplete="new-password" @if($ownerMode !== 'new') disabled @endif>
                            <span class="ia-help">Gunakan minimal 8 karakter.</span>
                        </div>
                    </div>
                </div>
            </div>
            @include('institutions._fields')
            <div
                class="ia-note">Institusi baru akan berstatus menunggu verifikasi dan langsung aktif. Admin dapat meninjau verifikasinya melalui menu Verifikasi Institusi.</div>
            <div class="ia-form-actions">
                <a class="ia-btn ia-btn-light" href="/admin/institusi">Batal</a>
                <button class="ia-btn" type="submit">Simpan institusi</button>
            </div>
        </form>
    </section>
</div>
<script>
    function toggleOwnerFields() {
        const mode = document.getElementById('owner_mode').value;
        const existingFields = document.getElementById('existing-owner-fields');
        const newFields = document.getElementById('new-owner-fields');
        existingFields.hidden = mode !== 'existing';
        newFields.hidden = mode !== 'new';
        document.getElementById('user_id').disabled = mode !== 'existing';
        for (const field of newFields.querySelectorAll('input')) field.disabled = mode !== 'new';
    }
</script>
@endsection
