@extends('layout', ['title' => 'Tambah kategori · LearnBridge'])

@section('content')
<div class="category-admin">
    @include('categories._styles')

    <a class="ca-back" href="/admin/kategori">
        <span aria-hidden="true">←</span>
        <span>Kembali ke daftar kategori</span>
    </a>

    <section class="ca-form-hero">
        <div class="ca-form-hero-copy">
            <p class="ca-eyebrow"><span class="ca-eyebrow-dot"></span> Kategori baru</p>
            <h1>Tambah kategori</h1>
            <p>Buat pengelompokan baru agar kursus dan bootcamp lebih mudah dijelajahi.</p>
        </div>
        <div class="ca-form-hero-mark" aria-hidden="true">
            <span>＋</span>
        </div>
    </section>

    <div class="ca-form-layout">
        <section class="ca-form-card" aria-labelledby="create-form-title">
            <header class="ca-form-card-heading">
                <span class="ca-list-icon" aria-hidden="true">✎</span>
                <div>
                    <p class="ca-section-kicker">Informasi kategori</p>
                    <h2 id="create-form-title">Detail kategori baru</h2>
                </div>
            </header>

            <form class="ca-form" method="post" action="/admin/kategori">
                @csrf
                <div class="ca-form-field">
                    <label for="name">Nama kategori <span class="ca-required">Wajib</span></label>
                    <input
                        class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        maxlength="255"
                        placeholder="Contoh: Desain Grafis"
                        autocomplete="off" required
                        aria-describedby="name-help @error('name') name-error @enderror">
                    <span class="ca-field-help" id="name-help">Gunakan nama yang ringkas dan mudah dipahami.</span>
                    @error('name')<span class="ca-field-error" id="name-error">{{ $message }}</span>@enderror
                </div>

                <div class="ca-form-field">
                    <label for="description">Deskripsi <span class="ca-optional">Opsional</span></label>
                    <textarea
                        class="{{ $errors->has('description') ? 'is-invalid' : '' }}"
                        id="description"
                        name="description"
                        rows="5"
                        placeholder="Jelaskan jenis kursus atau bootcamp yang cocok dengan kategori ini…">{{ old('description') }}</textarea>
                    <span class="ca-field-help">Deskripsi membantu admin memahami cakupan kategori.</span>
                    @error('description')<span class="ca-field-error">{{ $message }}</span>@enderror
                </div>

                <div class="ca-form-field">
                    <label for="status">Status kategori <span class="ca-required">Wajib</span></label>
                    <div class="ca-select-wrap">
                        <select
                            class="{{ $errors->has('status') ? 'is-invalid' : '' }}"
                            id="status"
                            name="status"
                            aria-describedby="status-help @error('status') status-error @enderror">
                            <option value="active" @selected(old('status', 'active') === 'active')>Aktif</option>
                            <option value="inactive" @selected(old('status') === 'inactive')>Nonaktif</option>
                        </select>
                        <span class="ca-select-chevron" aria-hidden="true">⌄</span>
                    </div>
                    <span class="ca-field-help" id="status-help">Kategori aktif tersedia untuk pengelompokan program.</span>
                    @error('status')<span class="ca-field-error" id="status-error">{{ $message }}</span>@enderror
                </div>

                <div class="ca-slug-note">
                    <span class="ca-slug-note-icon" aria-hidden="true">#</span>
                    <p><strong>Slug dibuat otomatis.</strong> Slug akan mengikuti nama kategori saat disimpan.</p>
                </div>

                <div class="ca-form-actions">
                    <a class="ca-button ca-button-cancel" href="/admin/kategori">Batal</a>
                    <button class="ca-button ca-button-primary" type="submit">
                        <span aria-hidden="true">✓</span>
                        <span>Simpan kategori</span>
                    </button>
                </div>
            </form>
        </section>

        <aside class="ca-form-aside">
            <section class="ca-aside-card ca-aside-tip">
                <span class="ca-aside-icon" aria-hidden="true">✦</span>
                <p class="ca-section-kicker">Panduan singkat</p>
                <h2>Buat kategori yang mudah dikenali</h2>
                <p>Pilih nama yang mewakili topik pembelajaran, lalu tambahkan deskripsi singkat untuk menjelaskan cakupannya.</p>
            </section>
            <section class="ca-aside-card ca-aside-steps">
                <p class="ca-section-kicker">Alur kategori</p>
                <div class="ca-step-row">
                    <span class="ca-step-number">1</span>
                    <span>Isi nama kategori</span>
                </div>
                <div class="ca-step-row">
                    <span class="ca-step-number">2</span>
                    <span>Atur deskripsi dan status</span>
                </div>
                <div class="ca-step-row">
                    <span class="ca-step-number">3</span>
                    <span>Simpan kategori</span>
                </div>
            </section>
        </aside>
    </div>
</div>
@endsection
