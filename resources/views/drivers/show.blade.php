<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Driver Details · FM ERP</title>
    <style>
        :root{font-family:Inter,"Segoe UI","Nirmala UI",Arial,sans-serif;color:#edf2ee;background:#101714;--muted:#98a59c;--line:#ffffff18;--green:#a4ce86}*{box-sizing:border-box}body{margin:0;min-height:100vh;background:radial-gradient(ellipse at 15% 0%,#293d302e,transparent 38%),#101714}.page{max-width:1000px;margin:auto;padding:0 24px 35px}.topbar{height:64px;border-bottom:1px solid var(--line);display:flex;align-items:center;gap:12px}.back{width:34px;height:34px;display:grid;place-items:center;border:1px solid var(--line);border-radius:9px;background:#ffffff08;color:#edf2ee;text-decoration:none;font-size:18px}.brand{font-size:12px;font-weight:750;letter-spacing:.14em}.crumb{color:var(--muted);font-size:12px}.crumb b{color:#edf2ee}.card{margin-top:24px;border:1px solid var(--line);border-radius:14px;background:linear-gradient(145deg,#1a2520f0,#151d19f2);padding:22px;box-shadow:0 10px 30px #0002}.eyebrow{color:var(--green);font-size:10px;font-weight:700;letter-spacing:.15em;text-transform:uppercase;margin:0 0 7px}.title{font-size:23px;margin:0;font-weight:650}.meta{color:var(--muted);font-size:12px;margin:6px 0 20px}.details{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.detail{border:1px solid var(--line);border-radius:9px;padding:12px;background:#ffffff04;min-width:0}.label{font-size:9px;text-transform:uppercase;letter-spacing:.1em;color:#8f9e93;margin-bottom:6px}.value{font-size:12px;color:#e5ece5;overflow-wrap:anywhere}.actions{display:flex;justify-content:flex-end;gap:8px;border-top:1px solid var(--line);margin-top:18px;padding-top:16px}.actions a{height:37px;display:inline-flex;align-items:center;padding:0 14px;border:1px solid #ffffff20;border-radius:8px;background:#ffffff08;color:#e5ebe5;text-decoration:none;font-size:11px}.actions .edit{background:#a4ce86;border-color:#a4ce86;color:#172219;font-weight:700}@media(max-width:600px){.page{padding:0 14px 24px}.card{padding:17px}.details{grid-template-columns:1fr}}
    </style>
<link rel="stylesheet" href="{{ asset('fm-viewport.css') }}">
</head>
<body>
<main class="page"><header class="topbar"><a class="back" href="{{ route('drivers.index') }}" aria-label="Back to driver list">←</a><span class="brand">FM ERP</span><span class="crumb">/ Driver Information / <b>View Driver</b></span></header>
    <section class="card"><p class="eyebrow">Driver details</p><h1 class="title">{{ $driver->name }}</h1><p class="meta">{{ $driver->code ?: 'Dr'.$driver->id.'-1' }} · {{ $driver->is_active ? 'Active' : 'Inactive' }}</p>
        <div class="details">
            <div class="detail"><div class="label">Designation</div><div class="value">{{ $driver->designation ?: '—' }}</div></div>
            <div class="detail"><div class="label">Vehicle No.</div><div class="value">{{ $driver->vehicle_number ?: '—' }}</div></div>
            <div class="detail"><div class="label">Address</div><div class="value">{{ $driver->address ?: '—' }}</div></div>
            <div class="detail"><div class="label">Join date</div><div class="value">{{ $driver->joined_at?->format('d/m/Y') ?: '—' }}</div></div>
            <div class="detail"><div class="label">Monthly salary</div><div class="value">৳{{ number_format((float) $driver->salary, 2) }}</div></div>
            <div class="detail"><div class="label">Opening balance</div><div class="value">৳{{ number_format((float) $driver->opening_balance, 2) }}</div></div>
            <div class="detail"><div class="label">Mobile</div><div class="value">{{ $driver->mobile_number ?: '—' }}</div></div>
            <div class="detail"><div class="label">Mobile-2</div><div class="value">{{ $driver->alternate_mobile ?: '—' }}</div></div>
        </div>
        <div class="actions"><a href="{{ route('drivers.index') }}">Back to list</a><a class="edit" href="{{ route('drivers.edit', $driver) }}">Edit Driver</a></div>
    </section>
</main>
</body>
</html>
