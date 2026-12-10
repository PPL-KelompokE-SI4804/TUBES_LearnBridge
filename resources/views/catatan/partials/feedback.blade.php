{{-- PBI 15 - Pesan hasil simpan/ubah/hapus catatan: sukses teal, error merah lembut. --}}
@if(session('success'))
<div class="note-alert is-success" role="status" data-note-feedback>
    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><path d="m8 12.3 2.7 2.7L16 9.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>
    <span>{{ session('success') }}</span>
</div>
@endif
@if($errors->any())
<div class="note-alert is-error" role="alert" data-note-feedback>
    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><path d="M12 7.5v5.5M12 16.5v.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
    <div><strong>Periksa kembali isian catatan:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
</div>
@endif
