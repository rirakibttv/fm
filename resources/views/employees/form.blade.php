<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $employee->exists ? 'Update Employee' : 'Add Employee' }} · BINBOOK</title>
    <style>
        :root{font-family:Inter,"Segoe UI","Nirmala UI",Arial,sans-serif;color:#edf2ee;background:#101714;--muted:#98a59c;--line:#ffffff18;--green:#a4ce86}*{box-sizing:border-box}body{margin:0;min-height:100vh;background:radial-gradient(ellipse at 15% 0%,#293d302e,transparent 38%),#101714}.page{max-width:980px;margin:auto;padding:0 24px 35px}.topbar{height:64px;border-bottom:1px solid var(--line);display:flex;align-items:center;gap:12px}.back{width:34px;height:34px;display:grid;place-items:center;border:1px solid var(--line);border-radius:9px;background:#ffffff08;color:#edf2ee;text-decoration:none;font-size:18px}.brand{font-size:12px;font-weight:750;letter-spacing:.14em}.crumb{color:var(--muted);font-size:12px}.crumb b{color:#edf2ee}.card{margin-top:24px;border:1px solid var(--line);border-radius:14px;background:linear-gradient(145deg,#1a2520f0,#151d19f2);padding:22px;box-shadow:0 10px 30px #0002}.eyebrow{color:var(--green);font-size:10px;font-weight:700;letter-spacing:.15em;text-transform:uppercase;margin:0 0 7px}.title{font-size:23px;margin:0;font-weight:650;letter-spacing:-.03em}.intro{font-size:12px;color:var(--muted);margin:6px 0 20px}.fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:15px 13px}.field.full{grid-column:1/-1}.field label{display:block;font-size:11px;color:#bcc7bd;margin-bottom:6px}.field input,.field select,.field textarea{width:100%;height:39px;padding:0 11px;border:1px solid #ffffff20;border-radius:8px;background:#101713;color:#edf2ee;font:12px "Segoe UI","Nirmala UI",Arial,sans-serif;outline:none}.field textarea{height:78px;padding:10px;resize:vertical}.field input:focus,.field select:focus,.field textarea:focus{border-color:#a4ce8680;box-shadow:0 0 0 3px #a4ce8612}.field small{display:block;color:#839087;font-size:10px;margin-top:5px}.check{display:flex!important;align-items:center;gap:9px;min-height:39px;color:#dce5dc!important;font-size:12px!important}.check input{accent-color:#a4ce86;width:16px;height:16px}.errors{margin:0 0 16px;padding:12px 14px;border:1px solid #f0847944;border-radius:9px;background:#f0847910;color:#ffb4aa;font-size:11px}.errors ul{margin:5px 0 0;padding-left:18px}.actions{display:flex;justify-content:flex-end;gap:8px;border-top:1px solid var(--line);margin-top:20px;padding-top:16px}.actions a,.actions button{height:38px;display:inline-flex;align-items:center;justify-content:center;padding:0 15px;border:1px solid #ffffff20;border-radius:8px;background:#ffffff08;color:#e5ebe5;text-decoration:none;font-size:11px;cursor:pointer}.actions button{background:#a4ce86;color:#172219;border-color:#a4ce86;font-weight:700}.field-error{color:#f4a79e!important}@media(max-width:600px){.page{padding:0 14px 24px}.card{padding:17px}.fields{grid-template-columns:1fr}.field.full{grid-column:auto}}
    </style>
</head>
<body>
<main class="page">
    <header class="topbar"><a class="back" href="{{ route('employees.index') }}" aria-label="Back to employee list">←</a><span class="brand">BINBOOK</span><span class="crumb">/ Employee Information / <b>{{ $employee->exists ? 'Update Employee' : 'Add Employee' }}</b></span></header>
    <section class="card">
        <p class="eyebrow">Human resources</p><h1 class="title">{{ $employee->exists ? 'Update Employee' : 'Add Employee' }}</h1><p class="intro">Save employee details, job information, salary, and contact numbers.</p>
        @if ($errors->any())<div class="errors"><strong>Please correct the fields below.</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="post" action="{{ $employee->exists ? route('employees.update', $employee) : route('employees.store') }}">
            @csrf @if ($employee->exists) @method('PUT') @endif
            <div class="fields">
                <div class="field"><label for="employee-code">Employee code</label><input id="employee-code" value="{{ $employee->code ?: 'Assigned after saving' }}" readonly><small>Generated automatically, for example Em1-1.</small></div>
                <div class="field"><label for="name">Employee name <span style="color:#f08479">*</span></label><input id="name" name="name" value="{{ old('name', $employee->name) }}" required autofocus>@error('name')<small class="field-error">{{ $message }}</small>@enderror</div>
                <div class="field"><label for="department_id">Employee department</label><select id="department_id" name="department_id"><option value="">Select a department</option>@foreach ($departments as $department)<option value="{{ $department->id }}" @selected(old('department_id', $employee->department_id) == $department->id)>{{ $department->name }}</option>@endforeach</select></div>
                <div class="field"><label for="designation">Designation</label><input id="designation" name="designation" value="{{ old('designation', $employee->designation) }}" placeholder="যেমন: ব্যবস্থাপনা পরিচালক"></div>
                <div class="field"><label for="joined_at">Join date</label><input id="joined_at" name="joined_at" type="date" value="{{ old('joined_at', $employee->joined_at?->format('Y-m-d')) }}"></div>
                <div class="field"><label for="salary">Monthly salary (৳)</label><input id="salary" name="salary" type="number" min="0" step="0.01" value="{{ old('salary', $employee->salary ?? '0.00') }}"></div>
                <div class="field full"><label for="address">Address</label><textarea id="address" name="address">{{ old('address', $employee->address) }}</textarea></div>
                <div class="field"><label for="mobile_number">Mobile</label><input id="mobile_number" name="mobile_number" type="tel" inputmode="tel" value="{{ old('mobile_number', $employee->mobile_number) }}"></div>
                <div class="field"><label for="alternate_mobile">Mobile-2</label><input id="alternate_mobile" name="alternate_mobile" type="tel" inputmode="tel" value="{{ old('alternate_mobile', $employee->alternate_mobile) }}"></div>
                <div class="field"><label for="opening_balance">Opening balance (৳)</label><input id="opening_balance" name="opening_balance" type="number" min="0" step="0.01" value="{{ old('opening_balance', $employee->opening_balance ?? '0.00') }}"></div>
                <div class="field"><input type="hidden" name="is_active" value="0"><label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $employee->exists ? $employee->is_active : true))> Active employee</label></div>
            </div>
            <div class="actions"><a href="{{ route('employees.index') }}">Cancel</a><button type="submit">{{ $employee->exists ? 'Update Employee' : 'Save Employee' }}</button></div>
        </form>
    </section>
</main>
</body>
</html>
