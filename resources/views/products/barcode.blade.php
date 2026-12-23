<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Barcode Print · FM ERP</title>
    <style>
        body{margin:0;background:#101714;color:#edf2ee;font-family:"Segoe UI","Nirmala UI",Arial,sans-serif}.page{max-width:640px;margin:50px auto;padding:24px}.label{border:1px solid #a4ce86;border-radius:12px;background:#17201c;padding:22px;text-align:center}.brand{font-size:12px;color:#a4ce86}.name{font-size:19px;margin:12px 0 5px}.code{color:#b9c5bb;font-size:12px}.barcode{font-family:monospace;font-size:34px;letter-spacing:.14em;margin:22px 0 10px;overflow-wrap:anywhere}.buttons{display:flex;justify-content:center;gap:8px;margin-top:18px}.buttons button,.buttons a{padding:9px 14px;border:1px solid #ffffff25;border-radius:7px;background:#ffffff08;color:#edf2ee;text-decoration:none;font-size:12px;cursor:pointer}@media print{body{background:#fff;color:#111}.page{margin:0;padding:0}.label{border:1px solid #111;background:#fff;color:#111}.brand,.code{color:#111}.buttons{display:none}}
    </style>
<link rel="stylesheet" href="{{ asset('fm-viewport.css') }}">
</head>
<body><main class="page"><section class="label"><div class="brand">FM ERP · PRODUCT</div><h1 class="name">{{ $product->brand_info }}</h1><div class="code">{{ $product->product_code }}</div><div class="barcode">{{ $product->barcode ?: 'NO BARCODE' }}</div><div>{{ $product->unit }}</div></section><div class="buttons"><button type="button" onclick="window.print()">Print</button><a href="{{ route('products.index') }}">Close</a></div></main></body>
</html>
