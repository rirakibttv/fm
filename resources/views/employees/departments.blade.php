<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Employee Departments · FM ERP</title>
    <style>
        :root{font-family:Inter,"Segoe UI","Nirmala UI",Arial,sans-serif;color:#edf2ee;background:#101714;--muted:#98a59c;--line:#ffffff18;--green:#a4ce86}*{box-sizing:border-box}body{margin:0;background:radial-gradient(ellipse at 18% 0%,#293d302e,transparent 38%),#101714;min-height:100vh}.page{max-width:1250px;margin:auto;padding:0 28px 30px}.topbar{height:64px;border-bottom:1px solid var(--line);display:flex;align-items:center;gap:12px}.back{width:34px;height:34px;display:grid;place-items:center;border:1px solid var(--line);border-radius:9px;background:#ffffff08;color:#edf2ee;text-decoration:none;font-size:18px}.brand{font-size:12px;font-weight:750;letter-spacing:.14em}.crumb{color:var(--muted);font-size:12px;margin-left:4px}.crumb b{color:#edf2ee}.topbar-right{margin-left:auto;color:#bac5bc;font-size:11px}.heading{display:flex;align-items:flex-end;justify-content:space-between;padding:23px 0 17px}.eyebrow{color:var(--green);font-size:10px;font-weight:700;letter-spacing:.15em;text-transform:uppercase;margin:0 0 7px}.heading h1{font-size:23px;letter-spacing:-.03em;margin:0;font-weight:650}.heading p{color:var(--muted);font-size:12px;margin:6px 0 0}.count{border:1px solid var(--line);border-radius:9px;background:#ffffff06;padding:9px 12px;font-size:11px;color:#cbd5cd}.count strong{color:#f2f4ef;margin-right:4px}.table-wrap{overflow:auto;border:1px solid var(--line);border-radius:12px;background:#111915}table{border-collapse:collapse;width:100%;min-width:650px;text-align:left}thead{background:#202b25}th{padding:12px;color:#aebbb1;font-size:9px;letter-spacing:.07em;text-transform:uppercase;font-weight:700;border-bottom:1px solid var(--line)}td{padding:14px 12px;color:#e1e8e2;font-size:12px;border-bottom:1px solid #ffffff10}tbody tr:last-child td{border-bottom:0}.code{font-variant-numeric:tabular-nums;color:#d7e4d4}.section-name{font-weight:600}.employee-count a{color:#c8e5b4;text-decoration:none;border:1px solid #a4ce8640;border-radius:7px;padding:5px 9px;background:#a4ce8610}.status{font-size:9px;border-radius:20px;padding:5px 9px;background:#83bd7020;color:#b9dfa1}.note{margin-top:12px;color:#849189;font-size:10px}.empty{height:120px;text-align:center;color:#8a978e}
        @media(max-width:700px){.page{padding:0 13px 20px}.topbar{height:56px}.topbar-right{display:none}.heading{align-items:flex-start;gap:9px;flex-direction:column}}
    </style>
<link rel="stylesheet" href="{{ asset('fm-viewport.css') }}">
</head>
<body>
<main class="page">
    <header class="topbar"><a class="back" href="{{ route('employees.index') }}" aria-label="Back to employee list">←</a><span class="brand">FM ERP</span><span class="crumb">/ Employee Information / <b>Employee Department</b></span><span class="topbar-right">Rice Mill ERP</span></header>
    <section class="heading"><div><p class="eyebrow">Human resources</p><h1>Employee Department</h1><p>Assign employees to the appropriate rice mill section.</p></div><div class="count"><strong>{{ $departments->count() }}</strong> departments</div></section>
    <div class="table-wrap"><table><thead><tr><th>ID</th><th>Code</th><th>Department</th><th>Employees</th><th>Status</th></tr></thead><tbody>
        @forelse ($departments as $department)
            <tr><td>{{ $department->id }}</td><td class="code">{{ $department->code }}</td><td class="section-name">{{ $department->name }}</td><td class="employee-count"><a href="{{ route('employees.index', ['q' => $department->name]) }}">{{ $department->employees_count }}</a></td><td><span class="status">{{ $department->is_active ? 'Active' : 'Inactive' }}</span></td></tr>
        @empty
            <tr><td class="empty" colspan="5">No employee departments have been created.</td></tr>
        @endforelse
    </tbody></table></div>
    <p class="note">Employee Department values are used when adding or editing an employee.</p>
</main>
</body>
</html>
