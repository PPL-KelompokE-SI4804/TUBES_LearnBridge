<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sertifikat {{ $certificate->verification_code }} · LearnBridge</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f4f7fb;font-family:Georgia,'Times New Roman',serif;color:#1c2841;display:flex;flex-direction:column;align-items:center;gap:16px;padding:24px}
.toolbar{font-family:Arial,sans-serif}
.sheet{background:#fff;width:100%;max-width:860px}
.frame{border:6px double #163b67;padding:48px 40px;text-align:center}
.brand{font-family:Arial,sans-serif;font-weight:700;color:#163b67;letter-spacing:.2em;text-transform:uppercase;font-size:14px}
h1{font-size:42px;letter-spacing:.12em;margin:18px 0 6px;color:#163b67}
.sub{font-family:Arial,sans-serif;color:#64748b;font-size:14px;margin:6px 0}
.name{font-size:34px;margin:14px 0;border-bottom:2px solid #163b67;display:inline-block;padding:0 28px 8px}
.program{font-size:22px;font-weight:700;margin:10px 0}
.institution{font-size:16px;margin:4px 0 20px}
.revoked{display:inline-block;background:#fdeaea;color:#b42318;border:2px solid #b42318;padding:10px 18px;border-radius:8px;font-family:Arial,sans-serif;font-weight:700;margin:12px 0}
.meta{display:flex;justify-content:space-between;align-items:flex-end;gap:20px;margin-top:36px;text-align:left;font-family:Arial,sans-serif;font-size:13px}
.qr{text-align:center}
.qr img{width:120px;height:120px}
.footer{font-size:11px;color:#64748b}
@media print{body{background:#fff;padding:0}.toolbar{display:none}.sheet{max-width:none}.frame{min-height:90vh}}
@page{size:A4 landscape;margin:12mm}
</style>
</head>
<body>
<div class="toolbar"><button onclick="window.print()" style="padding:10px 18px;border:0;border-radius:8px;background:#1d67ad;color:#fff;font-weight:600;cursor:pointer">Cetak / Simpan PDF</button></div>
<div class="sheet">
<div class="frame">
<div class="brand">LearnBridge</div>
<h1>SERTIFIKAT</h1>
<p class="sub">Diberikan kepada</p>
<div class="name">{{ $certificate->learner_name }}</div>
<p class="sub">atas penyelesaian program pembelajaran</p>
<div class="program">{{ $certificate->program_title }}</div>
<div class="institution">diselenggarakan oleh {{ $certificate->institution_name }}</div>
@if($certificate->revoked_at)<div class="revoked">SERTIFIKAT DICABUT — {{ $certificate->revocation_reason }}</div>@endif
<div class="meta">
<div>
<strong>Diterbitkan:</strong> {{ \Illuminate\Support\Carbon::parse($certificate->issued_at)->translatedFormat('d F Y') }}<br>
<strong>Certificate Code:</strong> {{ $certificate->verification_code }}
</div>
<div class="qr">
<img src="{{ $certificate->qr_data_uri }}" alt="QR Code verifikasi sertifikat {{ $certificate->verification_code }}">
<div class="footer">Pindai untuk verifikasi publik<br>{{ $certificate->verify_url }}</div>
</div>
</div>
</div>
</div>
</body>
</html>
