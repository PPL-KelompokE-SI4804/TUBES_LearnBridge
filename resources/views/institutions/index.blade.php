@extends('layout', ['title' => 'Kelola institusi · LearnBridge'])
@section('content')
@include('institutions._styles')
<div class="institution-admin">
    <a class="ia-back" href="/dashboard"><span aria-hidden="true">←</span> Kembali ke dashboard</a>

    <header class="ia-hero">
        <div>
            <p class="ia-kicker">Administrasi</p>
            <h1>Kelola institusi</h1>
            <p class="ia-hero-copy">Atur profil institusi, pemilik akun, dan status keaktifan dari satu tempat.</p>
        </div>
        <div class="ia-hero-mark" aria-hidden="true">LB</div>
    </header>

    <section class="ia-card" aria-label="Pencarian dan filter institusi">
        <form class="ia-form-card" method="get" action="/admin/institusi">
            <div class="ia-toolbar">
                <div>
                    <label for="q">Cari institusi</label>
                    <input id="q" name="q" type="search" value="{{ $search }}" maxlength="160" placeholder="Ketik nama institusi...">
                </div>
                <div>
                    <label for="verification_status">Status verifikasi</label>
                    <select id="verification_status" name="verification_status">
                        <option value="" @selected($status === '')>Semua status</option>
                        <option value="pending" @selected($status === 'pending')>Menunggu</option>
                        <option value="approved" @selected($status === 'approved')>Disetujui</option>
                        <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
                    </select>
                </div>
                <div>
                    <label for="activity_status">Status keaktifan</label>
                    <select id="activity_status" name="activity_status">
                        <option value="" @selected($activityStatus === '')>Semua status</option>
                        <option value="active" @selected($activityStatus === 'active')>Aktif</option>
                        <option value="inactive" @selected($activityStatus === 'inactive')>Nonaktif</option>
                    </select>
                </div>
                <button class="ia-btn" type="submit"><span aria-hidden="true">⌕</span> Cari institusi</button>
                @if($search !== '' || $status !== '' || $activityStatus !== '')
                    <a class="ia-btn ia-btn-light" href="/admin/institusi">Reset filter</a>
                @endif
            </div>
        </form>
    </section>

    <section class="ia-card" aria-labelledby="institution-list-heading">
        <div class="ia-card-head">
            <h2 id="institution-list-heading">Daftar institusi</h2>
            <span class="ia-count">{{ $institutions->total() }} institusi</span>
            <a class="ia-btn" href="/admin/institusi/tambah"><span aria-hidden="true">＋</span> Tambah institusi</a>
        </div>

        @if($institutions->isEmpty())
            <div class="ia-empty">
                <div class="ia-empty-icon" aria-hidden="true">⌕</div>
                <h3>Belum ada hasil</h3>
                <p>Coba ubah kata pencarian atau pilih status verifikasi yang lain.</p>
            </div>
        @else
            <div class="ia-table-wrap">
                <table class="ia-table">
                    <thead>
                        <tr>
                            <th scope="col">Institusi</th>
                            <th scope="col">Jenis</th>
                            <th scope="col">Verifikasi</th>
                            <th scope="col">Keaktifan</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($institutions as $institution)
                            @php
                                $verificationLabel = [
                                    'pending' => 'Menunggu',
                                    'approved' => 'Disetujui',
                                    'rejected' => 'Ditolak',
                                ][$institution->verification_status] ?? $institution->verification_status;
                                $verificationClass = [
                                    'pending' => 'is-pending',
                                    'approved' => 'is-approved',
                                    'rejected' => 'is-rejected',
                                ][$institution->verification_status] ?? '';
                                $isActive = $institution->is_active ?? true;
                            @endphp
                            <tr>
                                <td>
                                    <a class="ia-name" href="/admin/institusi/{{ $institution->id }}">{{ $institution->name }}</a>
                                    <span class="ia-sub">ID institusi #{{ $institution->id }}</span>
                                </td>
                                <td>{{ $institution->type ?: '—' }}</td>
                                <td><span class="ia-badge {{ $verificationClass }}">{{ $verificationLabel }}</span></td>
                                <td><span
                                    class="ia-badge {{ $isActive ? 'is-active' : 'is-inactive' }}">{{ $isActive ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td>
                                    <div class="ia-actions">
                                        <a
                                            class="ia-btn ia-btn-light"
                                            href="/admin/institusi/{{ $institution->id }}"
                                            aria-label="Lihat {{ $institution->name }}">Detail</a>
                                        <a
                                            class="ia-btn ia-btn-light"
                                            href="/admin/institusi/{{ $institution->id }}/ubah"
                                            aria-label="Ubah {{ $institution->name }}">Ubah</a>
                                        <form
                                            method="post"
                                            action="/admin/institusi/{{ $institution->id }}"
                                            onsubmit="return confirm('Hapus institusi ini? Jika masih memiliki kursus atau bootcamp, institusi akan dinonaktifkan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="ia-btn ia-btn-danger" type="submit">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($institutions->hasPages())
                <nav class="ia-pagination" aria-label="Navigasi halaman institusi">
                    <span>Menampilkan {{ $institutions->firstItem() }}–{{ $institutions->lastItem() }} dari {{ $institutions->total() }}</span>
                    <span>
                        @if($institutions->onFirstPage()) Sebelumnya @else <a href="{{ $institutions->previousPageUrl() }}">Sebelumnya</a> @endif
                        &nbsp; · &nbsp; Halaman {{ $institutions->currentPage() }} dari {{ $institutions->lastPage() }} &nbsp; · &nbsp;
                        @if($institutions->hasMorePages()) <a href="{{ $institutions->nextPageUrl() }}">Berikutnya</a> @else Berikutnya @endif
                    </span>
                </nav>
            @endif
        @endif
    </section>
</div>
@endsection
