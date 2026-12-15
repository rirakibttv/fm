<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101c18">
    <title>{{ config('app.name', 'BINBOOK') }} · Rice Mill ERP</title>
    <style>
        :root{font-family:Inter,"Segoe UI",Arial,sans-serif;color:#f4f4ef;background:#101714;font-synthesis:none;text-rendering:optimizeLegibility;--muted:#a5b0a9;--line:#ffffff16;--panel:#17211d;--green:#a4ce86;--lime:#d5ea8b;--blue:#79b5eb;--red:#f08479;--purple:#c8a4e9;--teal:#81d5c5}
        *{box-sizing:border-box}body{margin:0;min-height:100vh;background:radial-gradient(ellipse at 18% 0%,#293d302e,transparent 36%),radial-gradient(ellipse at 92% 18%,#435b3e22,transparent 29%),#101714;color:#f4f4ef}.shell{max-width:1540px;margin:auto;padding:0 34px 34px}.topbar{height:68px;border-bottom:1px solid var(--line);display:flex;align-items:center;gap:30px}.brand{display:flex;align-items:center;gap:11px;font-weight:750;letter-spacing:.16em;font-size:14px}.brand-mark{width:32px;height:32px;border-radius:10px;background:linear-gradient(145deg,#d6ed9d,#76a866);display:grid;place-items:center;color:#142017;font-size:17px;box-shadow:0 4px 16px #a7d57425}.nav{display:flex;align-items:center;gap:7px}.nav a{color:#b8c1bb;text-decoration:none;font-size:13px;padding:9px 12px;border-radius:8px}.nav a:first-child,.nav a:hover{color:#f5f7f1;background:#ffffff0c}.top-actions{margin-left:auto;display:flex;align-items:center;gap:12px}.icon-btn,.sector{height:37px;border:1px solid var(--line);background:#ffffff08;color:#e9eee9;border-radius:9px;padding:0 12px}.icon-btn{width:38px;font-size:16px}.sector{font-size:12px;color:#c2cbc5}.sector b{color:var(--lime);font-weight:650;margin-left:7px}.user{width:34px;height:34px;border-radius:50%;background:#31453a;color:#d8e5d8;display:grid;place-items:center;font-size:12px;font-weight:700;border:1px solid #ffffff20}.page-head{padding:31px 0 23px;display:flex;align-items:flex-end;justify-content:space-between}.eyebrow{font-size:11px;letter-spacing:.15em;color:var(--green);text-transform:uppercase;font-weight:700;margin:0 0 8px}.page-head h1{font-size:29px;letter-spacing:-.04em;margin:0;font-weight:650}.page-head p{margin:8px 0 0;color:var(--muted);font-size:13px}.date-chip{border:1px solid var(--line);border-radius:10px;padding:10px 13px;color:#d9e0da;font-size:12px;background:#ffffff06}.date-chip span{color:var(--muted);margin-right:6px}.dashboard{display:grid;grid-template-columns:minmax(250px,.9fr) minmax(500px,1.5fr);gap:16px;align-items:stretch}.column{display:flex;flex-direction:column;gap:16px;min-width:0}.panel{border:1px solid var(--line);border-radius:14px;background:linear-gradient(145deg,#1a2520f0,#151d19f2);padding:17px;box-shadow:0 10px 30px #00000012}.panel-head{display:flex;align-items:center;justify-content:space-between;margin:0 0 14px}.panel-head h2{margin:0;font-size:13px;font-weight:650;letter-spacing:.015em}.panel-head .hint{font-size:10px;color:#849189}.section-label{font-size:10px;text-transform:uppercase;letter-spacing:.12em;color:#87958c;font-weight:700;margin:19px 0 9px}.section-label:first-child{margin-top:0}.quick-list{display:grid;gap:7px}.quick-link{height:42px;border:1px solid #ffffff12;background:#ffffff07;border-radius:9px;display:flex;align-items:center;gap:10px;padding:0 11px;color:#e8ede8;text-decoration:none;font-size:12px;font-weight:550;transition:.15s}.quick-link:hover{background:#ffffff11;transform:translateY(-1px)}.quick-link .mini{height:25px;width:25px;border-radius:7px;background:#a4ce8617;color:var(--green);display:grid;place-items:center;font-size:12px}.clock-box{margin-top:auto;padding:24px 5px 8px}.clock-time{font-size:43px;letter-spacing:-.06em;font-weight:650;color:#f4f6f0;line-height:1}.clock-date{margin-top:9px;color:var(--muted);font-size:13px}.clock-caption{font-size:10px;letter-spacing:.13em;text-transform:uppercase;color:#7e8b82;margin-top:17px}.btn-grid{display:grid;grid-template-columns:1fr 1fr;gap:9px}.action{min-height:51px;border:1px solid #ffffff17;border-radius:10px;padding:10px 12px;display:flex;align-items:center;gap:10px;text-decoration:none;color:#f5f7f3;background:#ffffff08;font-size:13px;font-weight:600;transition:transform .15s,filter .15s,background .15s}.action:hover{transform:translateY(-2px);filter:brightness(1.12);background:#ffffff13}.action .ico{font-size:16px;width:24px;text-align:center}.action.blue .ico{color:var(--blue)}.action.red .ico{color:var(--red)}.action.green .ico{color:var(--green)}.action.purple .ico{color:var(--purple)}.action.teal .ico{color:var(--teal)}.action.orange .ico{color:#f1b96d}.daily-panel .panel-head{margin-bottom:17px}.daily-groups{display:grid;gap:13px}.group{border-top:1px solid var(--line);padding-top:13px}.group:first-child{border-top:0;padding-top:0}.group-title{font-size:10px;color:#86948a;letter-spacing:.11em;text-transform:uppercase;margin:0 0 9px}.footnote{display:flex;align-items:center;justify-content:space-between;color:#718078;font-size:10px;padding:18px 3px 0}.status{display:inline-flex;align-items:center;gap:7px}.status:before{content:"";width:7px;height:7px;border-radius:50%;background:#8bd28d;box-shadow:0 0 10px #8bd28d80}
        @media(max-width:1120px){.dashboard{grid-template-columns:minmax(210px,.8fr) minmax(360px,1.2fr)}}
        @media(max-width:700px){.shell{padding:0 16px 22px}.topbar{height:59px;gap:12px}.brand{font-size:12px;letter-spacing:.1em}.nav{display:none}.sector{display:none}.page-head{padding:24px 0 19px;align-items:flex-start;gap:13px;flex-direction:column}.page-head h1{font-size:25px}.dashboard{grid-template-columns:1fr}.clock-box{padding:21px 5px}.clock-time{font-size:38px}.panel{padding:15px}.footnote{gap:9px;align-items:flex-start;flex-direction:column}}
        @media(min-width:1450px){.dashboard{grid-template-columns:minmax(250px,.9fr) minmax(500px,1.5fr)}}
        .sale-overlay{position:fixed;inset:68px 0 0 248px;z-index:50;background:#050907d9;backdrop-filter:blur(8px);display:none;align-items:center;justify-content:center;padding:20px}.sale-overlay.open{display:flex}.sale-dialog{width:min(1440px,100%);height:min(920px,calc(100vh - 108px));display:flex;flex-direction:column;overflow:hidden;border:1px solid #ffffff28;border-radius:16px;background:#101714;box-shadow:0 30px 100px #000b}.sale-dialog-head{height:48px;flex:none;display:flex;align-items:center;padding:0 14px 0 18px;border-bottom:1px solid #ffffff18}.sale-dialog-title{font-size:12px;font-weight:650;color:#ecf1ec}.sale-dialog-title span{color:#8e9a90;font-weight:450;margin-left:8px}.sale-close{margin-left:auto;width:31px;height:31px;border:1px solid #ffffff20;border-radius:8px;background:#ffffff08;color:#e8eee8;font-size:20px;line-height:1;cursor:pointer}.sale-close:hover{background:#f0847920;border-color:#f0847960;color:#ffb2a9}.sale-frame{border:0;width:100%;height:calc(100% - 48px);background:#101714}.overlay-open{overflow:hidden}
        .shell{max-width:none;margin:0 0 0 248px;padding:0 30px 34px}.shell>.topbar{position:sticky;top:0;z-index:45;background:#101714}.dashboard{grid-template-columns:minmax(0,1fr)}.sidebar{position:fixed;inset:0 auto 0 0;width:248px;z-index:30;background:#0c1030;border-right:1px solid #ffffff18;display:flex;flex-direction:column;padding:18px 12px 14px;overflow-y:auto}.side-brand{height:48px;display:flex;align-items:center;gap:11px;padding:0 10px 15px;margin-bottom:12px;color:#f4f5ff;text-decoration:none;font-size:13px;letter-spacing:.13em;font-weight:750;border-bottom:1px solid #ffffff1b}.side-brand .brand-mark{width:31px;height:31px}.side-nav{display:grid;gap:4px}.side-nav a{min-height:43px;display:flex;align-items:center;gap:12px;padding:0 11px;border:1px solid transparent;border-radius:9px;color:#c1c5df;text-decoration:none;font-size:12px;font-weight:600;transition:background .15s,color .15s}.side-nav a:hover{background:#ffffff0b;color:#fff}.side-nav a.active{background:#262763;color:white;box-shadow:inset 0 0 0 1px #ffffff0d}.side-icon{width:20px;text-align:center;font-size:15px;color:#adb6e4}.side-nav a.active .side-icon{color:#fff}.side-divider{height:1px;background:#ffffff1c;margin:9px 3px}.side-caption{padding:8px 11px 5px;color:#737baf;font-size:9px;letter-spacing:.14em;text-transform:uppercase;font-weight:700}.side-clock{margin-top:auto;border-top:1px solid #ffffff1c;padding:17px 10px 4px}.side-clock .clock-time{font-size:27px;letter-spacing:-.05em;font-weight:700;color:#fff}.side-clock .clock-date{font-size:10px;line-height:1.5;color:#a5aac7;margin-top:6px}.side-clock .clock-caption{font-size:8px;letter-spacing:.11em;color:#757da9;margin-top:12px;text-transform:uppercase}.mobile-menu{display:none;width:36px;height:36px;border:1px solid var(--line);border-radius:9px;background:#ffffff08;color:#f1f4ef;font-size:17px}.sidebar-scrim{display:none}
        .side-group{display:grid;gap:3px}.side-parent{width:100%;min-height:43px;display:flex;align-items:center;gap:12px;padding:0 11px;border:1px solid transparent;border-radius:9px;background:transparent;color:#c1c5df;text-align:left;font:600 12px "Segoe UI","Nirmala UI",Arial,sans-serif;cursor:pointer}.side-parent:hover{background:#ffffff0b;color:#fff}.side-parent .side-icon{flex:none}.side-chevron{margin-left:auto;color:#8e98c7;font-size:11px;transition:transform .15s}.side-group.expanded .side-chevron{transform:rotate(90deg)}.side-children{display:none;gap:3px;padding:2px 0 4px 31px}.side-group.expanded .side-children{display:grid}.side-children a,.side-children .side-task{min-height:37px;padding:0 0 0 12px;font-size:11px;color:#aeb5d1}.side-children .side-task{border:0;background:transparent;text-align:left;font:600 11px "Segoe UI","Nirmala UI",Arial,sans-serif;cursor:pointer}.side-children a:before,.side-children .side-task:before{content:"";width:5px;height:5px;border-radius:50%;background:#7782bc;margin-right:3px}
        @media(max-width:1120px){.shell{margin-left:220px;padding-left:22px;padding-right:22px}.sidebar{width:220px}.sale-overlay{left:220px}}
        @media(max-width:700px){.shell{margin-left:0;padding:0 16px 22px}.sidebar{width:260px;max-width:85vw;transform:translateX(-100%);transition:transform .2s ease}.sidebar.open{transform:translateX(0)}.sidebar-scrim.open{display:block;position:fixed;inset:0;z-index:25;background:#05070c9e}.mobile-menu{display:block}.topbar{height:59px;gap:12px}.sale-overlay{inset:59px 0 0;padding:10px}.sale-dialog{height:calc(100vh - 79px);border-radius:12px}.nav{display:none}.sector{display:none}.page-head{padding:24px 0 19px;align-items:flex-start;gap:13px;flex-direction:column}.page-head h1{font-size:25px}.dashboard{grid-template-columns:1fr}.clock-box{padding:21px 5px}.clock-time{font-size:38px}.panel{padding:15px}.footnote{gap:9px;align-items:flex-start;flex-direction:column}}
    </style>
</head>
<body>
<aside class="sidebar" id="sidebar" aria-label="Main menu">
    <a class="side-brand" href="{{ route('dashboard') }}"><span class="brand-mark">⌁</span><span>BINBOOK ERP</span></a>
    <nav class="side-nav">
        <a class="active" href="{{ route('dashboard') }}"><span class="side-icon">⌂</span>Dashboard</a>
        <div class="side-divider"></div><div class="side-caption">Information</div>
        <a href="{{ route('products.index') }}"><span class="side-icon">▦</span>Product Information</a>
        <a href="{{ route('customers.index') }}"><span class="side-icon">♙</span>Client Information</a>
        <a href="{{ route('banks.index') }}"><span class="side-icon">▤</span>Bank Information</a>
        <a href="{{ route('general-information.index') }}"><span class="side-icon">⚙</span>General Information</a>
        <div class="side-group">
            <button class="side-parent" type="button" aria-expanded="false"><span class="side-icon">♧</span>Employee Information<span class="side-chevron">›</span></button>
            <div class="side-children"><a href="{{ route('employees.index') }}">Employee List</a><a href="{{ route('employee-departments.index') }}">Employee Department</a></div>
        </div>
        <a href="{{ route('drivers.index') }}"><span class="side-icon">➜</span>Driver Information</a>
        <div class="side-divider"></div>
        <div class="side-group">
            <button class="side-parent" type="button" aria-expanded="false"><span class="side-icon">⚙</span>Settings<span class="side-chevron">›</span></button>
            <div class="side-children"><button class="side-task" type="button" data-task="Godwon">Godwon</button></div>
        </div>
        <div class="side-group">
            <button class="side-parent" type="button" aria-expanded="false"><span class="side-icon">♙</span>User<span class="side-chevron">›</span></button>
            <div class="side-children">
                @if (auth()->user()->hasPermissionTo('users.view'))<a href="{{ route('users.index') }}">Users</a>@endif
                @if (auth()->user()->hasPermissionTo('roles.view'))<a href="{{ route('roles.index') }}">Role</a>@endif
                @if (auth()->user()->hasPermissionTo('permissions.view'))<a href="{{ route('permissions.index') }}">Permission</a>@endif
            </div>
        </div>
    </nav>
    <div class="side-clock"><div class="clock-time" id="clock">--:--</div><div class="clock-date" id="clock-date">Loading date…</div><div class="clock-caption">Local time · Bangladesh</div></div>
</aside>
<div class="sidebar-scrim" id="sidebar-scrim"></div>
<div class="shell">
    <header class="topbar">
        <button class="mobile-menu" id="mobile-menu" type="button" aria-label="Open menu">☰</button>
        <nav class="nav" aria-label="Main navigation"><a href="{{ route('dashboard') }}">Dashboard</a><a href="{{ route('dashboard.daily-entry') }}">Transactions</a></nav>
        <div class="top-actions"><button class="icon-btn" aria-label="Notifications">♧</button><div class="sector">Business unit <b>Rice Mill</b></div><span>{{ auth()->user()->name }}</span><form method="post" action="{{ route('logout') }}">@csrf<button class="icon-btn" type="submit" aria-label="Sign out">↪</button></form></div>
    </header>
    <main id="dashboard">
        <section class="page-head"><div><p class="eyebrow">Operations overview</p><h1>Welcome, {{ auth()->user()->name }}</h1><p>Your rice mill at a glance. Choose a task to get started.</p></div><div class="date-chip"><span>Today</span><b id="today-label">—</b></div></section>
        <section class="dashboard" aria-label="ERP dashboard">
            <div class="column">
                <section class="panel daily-panel" id="daily-entry"><div class="panel-head"><h2>Daily Entry</h2><span class="hint">TRANSACTIONS</span></div>
                    <div class="daily-groups">
                        <div class="group"><p class="group-title">Sales & purchasing</p><div class="btn-grid">
                            <a class="action blue" href="{{ route('sales.create') }}" data-open-sale><span class="ico">↗</span>Sell</a><a class="action red" href="{{ route('transactions.create', ['type' => 'purchase']) }}"><span class="ico">↙</span>Purchase</a>
                            <a class="action blue" href="{{ route('transactions.create', ['type' => 'sale_return']) }}"><span class="ico">↩</span>Sale Return</a><a class="action red" href="{{ route('transactions.create', ['type' => 'purchase_return']) }}"><span class="ico">↪</span>Purchase Return</a>
                        </div></div>
                        <div class="group"><p class="group-title">Cash & accounts</p><div class="btn-grid">
                            <a class="action green" href="{{ route('transactions.create', ['type' => 'general_income']) }}"><span class="ico">＋</span>General Income</a><a class="action red" href="{{ route('transactions.create', ['type' => 'general_expense']) }}"><span class="ico">−</span>General Expenses</a>
                            <a class="action green" href="{{ route('transactions.create', ['type' => 'collection']) }}"><span class="ico">↓</span>Collection</a><a class="action red" href="{{ route('transactions.create', ['type' => 'payment']) }}"><span class="ico">↑</span>Payment</a>
                            <a class="action blue" href="{{ route('transactions.create', ['type' => 'bank_withdrawal']) }}"><span class="ico">⇣</span>Bank Withdrawal</a><a class="action red" href="{{ route('transactions.create', ['type' => 'bank_deposit']) }}"><span class="ico">⇡</span>Bank Deposit</a>
                            <button class="action purple" type="button" data-task="Salary Process"><span class="ico">▤</span>Salary Process</button><button class="action orange" type="button" data-task="Transfer"><span class="ico">⇄</span>Transfer</button>
                        </div></div>
                    </div>
                </section>
            </div>
        </section>
        <footer class="footnote"><span class="status">All systems ready</span><span>BINBOOK · Rice Mill ERP</span></footer>
    </main>
</div>
<div class="sale-overlay" id="sale-overlay" aria-hidden="true">
    <section class="sale-dialog" role="dialog" aria-modal="true" aria-labelledby="sale-dialog-title">
        <header class="sale-dialog-head"><div class="sale-dialog-title" id="sale-dialog-title">New Sale <span>Sales &amp; billing</span></div><button class="sale-close" type="button" id="close-sale" aria-label="Close sale form">×</button></header>
        <iframe class="sale-frame" id="sale-frame" title="New sale form" data-src="{{ route('sales.create', ['embed' => 1]) }}"></iframe>
    </section>
</div>
<script>
    const formatTime = new Intl.DateTimeFormat('en-US', { timeZone: 'Asia/Dhaka', hour: '2-digit', minute: '2-digit', hour12: true });
    const formatDate = new Intl.DateTimeFormat('en-US', { timeZone: 'Asia/Dhaka', weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' });
    function updateClock(){const now=new Date();document.getElementById('clock').textContent=formatTime.format(now);document.getElementById('clock-date').textContent=formatDate.format(now);document.getElementById('today-label').textContent=formatDate.format(now)}
    updateClock();setInterval(updateClock,15000);
    document.querySelectorAll('.side-parent').forEach(button=>button.addEventListener('click',()=>{const group=button.closest('.side-group');const expanded=group.classList.toggle('expanded');button.setAttribute('aria-expanded',String(expanded))}));
    const sidebar=document.getElementById('sidebar');const sidebarScrim=document.getElementById('sidebar-scrim');
    function toggleSidebar(open){sidebar.classList.toggle('open',open);sidebarScrim.classList.toggle('open',open);document.body.classList.toggle('overlay-open',open)}
    document.getElementById('mobile-menu').addEventListener('click',()=>toggleSidebar(!sidebar.classList.contains('open')));sidebarScrim.addEventListener('click',()=>toggleSidebar(false));
    document.querySelector('.side-nav a.active').addEventListener('click',()=>toggleSidebar(false));
    const saleOverlay=document.getElementById('sale-overlay');const saleFrame=document.getElementById('sale-frame');
    function openSale(event){event.preventDefault();if(saleFrame.dataset.loaded!=='true'){saleFrame.src=saleFrame.dataset.src;saleFrame.dataset.loaded='true'}saleOverlay.classList.add('open');saleOverlay.setAttribute('aria-hidden','false');document.body.classList.add('overlay-open');document.getElementById('close-sale').focus()}
    function closeSale(){saleOverlay.classList.remove('open');saleOverlay.setAttribute('aria-hidden','true');document.body.classList.remove('overlay-open');document.querySelector('[data-open-sale]').focus()}
    document.querySelector('[data-open-sale]').addEventListener('click',openSale);document.getElementById('close-sale').addEventListener('click',closeSale);
    saleOverlay.addEventListener('click',event=>{if(event.target===saleOverlay)closeSale()});document.addEventListener('keydown',event=>{if(event.key==='Escape'&&saleOverlay.classList.contains('open'))closeSale()});
    document.querySelectorAll('[data-task]').forEach(button=>button.addEventListener('click',()=>{const toast=document.getElementById('notice')||Object.assign(document.body.appendChild(document.createElement('div')),{id:'notice'});toast.textContent=`${button.dataset.task} · module setup coming next`;toast.style.cssText='position:fixed;right:22px;bottom:22px;background:#25372c;border:1px solid #a4ce8660;color:#f5f7f3;padding:13px 17px;border-radius:10px;font:500 13px Segoe UI,Arial,sans-serif;box-shadow:0 12px 30px #0008;z-index:10';clearTimeout(window.noticeTimer);window.noticeTimer=setTimeout(()=>toast.remove(),2600)}));
if(window.location.pathname==='/dashboard/daily-entry'){document.getElementById('daily-entry')?.scrollIntoView()}
</script>
</body>
</html>
