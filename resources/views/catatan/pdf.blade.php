<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Catatan Belajar · LearnBridge</title>
<style>
/*
 * PBI 15 - Template PDF ekspor catatan untuk dompdf (CSS 2.1: tanpa flex/grid/gradient).
 * Warna mengikuti LearnBridge: navy #143b63 / #101d37, teal #1cac9d / #169b91.
 */
@page { margin: 16mm 14mm 18mm; }
body { margin: 0; font-family: "DejaVu Sans", sans-serif; color: #253650; font-size: 9.5pt; line-height: 1.55; }
.footer { position: fixed; bottom: -11mm; left: 0; right: 0; color: #8494a7; font-size: 7.5pt; text-align: center; }
.hero { padding: 7mm 8mm; border-radius: 4mm; background: #143b63; color: #ffffff; }
.brand { font-size: 10pt; font-weight: bold; }
.logo { display: inline-block; width: 6.5mm; height: 6.5mm; margin-right: 2mm; border-radius: 1.8mm; background: #1cac9d; color: #ffffff; font-size: 6.5pt; line-height: 6.5mm; text-align: center; vertical-align: middle; }
.eyebrow { display: inline-block; margin-top: 5mm; padding: 1.2mm 3mm; border: 0.3mm solid #3f6f8f; border-radius: 3mm; color: #b4f3e8; font-size: 7pt; font-weight: bold; letter-spacing: 1.2pt; }
h1 { margin: 2.5mm 0 1mm; font-size: 20pt; line-height: 1.15; }
h1 span { color: #61dec5; }
.hero-meta { margin: 0; color: #c2d1e1; font-size: 8.5pt; }
.summary { width: 100%; margin: 5mm 0 2mm; border-collapse: collapse; }
.summary td { padding: 2.5mm 3.5mm; border: 0.3mm solid #e3eaf2; background: #f8fbfd; }
.label { display: block; color: #8494a7; font-size: 6.5pt; font-weight: bold; letter-spacing: 1pt; }
.value { display: block; margin-top: 0.8mm; color: #15243b; font-size: 9pt; font-weight: bold; }
.note { margin-top: 4mm; padding: 4mm 5mm; border: 0.3mm solid #e3eaf2; border-left: 1.2mm solid #cfe0ea; border-radius: 2.5mm; background: #ffffff; }
.note.pinned { border-left-color: #1cac9d; background: #f6fcfb; }
.note-head { width: 100%; border-collapse: collapse; }
.note-head td { vertical-align: top; padding: 0; }
.number { width: 9mm; color: #169b91; font-size: 11pt; font-weight: bold; }
.material { color: #143b63; font-size: 11pt; font-weight: bold; }
.pin { display: inline-block; margin-left: 2mm; padding: 0.6mm 2.2mm; border-radius: 2mm; background: #1cac9d; color: #ffffff; font-size: 6.5pt; font-weight: bold; letter-spacing: 0.6pt; vertical-align: middle; }
.program { margin-top: 0.8mm; color: #718096; font-size: 8pt; }
.dates { margin-top: 0.8mm; color: #8494a7; font-size: 7.5pt; }
.body { margin-top: 3mm; padding-top: 3mm; border-top: 0.3mm solid #eef2f6; color: #253650; white-space: pre-wrap; word-wrap: break-word; }
.empty { margin-top: 8mm; padding: 8mm; border: 0.3mm dashed #cfe0ea; border-radius: 3mm; color: #718096; text-align: center; }
</style>
</head>
<body>
<div class="footer">LearnBridge · Catatan belajar pribadi milik {{ $owner }} · Diekspor {{ now()->format('d M Y, H:i') }}</div>

<div class="hero">
    <div class="brand"><span class="logo">LB</span>LearnBridge</div>
    <div><span class="eyebrow">EKSPOR CATATAN BELAJAR</span></div>
    <h1>Catatan <span>Belajar</span></h1>
    <p class="hero-meta">Milik {{ $owner }}@if($search !== '') · Pencarian: "{{ $search }}"@endif</p>
</div>

<table class="summary">
    <tr>
        <td><span class="label">JUMLAH CATATAN</span><span class="value">{{ $notes->count() }} catatan</span></td>
        <td><span class="label">DI-PIN</span><span class="value">{{ $notes->where('is_pinned', true)->count() }} catatan</span></td>
        <td><span class="label">TANGGAL EKSPOR</span><span class="value">{{ now()->format('d M Y, H:i') }}</span></td>
    </tr>
</table>

@forelse($notes as $index => $note)
@php
    $noteCreated = \Illuminate\Support\Carbon::parse($note->created_at);
    $noteUpdated = $note->updated_at ? \Illuminate\Support\Carbon::parse($note->updated_at) : null;
@endphp
<div class="note{{ $note->is_pinned ? ' pinned' : '' }}">
    <table class="note-head">
        <tr>
            <td class="number">{{ $index + 1 }}.</td>
            <td>
                <span class="material">{{ $note->material_title }}</span>@if($note->is_pinned)<span class="pin">PIN</span>@endif
                <div class="program">{{ $note->program_type === 'bootcamp' ? 'Bootcamp' : 'Kursus' }} · {{ $note->program_title ?? '-' }}@if($note->institution_name) · {{ $note->institution_name }}@endif</div>
                <div class="dates">Dibuat {{ $noteCreated->format('d M Y, H:i') }}@if($noteUpdated && $noteUpdated->gt($noteCreated)) · Diubah {{ $noteUpdated->format('d M Y, H:i') }}@endif</div>
            </td>
        </tr>
    </table>
    <div class="body">{{ $note->body }}</div>
</div>
@empty
<div class="empty">Tidak ada catatan untuk diekspor.</div>
@endforelse
</body>
</html>
