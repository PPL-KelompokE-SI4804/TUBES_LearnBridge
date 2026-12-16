<div class="ia-form-grid">
    <div class="ia-section-title">Profil institusi</div>
    <div class="ia-field">
        <label for="name">Nama institusi <span aria-hidden="true">*</span></label>
        <input id="name" name="name" value="{{ old('name', $institution->name ?? '') }}" maxlength="160" autocomplete="organization" required>
    </div>
    <div class="ia-field">
        <label for="type">Jenis institusi</label>
        <input
            id="type"
            name="type"
            value="{{ old('type', $institution->type ?? '') }}"
            maxlength="100"
            placeholder="Contoh: Universitas, Lembaga pelatihan">
    </div>
    <div class="ia-field ia-field-full">
        <label for="address">Alamat</label>
        <input
            id="address"
            name="address"
            value="{{ old('address', $institution->address ?? '') }}"
            maxlength="255"
            autocomplete="street-address"
            placeholder="Alamat institusi">
    </div>
    <div class="ia-field">
        <label for="contact">Kontak</label>
        <input
            id="contact"
            name="contact"
            value="{{ old('contact', $institution->contact ?? '') }}"
            maxlength="255"
            autocomplete="tel"
            placeholder="Nomor telepon atau email">
    </div>
    <div class="ia-field">
        <label for="website">Situs web</label>
        <input
            id="website"
            name="website"
            type="url"
            value="{{ old('website', $institution->website ?? '') }}"
            maxlength="255"
            placeholder="https://contoh.id">
        <span class="ia-help">Masukkan alamat lengkap, termasuk https://</span>
    </div>
    <div class="ia-field ia-field-full">
        <label for="description">Deskripsi</label>
        <textarea
            id="description"
            name="description"
            rows="5"
            maxlength="5000"
            placeholder="Ceritakan secara singkat tentang institusi">{{ old('description', $institution->description ?? '') }}</textarea>
    </div>
</div>
