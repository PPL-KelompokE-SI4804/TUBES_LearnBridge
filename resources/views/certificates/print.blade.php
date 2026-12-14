<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sertifikat {{ $certificate->verification_code }} · LearnBridge</title>
<style>
/* Halaman mandiri (tidak memakai layout): palet, radius, dan shadow disalin dari halaman login (auth-*). */
*{box-sizing:border-box}
body{margin:0;min-height:100vh;display:flex;flex-direction:column;align-items:center;gap:22px;padding:clamp(18px,4vw,48px);font-family:Inter,Segoe UI,Arial,sans-serif;color:#15243b;background:radial-gradient(ellipse at 12% 15%,#1c416b 0,transparent 34%),radial-gradient(ellipse at 91% 88%,#163b5b 0,transparent 35%),#101d37}
.toolbar{width:min(100%,900px);display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap}
.brand{display:inline-flex;align-items:center;gap:12px;color:white;font-size:1.05rem;font-weight:800;letter-spacing:-.03em}
.logo{width:40px;height:40px;display:grid;place-items:center;border:1px solid #b3f1e34d;border-radius:13px;background:linear-gradient(145deg,#56dfc4,#1faeaa);box-shadow:0 8px 24px #26c9b536}.logo svg{width:24px;height:24px}
.toolbar-actions{display:flex;flex-wrap:wrap;align-items:center;gap:10px}.pdf-btn{display:inline-flex;align-items:center;gap:10px;height:48px;padding:0 20px;border:1px solid #ffffff3d;border-radius:13px;background:#ffffff12;color:white;font-weight:750;text-decoration:none;transition:background .18s,transform .18s}.pdf-btn:hover{background:#ffffff22;transform:translateY(-2px)}.pdf-btn svg{width:18px;height:18px}.pdf-note{color:#f6c1bc;font-size:.84rem}
.print-btn{display:inline-flex;align-items:center;gap:10px;height:48px;padding:0 22px;border:0;border-radius:13px;background:linear-gradient(100deg,#137f89,#1cac9d);box-shadow:0 10px 22px #109b9140;color:white;font:inherit;font-weight:750;cursor:pointer;transition:transform .18s,box-shadow .18s}.print-btn:hover{transform:translateY(-2px);box-shadow:0 14px 27px #109b914d}.print-btn svg{width:18px;height:18px}
.sheet{width:min(100%,900px);padding:18px;border:1px solid #ffffff22;border-radius:28px;background:white;box-shadow:0 35px 100px #050b18aa}
.frame{position:relative;padding:48px clamp(24px,5vw,56px) 40px;border:2px solid #143b63;border-radius:18px;text-align:center;background:radial-gradient(circle at 0 0,#e8f7f4 0,transparent 26%),radial-gradient(circle at 100% 100%,#e8f7f4 0,transparent 26%),white}
.frame:before{content:"";position:absolute;inset:8px;border:1px solid #9fdcd1;border-radius:12px;pointer-events:none}
.frame .brand{color:#143b63}
.eyebrow{display:inline-flex;align-items:center;gap:8px;margin-top:22px;padding:7px 13px;border:1px solid #bfeae1;border-radius:999px;color:#117f7a;background:#f1faf8;font-size:.72rem;font-weight:800;letter-spacing:.12em;text-transform:uppercase}.eyebrow:before{content:"";width:7px;height:7px;border-radius:50%;background:#1cac9d}
h1{margin:14px 0 6px;color:#143b63;font-size:clamp(2rem,5vw,2.9rem);letter-spacing:.14em;line-height:1.1}
.sub{margin:6px 0;color:#718096;font-size:.9rem}
.name{display:inline-block;margin:12px 0 10px;padding:0 28px 10px;border-bottom:3px solid transparent;border-image:linear-gradient(90deg,#137f89,#1cac9d) 1;font-family:Georgia,'Times New Roman',serif;font-size:clamp(1.8rem,4.5vw,2.4rem);color:#15243b}
.program{margin:8px 0 4px;color:#143b63;font-size:1.35rem;font-weight:800;letter-spacing:-.02em}
.institution{margin:4px 0 20px;color:#5b6b80;font-size:.95rem}.institution strong{color:#169b91}
.revoked{display:inline-block;margin:10px 0;padding:11px 18px;border:1px solid #f6d2cf;border-radius:13px;background:#fdf0ef;color:#c2413a;font-weight:800;font-size:.88rem}
.meta{display:flex;justify-content:space-between;align-items:flex-end;gap:20px;margin-top:34px;text-align:left;font-size:.86rem}
.meta-list{display:grid;gap:12px}.meta-list .label{display:block;color:#8494a7;font-size:.68rem;font-weight:800;letter-spacing:.09em;text-transform:uppercase}.meta-list strong{display:block;margin-top:4px;color:#253650}
.code{display:inline-flex;margin-top:4px;padding:6px 10px;border:1px solid #e2eaf3;border-radius:9px;background:#f1f6fb;color:#15243b;font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-weight:700;letter-spacing:.04em}
.qr{text-align:center}.qr img{width:120px;height:120px;padding:6px;border:1px solid #dce5ef;border-radius:12px;background:white}
.footer{margin-top:6px;color:#8494a7;font-size:.7rem;line-height:1.5;word-break:break-all;max-width:220px}
@media(max-width:600px){.meta{flex-direction:column;align-items:center;text-align:center}.sheet{padding:10px;border-radius:22px}}
@media print{
    body{display:block;min-height:0;padding:0;background:white}
    .toolbar{display:none}
    .sheet{width:auto;max-width:none;padding:0;border:0;border-radius:0;box-shadow:none}
    .frame{min-height:90vh;-webkit-print-color-adjust:exact;print-color-adjust:exact}
    .logo,.eyebrow,.revoked,.code{-webkit-print-color-adjust:exact;print-color-adjust:exact}
}
@page{size:A4 landscape;margin:12mm}
</style>
</head>
<body>
<div class="toolbar">
    <span class="brand">
        <span class="logo" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><path d="M6 8.5c0-1.1.9-2 2-2h6.2c1.4 0 2.8.5 3.8 1.5 1-1 2.4-1.5 3.8-1.5H24c1.1 0 2 .9 2 2V23c0 .8-.8 1.4-1.6 1.1-1.5-.6-3.1-.9-4.7-.9-1.4 0-2.7.4-3.7 1.2-1-.8-2.3-1.2-3.7-1.2-1.6 0-3.2.3-4.7.9C6.8 24.4 6 23.8 6 23V8.5Z" stroke="white" stroke-width="1.8" stroke-linejoin="round"/><path d="M16 8v16M9.5 11h3.2M19.3 11h3.2M9.5 15h3.2M19.3 15h3.2" stroke="white" stroke-width="1.6" stroke-linecap="round"/></svg></span>
        LearnBridge
    </span>
    <div class="toolbar-actions">
    @if($certificate->revoked_at)
    <span class="pdf-note">Sertifikat telah dicabut sehingga tidak dapat diunduh sebagai PDF.</span>
    @else
    <a class="pdf-btn" href="/sertifikat/{{ $certificate->id }}/pdf">
        Unduh PDF
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 4v11m0 0-4.5-4.5M12 15l4.5-4.5M5 19h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </a>
    @endif
    <button class="print-btn" type="button" onclick="window.print()">
        Cetak / Simpan PDF
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 4v11m0 0-4.5-4.5M12 15l4.5-4.5M5 19h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    </div>
</div>
<div class="sheet">
    <div class="frame">
        <div class="brand">
            <span class="logo" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><path d="M6 8.5c0-1.1.9-2 2-2h6.2c1.4 0 2.8.5 3.8 1.5 1-1 2.4-1.5 3.8-1.5H24c1.1 0 2 .9 2 2V23c0 .8-.8 1.4-1.6 1.1-1.5-.6-3.1-.9-4.7-.9-1.4 0-2.7.4-3.7 1.2-1-.8-2.3-1.2-3.7-1.2-1.6 0-3.2.3-4.7.9C6.8 24.4 6 23.8 6 23V8.5Z" stroke="white" stroke-width="1.8" stroke-linejoin="round"/><path d="M16 8v16M9.5 11h3.2M19.3 11h3.2M9.5 15h3.2M19.3 15h3.2" stroke="white" stroke-width="1.6" stroke-linecap="round"/></svg></span>
            LearnBridge
        </div>
        <div><span class="eyebrow">Sertifikat penyelesaian</span></div>
        <h1>SERTIFIKAT</h1>
        <p class="sub">Diberikan kepada</p>
        <div class="name">{{ $certificate->learner_name }}</div>
        <p class="sub">atas penyelesaian program pembelajaran</p>
        <div class="program">{{ $certificate->program_title }}</div>
        <div class="institution">diselenggarakan oleh <strong>{{ $certificate->institution_name }}</strong></div>
        @if($certificate->revoked_at)<div class="revoked">SERTIFIKAT DICABUT — {{ $certificate->revocation_reason }}</div>@endif
        <div class="meta">
            <div class="meta-list">
                <div><span class="label">Diterbitkan</span><strong>{{ \Illuminate\Support\Carbon::parse($certificate->issued_at)->translatedFormat('d F Y') }}</strong></div>
                <div><span class="label">Certificate Code</span><span class="code">{{ $certificate->verification_code }}</span></div>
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
