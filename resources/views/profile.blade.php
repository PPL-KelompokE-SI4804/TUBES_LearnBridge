@extends('layout', ['title' => 'Menu Profil · LearnBridge', 'theme' => 'cert'])

@section('content')
<style>
    .profile-page-head{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:22px}
    .profile-page-head h1{margin:0 0 8px;color:#15243b;letter-spacing:-.035em}
    .profile-page-head p{margin:0}
    .profile-settings{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,380px),1fr));gap:18px;align-items:start}
    .profile-settings .card{margin:0;padding:clamp(20px,3vw,28px);border-radius:18px}
    .profile-card-title{display:flex;align-items:center;gap:12px;margin-bottom:18px}
    .profile-card-title h2{margin:0;color:#18324d;font-size:1.18rem}
    .profile-card-icon{width:40px;height:40px;display:grid;place-items:center;border-radius:13px;background:#e8f7f4;color:#138f86}
    .profile-card-icon svg{width:21px;height:21px}
    .profile-photo-setting{display:flex;align-items:center;gap:15px;margin:0 0 20px;padding:14px;border:1px solid #e5edf3;border-radius:14px;background:#f9fbfd}
    .profile-photo-preview{width:72px;height:72px;display:grid;place-items:center;flex:0 0 72px;overflow:hidden;border:2px solid #d8eee9;border-radius:50%;background:#e8f7f4;color:#148b82}
    .profile-photo-preview img{width:100%;height:100%;object-fit:cover}
    .profile-photo-preview svg{width:32px;height:32px}
    .profile-photo-fields{min-width:0;flex:1}.profile-photo-fields label{display:block;margin-bottom:7px;color:#33465d}.profile-photo-fields input[type=file]{margin:0;padding:8px;border:1px solid #dce5ef;border-radius:9px;background:white;font-size:.82rem}.profile-photo-help{display:block;margin-top:6px;color:#8494a7;font-size:.76rem;line-height:1.45}
    .profile-remove-photo{display:flex;align-items:center;gap:7px;margin-top:9px;color:#8a5a57;font-size:.8rem;cursor:pointer}.profile-remove-photo input{width:15px;height:15px;margin:0;accent-color:#c2413a}
    .profile-field{margin-bottom:16px}
    .profile-field label{display:block;margin-bottom:7px;color:#33465d}
    .profile-field input,.profile-field textarea{margin:0;border-color:#dce5ef;border-radius:10px;background:#fbfdff}
    .profile-field textarea{resize:vertical;min-height:110px}
    .profile-visibility{display:grid;gap:12px;margin:18px 0}
    .profile-toggle{display:flex;align-items:flex-start;gap:10px;color:#40556d;font-size:.9rem;line-height:1.45;cursor:pointer}
    .profile-toggle input{width:17px;height:17px;flex:0 0 17px;margin:2px 0 0;accent-color:#159c92}
    .profile-card-footer{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-top:18px}
    .profile-card-footer .muted{font-size:.82rem}
    .profile-theme-board .profile-settings .card{border:1px solid #e8eef3;box-shadow:0 12px 30px #17324d0a}
    .profile-theme-board .profile-photo-setting{background:linear-gradient(135deg,#f7fbff,#f1faf8)}
    .profile-theme-board .profile-field input:focus,.profile-theme-board .profile-field textarea:focus{border-color:#20b8a6;box-shadow:0 0 0 3px #20b8a61c;outline:0}
    @media(max-width:600px){.profile-page-head .btn{width:100%;text-align:center}.profile-card-footer .btn{width:100%;text-align:center}.profile-theme-board{padding:22px 16px!important}.profile-theme-board .profile-photo-setting{align-items:flex-start;flex-wrap:wrap}}
</style>

@if(auth()->user()->role === 'pelajar')
<section class="cert-intro auth-copy student-profile-intro">
    <a class="cert-back" href="/dashboard">← Kembali ke Dashboard</a>
    <span class="auth-eyebrow">Ruang personal pelajar</span>
    <h1>Profil profesionalmu,<br><span>dimulai dari sini.</span></h1>
    <p>Perbarui informasi diri, tampilkan keterampilan dan perjalanan belajar, serta atur privasi profil dan sertifikatmu.</p>
</section>

<section class="cert-board profile-theme-board" aria-label="Pengaturan profil pelajar">
    <div class="cert-board-head auth-heading">
        <div>
            <p class="kicker">Pengaturan akun</p>
            <h2>Profil profesional</h2>
            <p class="muted">Informasi ini membantu orang lain mengenal minat dan pengalaman belajarmu.</p>
        </div>
        <span class="cert-count">Pelajar</span>
    </div>
@else
<section class="cert-intro auth-copy student-profile-intro">
    <a class="cert-back" href="/dashboard">← Kembali ke Dashboard</a>
    <span class="auth-eyebrow">Ruang personal {{ auth()->user()->isInstitution() ? 'institusi' : 'admin' }}</span>
    <h1>Kelola profil,<br><span>atur informasi akun.</span></h1>
    <p>Perbarui informasi akun dan pengaturan privasi agar data profil tetap sesuai dan terkini.</p>
</section>

<section class="cert-board profile-theme-board" aria-label="Pengaturan profil {{ auth()->user()->isInstitution() ? 'institusi' : 'admin' }}">
    <div class="cert-board-head auth-heading">
        <div>
            <p class="kicker">Pengaturan akun</p>
            <h2>{{ auth()->user()->isInstitution() ? 'Profil Institusi' : 'Profil Admin' }}</h2>
            <p class="muted">Kelola informasi, foto profil, serta visibilitas data akun.</p>
        </div>
        <span class="cert-count">{{ auth()->user()->isInstitution() ? 'Institusi' : 'Admin' }}</span>
    </div>
@endif

<div class="profile-settings">
    @unless(auth()->user()->isInstitution())
    <section class="card" aria-labelledby="account-profile-title">
        <div class="profile-card-title">
            <span class="profile-card-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.7"/><path d="M4.5 20c.7-3.5 3.2-5.3 7.5-5.3s6.8 1.8 7.5 5.3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
            <h2 id="account-profile-title">Profil profesional</h2>
        </div>

        <form method="post" action="/profil" enctype="multipart/form-data">
            @csrf
            <div class="profile-photo-setting">
                <span class="profile-photo-preview">
                    @if(auth()->user()->profile_photo_path && \Illuminate\Support\Facades\Storage::disk('public')->exists(auth()->user()->profile_photo_path))
                        <img src="{{ route('profile.photo') }}" alt="Foto profil saat ini">
                    @else
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.6"/><path d="M4.5 20c.7-3.5 3.2-5.3 7.5-5.3s6.8 1.8 7.5 5.3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                    @endif
                </span>
                <div class="profile-photo-fields">
                    <label for="profile-photo">Foto profil <span class="muted">(opsional)</span></label>
                    <input id="profile-photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp">
                    <small class="profile-photo-help">Format JPG, PNG, atau WebP. Ukuran maksimum 2 MB. Tanpa foto, ikon profil bawaan akan digunakan.</small>
                    @if(auth()->user()->profile_photo_path)
                        <label class="profile-remove-photo"><input type="checkbox" name="remove_photo" value="1"> Hapus foto profil saat ini</label>
                    @endif
                </div>
            </div>
            <div class="profile-field">
                <label for="profile-name">Nama tampilan</label>
                <input id="profile-name" name="name" value="{{ old('name', auth()->user()->name) }}" maxlength="120" required>
            </div>
            <div class="profile-field">
                <label for="profile-headline">Headline</label>
                <input id="profile-headline" name="headline" value="{{ old('headline', auth()->user()->headline) }}" maxlength="180" placeholder="Contoh: Pelajar Desain UI/UX">
            </div>
            <div class="profile-field">
                <label for="profile-bio">Bio</label>
                <textarea id="profile-bio" name="bio" rows="4" maxlength="5000" placeholder="Ceritakan sedikit tentang diri Anda">{{ old('bio', auth()->user()->bio) }}</textarea>
            </div>

            <div class="profile-visibility">
                <label class="profile-toggle"><input type="checkbox" name="profile_public" value="1" @checked(old('profile_public', auth()->user()->profile_public))><span>Profil profesional dapat dilihat publik</span></label>
                <label class="profile-toggle"><input type="checkbox" name="certificates_public" value="1" @checked(old('certificates_public', auth()->user()->certificates_public))><span>Sertifikat dapat ditampilkan pada profil publik</span></label>
            </div>

            <div class="profile-card-footer">
                @if(auth()->user()->profile_public)
                    <a class="muted" href="{{ url('/profil/publik/'.auth()->id()) }}" target="_blank" rel="noopener">Lihat profil publik ↗</a>
                @else
                    <span class="muted">Profil Anda saat ini bersifat privat.</span>
                @endif
                <button class="btn" type="submit">Simpan Profil</button>
            </div>
        </form>
    </section>
    @endunless

    @if(auth()->user()->isInstitution())
        <section class="card" aria-labelledby="institution-profile-title">
            <div class="profile-card-title">
                <span class="profile-card-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M4 20V8l8-4 8 4v12M2 20h20M8 10h2m4 0h2m-8 4h2m4 0h2m-6 6v-3h4v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                <div><h2 id="institution-profile-title">Profil Institusi</h2><span class="muted">Status verifikasi: <strong>{{ ucfirst($institution->verification_status ?? 'pending') }}</strong></span></div>
            </div>

            @if(($institution->verification_status ?? '') === 'rejected')
                <p class="error">Alasan penolakan: {{ $institution->verification_note ?: 'Tidak ada catatan.' }}</p>
            @endif

            <form method="post" action="/profil/institusi" enctype="multipart/form-data">
                @csrf
                <div class="profile-photo-setting">
                    <span class="profile-photo-preview">
                        @if(auth()->user()->profile_photo_path && \Illuminate\Support\Facades\Storage::disk('public')->exists(auth()->user()->profile_photo_path))
                            <img src="{{ route('profile.photo') }}" alt="Foto profil institusi saat ini">
                        @else
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 20V8l8-4 8 4v12M2 20h20M8 10h2m4 0h2m-8 4h2m4 0h2m-6 6v-3h4v3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        @endif
                    </span>
                    <div class="profile-photo-fields">
                        <label for="institution-profile-photo">Foto profil <span class="muted">(opsional)</span></label>
                        <input id="institution-profile-photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp">
                        <small class="profile-photo-help">Format JPG, PNG, atau WebP. Ukuran maksimum 2 MB.</small>
                        @if(auth()->user()->profile_photo_path)
                            <label class="profile-remove-photo"><input type="checkbox" name="remove_photo" value="1"> Hapus foto profil saat ini</label>
                        @endif
                    </div>
                </div>
                <div class="profile-field">
                    <label for="institution-name">Nama institusi</label>
                    <input id="institution-name" name="name" value="{{ old('name', $institution->name ?? auth()->user()->name) }}" maxlength="160" required>
                </div>
                <div class="profile-field">
                    <label for="institution-type">Jenis institusi</label>
                    <input id="institution-type" name="type" value="{{ old('type', $institution->type ?? '') }}" maxlength="100" placeholder="Contoh: Lembaga pelatihan">
                </div>
                <div class="profile-field">
                    <label for="institution-description">Deskripsi</label>
                    <textarea id="institution-description" name="description" rows="4" maxlength="5000">{{ old('description', $institution->description ?? '') }}</textarea>
                </div>
                <div class="profile-field">
                    <label for="institution-website">Situs web</label>
                    <input id="institution-website" name="website" type="url" value="{{ old('website', $institution->website ?? '') }}" maxlength="255" placeholder="https://contoh.id">
                </div>

                <div class="profile-visibility">
                    <label class="profile-toggle"><input type="checkbox" name="profile_public" value="1" @checked(old('profile_public', $institution->profile_public ?? false))><span>Profil institusi dapat dilihat publik</span></label>
                    <label class="profile-toggle"><input type="checkbox" name="certificates_public" value="1" @checked(old('certificates_public', $institution->certificates_public ?? false))><span>Sertifikat dari program institusi dapat ditampilkan</span></label>
                </div>

                <div class="profile-card-footer">
                    @if(($institution->profile_public ?? false) && ($institution->verification_status ?? '') === 'approved')
                        <a class="muted" href="{{ url('/institusi/publik/'.$institution->id) }}" target="_blank" rel="noopener">Lihat profil publik ↗</a>
                    @else
                        <span class="muted">Profil publik tersedia setelah disetel publik dan diverifikasi.</span>
                    @endif
                    <button class="btn" type="submit">Simpan Profil Institusi</button>
                </div>
            </form>
        </section>
    @endif
</div>
</section>
@endsection
