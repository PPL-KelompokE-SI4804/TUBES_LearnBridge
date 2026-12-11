<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Sertifikat {{ $certificate->verification_code }} · LearnBridge</title>
<style>
/*
 * PBI 14 - Template PDF sertifikat untuk dompdf (CSS 2.1: tanpa flex/grid/gradient).
 * Warna mengikuti halaman LearnBridge: navy #143b63 / #101d37, teal #1cac9d / #169b91.
 */
@page { margin: 0; }
* { box-sizing: border-box; }
body { margin: 0; font-family: "DejaVu Sans", sans-serif; color: #15243b; }
.page { position: absolute; top: 0; left: 0; width: 297mm; height: 209mm; overflow: hidden; background: #101d37; }
.glow { position: absolute; width: 140mm; height: 140mm; border-radius: 70mm; background: #163b5b; }
.glow-a { top: -70mm; left: -50mm; }
.glow-b { bottom: -80mm; right: -40mm; }
.sheet { position: absolute; top: 9mm; left: 9mm; width: 279mm; height: 191mm; background: #ffffff; border-radius: 6mm; }
.frame { position: absolute; top: 6mm; left: 6mm; width: 267mm; height: 179mm; border: 0.6mm solid #143b63; border-radius: 4mm; }
.frame-inner { position: absolute; top: 2mm; left: 2mm; width: 261.8mm; height: 173.8mm; border: 0.3mm solid #9fdcd1; border-radius: 3mm; }
.content { position: absolute; top: 15mm; left: 20mm; width: 227mm; text-align: center; }
.brand { font-size: 12pt; font-weight: bold; color: #143b63; letter-spacing: 0.5pt; }
.logo { display: inline-block; width: 8mm; height: 8mm; margin-right: 2mm; border-radius: 2.2mm; background: #1cac9d; color: #ffffff; font-size: 7.5pt; line-height: 8mm; text-align: center; vertical-align: middle; }
.eyebrow { display: inline-block; margin-top: 6mm; padding: 1.6mm 4mm; border: 0.3mm solid #bfeae1; border-radius: 4mm; background: #f1faf8; color: #117f7a; font-size: 7.5pt; font-weight: bold; letter-spacing: 1.6pt; }
h1 { margin: 4mm 0 1mm; color: #143b63; font-size: 30pt; letter-spacing: 6pt; }
.sub { margin: 1.5mm 0; color: #718096; font-size: 10pt; }
.name { display: inline-block; margin: 3mm 0 2mm; padding: 0 10mm 2.5mm; border-bottom: 0.8mm solid #1cac9d; font-family: "DejaVu Serif", serif; font-size: 24pt; color: #15243b; }
.program { margin: 2mm 0 1mm; color: #143b63; font-size: 15pt; font-weight: bold; }
.institution { margin: 0; color: #5b6b80; font-size: 10pt; }
.institution strong { color: #169b91; }
/* dompdf tidak menghitung `bottom` pada elemen absolut dengan andal, jadi dipakai `top` tetap. */
.meta { position: absolute; left: 20mm; top: 128mm; width: 227mm; border-collapse: collapse; }
.meta td { vertical-align: bottom; }
.label { display: block; color: #8494a7; font-size: 7pt; font-weight: bold; letter-spacing: 1.2pt; }
.value { display: block; margin: 1.2mm 0 4mm; color: #253650; font-size: 10.5pt; font-weight: bold; }
.code { display: inline-block; margin-top: 1.2mm; padding: 1.4mm 3mm; border: 0.3mm solid #e2eaf2; border-radius: 1.8mm; background: #f1f6fb; color: #15243b; font-family: "DejaVu Sans Mono", monospace; font-size: 10pt; font-weight: bold; letter-spacing: 0.6pt; }
.qr-cell { width: 60mm; text-align: center; }
.qr { width: 30mm; height: 30mm; padding: 1.5mm; border: 0.3mm solid #dce5ef; border-radius: 2mm; background: #ffffff; }
.qr-note { margin-top: 1.5mm; color: #8494a7; font-size: 6.5pt; line-height: 1.4; }
.verified { display: inline-block; padding: 1.4mm 3.2mm; border-radius: 3mm; background: #e8f7f4; color: #0f6f6b; font-size: 7.5pt; font-weight: bold; }
</style>
</head>
<body>
<div class="page">
    <div class="glow glow-a"></div>
    <div class="glow glow-b"></div>
    <div class="sheet">
        <div class="frame">
            <div class="frame-inner"></div>
        </div>
        <div class="content">
            <div class="brand"><span class="logo">LB</span>LearnBridge</div>
            <div><span class="eyebrow">SERTIFIKAT PENYELESAIAN</span></div>
            <h1>SERTIFIKAT</h1>
            <p class="sub">Diberikan kepada</p>
            <div class="name">{{ $certificate->learner_name }}</div>
            <p class="sub">atas penyelesaian program pembelajaran</p>
            <p class="program">{{ $certificate->program_title }}</p>
            <p class="institution">diselenggarakan oleh <strong>{{ $certificate->institution_name }}</strong></p>
        </div>
        <table class="meta">
            <tr>
                <td>
                    <span class="label">TANGGAL TERBIT</span>
                    <span class="value">{{ \Illuminate\Support\Carbon::parse($certificate->issued_at)->translatedFormat('d F Y') }}</span>
                    <span class="label">KODE SERTIFIKAT</span>
                    <span class="code">{{ $certificate->verification_code }}</span>
                </td>
                <td style="text-align:center">
                    <span class="verified">Terverifikasi di LearnBridge</span>
                </td>
                <td class="qr-cell">
                    <img class="qr" src="{{ $certificate->qr_png }}" alt="QR Code verifikasi {{ $certificate->verification_code }}">
                    <div class="qr-note">Pindai untuk verifikasi publik<br>{{ $certificate->verify_url }}</div>
                </td>
            </tr>
        </table>
    </div>
</div>
</body>
</html>
