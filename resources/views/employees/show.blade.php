<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="index,follow"><meta name="description" content="{{ $siteSettings->short_description ?: $siteSettings->site_name }}"><title>{{ $employee->name }} · {{ $siteSettings->site_name }}</title>
    <style>
        :root{font-family:Inter,"Segoe UI","Nirmala UI",Arial,sans-serif;color:#edf2ee;background:#101714;--muted:#98a59c;--line:#ffffff18;--green:#a4ce86}*{box-sizing:border-box}body{margin:0;min-height:100vh;background:radial-gradient(ellipse at 15% 0%,#293d302e,transparent 38%),#101714}.page{max-width:1000px;margin:auto;padding:0 24px 35px}.topbar{min-height:92px;border-bottom:1px solid var(--line);display:flex;align-items:center;gap:16px;padding:12px 0}.company-logo{width:64px;height:64px;flex:none;object-fit:contain;border-radius:10px;background:#fff;padding:4px}.company-logo.placeholder{display:grid;place-items:center;background:#a4ce86;color:#172219;font-size:30px;font-weight:800}.company-copy{display:grid;gap:3px}.brand{font-size:19px;line-height:1.2;font-weight:750;color:#edf2ee;text-decoration:none}.company-slogan{font-size:12px;color:#b9dfa1}.company-address{font-size:11px;color:var(--muted)}.card{margin-top:24px;border:1px solid var(--line);border-radius:14px;background:linear-gradient(145deg,#1a2520f0,#151d19f2);padding:24px;box-shadow:0 10px 30px #0002}.profile{display:grid;grid-template-columns:150px minmax(0,1fr);gap:22px;align-items:center}.avatar{width:140px;height:140px;object-fit:cover;border-radius:50%;border:2px solid #a4ce8670;background:#202b25}.avatar.placeholder{display:grid;place-items:center;color:#a4ce86;font-size:54px}.eyebrow{color:var(--green);font-size:10px;font-weight:700;letter-spacing:.15em;text-transform:uppercase;margin:0 0 7px}.title{font-size:27px;margin:0;font-weight:650}.meta{color:var(--muted);font-size:12px;margin:7px 0 0}.details{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin-top:24px}.detail{border:1px solid var(--line);border-radius:9px;padding:12px;background:#ffffff04;min-width:0}.label{font-size:9px;text-transform:uppercase;letter-spacing:.1em;color:#8f9e93;margin-bottom:6px}.value{font-size:12px;color:#e5ece5;overflow-wrap:anywhere}.links{display:flex;gap:8px;flex-wrap:wrap;margin-top:18px}.links a,.qr a,.qr button{min-height:36px;display:inline-flex;align-items:center;justify-content:center;padding:0 13px;border:1px solid #ffffff20;border-radius:8px;background:#ffffff08;color:#e5ebe5;text-decoration:none;font-size:11px;cursor:pointer}.qr{display:flex;align-items:center;gap:20px;border-top:1px solid var(--line);margin-top:22px;padding-top:18px}.qr img{width:150px;height:150px;background:#fff;padding:7px;border-radius:8px}.qr h2{font-size:15px;margin:0 0 6px}.qr p{font-size:11px;color:var(--muted);margin:0 0 10px}.footer{margin-top:18px;text-align:center;color:#728078;font-size:10px}@media(max-width:600px){.page{padding:0 14px 24px}.topbar{gap:11px;min-height:80px}.company-logo{width:54px;height:54px}.brand{font-size:15px}.company-slogan{font-size:11px}.company-address{font-size:10px}.card{padding:17px}.profile{grid-template-columns:1fr;text-align:center;justify-items:center}.details{grid-template-columns:1fr}.qr{align-items:flex-start;flex-direction:column}.title{font-size:23px}}
        @media print{body{background:#fff;color:#111}.page{max-width:none}.topbar,.links,.footer,.qr p,.qr a,.qr button{display:none!important}.card{background:#fff;border:0;box-shadow:none}.title,.value,.qr h2{color:#111}.label,.meta{color:#555}.detail{border-color:#ddd}.qr{border-color:#ddd}}
        .topbar{justify-content:space-between;gap:18px;min-height:116px;padding:14px 0}
        .company-logo-link{display:inline-flex;flex:none}
        .company-logo{width:88px;height:88px;border-radius:12px;padding:5px}
        .company-copy{margin-left:auto;text-align:right;justify-items:end;gap:4px}
        .brand{font-size:27px;line-height:1.2}
        .company-slogan{font-size:16px}
        .company-address{font-size:13px;overflow-wrap:anywhere}
        @media(max-width:600px){.topbar{min-height:84px;gap:10px}.company-logo{width:56px;height:56px}.brand{font-size:18px}.company-slogan{font-size:12px}.company-address{font-size:11px}}
        @media(max-width:360px){.company-logo{width:46px;height:46px}.brand{font-size:16px}}
    </style>
<link rel="stylesheet" href="{{ asset('fm-viewport.css') }}">
</head>
<body>
@php
    $profileUrl = route('employees.show', $employee);
    $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=240x240&format=png&data='.urlencode($profileUrl);
    $whatsappNumber = preg_replace('/\D+/', '', (string) $employee->mobile_number);
    if ($whatsappNumber !== '' && str_starts_with($whatsappNumber, '0')) {
        $whatsappNumber = '880'.substr($whatsappNumber, 1);
    } elseif ($whatsappNumber !== '' && ! str_starts_with($whatsappNumber, '880')) {
        $whatsappNumber = '880'.$whatsappNumber;
    }
@endphp
<main class="page">
    <header class="topbar">
        <a class="company-logo-link" href="{{ route('home') }}" aria-label="{{ $siteSettings->site_name ?: 'F.M Auto Rice Mill' }} home">
            @if ($siteSettings->logo_path)
                <img class="company-logo" src="{{ asset('storage/'.$siteSettings->logo_path) }}" alt="{{ $siteSettings->site_name }} logo">
            @else
                <div class="company-logo placeholder" aria-hidden="true">{{ mb_substr($siteSettings->site_name ?: 'F', 0, 1) }}</div>
            @endif
        </a>
        <div class="company-copy">
            <a class="brand" href="{{ route('home') }}">{{ $siteSettings->site_name ?: 'F.M Auto Rice Mill' }}</a>
            @if ($siteSettings->slogan)
                <div class="company-slogan">{{ $siteSettings->slogan }}</div>
            @endif
            @if ($siteSettings->address)
                <div class="company-address">{{ $siteSettings->address }}</div>
            @endif
        </div>
    </header>
    <section class="card">
        <div class="profile">
            @if ($employee->profile_photo_path)
                <img class="avatar" src="{{ asset('storage/'.$employee->profile_photo_path) }}" alt="{{ $employee->name }}">
            @else
                <div class="avatar placeholder" aria-hidden="true">{{ mb_substr($employee->name, 0, 1) }}</div>
            @endif
            <div><p class="eyebrow">Employee profile · {{ $employee->code ?: 'Em'.$employee->id.'-1' }}</p><h1 class="title">{{ $employee->name }}</h1><p class="meta">{{ $employee->designation ?: 'Employee' }} · {{ $employee->department?->name ?: 'F.M Auto Rice Mill' }}</p></div>
        </div>
        <div class="details">
            <div class="detail"><div class="label">Department</div><div class="value">{{ $employee->department?->name ?: '—' }}</div></div>
            <div class="detail"><div class="label">Designation</div><div class="value">{{ $employee->designation ?: '—' }}</div></div>
            <div class="detail"><div class="label">Address</div><div class="value">{{ $employee->address ?: '—' }}</div></div>
            <div class="detail"><div class="label">Join date</div><div class="value">{{ $employee->joined_at?->format('d/m/Y') ?: '—' }}</div></div>
            <div class="detail"><div class="label">Mobile</div><div class="value">{{ $employee->mobile_number ?: '—' }}</div></div>
            <div class="detail"><div class="label">Alternate mobile</div><div class="value">{{ $employee->alternate_mobile ?: '—' }}</div></div>
        </div>
        <div class="links">
            @if ($employee->facebook_url)
                <a href="{{ $employee->facebook_url }}" target="_blank" rel="noopener noreferrer">Facebook profile</a>
            @endif
            @if ($employee->whatsapp_url)
                <a href="{{ $employee->whatsapp_url }}" target="_blank" rel="noopener noreferrer">WhatsApp</a>
            @elseif ($whatsappNumber !== '')
                <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" rel="noopener noreferrer">WhatsApp</a>
            @endif
        </div>
        <div class="qr"><img src="{{ $qrCodeUrl }}" alt="QR code for {{ $employee->name }} public profile"><div><h2>Scan to view this profile</h2><p>This public profile does not show salary or balance details.</p><a href="{{ $qrCodeUrl }}" target="_blank" rel="noopener noreferrer">Open QR image</a> <button type="button" onclick="window.print()">Print profile / QR</button></div></div>
    </section>
    <footer class="footer">
        {{ $siteSettings->site_name ?: 'F.M Auto Rice Mill' }}
        @if ($siteSettings->address)
            · {{ $siteSettings->address }}
        @endif
    </footer>
</main>
</body>
</html>
