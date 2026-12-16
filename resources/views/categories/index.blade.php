@extends('layout', ['title' => 'Kelola kategori · LearnBridge'])

@section('content')
<div class="category-admin">
    @include('categories._styles')

    <a class="ca-back" href="/dashboard">
        <span aria-hidden="true">←</span>
        <span>Kembali ke dashboard</span>
    </a>

    <section class="ca-hero" aria-labelledby="category-title">
        <div class="ca-hero-copy">
            <p class="ca-eyebrow"><span class="ca-eyebrow-dot"></span> Pengelolaan pembelajaran</p>
            <h1 id="category-title">Kategori pembelajaran</h1>
            <p class="ca-hero-description">
                Kelompokkan kursus dan bootcamp dengan kategori yang jelas agar program lebih mudah dikenali.
            </p>
            <div class="ca-hero-note">
                <span class="ca-note-check" aria-hidden="true">✓</span>
                <span>Slug dibuat otomatis dari nama kategori</span>
            </div>
        </div>
        <div class="ca-hero-art" aria-hidden="true">
            <div class="ca-art-ring ca-art-ring-one"></div>
            <div class="ca-art-ring ca-art-ring-two"></div>
            <div class="ca-art-folder">
                <span class="ca-folder-tab"></span>
                <span class="ca-folder-lines"><i></i><i></i><i></i></span>
                <span class="ca-folder-spark">✦</span>
            </div>
            <span class="ca-art-dot ca-art-dot-one"></span>
            <span class="ca-art-dot ca-art-dot-two"></span>
        </div>
    </section>

    <section class="ca-stats" aria-label="Ringkasan kategori">
        <article class="ca-stat-card">
            <span class="ca-stat-icon ca-stat-icon-all" aria-hidden="true">▦</span>
            <div class="ca-stat-copy">
                <span class="ca-stat-label">Total kategori</span>
                <strong>{{ $categories->count() }}</strong>
            </div>
            <span class="ca-stat-accent ca-accent-all"></span>
        </article>
        <article class="ca-stat-card">
            <span class="ca-stat-icon ca-stat-icon-active" aria-hidden="true">✓</span>
            <div class="ca-stat-copy">
                <span class="ca-stat-label">Kategori aktif</span>
                <strong>{{ $categories->where('status', 'active')->count() }}</strong>
            </div>
            <span class="ca-stat-accent ca-accent-active"></span>
        </article>
        <article class="ca-stat-card">
            <span class="ca-stat-icon ca-stat-icon-inactive" aria-hidden="true">Ⅱ</span>
            <div class="ca-stat-copy">
                <span class="ca-stat-label">Kategori nonaktif</span>
                <strong>{{ $categories->where('status', 'inactive')->count() }}</strong>
            </div>
            <span class="ca-stat-accent ca-accent-inactive"></span>
        </article>
    </section>

    <section class="ca-list-card" aria-labelledby="category-list-title">
        <header class="ca-list-header">
            <div class="ca-list-heading">
                <span class="ca-list-icon" aria-hidden="true">▤</span>
                <div>
                    <p class="ca-section-kicker">Direktori kategori</p>
                    <h2 id="category-list-title">Daftar kategori</h2>
                    <p class="ca-list-subtitle">Lihat nama, slug, status, dan deskripsi setiap kategori.</p>
                </div>
            </div>
            <a class="ca-button ca-button-primary" href="/admin/kategori/tambah">
                <span class="ca-button-plus" aria-hidden="true">＋</span>
                <span>Tambah kategori</span>
            </a>
        </header>

        @if($categories->isEmpty())
            <div class="ca-empty-state">
                <div class="ca-empty-illustration" aria-hidden="true">
                    <span class="ca-empty-folder"></span>
                    <span class="ca-empty-plus">＋</span>
                </div>
                <h3>Belum ada kategori</h3>
                <p>Mulai dengan menambahkan kategori untuk mengelompokkan kursus dan bootcamp.</p>
                <a class="ca-button ca-button-primary" href="/admin/kategori/tambah">
                    <span class="ca-button-plus" aria-hidden="true">＋</span>
                    <span>Buat kategori pertama</span>
                </a>
            </div>
        @else
            <div class="ca-table-wrap">
                <table class="ca-table">
                    <thead>
                        <tr>
                            <th scope="col">Nama kategori</th>
                            <th scope="col">Slug otomatis</th>
                            <th scope="col">Status</th>
                            <th scope="col">Deskripsi</th>
                            <th scope="col"><span class="ca-sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                            <tr>
                                <td data-label="Nama kategori">
                                    <div class="ca-category-cell">
                                        <span class="ca-category-symbol" aria-hidden="true">✦</span>
                                        <span class="ca-category-name">{{ $category->name }}</span>
                                    </div>
                                </td>
                                <td data-label="Slug otomatis">
                                    <code class="ca-slug">{{ $category->slug ?? '—' }}</code>
                                </td>
                                <td data-label="Status">
                                    <span class="ca-status ca-status-{{ ($category->status ?? 'active') === 'active' ? 'active' : 'inactive' }}">
                                        <span class="ca-status-dot"></span>
                                        {{ ($category->status ?? 'active') === 'active' ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="ca-description-cell" data-label="Deskripsi">
                                    {{ $category->description ?: 'Belum ada deskripsi' }}
                                </td>
                                <td class="ca-actions-cell" data-label="Aksi">
                                    <div class="ca-row-actions">
                                        <a class="ca-button ca-button-edit" href="/admin/kategori/{{ $category->id }}/ubah">
                                            <span aria-hidden="true">✎</span>
                                            <span>Ubah</span>
                                        </a>
                                        <form
                                            method="post"
                                            action="/admin/kategori/{{ $category->id }}"
                                            onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="ca-button ca-button-delete" type="submit">
                                                <span aria-hidden="true">⌫</span>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <footer class="ca-list-footer">
            <span><span class="ca-footer-check" aria-hidden="true">✓</span> Kategori digunakan untuk membantu pengelompokan program belajar</span>
            <span class="ca-footer-count">{{ $categories->count() }} kategori</span>
        </footer>
    </section>
</div>
@endsection
