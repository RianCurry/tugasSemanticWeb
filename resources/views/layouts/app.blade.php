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
            --bg: #f5f7fa;
            --surface: #ffffff;
            --surface-alt: #f8fafc;
            --border: #dbe3ee;
            --border-strong: #c5d1df;
            --text: #17212f;
            --muted: #5f6f82;
            --primary: #1f4b7a;
            --primary-dark: #163a60;
            --primary-soft: #eaf2fa;
            --success: #1f6a45;
            --success-bg: #edf8f2;
            --warning: #8a5a00;
            --warning-bg: #fff8e8;
            --danger: #a12b2b;
            --danger-bg: #fdf1f1;
            --info: #1f4b7a;
            --info-bg: #eff5fb;
            --radius: 12px;
            --radius-sm: 8px;
            --shadow: 0 1px 2px rgba(23,33,47,.04), 0 8px 24px rgba(23,33,47,.06);
            --focus: 0 0 0 3px rgba(31,75,122,.16);
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { margin:0; min-height:100vh; display:flex; flex-direction:column; background:var(--bg); color:var(--text); font-family: "Inter", "Segoe UI", Roboto, Arial, sans-serif; line-height:1.55; font-size:15px; }
        a { color:var(--primary); text-decoration:none; }
        a:hover { text-decoration:underline; }
        h1,h2,h3,h4 { line-height:1.25; margin:0; color:#122033; }
        p { margin:0; }
        .skip-link{position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;}
        .skip-link:focus{left:1rem;top:1rem;width:auto;height:auto;padding:.75rem 1rem;background:#fff;border:2px solid var(--primary);border-radius:8px;z-index:1000;}
        .site-header{position:sticky;top:0;z-index:30;background:rgba(255,255,255,.96);backdrop-filter:saturate(120%) blur(6px);border-bottom:1px solid var(--border);padding:.85rem 1.5rem;display:flex;align-items:center;gap:1rem;flex-wrap:wrap;}
        .brand{display:inline-flex;align-items:center;gap:.7rem;font-weight:700;color:var(--text);text-decoration:none;}
        .brand:hover{text-decoration:none;}
        .brand-mark{width:2.1rem;height:2.1rem;border-radius:10px;background:linear-gradient(180deg,#2a5f96,#1f4b7a);color:#fff;display:grid;place-items:center;font-size:.72rem;font-weight:800;letter-spacing:.04em;box-shadow:inset 0 1px 0 rgba(255,255,255,.25);}
        .brand-text{display:flex;flex-direction:column;line-height:1.1;}
        .brand-text small{font-size:.72rem;color:var(--muted);font-weight:600;letter-spacing:.02em;}
        .menu-toggle{display:none;margin-left:auto;border:1px solid var(--border-strong);background:#fff;border-radius:8px;padding:.55rem .8rem;font:inherit;font-weight:600;color:var(--text);cursor:pointer;}
        .menu-toggle:hover{background:var(--surface-alt);}
        .header-actions{margin-left:auto;display:flex;align-items:center;gap:.75rem;flex-wrap:wrap;}
        .user-chip{font-size:.84rem;color:var(--muted);padding:.35rem 0;}
        .user-chip strong{color:var(--text);}
        .role-pill{display:inline-block;margin-left:.35rem;padding:.12rem .5rem;border-radius:999px;background:var(--primary-soft);color:var(--primary);font-size:.72rem;font-weight:700;vertical-align:middle;}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:.45rem;padding:.62rem 1rem;border:1px solid var(--border-strong);border-radius:8px;background:#fff;color:var(--text);font:inherit;font-size:.875rem;font-weight:600;cursor:pointer;text-decoration:none;transition:background .15s,border-color .15s,box-shadow .15s;}
        .btn:hover{background:#f7f9fc;text-decoration:none;}
        .btn:focus-visible,.nav-link:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible{outline:none;box-shadow:var(--focus);}
        .btn-primary{background:var(--primary);border-color:var(--primary);color:#fff;}
        .btn-primary:hover{background:var(--primary-dark);border-color:var(--primary-dark);}
        .btn-ghost{background:transparent;border-color:transparent;color:var(--muted);}
        .btn-ghost:hover{background:#f3f6f9;color:var(--text);}
        .btn-sm{padding:.4rem .7rem;font-size:.8rem;}
        .btn-danger{color:var(--danger);border-color:#e7caca;background:#fff;}
        .btn-danger:hover{background:var(--danger-bg);}
        .app-shell{width:100%;max-width:1360px;margin:0 auto;padding:1.5rem;flex:1;display:grid;grid-template-columns:270px minmax(0,1fr);gap:1.5rem;align-items:start;}
        .app-shell.no-sidebar{grid-template-columns:minmax(0,1fr);max-width:1180px;}
        .sidebar{position:sticky;top:5.1rem;background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);padding:1rem;}
        .sidebar-group + .sidebar-group{margin-top:1.1rem;padding-top:1rem;border-top:1px solid var(--border);}
        .sidebar-title{margin:0 0 .65rem;font-size:.7rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.08em;}
        .side-nav{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:.2rem;}
        .nav-link{display:flex;align-items:center;gap:.6rem;padding:.6rem .75rem;border-radius:8px;color:#415266;font-size:.88rem;font-weight:500;}
        .nav-link:hover{background:#f4f7fb;color:var(--text);text-decoration:none;}
        .nav-link.is-active{background:var(--primary-soft);color:var(--primary);font-weight:700;}
        .nav-dot{width:7px;height:7px;border-radius:50%;background:#b9c7d8;flex:0 0 auto;}
        .nav-link.is-active .nav-dot{background:var(--primary);}
        .main-content{min-width:0;}
        .container{width:100%;max-width:1180px;margin:0 auto;padding:2rem 1.5rem 3rem;flex:1;}
        .page-header{display:flex;flex-wrap:wrap;align-items:flex-start;justify-content:space-between;gap:1rem;margin-bottom:1.5rem;}
        .page-title{font-size:1.7rem;letter-spacing:-.01em;}
        .page-subtitle{margin-top:.4rem;color:var(--muted);font-size:.92rem;max-width:70ch;}
        .breadcrumb{margin-bottom:1rem;font-size:.8rem;color:var(--muted);}
        .breadcrumb a{color:var(--muted);}
        .grid{display:grid;gap:1rem;}
        .grid-2{grid-template-columns:repeat(2,minmax(0,1fr));}
        .grid-3{grid-template-columns:repeat(3,minmax(0,1fr));}
        .grid-4{grid-template-columns:repeat(4,minmax(0,1fr));}
        .card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden;}
        .card-header{padding:1rem 1.25rem;border-bottom:1px solid var(--border);display:flex;flex-wrap:wrap;align-items:flex-start;justify-content:space-between;gap:.75rem;}
        .card-title{font-size:1rem;}
        .card-body{padding:1.25rem;}
        .stat-value{font-size:1.9rem;font-weight:750;letter-spacing:-.02em;color:#122033;}
        .stat-label{margin-top:.25rem;color:var(--muted);font-size:.78rem;text-transform:uppercase;letter-spacing:.05em;font-weight:700;}
        .stat-meta{margin-top:.6rem;font-size:.82rem;color:var(--muted);}
        .badge{display:inline-flex;align-items:center;padding:.2rem .6rem;border-radius:999px;font-size:.72rem;font-weight:700;white-space:nowrap;border:1px solid transparent;}
        .badge-success{background:var(--success-bg);color:var(--success);border-color:#cfe6d9;}
        .badge-warning{background:var(--warning-bg);color:var(--warning);border-color:#f3dfab;}
        .badge-danger{background:var(--danger-bg);color:var(--danger);border-color:#f0cdcd;}
        .badge-info{background:var(--info-bg);color:var(--info);border-color:#d5e4f5;}
        .badge-muted{background:#f6f8fb;color:var(--muted);border-color:var(--border);}
        .table-wrap{overflow-x:auto;}
        table{width:100%;border-collapse:collapse;font-size:.875rem;}
        thead th{text-align:left;padding:.75rem 1rem;background:#f7f9fc;color:#5d6d80;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;white-space:nowrap;border-bottom:1px solid var(--border);}
        tbody td{padding:.85rem 1rem;border-top:1px solid #e7edf4;vertical-align:top;}
        tbody tr:hover{background:#fafcfe;}
        .muted{color:var(--muted);}
        .small{font-size:.82rem;}
        .mono{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:.82rem;}
        .alert{border-radius:10px;padding:.85rem 1rem;margin-bottom:1rem;font-size:.9rem;border:1px solid transparent;}
        .alert-error{background:var(--danger-bg);color:var(--danger);border-color:#f0cdcd;}
        .alert-success{background:var(--success-bg);color:var(--success);border-color:#cfe6d9;}
        .alert-info{background:var(--info-bg);color:#294f78;border-color:#d5e4f5;}
        .alert ul{margin:.25rem 0 0;padding-left:1.1rem;}
        .field{margin-bottom:1rem;}
        .field label,.field-label{display:block;margin-bottom:.4rem;font-weight:600;font-size:.86rem;color:#243447;}
        .field input,.field select,.field textarea{width:100%;padding:.68rem .8rem;border:1px solid var(--border-strong);border-radius:8px;font:inherit;font-size:.93rem;background:#fff;color:var(--text);min-height:44px;}
        .field textarea{min-height:110px;resize:vertical;}
        .field input:focus,.field select:focus,.field textarea:focus{outline:none;border-color:#8fb0d6;box-shadow:var(--focus);}
        .help{margin-top:.35rem;color:var(--muted);font-size:.8rem;line-height:1.45;}
        .error{margin-top:.35rem;color:var(--danger);font-size:.8rem;}
        .form-actions{display:flex;flex-wrap:wrap;gap:.65rem;align-items:center;margin-top:1.25rem;}
        .field-row{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1rem;}
        .stack > * + *{margin-top:1rem;}
        .inline{display:flex;flex-wrap:wrap;align-items:center;gap:.5rem;}
        .empty{padding:2rem 1.25rem;text-align:center;color:var(--muted);}
        .empty strong{display:block;color:var(--text);margin-bottom:.25rem;}
        .pager{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.75rem;padding:.9rem 1.25rem;border-top:1px solid var(--border);font-size:.84rem;}
        .pager a,.pager-disabled{padding:.4rem .75rem;border:1px solid var(--border-strong);border-radius:7px;font-weight:600;background:#fff;}
        .pager-disabled{color:var(--muted);background:#f8fafc;border-color:var(--border);}
        .pager-info{color:var(--muted);}
        .kv{display:grid;grid-template-columns:minmax(160px,240px) 1fr;gap:.55rem 1rem;margin:0;}
        .kv dt{color:var(--muted);font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.04em;}
        .kv dd{margin:0;}
        .notice{border-left:4px solid #6f93bc;background:#f6f9fc;padding:.85rem 1rem;border-radius:0 8px 8px 0;font-size:.86rem;color:#415266;}
        .hero{display:grid;grid-template-columns:minmax(0,1.2fr) minmax(0,.8fr);gap:2rem;align-items:center;padding:1rem 0 1.5rem;}
        .hero h1{margin:.85rem 0 1rem;font-size:clamp(2rem,4vw,3.1rem);line-height:1.12;letter-spacing:-.03em;max-width:16ch;}
        .hero p{color:var(--muted);max-width:62ch;font-size:1rem;}
        .hero-panel{background:#fff;border:1px solid var(--border);border-radius:16px;box-shadow:var(--shadow);padding:1.25rem;}
        .hero-panel svg{width:100%;height:auto;display:block;}
        .eyebrow{display:inline-flex;align-items:center;padding:.3rem .7rem;border-radius:999px;background:#eef4fa;color:var(--primary);font-size:.72rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;border:1px solid #d8e6f5;}
        .quick-search{display:flex;gap:.65rem;margin-top:1.5rem;flex-wrap:wrap;}
        .quick-search input{flex:1;min-width:240px;padding:.78rem .9rem;border:1px solid var(--border-strong);border-radius:8px;font:inherit;min-height:46px;}
        .steps{list-style:none;margin:0;padding:0;display:grid;gap:.85rem;}
        .steps li{display:flex;gap:.8rem;align-items:flex-start;color:var(--muted);font-size:.9rem;}
        .step-num{width:1.7rem;height:1.7rem;border-radius:999px;background:var(--primary-soft);color:var(--primary);display:grid;place-items:center;font-size:.74rem;font-weight:800;flex:0 0 auto;border:1px solid #d8e6f5;}
        .feature-icon{width:2.2rem;height:2.2rem;border-radius:10px;background:var(--primary-soft);color:var(--primary);display:grid;place-items:center;margin-bottom:.85rem;border:1px solid #d8e6f5;}
        .feature-icon svg{width:18px;height:18px;}
        .site-footer{padding:1.5rem;border-top:1px solid var(--border);color:var(--muted);font-size:.8rem;background:#fbfcfd;}
        .footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr;gap:1.25rem;max-width:1180px;margin:0 auto;}
        .footer-grid h3{margin:0 0 .55rem;font-size:.84rem;color:var(--text);}
        .footer-grid p,.footer-grid a{margin:0;color:var(--muted);font-size:.8rem;display:block;padding:.18rem 0;}
        .footer-bottom{max-width:1180px;margin:1rem auto 0;padding-top:1rem;border-top:1px solid var(--border);display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap;}
        .auth-wrap{width:100%;max-width:520px;margin:0 auto;padding:2rem 1.25rem 3rem;flex:1;}
        .auth-brand{display:flex;justify-content:center;margin-bottom:1.25rem;}
        .auth-card .card-body{padding:1.5rem;}
        .section-title{font-size:1rem;margin-bottom:.25rem;}
        .section-subtitle{color:var(--muted);font-size:.86rem;margin-bottom:1rem;}
        @media (max-width: 1024px){
            .app-shell{grid-template-columns:1fr;padding:1rem;}
            .sidebar{position:static;display:none;}
            .sidebar.is-open{display:block;}
            .menu-toggle{display:inline-flex;}
            .grid-4{grid-template-columns:repeat(2,minmax(0,1fr));}
            .grid-3{grid-template-columns:repeat(2,minmax(0,1fr));}
            .hero{grid-template-columns:1fr;}
        }
        @media (max-width: 720px){
            .site-header{padding:.85rem 1rem;}
            .container{padding:1.25rem 1rem 2rem;}
            .header-actions{width:100%;margin-left:0;justify-content:space-between;}
            .grid-2,.grid-3,.grid-4,.field-row,.footer-grid{grid-template-columns:1fr;}
            .kv{grid-template-columns:1fr;gap:.2rem;}
            .kv dd{margin-bottom:.65rem;}
            .page-title{font-size:1.45rem;}
            .hero h1{max-width:none;}
        }
    </style>
    @stack('head')
</head>
<body>
<a class="skip-link" href="#main-content">Lewati ke konten utama</a>
<header class="site-header">
    <a class="brand" href="{{ auth()->check() ? route('dashboard') : route('home') }}">
        <span class="brand-mark" aria-hidden="true">PAO</span>
        <span class="brand-text">
            <span>PAO Semantic</span>
            <small>Portal Administrasi Kependudukan</small>
        </span>
    </a>
    @auth
        <button class="menu-toggle" type="button" data-menu-toggle aria-controls="app-sidebar" aria-expanded="false">Menu</button>
    @endauth
    <div class="header-actions">
        @auth
            <div class="user-chip">
                <strong>{{ auth()->user()->name }}</strong>
                <span class="role-pill">{{ auth()->user()->isAdmin() ? 'Admin' : 'User' }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-ghost btn-sm" type="submit">Keluar</button>
            </form>
        @else
            @if (!request()->routeIs('login'))
                <a class="btn btn-primary btn-sm" href="{{ route('login') }}">Masuk</a>
            @endif
        @endauth
    </div>
</header>

@auth
    @php
        $isAdmin = auth()->user()->isAdmin();
    @endphp
    <div class="app-shell">
        <aside class="sidebar" id="app-sidebar">
            <div class="sidebar-group">
                <p class="sidebar-title">Menu</p>
                <ul class="side-nav">
                    <li><a class="nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}"><span class="nav-dot" aria-hidden="true"></span>Dashboard</a></li>
                    <li><a class="nav-link {{ request()->routeIs('search.*') ? 'is-active' : '' }}" href="{{ route('search.index') }}"><span class="nav-dot" aria-hidden="true"></span>Pencarian Warga</a></li>
                    <li><a class="nav-link {{ request()->routeIs('account.*') ? 'is-active' : '' }}" href="{{ route('account.show') }}"><span class="nav-dot" aria-hidden="true"></span>Akun Saya</a></li>
                </ul>
            </div>
            @if ($isAdmin)
                <div class="sidebar-group">
                    <p class="sidebar-title">Administrasi</p>
                    <ul class="side-nav">
                        <li><a class="nav-link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}" href="{{ route('admin.users.index') }}"><span class="nav-dot" aria-hidden="true"></span>Manajemen Pengguna</a></li>
                        <li><a class="nav-link {{ request()->routeIs('admin.persons.*') ? 'is-active' : '' }}" href="{{ route('admin.persons.index') }}"><span class="nav-dot" aria-hidden="true"></span>Data Penduduk</a></li>
                        <li><a class="nav-link {{ request()->routeIs('admin.audit-logs.*') ? 'is-active' : '' }}" href="{{ route('admin.audit-logs.index') }}"><span class="nav-dot" aria-hidden="true"></span>Audit Log</a></li>
                        <li><a class="nav-link {{ request()->routeIs('admin.ontology.*') ? 'is-active' : '' }}" href="{{ route('admin.ontology.index') }}"><span class="nav-dot" aria-hidden="true"></span>Metadata Ontologi</a></li>
                        <li><a class="nav-link {{ request()->routeIs('admin.sources.*') ? 'is-active' : '' }}" href="{{ route('admin.sources.index') }}"><span class="nav-dot" aria-hidden="true"></span>Sumber Data</a></li>
                        <li><a class="nav-link {{ request()->routeIs('admin.status.*') ? 'is-active' : '' }}" href="{{ route('admin.status.show') }}"><span class="nav-dot" aria-hidden="true"></span>Status Sistem</a></li>
                    </ul>
                </div>
            @endif
        </aside>
        <main class="main-content" id="main-content" tabindex="-1">
            @if (session('status'))
                <div class="alert alert-success" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any() && !($hideGlobalErrors ?? false))
                <div class="alert alert-error" role="alert">
                    <strong>Terjadi kesalahan.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
@else
    <main id="main-content" tabindex="-1" style="flex:1;display:flex;flex-direction:column;">
        @yield('content')
    </main>
@endauth

<footer class="site-footer">
    <div class="footer-grid">
        <div>
            <h3>PAO Semantic</h3>
            <p>Sistem pendukung administrasi kependudukan berbasis web semantik untuk pencarian dan penelusuran data secara terstruktur.</p>
        </div>
        <div>
            <h3>Navigasi</h3>
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('search.index') }}">Pencarian</a>
            <a href="{{ route('login') }}">Masuk</a>
        </div>
        <div>
            <h3>Informasi</h3>
            <p>Lingkungan akademik/prototipe.</p>
            <p>Data yang ditampilkan adalah data sampel/sintetis.</p>
        </div>
    </div>
    <div class="footer-bottom">
        <span>© {{ date('Y') }} PAO Semantic</span>
        <span>PostgreSQL · RDF/OWL · SPARQL · SHACL</span>
    </div>
</footer>
<script>
document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-menu-toggle]');
    if (!btn) return;
    var sidebar = document.getElementById('app-sidebar');
    if (!sidebar) return;
    var open = sidebar.classList.toggle('is-open');
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
});
</script>
@stack('scripts')
</body>
</html>
