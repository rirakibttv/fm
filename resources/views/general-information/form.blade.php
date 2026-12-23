<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $entry->exists ? 'Update General Information' : 'Add General Information' }} · FM ERP</title>
    <style>
        :root{font-family:Inter,"Segoe UI","Nirmala UI",Arial,sans-serif;color:#edf2ee;background:#101714;--muted:#98a59c;--line:#ffffff18;--green:#a4ce86}*{box-sizing:border-box}body{margin:0;min-height:100vh;background:radial-gradient(ellipse at 15% 0%,#293d302e,transparent 38%),#101714}.page{max-width:1000px;margin:auto;padding:0 24px 35px}.topbar{height:64px;border-bottom:1px solid var(--line);display:flex;align-items:center;gap:12px}.back{width:34px;height:34px;display:grid;place-items:center;border:1px solid var(--line);border-radius:9px;background:#ffffff08;color:#edf2ee;text-decoration:none;font-size:18px}.brand{font-size:12px;font-weight:750;letter-spacing:.14em}.crumb{color:var(--muted);font-size:12px}.crumb b{color:#edf2ee}.card{margin-top:24px;border:1px solid var(--line);border-radius:14px;background:linear-gradient(145deg,#1a2520f0,#151d19f2);padding:22px;box-shadow:0 10px 30px #0002}.eyebrow{color:var(--green);font-size:10px;font-weight:700;letter-spacing:.15em;text-transform:uppercase;margin:0 0 7px}.title{font-size:23px;margin:0;font-weight:650}.intro{font-size:12px;color:var(--muted);margin:6px 0 20px}.fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px 13px}.field.full{grid-column:1/-1}.field label{display:block;font-size:11px;color:#bcc7bd;margin-bottom:6px}.field input,.field select,.field textarea{width:100%;height:39px;padding:0 11px;border:1px solid #ffffff20;border-radius:8px;background:#101713;color:#edf2ee;font:12px "Segoe UI","Nirmala UI",Arial,sans-serif}.field textarea{height:68px;padding:10px;resize:vertical}.check{display:flex;align-items:center;gap:9px;min-height:35px;color:#dce5dc;font-size:12px}.check input{accent-color:#a4ce86;width:16px;height:16px}.errors{margin:0 0 16px;padding:12px 14px;border:1px solid #f0847944;border-radius:9px;background:#f0847910;color:#ffb4aa;font-size:11px}.errors ul{margin:5px 0 0;padding-left:18px}.actions{display:flex;justify-content:flex-end;gap:8px;border-top:1px solid var(--line);margin-top:20px;padding-top:16px}.actions a,.actions button{height:38px;padding:0 15px;border:1px solid #ffffff20;border-radius:8px;background:#ffffff08;color:#e5ebe5;text-decoration:none;font-size:11px;cursor:pointer}.actions button{background:#a4ce86;color:#172219;border-color:#a4ce86;font-weight:700}.field-error{color:#f4a79e!important}@media(max-width:600px){.page{padding:0 14px 24px}.card{padding:17px}.fields{grid-template-columns:1fr}.field.full{grid-column:auto}}
    </style>
<link rel="stylesheet" href="{{ asset('fm-viewport.css') }}">
</head>
<body>
<main class="page">
    <header class="topbar"><a class="back" href="{{ route('general-information.index') }}" aria-label="Back to general information">←</a><span class="brand">FM ERP</span><span class="crumb">/ General Information / <b>{{ $entry->exists ? 'Update' : 'Add' }}</b></span></header>
    <section class="card"><p class="eyebrow">Account head</p><h1 class="title">{{ $entry->exists ? 'Update General Information' : 'Add General Information' }}</h1><p class="intro">Enter the account head details used by income, expense, cash, loan and bank entries.</p>
        @if ($errors->any())<div class="errors"><strong>Please correct the fields below.</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="post" action="{{ $entry->exists ? route('general-information.update', $entry) : route('general-information.store') }}">
            @csrf @if ($entry->exists) @method('PUT') @endif
            <div class="fields">
                <div class="field"><label for="legacy_orid">ORID</label><input id="legacy_orid" name="legacy_orid" type="number" min="0" value="{{ old('legacy_orid', $entry->legacy_orid) }}"></div>
                <div class="field"><label for="code">SN <span style="color:#f08479">*</span></label><input id="code" name="code" value="{{ old('code', $entry->code) }}" required maxlength="40" placeholder="যেমন: Ms1-1"></div>
                <div class="field full"><label for="main_expense">MainExpense</label><textarea id="main_expense" name="main_expense">{{ old('main_expense', $entry->main_expense) }}</textarea></div>
                <div class="field full"><label for="sub_expense">SubExpense <span style="color:#f08479">*</span></label><textarea id="sub_expense" name="sub_expense" required>{{ old('sub_expense', $entry->sub_expense) }}</textarea></div>
                <div class="field"><label for="address">CAddress</label><textarea id="address" name="address">{{ old('address', $entry->address) }}</textarea></div>
                <div class="field"><label for="account_name">FName</label><input id="account_name" name="account_name" value="{{ old('account_name', $entry->account_name) }}"></div>
                <div class="field"><label for="source_created_at">CreatDate</label><input id="source_created_at" name="source_created_at" type="date" value="{{ old('source_created_at', $entry->source_created_at?->format('Y-m-d')) }}"></div>
                <div class="field"><label for="bind_product">BindProduct</label><input id="bind_product" name="bind_product" value="{{ old('bind_product', $entry->bind_product) }}"></div>
                <div class="field"><label for="mobile">Mob</label><input id="mobile" name="mobile" type="tel" inputmode="tel" value="{{ old('mobile', $entry->mobile) }}"></div>
                <div class="field"><label for="type">Type <span style="color:#f08479">*</span></label><select id="type" name="type" required>@foreach (['Cash', 'Loan', 'Bank'] as $type)<option value="{{ $type }}" @selected(old('type', $entry->type ?: 'Cash') === $type)>{{ $type }}</option>@endforeach</select></div>
                <div class="field full"><input type="hidden" name="is_active" value="0"><label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $entry->exists ? $entry->is_active : true))> Checked / Active</label></div>
            </div>
            <div class="actions"><a href="{{ route('general-information.index') }}">Cancel</a><button type="submit">{{ $entry->exists ? 'Update' : 'Save' }}</button></div>
        </form>
        @if ($entry->exists)<form method="post" action="{{ route('general-information.destroy', $entry) }}" onsubmit="return confirm('Delete this general information record?')" style="margin-top:12px;text-align:right">@csrf @method('DELETE')<button type="submit" style="border:0;background:none;color:#f2a49b;font-size:11px;cursor:pointer">Delete record</button></form>@endif
    </section>
</main>
</body>
</html>
