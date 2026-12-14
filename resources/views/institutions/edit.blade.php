@extends('layout', ['title' => 'Ubah institusi · LearnBridge'])
@section('content')
@include('institutions._styles')
<div class="institution-admin">
    <a class="ia-back" href="/admin/institusi/{{ $institution->id }}"><span aria-hidden="true">←</span> Kembali ke detail institusi</a>
    <header class="ia-hero">
        <div>
            <p class="ia-kicker">Administrasi</p>
            <h1>Ubah institusi</h1>
            <p class="ia-hero-copy">Perbarui informasi <strong>{{ $institution->name }}</strong> agar tetap akurat dan mudah ditemukan.</p>
        </div>
        <div class="ia-hero-mark" aria-hidden="true">✎</div>
    </header>
    <section class="ia-card ia-form-card">
        <form class="ia-form" method="post" action="/admin/institusi/{{ $institution->id }}/ubah">
            @csrf
            @method('PUT')
            @include('institutions._fields', ['institution' => $institution])
            <div class="ia-form-actions">
                <a class="ia-btn ia-btn-light" href="/admin/institusi/{{ $institution->id }}">Batal</a>
                <button class="ia-btn" type="submit">Simpan perubahan</button>
            </div>
        </form>
    </section>
</div>
@endsection
