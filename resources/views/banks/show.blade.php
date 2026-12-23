<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Bank Account · FM ERP</title>
    <style>
        :root{font-family:Inter,"Segoe UI","Nirmala UI",Arial,sans-serif;color:#edf2ee;background:#101714;--muted:#98a59c;--line:#ffffff18;--green:#a4ce86}*{box-sizing:border-box}body{margin:0;min-height:100vh;background:radial-gradient(ellipse at 15% 0%,#293d302e,transparent 38%),#101714}.page{max-width:1000px;margin:auto;padding:0 24px 30px}.topbar{height:64px;border-bottom:1px solid var(--line);display:flex;align-items:center;gap:12px}.back{width:34px;height:34px;display:grid;place-items:center;border:1px solid var(--line);border-radius:9px;background:#ffffff08;color:#edf2ee;text-decoration:none;font-size:18px}.brand{font-size:12px;font-weight:750;letter-spacing:.14em}.crumb{font-size:12px;color:var(--muted)}.crumb b{color:#edf2ee}.card{margin-top:25px;border:1px solid var(--line);border-radius:14px;background:linear-gradient(145deg,#1a2520f0,#151d19f2);padding:22px}.eyebrow{color:var(--green);font-size:10px;font-weight:700;letter-spacing:.15em;text-transform:uppercase;margin:0 0 7px}.title{font-size:23px;margin:0;font-weight:650}.meta{margin:6px 0 20px;color:var(--muted);font-size:12px}.details{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.detail{border:1px solid var(--line);border-radius:9px;padding:12px;background:#ffffff04;min-width:0}.label{font-size:9px;letter-spacing:.1em;color:#93a097;text-transform:uppercase}.value{font-size:12px;margin-top:6px;overflow-wrap:anywhere}.balance{border:1px solid #a4ce863b;background:#a4ce8610;border-radius:12px;padding:18px;margin-top:14px}.amount{font-size:27px;font-weight:700;color:#d8edc4;margin-top:7px}.actions{display:flex;justify-content:flex-end;gap:8px;margin-top:18px}.actions a{height:37px;display:inline-flex;align-items:center;padding:0 15px;border:1px solid #ffffff20;border-radius:8px;background:#ffffff08;color:#e5ebe5;text-decoration:none;font-size:11px}.actions .edit{background:#a4ce86;color:#172219;border-color:#a4ce86;font-weight:700}@media(max-width:600px){.page{padding:0 14px 24px}.card{padding:17px}.details{grid-template-columns:1fr}}
    </style>
<link rel="stylesheet" href="{{ asset('fm-viewport.css') }}">
</head>
<body>
<main class="page">
    <header class="topbar"><a class="back" href="{{ route('banks.index') }}" aria-label="Back to bank list">←</a><span class="brand">FM ERP</span><span class="crumb">/ Bank Information / <b>Account Details</b></span></header>
    <section class="card"><p class="eyebrow">Bank account</p><h1 class="title">{{ $bank->bank_name ?: 'Bank name not provided' }}</h1><p class="meta">{{ $bank->account_number ?: 'Account number not provided' }} · {{ $bank->type ?: 'Bank account' }}</p>
        <div class="details">
            <div class="detail"><div class="label">Account name</div><div class="value">{{ $bank->account_name ?: '—' }}</div></div>
            <div class="detail"><div class="label">Routing number</div><div class="value">{{ $bank->routing_number ?: '—' }}</div></div>
            <div class="detail"><div class="label">Mobile</div><div class="value">{{ $bank->mobile_number ?: '—' }}</div></div>
            <div class="detail"><div class="label">Type</div><div class="value">{{ $bank->type ?: '—' }}</div></div>
            <div class="detail"><div class="label">Address</div><div class="value">{{ $bank->address ?: '—' }}</div></div>
            <div class="detail"><div class="label">Status</div><div class="value">{{ $bank->is_active ? 'Checked' : 'Unchecked' }}</div></div>
            <div class="detail"><div class="label">ORID</div><div class="value">{{ $bank->legacy_orid ?? '—' }}</div></div>
        </div>
        <div class="balance"><div class="label">Opening balance</div><div class="amount">৳{{ number_format((float) $bank->opening_balance, 2) }}</div></div>
        <div class="actions"><a href="{{ route('banks.balance', $bank) }}">Show Balance</a><a class="edit" href="{{ route('banks.edit', $bank) }}">Edit</a></div>
    </section>
</main>
</body>
</html>
