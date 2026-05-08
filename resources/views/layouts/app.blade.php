<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ফার্নিচার শপ') - যতিন্দ্র ফার্নিচার</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600&display=swap');

        :root {
            --primary: #2563eb;
            --primary-light: #eff6ff;
            --primary-dark: #1e40af;
            --success: #16a34a;
            --success-light: #f0fdf4;
            --danger: #dc2626;
            --danger-light: #fef2f2;
            --warning: #d97706;
            --warning-light: #fffbeb;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --sidebar-width: 220px;
            --header-height: 56px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Hind Siliguri', sans-serif;
            background: var(--gray-100);
            color: var(--gray-800);
            font-size: 14px;
            line-height: 1.6;
        }

        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: #fff;
            border-right: 1px solid var(--gray-200);
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto;
        }

        .sidebar-logo {
            padding: 16px;
            border-bottom: 1px solid var(--gray-200);
            flex-shrink: 0;
        }

        .sidebar-logo .shop-name {
            font-size: 15px;
            font-weight: 600;
            color: var(--gray-900);
        }

        .sidebar-logo .shop-subtitle {
            font-size: 11px;
            color: var(--gray-400);
            margin-top: 2px;
        }

        .nav-section-title {
            font-size: 10px;
            font-weight: 500;
            color: var(--gray-400);
            padding: 16px 16px 6px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 16px;
            color: var(--gray-600);
            text-decoration: none;
            font-size: 13.5px;
            transition: all 0.15s;
            border-left: 3px solid transparent;
        }

        .nav-item:hover {
            background: var(--gray-50);
            color: var(--gray-900);
        }

        .nav-item.active {
            background: var(--primary-light);
            color: var(--primary);
            border-left-color: var(--primary);
            font-weight: 500;
        }

        .nav-item svg {
            width: 16px; height: 16px;
            flex-shrink: 0;
            opacity: 0.75;
        }

        .nav-item.active svg { opacity: 1; }

        .header {
            position: fixed;
            top: 0; left: var(--sidebar-width); right: 0;
            height: var(--header-height);
            background: #fff;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            z-index: 50;
        }

        .header-title {
            font-size: 16px;
            font-weight: 500;
            color: var(--gray-900);
        }

        .date-badge {
            font-size: 12px;
            color: var(--gray-500);
            background: var(--gray-100);
            padding: 4px 10px;
            border-radius: 20px;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding-top: var(--header-height);
            min-height: 100vh;
        }

        .page-body { padding: 24px; }

        .card {
            background: #fff;
            border-radius: 10px;
            border: 1px solid var(--gray-200);
            overflow: hidden;
        }

        .card-header {
            padding: 14px 18px;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-title {
            font-size: 14px;
            font-weight: 500;
            color: var(--gray-800);
        }

        .card-body { padding: 18px; }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 14px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            padding: 16px;
        }

        .stat-label {
            font-size: 12px;
            color: var(--gray-500);
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 26px;
            font-weight: 600;
            color: var(--gray-900);
            line-height: 1;
        }

        .stat-sub {
            font-size: 11px;
            color: var(--gray-400);
            margin-top: 6px;
        }

        .stat-card.success .stat-value { color: var(--success); }
        .stat-card.danger  .stat-value { color: var(--danger); }
        .stat-card.primary .stat-value { color: var(--primary); }
        .stat-card.warning .stat-value { color: var(--warning); }

        .table-wrap { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; font-size: 13.5px; }

        thead th {
            text-align: left;
            padding: 10px 14px;
            font-size: 12px;
            font-weight: 500;
            color: var(--gray-500);
            background: var(--gray-50);
            border-bottom: 1px solid var(--gray-200);
            white-space: nowrap;
        }

        tbody td {
            padding: 11px 14px;
            border-bottom: 1px solid var(--gray-100);
            color: var(--gray-700);
        }

        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: var(--gray-50); }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 9px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 500;
        }

        .badge-success { background: var(--success-light); color: var(--success); }
        .badge-danger  { background: var(--danger-light);  color: var(--danger); }
        .badge-warning { background: var(--warning-light); color: var(--warning); }
        .badge-primary { background: var(--primary-light); color: var(--primary); }
        .badge-gray    { background: var(--gray-100);      color: var(--gray-600); }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 6px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.15s;
            text-decoration: none;
        }

        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-outline { background: #fff; color: var(--gray-700); border-color: var(--gray-300); }
        .btn-outline:hover { background: var(--gray-50); }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-success { background: var(--success); color: #fff; }
        .btn-success:hover { background: #15803d; }
        .btn-sm { padding: 4px 10px; font-size: 12px; }

        .form-group { margin-bottom: 16px; }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--gray-700);
            margin-bottom: 5px;
        }

        .form-control {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid var(--gray-300);
            border-radius: 6px;
            font-family: inherit;
            font-size: 13.5px;
            color: var(--gray-800);
            background: #fff;
            transition: border-color 0.15s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }

        .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 13.5px;
        }

        .alert-success { background: var(--success-light); color: var(--success); border: 1px solid #bbf7d0; }
        .alert-danger  { background: var(--danger-light);  color: var(--danger);  border: 1px solid #fecaca; }

        .text-right   { text-align: right; }
        .text-center  { text-align: center; }
        .font-medium  { font-weight: 500; }
        .text-success { color: var(--success); }
        .text-danger  { color: var(--danger); }
        .text-primary { color: var(--primary); }
        .text-muted   { color: var(--gray-400); }
        .mb-4  { margin-bottom: 16px; }
        .mb-6  { margin-bottom: 24px; }
        .flex  { display: flex; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-2 { gap: 8px; }
        .gap-3 { gap: 12px; }

        /* === MOBILE RESPONSIVE === */
@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
        z-index: 200;
    }

    .sidebar.open {
        transform: translateX(0);
    }

    .sidebar-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.5);
        z-index: 199;
    }

    .sidebar-overlay.open {
        display: block;
    }

    .header {
        left: 0;
        padding: 0 16px;
    }

    .main-content {
        margin-left: 0;
    }

    .page-body {
        padding: 16px;
    }

    .hamburger {
        display: flex !important;
    }

    .stat-grid {
        grid-template-columns: repeat(2, 1fr) !important;
    }

    .form-grid-2,
    .form-grid-3 {
        grid-template-columns: 1fr !important;
    }

    /* dashboard grid */
    div[style*="grid-template-columns:1fr 1fr"] {
        display: block !important;
    }

    div[style*="grid-template-columns:1fr 1fr"] > * {
        margin-bottom: 16px;
    }

    /* attendance, salary, customers grid */
    div[style*="grid-template-columns:340px"] {
        display: block !important;
    }

    div[style*="grid-template-columns:340px"] > * {
        margin-bottom: 16px;
    }

    /* orders, employees grid */
    div[style*="grid-template-columns:1fr 320px"],
    div[style*="grid-template-columns:1fr 340px"],
    div[style*="grid-template-columns:1fr 300px"] {
        display: block !important;
    }

    div[style*="grid-template-columns:1fr 320px"] > *,
    div[style*="grid-template-columns:1fr 340px"] > *,
    div[style*="grid-template-columns:1fr 300px"] > * {
        margin-bottom: 16px;
    }

    /* stat grid override */
    div[style*="grid-template-columns:repeat(3,1fr)"] {
        grid-template-columns: repeat(2, 1fr) !important;
    }

    /* table scroll */
    .table-wrap {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    table {
        min-width: 500px;
    }

    /* modal */
    #payModal > div {
        width: 95vw !important;
        padding: 16px !important;
    }

    /* buttons */
    .btn {
        padding: 6px 10px;
        font-size: 12px;
    }
}

@media (max-width: 480px) {
    .stat-grid {
        grid-template-columns: 1fr !important;
    }

    .stat-value {
        font-size: 20px;
    }
}

.hamburger {
    display: none;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    background: none;
    border: 1px solid var(--gray-200);
    border-radius: 6px;
    cursor: pointer;
    flex-direction: column;
    gap: 4px;
    padding: 8px;
}

.hamburger span {
    display: block;
    width: 18px;
    height: 2px;
    background: var(--gray-600);
    border-radius: 2px;
    transition: all 0.3s;
}

@media (max-width: 768px) {

    /* সব inline grid override */
    div[style*="grid-template-columns"] {
        display: block !important;
    }

    div[style*="grid-template-columns"] > * {
        margin-bottom: 16px;
        width: 100% !important;
    }

    /* max-width override */
    div[style*="max-width:600px"],
    div[style*="max-width:680px"],
    div[style*="max-width:500px"] {
        max-width: 100% !important;
    }

    /* table */
    .table-wrap {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    table {
        min-width: 500px;
    }

    /* card */
    .card {
        margin-bottom: 16px;
    }

    /* stat */
    .stat-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        display: grid !important;
    }

    .stat-value {
        font-size: 20px;
    }

    /* button */
    .btn {
        padding: 6px 10px;
        font-size: 12px;
    }

    /* form */
    .form-grid-2,
    .form-grid-3 {
        grid-template-columns: 1fr !important;
    }

    /* modal */
    #payModal > div {
        width: 95vw !important;
        padding: 16px !important;
        max-height: 90vh !important;
        overflow-y: auto !important;
    }

    /* flex wrap */
    .flex {
        flex-wrap: wrap;
    }

    /* page body */
    .page-body {
        padding: 12px !important;
    }

    /* header */
    .header {
        left: 0 !important;
        padding: 0 12px !important;
    }

    /* main */
    .main-content {
        margin-left: 0 !important;
    }

    /* sidebar */
    .sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
        z-index: 200;
    }

    .sidebar.open {
        transform: translateX(0);
    }
}

@media (max-width: 480px) {
    .stat-grid {
        grid-template-columns: 1fr !important;
    }
}

/* pagination */
.pagination {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
    padding: 0;
    margin: 0;
    list-style: none;
}

.pagination li a,
.pagination li span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 12px;
    border: 1px solid var(--gray-200);
    border-radius: 6px;
    font-size: 13px;
    color: var(--gray-600);
    text-decoration: none;
    background: #fff;
}

.pagination li.active span {
    background: var(--primary);
    color: #fff;
    border-color: var(--primary);
}

.pagination li.disabled span {
    color: var(--gray-300);
    cursor: not-allowed;
}
    </style>
    @stack('styles')
</head>
<body>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="shop-name">🪑 যতিন্দ্র ফার্নিচার</div>
        <div class="shop-subtitle">ম্যানেজমেন্ট সিস্টেম</div>
    </div>

    <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <svg viewBox="0 0 16 16" fill="currentColor"><rect x="1" y="1" width="6" height="6" rx="1"/><rect x="9" y="1" width="6" height="6" rx="1"/><rect x="1" y="9" width="6" height="6" rx="1"/><rect x="9" y="9" width="6" height="6" rx="1"/></svg>
        ড্যাশবোর্ড
    </a>

    <div class="nav-section-title">কর্মচারী</div>

    @if(auth()->user()->hasRole(['super_admin','admin']))
    <a href="{{ route('employees.index') }}" class="nav-item {{ request()->routeIs('employees.*') ? 'active' : '' }}">
        <svg viewBox="0 0 16 16" fill="currentColor"><circle cx="8" cy="5" r="3"/><path d="M2 13c0-3.3 2.7-6 6-6s6 2.7 6 6H2z"/></svg>
        কর্মচারী তালিকা
    </a>

    <a href="{{ route('attendance.index') }}" class="nav-item {{ request()->routeIs('attendance.*') ? 'active' : '' }}">
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="1" y="3" width="14" height="11" rx="1"/><path d="M5 3V1M11 3V1M1 7h14"/></svg>
        হাজিরা এন্ট্রি
    </a>

    <a href="{{ route('salary.index') }}" class="nav-item {{ request()->routeIs('salary.*') ? 'active' : '' }}">
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="4" width="12" height="9" rx="1"/><path d="M2 7h12M5 10.5h3"/></svg>
        বেতন পরিশোধ
    </a>

    <a href="{{ route('advance.index') }}" class="nav-item {{ request()->routeIs('advance.*') ? 'active' : '' }}">
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M8 2v4M8 10v4M2 8h4M10 8h4"/></svg>
        অগ্রিম / টিফিন
    </a>

    <a href="{{ route('employees.due-list') }}" class="nav-item {{ request()->routeIs('employees.due-list') ? 'active' : '' }}">
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 4h10M3 8h7M3 12h5"/></svg>
        বকেয়া তালিকা
    </a>

    <a href="{{ route('employee-ledger.index') }}" class="nav-item {{ request()->routeIs('employee-ledger.*') ? 'active' : '' }}">
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="1" width="12" height="14" rx="1"/><path d="M5 5h6M5 8h6M5 11h4"/></svg>
        কর্মচারী লেজার
    </a>
    @endif

    <div class="nav-section-title">বিক্রয়</div>

    <a href="{{ route('customers.index') }}" class="nav-item {{ request()->routeIs('customers.*') ? 'active' : '' }}">
        <svg viewBox="0 0 16 16" fill="currentColor"><circle cx="6" cy="5" r="2.5"/><path d="M1 13c0-2.8 2.2-5 5-5 .6 0 1.2.1 1.7.3"/><circle cx="11" cy="10" r="3"/></svg>
        কাস্টমার
    </a>

    <a href="{{ route('orders.index') }}" class="nav-item {{ request()->routeIs('orders.*') ? 'active' : '' }}">
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2" width="12" height="12" rx="1"/><path d="M5 8h6M5 11h4M5 5h3"/></svg>
        কাস্টম অর্ডার
    </a>

    <a href="{{ route('sales.index') }}" class="nav-item {{ request()->routeIs('sales.*') ? 'active' : '' }}">
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 4h12v9H2zM6 4V3a2 2 0 014 0v1"/></svg>
        রেডি বিক্রয়
    </a>

    <div class="nav-section-title">হিসাব</div>

    <a href="{{ route('expenses.index') }}" class="nav-item {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 12L6 8l3 3 5-7"/></svg>
        দোকান খরচ
    </a>

    <a href="{{ route('reports.daily') }}" class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="1" width="12" height="14" rx="1"/><path d="M5 5h6M5 8h6M5 11h4"/></svg>
        রিপোর্ট
    </a>

    @if(auth()->user()->isSuperAdmin())
    <div class="nav-section-title">সিস্টেম</div>
    <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="6" cy="5" r="2.5"/><path d="M1 13c0-2.8 2.2-5 5-5"/><path d="M11 9v4M9 11h4"/></svg>
        ব্যবহারকারী
    </a>
    @endif
</aside>

<header class="header">
    <div class="flex items-center gap-3">
        <button class="hamburger" onclick="toggleSidebar()" id="hamburgerBtn">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <div class="header-title">@yield('page-title', 'ড্যাশবোর্ড')</div>
    </div>
    <div class="flex items-center gap-2">
        <div class="date-badge">{{ \Carbon\Carbon::now()->locale('bn')->isoFormat('D MMMM, YYYY') }}</div>
        <div style="display:flex;align-items:center;gap:8px;padding:4px 10px;background:#f3f4f6;border-radius:20px;font-size:12px;color:#374151;">
            <span style="font-weight:500">{{ auth()->user()->name }}</span>
            <span style="background:{{ auth()->user()->isSuperAdmin() ? '#eff6ff' : (auth()->user()->isAdmin() ? '#fffbeb' : '#f3f4f6') }};color:{{ auth()->user()->isSuperAdmin() ? '#2563eb' : (auth()->user()->isAdmin() ? '#d97706' : '#4b5563') }};padding:1px 7px;border-radius:12px;font-size:11px;">{{ auth()->user()->roleLabel() }}</span>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin:0">
            @csrf
            <button type="submit" style="background:none;border:1px solid #e5e7eb;padding:4px 12px;border-radius:6px;font-family:inherit;font-size:12px;color:#6b7280;cursor:pointer;" onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background='none'">লগআউট</button>
        </form>
    </div>
</header>


<main class="main-content">
    <div class="page-body">
        @if(session('success'))
            <div class="alert alert-success">✓ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">✕ {{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</main>
<script>
function toggleSidebar() {
    const sidebar  = document.querySelector('.sidebar');
    const overlay  = document.getElementById('sidebarOverlay');
    sidebar.classList.toggle('open');
    overlay.classList.toggle('open');
}

// window resize এ sidebar ঠিক করো
window.addEventListener('resize', function() {
    if (window.innerWidth > 768) {
        document.querySelector('.sidebar').classList.remove('open');
        document.getElementById('sidebarOverlay').classList.remove('open');
    }
});
</script>
@stack('scripts')
</body>
</html>