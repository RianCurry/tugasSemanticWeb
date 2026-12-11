<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PAO Semantic') — PAO Semantic</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #f1f5f9;
            --surface: #ffffff;
            --border: #e2e8f0;
            --border-strong: #cbd5e1;
            --text: #0f172a;
            --muted: #64748b;
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --success: #047857;
            --success-bg: #ecfdf5;
            --warning: #b45309;
            --warning-bg: #fffbeb;
            --danger: #b91c1c;
            --danger-bg: #fef2f2;
            --info: #0369a1;
            --info-bg: #f0f9ff;
            --radius: 12px;
            --shadow: 0 10px 30px rgb(15 23 42 / 6%);
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--bg);
            color: var(--text);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            line-height: 1.5;
        }
        a { color: var(--primary); text-decoration: none; }
        a:hover { text-decoration: underline; }
        h1, h2, h3 { line-height: 1.25; }
        .site-header {
            position: sticky;
            top: 0;
            z-index: 20;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .75rem 1.25rem;
            padding: .75rem 1.5rem;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: .55rem;
            font-weight: 700;
            color: var(--text);
            text-decoration: none;
        }
        .brand:hover { text-decoration: none; }
        .brand-mark {
            display: grid;
            place-items: center;
            width: 2rem;
            height: 2rem;
            border-radius: 9px;
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: #fff;
            font-size: .8rem;
            letter-spacing: .02em;
        }
        .primary-nav {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .15rem;
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .nav-link {
            display: inline-block;
            padding: .4rem .65rem;
            border-radius: 8px;
            color: var(--muted);
            font-size: .875rem;
            font-weight: 600;
        }
        .nav-link:hover { background: #f8fafc; color: var(--text); text-decoration: none; }
        .nav-link.is-active { background: #eff6ff; color: var(--primary-dark); }
        .user-menu {
            display: flex;
            align-items: center;
            gap: .75rem;
            margin-left: auto;
        }
        .user-name { font-size: .85rem; color: var(--muted); }
        .user-name strong { color: var(--text); }
        .container {
            width: 100%;
            max-width: 1120px;
            margin: 0 auto;
            padding: 2rem 1.5rem 3rem;
            flex: 1;
        }
        .page-header {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .page-title { margin: 0; font-size: 1.5rem; }
        .page-subtitle { margin: .35rem 0 0; color: var(--muted); font-size: .9rem; max-width: 65ch; }
        .grid { display: grid; gap: 1rem; }
        .grid-2 { grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); }
        .grid-3 { grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); }
        .grid-4 { grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        .card-header {
            display: flex;
            flex-wrap: wrap;
            align-items: baseline;
            justify-content: space-between;
            gap: .5rem;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border);
        }
        .card-title { margin: 0; font-size: 1rem; }
        .card-body { padding: 1.25rem; }
        .stat { text-align: left; }
        .stat-value { font-size: 1.9rem; font-weight: 700; letter-spacing: -.02em; }
        .stat-label { color: var(--muted); font-size: .8rem; text-transform: uppercase; letter-spacing: .05em; }
        .badge {
            display: inline-block;
            padding: .18rem .55rem;
            border-radius: 999px;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .02em;
            white-space: nowrap;
        }
        .badge-success { background: var(--success-bg); color: var(--success); border: 1px solid #a7f3d0; }
        .badge-warning { background: var(--warning-bg); color: var(--warning); border: 1px solid #fde68a; }
        .badge-danger { background: var(--danger-bg); color: var(--danger); border: 1px solid #fecaca; }
        .badge-info { background: var(--info-bg); color: var(--info); border: 1px solid #bae6fd; }
        .badge-muted { background: #f8fafc; color: var(--muted); border: 1px solid var(--border-strong); }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: .875rem; }
        thead th {
            text-align: left;
            padding: .65rem .9rem;
            background: #f8fafc;
            color: var(--muted);
            font-size: .72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
            white-space: nowrap;
        }
        tbody td { padding: .75rem .9rem; border-top: 1px solid var(--border); vertical-align: top; }
        tbody tr:hover { background: #f8fafc; }
        .muted { color: var(--muted); }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: .82rem; }
        .small { font-size: .82rem; }
        .alert {
            border-radius: 10px;
            padding: .75rem 1rem;
            margin-bottom: 1rem;
            font-size: .9rem;
            border: 1px solid transparent;
        }
        .alert-error { background: var(--danger-bg); color: var(--danger); border-color: #fecaca; }
        .alert-success { background: var(--success-bg); color: var(--success); border-color: #a7f3d0; }
        .alert-info { background: var(--info-bg); color: var(--info); border-color: #bae6fd; }
        .alert ul { margin: 0; padding-left: 1.1rem; }
        .field { margin-bottom: 1rem; }
        .field label { display: block; margin-bottom: .35rem; font-weight: 600; font-size: .875rem; }
        .field input, .field select {
            width: 100%;
            padding: .6rem .75rem;
            border: 1px solid var(--border-strong);
            border-radius: 8px;
            font-size: 1rem;
            background: #fff;
            color: var(--text);
        }
        .field input:focus, .field select:focus {
            outline: 2px solid var(--primary);
            outline-offset: 1px;
            border-color: var(--primary);
        }
        .help { margin: .3rem 0 0; color: var(--muted); font-size: .8rem; }
        .error { margin: .3rem 0 0; color: var(--danger); font-size: .8rem; }
        .form-actions { display: flex; flex-wrap: wrap; gap: .6rem; align-items: center; }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .4rem;
            padding: .55rem .95rem;
            border: 1px solid var(--border-strong);
            border-radius: 8px;
            background: #fff;
            color: var(--text);
            font: inherit;
            font-size: .875rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }
        .btn:hover { background: #f8fafc; text-decoration: none; }
        .btn-primary { background: var(--primary); border-color: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-danger { background: #fff; border-color: #fecaca; color: var(--danger); }
        .btn-danger:hover { background: var(--danger-bg); }
        .btn-ghost { background: transparent; border-color: transparent; color: var(--muted); }
        .btn:disabled { opacity: .65; cursor: progress; }
        .btn-sm { padding: .35rem .65rem; font-size: .8rem; }
        .pager {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            padding: .85rem 1.25rem;
            border-top: 1px solid var(--border);
            font-size: .85rem;
        }
        .pager a, .pager-disabled {
            padding: .35rem .7rem;
            border: 1px solid var(--border-strong);
            border-radius: 7px;
            font-weight: 600;
        }
        .pager-disabled { color: var(--muted); border-color: var(--border); background: #f8fafc; }
        .pager-info { color: var(--muted); }
        .kv { display: grid; grid-template-columns: minmax(140px, 220px) 1fr; gap: .45rem 1rem; margin: 0; }
        .kv dt { color: var(--muted); font-size: .8rem; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; }
        .kv dd { margin: 0; }
        .stack > * + * { margin-top: 1rem; }
        .inline { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; }
        .breadcrumb { margin-bottom: 1rem; font-size: .82rem; color: var(--muted); }
        .breadcrumb a { color: var(--muted); }
        .empty { padding: 1.5rem; text-align: center; color: var(--muted); }
        .site-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: .78rem;
            text-align: center;
        }
        .notice {
            border-left: 3px solid var(--primary);
            background: #eff6ff;
            padding: .75rem 1rem;
            border-radius: 0 8px 8px 0;
            font-size: .85rem;
            color: #1e3a8a;
        }
        @media (max-width: 720px) {
            .container { padding: 1.5rem 1rem 2.5rem; }
            .user-menu { width: 100%; justify-content: space-between; }
            .kv { grid-template-columns: 1fr; }
            .kv dd { margin-bottom: .5rem; }
        }
    </style>
    @stack('head')
</head>
<body>
<header class="site-header">
    <a class="brand" href="{{ route('dashboard') }}">
        <span class="brand-mark">PAO</span>
        <span>PAO Semantic</span>
    </a>

    @auth
        <nav aria-label="Navigasi utama">
            <ul class="primary-nav">
                <li><a class="nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a></li>
                @can('search-citizens')
                    <li><a class="nav-link {{ request()->routeIs('search.*', 'citizens.*') ? 'is-active' : '' }}" href="{{ route('search.index') }}">Pencarian</a></li>
                @endcan
                <li><a class="nav-link {{ request()->routeIs('sources.*') ? 'is-active' : '' }}" href="{{ route('sources.index') }}">Sumber Data</a></li>
                <li><a class="nav-link {{ request()->routeIs('status.*') ? 'is-active' : '' }}" href="{{ route('status.show') }}">Status</a></li>
                @can('access-admin')
                    <li><a class="nav-link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}" href="{{ route('admin.users.index') }}">Pengguna</a></li>
                @endcan
                @can('view-audit-logs')
                    <li><a class="nav-link {{ request()->routeIs('admin.audit-logs.*') ? 'is-active' : '' }}" href="{{ route('admin.audit-logs.index') }}">Audit Log</a></li>
                @endcan
                @can('view-ontology')
                    <li><a class="nav-link {{ request()->routeIs('admin.ontology.*') ? 'is-active' : '' }}" href="{{ route('admin.ontology.index') }}">Ontologi</a></li>
                @endcan
            </ul>
        </nav>

        <div class="user-menu">
            <a class="user-name" href="{{ route('account.show') }}">
                Masuk sebagai <strong>{{ auth()->user()->name }}</strong>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-ghost" type="submit">Keluar</button>
            </form>
        </div>
    @endauth
</header>

<main class="container">
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="site-footer">
    PAO Semantic · Sistem informasi administrasi kependudukan berbasis ontologi
</footer>
@stack('scripts')
</body>
</html>
