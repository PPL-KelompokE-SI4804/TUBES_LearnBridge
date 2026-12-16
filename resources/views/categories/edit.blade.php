@extends('layout', ['title' => 'Ubah kategori · LearnBridge'])

@section('content')
<div class="category-admin">
    @include('categories._styles')

    <a class="ca-back" href="/admin/kategori">
        <span aria-hidden="true">←</span>
        <span>Kembali ke daftar kategori</span>
    </a>

    <section class="ca-form-hero">
        <div class="ca-form-hero-copy">
            <p class="ca-eyebrow"><span class="ca-eyebrow-dot"></span> Perbarui informasi</p>
            <h1>Ubah kategori</h1>
            <p>Perbarui nama, deskripsi, atau status kategori pembelajaran.</p>
        </div>
        <div class="ca-edit-summary">
            <span class="ca-summary-label">Kategori yang diubah</span>
            <strong>{{ $category->name }}</strong>
            <span class="ca-status ca-status-{{ ($category->status ?? 'active') === 'active' ? 'active' : 'inactive' }}">
                <span class="ca-status-dot"></span>
                {{ ($category->status ?? 'active') === 'active' ? 'Aktif' : 'Nonaktif' }}
            </span>
        </div>
    </section>

    <div class="ca-form-layout">
        <section class="ca-form-card" aria-labelledby="edit-form-title">
            <header class="ca-form-card-heading">
                <span class="ca-list-icon" aria-hidden="true">✎</span>
                <div>
                    <p class="ca-section-kicker">Informasi kategori</p>
                    <h2 id="edit-form-title">Perbarui detail kategori</h2>
                </div>
            </header>

            <form class="ca-form" method="post" action="/admin/kategori/{{ $category->id }}">
                @csrf
                @method('PUT')
                <div class="ca-form-field">
                    <label for="name">Nama kategori <span class="ca-required">Wajib</span></label>
                    <input
                        class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
                        id="name"
                        name="name"
                        value="{{ old('name', $category->name) }}"
                        maxlength="255"
                        autocomplete="off" required
                        aria-describedby="name-help @error('name') name-error @enderror">
                    <span class="ca-field-help" id="name-help">Nama kategori harus unik dan mudah dikenali.</span>
                    @error('name')<span class="ca-field-error" id="name-error">{{ $message }}</span>@enderror
                </div>

                <div class="ca-form-field">
                    <label for="description">Deskripsi <span class="ca-optional">Opsional</span></label>
                    <textarea
                        class="{{ $errors->has('description') ? 'is-invalid' : '' }}"
                        id="description"
                        name="description"
                        rows="5"
                        placeholder="Jelaskan cakupan kategori…">{{ old('description', $category->description) }}</textarea>
                    <span class="ca-field-help">Berikan konteks singkat tentang topik yang termasuk kategori ini.</span>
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
                            <option value="active" @selected(old('status', $category->status ?? 'active') === 'active')>Aktif</option>
                            <option value="inactive" @selected(old('status', $category->status ?? 'active') === 'inactive')>Nonaktif</option>
                        </select>
                        <span class="ca-select-chevron" aria-hidden="true">⌄</span>
                    </div>
                    <span class="ca-field-help" id="status-help">Status dapat diubah sesuai kebutuhan pengelolaan kategori.</span>
                    @error('status')<span class="ca-field-error" id="status-error">{{ $message }}</span>@enderror
                </div>

                <div class="ca-slug-current">
                    <span class="ca-slug-note-icon" aria-hidden="true">#</span>
                    <div>
                        <span class="ca-summary-label">Slug saat ini</span>
                        <code>{{ $category->slug ?? 'Akan dibuat otomatis' }}</code>
                    </div>
                    <span class="ca-slug-current-help">Slug mengikuti nama kategori</span>
                </div>

                <div class="ca-form-actions">
                    <a class="ca-button ca-button-cancel" href="/admin/kategori">Batal</a>
                    <button class="ca-button ca-button-primary" type="submit">
                        <span aria-hidden="true">✓</span>
                        <span>Simpan perubahan</span>
                    </button>
                </div>
            </form>
        </section>

        <aside class="ca-form-aside">
            <section class="ca-aside-card ca-aside-tip">
                <span class="ca-aside-icon" aria-hidden="true">✦</span>
                <p class="ca-section-kicker">Informasi slug</p>
                <h2>Slug diperbarui otomatis</h2>
                <p>Saat nama kategori disimpan, slug akan dibuat kembali mengikuti nama terbaru.</p>
                <div class="ca-slug-preview">
                    <span>Contoh</span>
                    <code>desain-grafis</code>
                </div>
            </section>
            <section class="ca-aside-card ca-aside-warning">
                <span class="ca-warning-icon" aria-hidden="true">!</span>
                <h2>Perhatikan status kategori</h2>
                <p>Pastikan status kategori sesuai sebelum menyimpan perubahan.</p>
            </section>
        </aside>
    </div>
</div>
@endsection
