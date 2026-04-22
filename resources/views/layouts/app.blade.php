<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Student Analytics LMS')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    {{-- Chart.js for dashboard charts --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>

    <style>
        /* ─── Variables ──────────────────────────────────────────────────── */
        :root {
            --navy:         #0B1F3A;
            --navy-light:   #122848;
            --navy-hover:   #1a3a5c;
            --gold:         #C9922A;
            --gold-light:   #E8B048;
            --gold-pale:    #FDF3E3;
            --white:        #FFFFFF;
            --grey-50:      #F9FAFB;
            --grey-100:     #F3F4F6;
            --grey-200:     #E5E7EB;
            --grey-300:     #D1D5DB;
            --grey-400:     #9CA3AF;
            --grey-500:     #6B7280;
            --grey-700:     #374151;
            --grey-900:     #111827;
            --danger:       #DC2626;
            --danger-pale:  #FEF2F2;
            --success:      #16A34A;
            --success-pale: #F0FDF4;
            --warning:      #D97706;
            --warning-pale: #FFFBEB;
            --info:         #2563EB;
            --info-pale:    #EFF6FF;
            --sidebar-w:    260px;
            --topbar-h:     60px;
            --brand-h:      88px;  /* approx height of .sidebar-brand */
            --footer-h:     104px; /* approx height of .sidebar-footer */
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--grey-100);
            color: var(--grey-900);
            min-height: 100vh;
            display: flex;
        }

        /* ─── Sidebar ────────────────────────────────────────────────────── */
        .sidebar {
            width: var(--sidebar-w);
            height: 100vh;            /* FIX: exact viewport height, not min */
            background: var(--navy);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            transition: transform 0.3s ease;
            overflow: hidden;         /* clip the kente pattern pseudo-element */
        }

        /* Kente pattern */
        .sidebar::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                repeating-linear-gradient(45deg, transparent, transparent 24px, rgba(201,146,42,0.04) 24px, rgba(201,146,42,0.04) 25px),
                repeating-linear-gradient(-45deg, transparent, transparent 24px, rgba(201,146,42,0.04) 24px, rgba(201,146,42,0.04) 25px);
            pointer-events: none;
        }

        /* Gold top bar */
        .sidebar::after {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 3px;
            background: linear-gradient(to right, var(--gold), var(--gold-light));
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            position: relative; z-index: 1;
            flex-shrink: 0;           /* FIX: never compress the brand area */
        }

        .sidebar-brand-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--gold), var(--gold-light));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 0.75rem;
        }

        .sidebar-brand-icon svg { width: 22px; height: 22px; fill: var(--navy); }

        .sidebar-brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 1rem; font-weight: 700;
            color: var(--white); line-height: 1.3;
        }

        .sidebar-brand-sub {
            font-size: 0.68rem; color: var(--gold-light);
            letter-spacing: 0.08em; text-transform: uppercase;
            margin-top: 0.2rem;
        }

        /* Nav sections — KEY FIX: flex: 1 + overflow-y: auto makes it scroll */
        .sidebar-nav {
            flex: 1;                  /* FIX: take all remaining height */
            overflow-y: auto;         /* FIX: scroll when content overflows */
            overflow-x: hidden;
            padding: 1rem 0;
            position: relative; z-index: 1;

            /* Thin custom scrollbar so it doesn't look clunky */
            scrollbar-width: thin;
            scrollbar-color: rgba(201,146,42,0.3) transparent;
        }

        .sidebar-nav::-webkit-scrollbar { width: 4px; }
        .sidebar-nav::-webkit-scrollbar-track { background: transparent; }
        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(201,146,42,0.3);
            border-radius: 999px;
        }

        .nav-section-label {
            font-size: 0.62rem; font-weight: 600;
            color: rgba(255,255,255,0.3);
            letter-spacing: 0.12em; text-transform: uppercase;
            padding: 0.75rem 1.25rem 0.35rem;
        }

        .nav-item {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.625rem 1.25rem;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            font-size: 0.85rem; font-weight: 400;
            border-left: 3px solid transparent;
            transition: all 0.15s ease;
            position: relative;
        }

        .nav-item:hover {
            color: var(--white);
            background: rgba(255,255,255,0.05);
        }

        .nav-item.active {
            color: var(--white);
            background: rgba(201,146,42,0.12);
            border-left-color: var(--gold);
            font-weight: 500;
        }

        .nav-item svg {
            width: 17px; height: 17px;
            flex-shrink: 0; opacity: 0.7;
        }

        .nav-item.active svg, .nav-item:hover svg { opacity: 1; }

        .nav-badge {
            margin-left: auto;
            background: var(--danger);
            color: white; font-size: 0.65rem;
            font-weight: 600; padding: 0.1rem 0.4rem;
            border-radius: 999px; min-width: 18px;
            text-align: center;
        }

        /* Sidebar footer */
        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,0.06);
            position: relative; z-index: 1;
            flex-shrink: 0;           /* FIX: never compress the footer */
        }

        .sidebar-user {
            display: flex; align-items: center; gap: 0.75rem;
        }

        .sidebar-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: linear-gradient(135deg, var(--gold), var(--gold-light));
            display: flex; align-items: center; justify-content: center;
            font-size: 0.75rem; font-weight: 600; color: var(--navy);
            flex-shrink: 0;
        }

        .sidebar-user-name {
            font-size: 0.82rem; font-weight: 500; color: var(--white);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }

        .sidebar-user-role {
            font-size: 0.7rem; color: var(--gold-light);
            letter-spacing: 0.04em;
        }

        .sidebar-logout {
            display: flex; align-items: center; gap: 0.5rem;
            margin-top: 0.75rem; padding: 0.5rem 0;
            color: rgba(255,255,255,0.4);
            text-decoration: none; font-size: 0.8rem;
            transition: color 0.15s;
            background: none; border: none; cursor: pointer;
            width: 100%;
        }

        .sidebar-logout:hover { color: var(--danger); }
        .sidebar-logout svg { width: 15px; height: 15px; }

        /* ─── Main Content ───────────────────────────────────────────────── */
        .main-wrapper {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Top navbar */
        .topbar {
            height: var(--topbar-h);
            background: var(--white);
            border-bottom: 1px solid var(--grey-200);
            display: flex; align-items: center;
            padding: 0 1.75rem;
            justify-content: space-between;
            position: sticky; top: 0; z-index: 50;
        }

        .topbar-left { display: flex; align-items: center; gap: 1rem; }

        .topbar-page-title {
            font-size: 0.95rem; font-weight: 600;
            color: var(--grey-900);
        }

        .topbar-breadcrumb {
            font-size: 0.8rem; color: var(--grey-400);
        }

        .topbar-right { display: flex; align-items: center; gap: 0.75rem; }

        /* Notification bell */
        .topbar-bell {
            position: relative;
            width: 36px; height: 36px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; color: var(--grey-500);
            background: none; border: none;
            transition: background 0.15s;
        }

        .topbar-bell:hover { background: var(--grey-100); }
        .topbar-bell svg { width: 18px; height: 18px; }

        .bell-dot {
            position: absolute; top: 7px; right: 7px;
            width: 8px; height: 8px; border-radius: 50%;
            background: var(--danger);
            border: 2px solid var(--white);
        }

        /* Divider */
        .topbar-divider {
            width: 1px; height: 24px;
            background: var(--grey-200);
        }

        /* Academic year badge */
        .academic-year-badge {
            font-size: 0.72rem; font-weight: 500;
            color: var(--gold);
            background: var(--gold-pale);
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
            border: 1px solid rgba(201,146,42,0.2);
        }

        /* ─── Avatar Dropdown ────────────────────────────────────────────── */
        .topbar-avatar-wrap {
            position: relative;
        }

        .topbar-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: linear-gradient(135deg, var(--gold), var(--gold-light));
            display: flex; align-items: center; justify-content: center;
            font-size: 0.72rem; font-weight: 600; color: var(--navy);
            cursor: pointer;
            border: 2px solid transparent;
            transition: border-color 0.15s, box-shadow 0.15s;
            user-select: none;
        }

        .topbar-avatar:hover,
        .topbar-avatar-wrap.open .topbar-avatar {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(201,146,42,0.15);
        }

        .avatar-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 220px;
            background: var(--white);
            border: 1px solid var(--grey-200);
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.10), 0 2px 8px rgba(0,0,0,0.06);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-6px) scale(0.97);
            transform-origin: top right;
            transition: opacity 0.18s ease, transform 0.18s ease, visibility 0.18s;
            z-index: 200;
            overflow: hidden;
        }

        .topbar-avatar-wrap.open .avatar-dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
        }

        /* Small caret/arrow on dropdown */
        .avatar-dropdown::before {
            content: '';
            position: absolute;
            top: -5px; right: 10px;
            width: 10px; height: 10px;
            background: var(--white);
            border-left: 1px solid var(--grey-200);
            border-top: 1px solid var(--grey-200);
            transform: rotate(45deg);
        }

        .avatar-dropdown-header {
            padding: 0.9rem 1rem 0.75rem;
            border-bottom: 1px solid var(--grey-100);
            display: flex; align-items: center; gap: 0.65rem;
        }

        .avatar-dropdown-avatar {
            width: 38px; height: 38px; border-radius: 50%;
            background: linear-gradient(135deg, var(--gold), var(--gold-light));
            display: flex; align-items: center; justify-content: center;
            font-size: 0.78rem; font-weight: 700; color: var(--navy);
            flex-shrink: 0;
        }

        .avatar-dropdown-name {
            font-size: 0.85rem; font-weight: 600;
            color: var(--grey-900);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }

        .avatar-dropdown-role {
            font-size: 0.72rem; color: var(--grey-400);
            margin-top: 0.1rem;
        }

        .avatar-dropdown-body {
            padding: 0.4rem 0;
        }

        .avatar-dropdown-item {
            display: flex; align-items: center; gap: 0.6rem;
            padding: 0.55rem 1rem;
            font-size: 0.82rem; color: var(--grey-700);
            text-decoration: none;
            transition: background 0.12s;
            cursor: pointer;
            background: none; border: none;
            width: 100%; text-align: left;
        }

        .avatar-dropdown-item:hover {
            background: var(--grey-50);
            color: var(--grey-900);
        }

        .avatar-dropdown-item svg {
            width: 15px; height: 15px;
            color: var(--grey-400);
            flex-shrink: 0;
        }

        .avatar-dropdown-item:hover svg {
            color: var(--grey-600);
        }

        .avatar-dropdown-divider {
            height: 1px;
            background: var(--grey-100);
            margin: 0.3rem 0;
        }

        .avatar-dropdown-item.logout-item {
            color: var(--danger);
        }

        .avatar-dropdown-item.logout-item svg {
            color: var(--danger);
        }

        .avatar-dropdown-item.logout-item:hover {
            background: var(--danger-pale);
        }

        /* ─── Content Area ───────────────────────────────────────────────── */
        .content-area {
            padding: 1.75rem;
            flex: 1;
        }

        /* Page header */
        .page-header {
            margin-bottom: 1.75rem;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem; font-weight: 700;
            color: var(--navy); line-height: 1.2;
        }

        .page-subtitle {
            font-size: 0.85rem; color: var(--grey-500);
            margin-top: 0.3rem;
        }

        /* ─── Stat Cards ─────────────────────────────────────────────────── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.75rem;
        }

        .stat-card {
            background: var(--white);
            border-radius: 12px;
            padding: 1.25rem;
            border: 1px solid var(--grey-200);
            position: relative; overflow: hidden;
            transition: box-shadow 0.2s, transform 0.2s;
        }

        .stat-card:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.07);
            transform: translateY(-1px);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 4px; height: 100%;
        }

        .stat-card.accent-gold::before   { background: var(--gold); }
        .stat-card.accent-success::before { background: var(--success); }
        .stat-card.accent-danger::before  { background: var(--danger); }
        .stat-card.accent-info::before    { background: var(--info); }
        .stat-card.accent-warning::before { background: var(--warning); }

        .stat-icon {
            width: 40px; height: 40px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 0.9rem;
        }

        .stat-icon svg { width: 20px; height: 20px; }

        .stat-icon.icon-gold    { background: var(--gold-pale);    color: var(--gold); }
        .stat-icon.icon-success { background: var(--success-pale); color: var(--success); }
        .stat-icon.icon-danger  { background: var(--danger-pale);  color: var(--danger); }
        .stat-icon.icon-info    { background: var(--info-pale);    color: var(--info); }
        .stat-icon.icon-warning { background: var(--warning-pale); color: var(--warning); }

        .stat-value {
            font-size: 1.9rem; font-weight: 700;
            color: var(--navy); line-height: 1;
            margin-bottom: 0.3rem;
            font-variant-numeric: tabular-nums;
        }

        .stat-label {
            font-size: 0.78rem; color: var(--grey-500); font-weight: 400;
        }

        .stat-change {
            margin-top: 0.5rem;
            font-size: 0.75rem; font-weight: 500;
            display: flex; align-items: center; gap: 0.25rem;
        }

        .stat-change.up   { color: var(--success); }
        .stat-change.down { color: var(--danger); }

        /* ─── Cards ──────────────────────────────────────────────────────── */
        .card {
            background: var(--white);
            border-radius: 12px;
            border: 1px solid var(--grey-200);
            overflow: hidden;
        }

        .card-header {
            padding: 1.1rem 1.25rem;
            border-bottom: 1px solid var(--grey-100);
            display: flex; align-items: center; justify-content: space-between;
        }

        .card-title {
            font-size: 0.9rem; font-weight: 600;
            color: var(--navy);
        }

        .card-subtitle {
            font-size: 0.75rem; color: var(--grey-400);
            margin-top: 0.15rem;
        }

        .card-body { padding: 1.25rem; }

        .card-link {
            font-size: 0.78rem; font-weight: 500;
            color: var(--gold); text-decoration: none;
        }

        .card-link:hover { text-decoration: underline; }

        /* ─── Grid layouts ───────────────────────────────────────────────── */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
        .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.25rem; }
        .grid-2-1 { display: grid; grid-template-columns: 2fr 1fr; gap: 1.25rem; }
        .grid-1-2 { display: grid; grid-template-columns: 1fr 2fr; gap: 1.25rem; }

        /* ─── Tables ─────────────────────────────────────────────────────── */
        .data-table { width: 100%; border-collapse: collapse; }

        .data-table th {
            padding: 0.65rem 1rem;
            text-align: left;
            font-size: 0.72rem; font-weight: 600;
            color: var(--grey-500);
            letter-spacing: 0.05em; text-transform: uppercase;
            background: var(--grey-50);
            border-bottom: 1px solid var(--grey-200);
        }

        .data-table td {
            padding: 0.75rem 1rem;
            font-size: 0.83rem; color: var(--grey-700);
            border-bottom: 1px solid var(--grey-100);
            vertical-align: middle;
        }

        .data-table tr:last-child td { border-bottom: none; }
        .data-table tr:hover td { background: var(--grey-50); }

        /* ─── Badges ─────────────────────────────────────────────────────── */
        .badge {
            display: inline-flex; align-items: center; gap: 0.3rem;
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            font-size: 0.72rem; font-weight: 600;
            letter-spacing: 0.02em;
        }

        .badge-dot { width: 5px; height: 5px; border-radius: 50%; }

        .badge-success { background: var(--success-pale); color: var(--success); }
        .badge-danger  { background: var(--danger-pale);  color: var(--danger); }
        .badge-warning { background: var(--warning-pale); color: var(--warning); }
        .badge-info    { background: var(--info-pale);    color: var(--info); }
        .badge-gold    { background: var(--gold-pale);    color: var(--gold); }
        .badge-grey    { background: var(--grey-100);     color: var(--grey-500); }

        /* ─── Traffic light ──────────────────────────────────────────────── */
        .traffic-light {
            display: inline-flex; align-items: center; gap: 0.4rem;
            font-size: 0.78rem; font-weight: 600;
        }

        .tl-dot { width: 10px; height: 10px; border-radius: 50%; }

        .tl-green .tl-dot  { background: var(--success); }
        .tl-amber .tl-dot  { background: var(--warning); }
        .tl-red .tl-dot    { background: var(--danger); }
        .tl-green { color: var(--success); }
        .tl-amber { color: var(--warning); }
        .tl-red   { color: var(--danger); }

        /* ─── Risk bar ───────────────────────────────────────────────────── */
        .risk-bar {
            display: flex; gap: 0.25rem;
            align-items: center; height: 6px;
        }

        .risk-segment {
            flex: 1; height: 100%; border-radius: 999px;
            background: var(--grey-200);
        }

        .risk-segment.filled-low    { background: var(--success); }
        .risk-segment.filled-medium { background: var(--warning); }
        .risk-segment.filled-high   { background: var(--danger); }

        /* ─── Avatar stack ───────────────────────────────────────────────── */
        .avatar {
            width: 32px; height: 32px; border-radius: 50%;
            background: linear-gradient(135deg, var(--navy), var(--navy-hover));
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 0.68rem; font-weight: 600; color: var(--white);
            flex-shrink: 0;
        }

        .avatar-gold {
            background: linear-gradient(135deg, var(--gold), var(--gold-light));
            color: var(--navy);
        }

        /* ─── Progress bar ───────────────────────────────────────────────── */
        .progress-bar {
            height: 6px; background: var(--grey-200);
            border-radius: 999px; overflow: hidden;
        }

        .progress-fill {
            height: 100%; border-radius: 999px;
            background: linear-gradient(to right, var(--gold), var(--gold-light));
            transition: width 0.6s ease;
        }

        .progress-fill.fill-success { background: var(--success); }
        .progress-fill.fill-danger  { background: var(--danger); }
        .progress-fill.fill-info    { background: var(--info); }

        /* ─── Animations ─────────────────────────────────────────────────── */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .animate-in { animation: fadeInUp 0.4s ease both; }
        .delay-1 { animation-delay: 0.05s; }
        .delay-2 { animation-delay: 0.1s; }
        .delay-3 { animation-delay: 0.15s; }
        .delay-4 { animation-delay: 0.2s; }

        /* ─── Responsive ─────────────────────────────────────────────────── */
        @media (max-width: 1024px) {
            .grid-2-1, .grid-1-2 { grid-template-columns: 1fr; }
            .grid-3 { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .grid-2, .grid-3 { grid-template-columns: 1fr; }
            .content-area { padding: 1.25rem; }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- ─── Sidebar ──────────────────────────────────────────────────────────── --}}
<aside class="sidebar" id="sidebar">

    <div class="sidebar-brand">
        <div class="sidebar-brand-icon">
            <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
        </div>
        <div class="sidebar-brand-name">Analytics LMS</div>
        <div class="sidebar-brand-sub">Ghanaian Higher Education</div>
    </div>

    {{-- sidebar-nav is flex:1 + overflow-y:auto — scrolls independently --}}
    <nav class="sidebar-nav">
        @yield('sidebar-nav')
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-avatar">
                {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 2)) }}
            </div>
            <div style="overflow:hidden;">
                <div class="sidebar-user-name">{{ Auth::user()->name ?? 'User' }}</div>
                <div class="sidebar-user-role">{{ Auth::user()->role_name ?? '' }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-logout">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                Sign out
            </button>
        </form>
    </div>
</aside>

{{-- ─── Main Wrapper ─────────────────────────────────────────────────────── --}}
<div class="main-wrapper">

    {{-- Topbar --}}
    <header class="topbar">
        <div class="topbar-left">
            <span class="topbar-page-title">@yield('page-title', 'Dashboard')</span>
        </div>
        <div class="topbar-right">
            <span class="academic-year-badge">2023/2024</span>
            <div class="topbar-divider"></div>

            {{-- Notification bell --}}
            <button class="topbar-bell" aria-label="Notifications">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                </svg>
                <span class="bell-dot"></span>
            </button>

            {{-- Avatar with dropdown --}}
            <div class="topbar-avatar-wrap" id="avatarWrap">
                <div class="topbar-avatar" id="avatarBtn" role="button" aria-haspopup="true" aria-expanded="false" tabindex="0">
                    {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 2)) }}
                </div>

                <div class="avatar-dropdown" id="avatarDropdown" role="menu">
                    {{-- User info header --}}
                    <div class="avatar-dropdown-header">
                        <div class="avatar-dropdown-avatar">
                            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 2)) }}
                        </div>
                        <div style="overflow:hidden;">
                            <div class="avatar-dropdown-name">{{ Auth::user()->name ?? 'User' }}</div>
                            <div class="avatar-dropdown-role">{{ Auth::user()->role_name ?? 'Administrator' }}</div>
                        </div>
                    </div>

                    {{-- Menu items --}}
                    <div class="avatar-dropdown-body">
                        <a href="#" class="avatar-dropdown-item" role="menuitem">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 1 0-16 0"/>
                            </svg>
                            My Profile
                        </a>
                        <a href="#" class="avatar-dropdown-item" role="menuitem">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="3"/>
                                <path d="M19.07 4.93l-1.41 1.41M4.93 4.93l1.41 1.41M12 2v2M12 20v2M4.93 19.07l1.41-1.41M19.07 19.07l-1.41-1.41M2 12h2M20 12h2"/>
                            </svg>
                            Settings
                        </a>

                        <div class="avatar-dropdown-divider"></div>

                        {{-- Logout via POST form --}}
                        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                            @csrf
                            <button type="submit" class="avatar-dropdown-item logout-item" role="menuitem">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                    <polyline points="16 17 21 12 16 7"/>
                                    <line x1="21" y1="12" x2="9" y2="12"/>
                                </svg>
                                Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            {{-- /Avatar dropdown --}}

        </div>
    </header>

    {{-- Page content --}}
    <main class="content-area">

        {{-- Flash messages --}}
        @if(session('success'))
            <div style="background:var(--success-pale);border:1px solid #BBF7D0;color:var(--success);padding:0.75rem 1rem;border-radius:8px;font-size:0.85rem;font-weight:500;margin-bottom:1.25rem;display:flex;align-items:center;gap:0.5rem;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="background:var(--danger-pale);border:1px solid #FECACA;color:var(--danger);padding:0.75rem 1rem;border-radius:8px;font-size:0.85rem;font-weight:500;margin-bottom:1.25rem;display:flex;align-items:center;gap:0.5rem;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ─── Mobile sidebar toggle ─────────────────────────────────────────
    const sidebar = document.getElementById('sidebar');
    document.querySelectorAll('[data-sidebar-toggle]').forEach(btn => {
        btn.addEventListener('click', () => sidebar.classList.toggle('open'));
    });

    // ─── Avatar dropdown ───────────────────────────────────────────────
    const avatarWrap = document.getElementById('avatarWrap');
    const avatarBtn  = document.getElementById('avatarBtn');

    function openDropdown() {
        avatarWrap.classList.add('open');
        avatarBtn.setAttribute('aria-expanded', 'true');
    }

    function closeDropdown() {
        avatarWrap.classList.remove('open');
        avatarBtn.setAttribute('aria-expanded', 'false');
    }

    // Toggle on click
    avatarBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        avatarWrap.classList.contains('open') ? closeDropdown() : openDropdown();
    });

    // Keyboard: Enter / Space to toggle, Escape to close
    avatarBtn.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            avatarWrap.classList.contains('open') ? closeDropdown() : openDropdown();
        }
        if (e.key === 'Escape') closeDropdown();
    });

    // Close when clicking anywhere outside
    document.addEventListener('click', function (e) {
        if (!avatarWrap.contains(e.target)) closeDropdown();
    });

    // Close on Escape globally
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeDropdown();
    });
});
</script>

@stack('scripts')

</body>
</html>
