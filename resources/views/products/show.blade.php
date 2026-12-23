<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Product Details · FM ERP</title>
    <style>
        :root{font-family:Inter,"Segoe UI","Nirmala UI",Arial,sans-serif;color:#edf2ee;background:#101714;--muted:#98a59c;--line:#ffffff18;--green:#a4ce86}*{box-sizing:border-box}body{margin:0;min-height:100vh;background:radial-gradient(ellipse at 15% 0%,#293d302e,transparent 38%),#101714}.page{max-width:1050px;margin:auto;padding:0 24px 30px}.topbar{height:64px;border-bottom:1px solid var(--line);display:flex;align-items:center;gap:12px}.back{width:34px;height:34px;display:grid;place-items:center;border:1px solid var(--line);border-radius:9px;background:#ffffff08;color:#edf2ee;text-decoration:none;font-size:18px}.brand{font-size:12px;font-weight:750;letter-spacing:.14em}.crumb{font-size:12px;color:var(--muted)}.crumb b{color:#edf2ee}.card{margin-top:25px;border:1px solid var(--line);border-radius:14px;background:linear-gradient(145deg,#1a2520f0,#151d19f2);padding:22px}.eyebrow{color:var(--green);font-size:10px;font-weight:700;letter-spacing:.15em;text-transform:uppercase;margin:0 0 7px}.title{font-size:23px;margin:0;font-weight:650}.meta{margin:6px 0 20px;color:var(--muted);font-size:12px}.details{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}.detail{border:1px solid var(--line);border-radius:9px;padding:12px;background:#ffffff04;min-width:0}.label{font-size:9px;letter-spacing:.1em;color:#93a097;text-transform:uppercase}.value{font-size:12px;margin-top:6px;overflow-wrap:anywhere}.actions{display:flex;justify-content:flex-end;gap:8px;margin-top:18px}.actions a{height:37px;display:inline-flex;align-items:center;padding:0 15px;border:1px solid #ffffff20;border-radius:8px;background:#ffffff08;color:#e5ebe5;text-decoration:none;font-size:11px}.actions .edit{background:#a4ce86;color:#172219;border-color:#a4ce86;font-weight:700}.note{margin-top:14px;color:#9aa69d;font-size:11px;line-height:1.6}@media(max-width:700px){.page{padding:0 14px 24px}.card{padding:17px}.details{grid-template-columns:1fr 1fr}}
    </style>
<link rel="stylesheet" href="{{ asset('fm-viewport.css') }}">
</head>
<body>
<main class="page"><header class="topbar"><a class="back" href="{{ route('products.index') }}" aria-label="Back to product list">←</a><span class="brand">FM ERP</span><span class="crumb">/ Product Information / <b>Details</b></span></header>
    <section class="card"><p class="eyebrow">Product master</p><h1 class="title">{{ $product->brand_info }}</h1><p class="meta">{{ $product->product_code }} · {{ $product->brand ?: 'Brand not set' }}</p>
        <div class="details" id="stock-reference">
            <div class="detail"><div class="label">SNID (source)</div><div class="value">{{ $product->legacy_snid ?? '—' }}</div></div>
            <div class="detail"><div class="label">BarCode</div><div class="value">{{ $product->barcode ?: '—' }}</div></div>
            <div class="detail"><div class="label">Brand</div><div class="value">{{ $product->brand ?: '—' }}</div></div>
            <div class="detail"><div class="label">Class</div><div class="value">{{ $product->product_class ?: '—' }}</div></div>
            <div class="detail"><div class="label">Unit</div><div class="value">{{ $product->unit }}</div></div>
            <div class="detail"><div class="label">Stock movement balance</div><div class="value">{{ number_format($stockQuantity, 3) }} {{ $product->unit }}</div></div>
            <div class="detail"><div class="label">SellRate</div><div class="value">{{ $product->sell_rate === null ? '—' : '৳'.number_format((float) $product->sell_rate, 2) }}</div></div>
            <div class="detail"><div class="label">PCase</div><div class="value">{{ number_format((float) $product->p_case, 2) }}</div></div>
            <div class="detail"><div class="label">SDRate</div><div class="value">{{ number_format((float) $product->sd_rate, 2) }}</div></div>
            <div class="detail"><div class="label">InVal</div><div class="value">{{ number_format((float) $product->in_val, 2) }}</div></div>
            <div class="detail"><div class="label">VAT</div><div class="value">{{ $product->vat === null ? '—' : number_format((float) $product->vat, 2) }}</div></div>
            <div class="detail"><div class="label">Status</div><div class="value">{{ $product->is_active ? 'Active' : 'Inactive' }}</div></div>
        </div>
        <p class="note">This quantity is calculated from purchase and return entries minus sale and purchase return entries saved in FM ERP. The imported workbook did not include an opening stock quantity.</p>
        <div class="actions"><a href="{{ route('products.barcode', $product) }}">Barcode Print</a><a class="edit" href="{{ route('products.edit', $product) }}">Edit</a></div>
    </section>
</main>
</body>
</html>
