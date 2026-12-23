<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $product->exists ? 'Edit Product' : 'Add Product' }} · FM ERP</title>
    <style>
        :root{font-family:Inter,"Segoe UI","Nirmala UI",Arial,sans-serif;color:#edf2ee;background:#101714;--muted:#98a59c;--line:#ffffff18;--green:#a4ce86}*{box-sizing:border-box}body{margin:0;min-height:100vh;background:radial-gradient(ellipse at 15% 0%,#293d302e,transparent 38%),#101714}.page{max-width:980px;margin:auto;padding:0 24px 35px}.topbar{height:64px;border-bottom:1px solid var(--line);display:flex;align-items:center;gap:12px}.back{width:34px;height:34px;display:grid;place-items:center;border:1px solid var(--line);border-radius:9px;background:#ffffff08;color:#edf2ee;text-decoration:none;font-size:18px}.brand{font-size:12px;font-weight:750;letter-spacing:.14em}.crumb{color:var(--muted);font-size:12px}.crumb b{color:#edf2ee}.card{margin-top:24px;border:1px solid var(--line);border-radius:14px;background:linear-gradient(145deg,#1a2520f0,#151d19f2);padding:22px;box-shadow:0 10px 30px #0002}.eyebrow{color:var(--green);font-size:10px;font-weight:700;letter-spacing:.15em;text-transform:uppercase;margin:0 0 7px}.title{font-size:23px;margin:0;font-weight:650;letter-spacing:-.03em}.intro{font-size:12px;color:var(--muted);margin:6px 0 20px}.fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:15px 13px}.field.full{grid-column:1/-1}.field label{display:block;font-size:11px;color:#bcc7bd;margin-bottom:6px}.field input,.field select,.field textarea{width:100%;height:39px;padding:0 11px;border:1px solid #ffffff20;border-radius:8px;background:#101713;color:#edf2ee;font:12px "Segoe UI","Nirmala UI",Arial,sans-serif;outline:none}.field textarea{height:78px;padding:10px;resize:vertical}.field input:focus,.field select:focus,.field textarea:focus{border-color:#a4ce8680;box-shadow:0 0 0 3px #a4ce8612}.field small{display:block;color:#839087;font-size:10px;margin-top:5px}.check{display:flex!important;align-items:center;gap:9px;min-height:39px;color:#dce5dc!important;font-size:12px!important}.check input{accent-color:#a4ce86;width:16px;height:16px}.errors{margin:0 0 16px;padding:12px 14px;border:1px solid #f0847944;border-radius:9px;background:#f0847910;color:#ffb4aa;font-size:11px}.errors ul{margin:5px 0 0;padding-left:18px}.actions{display:flex;justify-content:flex-end;gap:8px;border-top:1px solid var(--line);margin-top:20px;padding-top:16px}.actions a,.actions button{height:38px;display:inline-flex;align-items:center;justify-content:center;padding:0 15px;border:1px solid #ffffff20;border-radius:8px;background:#ffffff08;color:#e5ebe5;text-decoration:none;font-size:11px;cursor:pointer}.actions button{background:#a4ce86;color:#172219;border-color:#a4ce86;font-weight:700}.field-error{color:#f4a79e!important}@media(max-width:600px){.page{padding:0 14px 24px}.card{padding:17px}.fields{grid-template-columns:1fr}.field.full{grid-column:auto}}
    </style>
<link rel="stylesheet" href="{{ asset('fm-viewport.css') }}">
</head>
<body>
<main class="page">
    <header class="topbar"><a class="back" href="{{ route('products.index') }}" aria-label="Back to product list">←</a><span class="brand">FM ERP</span><span class="crumb">/ Product Information / <b>{{ $product->exists ? 'Edit Product' : 'Add Product' }}</b></span></header>
    <section class="card"><p class="eyebrow">Product master</p><h1 class="title">{{ $product->exists ? 'Edit Product' : 'Add Product' }}</h1><p class="intro">Save product identity, barcode, brand, unit and pricing information.</p>
        @if ($errors->any())<div class="errors"><strong>Please correct the fields below.</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="post" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">
            @csrf @if ($product->exists) @method('PUT') @endif
            <div class="fields">
                <div class="field"><label for="product_code">ProductID</label><input id="product_code" value="{{ $product->product_code ?: 'Assigned after saving' }}" readonly><small>Generated automatically for new products.</small></div>
                <div class="field"><label for="legacy_snid">SNID</label><input id="legacy_snid" name="legacy_snid" type="number" min="0" value="{{ old('legacy_snid', $product->legacy_snid) }}"></div>
                <div class="field" id="barcode"><label for="barcode-input">BarCode</label><input id="barcode-input" name="barcode" value="{{ old('barcode', $product->barcode) }}"></div>
                <div class="field"><label for="brand">Brand</label><input id="brand" name="brand" value="{{ old('brand', $product->brand) }}"></div>
                <div class="field full"><label for="brand_info">BrandInfo / Product name <span style="color:#f08479">*</span></label><input id="brand_info" name="brand_info" value="{{ old('brand_info', $product->brand_info) }}" required autofocus>@error('brand_info')<small class="field-error">{{ $message }}</small>@enderror</div>
                <div class="field"><label for="product_class">Class</label><input id="product_class" name="product_class" value="{{ old('product_class', $product->product_class) }}"></div>
                <div class="field"><label for="unit">Unit <span style="color:#f08479">*</span></label><input id="unit" name="unit" value="{{ old('unit', $product->unit ?: 'Pcs') }}" required></div>
                <div class="field"><label for="sell_rate">SellRate</label><input id="sell_rate" name="sell_rate" type="number" min="0" step="0.01" value="{{ old('sell_rate', $product->sell_rate ?? '0.00') }}"></div>
                <div class="field"><label for="p_case">PCase</label><input id="p_case" name="p_case" type="number" min="0" step="0.01" value="{{ old('p_case', $product->p_case ?? '0.00') }}"></div>
                <div class="field"><label for="sd_rate">SDRate</label><input id="sd_rate" name="sd_rate" type="number" min="0" step="0.01" value="{{ old('sd_rate', $product->sd_rate ?? '0.00') }}"></div>
                <div class="field"><label for="in_val">InVal</label><input id="in_val" name="in_val" type="number" min="0" step="0.01" value="{{ old('in_val', $product->in_val ?? '0.00') }}"></div>
                <div class="field"><label for="vat">VAT</label><input id="vat" name="vat" type="number" min="0" step="0.01" value="{{ old('vat', $product->vat) }}"></div>
                <div class="field full"><input type="hidden" name="is_active" value="0"><label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->exists ? $product->is_active : true))> Active product</label></div>
            </div>
            <div class="actions"><a href="{{ route('products.index') }}">Cancel</a><button type="submit">{{ $product->exists ? 'Update Product' : 'Save Product' }}</button></div>
        </form>
    </section>
</main>
</body>
</html>
