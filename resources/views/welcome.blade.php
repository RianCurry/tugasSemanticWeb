<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PAO Semantic — Pencarian Informasi Administrasi Kependudukan</title>
    <style>
        :root { color-scheme: light; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: radial-gradient(circle at top left, #e0e7ff, #f1f5f9 55%);
            color: #0f172a;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            line-height: 1.55;
        }
        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 1.5rem;
            background: rgb(255 255 255 / 80%);
            border-bottom: 1px solid #e2e8f0;
            backdrop-filter: blur(6px);
        }
        .brand { display: inline-flex; align-items: center; gap: .55rem; font-weight: 700; }
        .brand-mark {
            display: grid;
            place-items: center;
            width: 2rem;
            height: 2rem;
            border-radius: 9px;
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: #fff;
            font-size: .8rem;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: .55rem .95rem;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #fff;
            color: #0f172a;
            font-size: .875rem;
            font-weight: 600;
            text-decoration: none;
        }
        .btn:hover { background: #f8fafc; }
        .btn-primary { background: #2563eb; border-color: #2563eb; color: #fff; }
        .btn-primary:hover { background: #1d4ed8; }
        main {
            width: min(1040px, 92vw);
            margin: 0 auto;
            padding: 4rem 0;
            flex: 1;
        }
        .eyebrow {
            display: inline-block;
            padding: .25rem .65rem;
            border-radius: 999px;
            background: #e0e7ff;
            color: #3730a3;
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
        }
        h1 {
            margin: 1rem 0 .75rem;
            font-size: clamp(2rem, 4vw, 3rem);
            line-height: 1.15;
            letter-spacing: -.02em;
            max-width: 20ch;
        }
        .lead { margin: 0 0 1.5rem; color: #475569; font-size: 1.05rem; max-width: 60ch; }
        .actions { display: flex; flex-wrap: wrap; gap: .65rem; margin-bottom: 3rem; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 1rem; }
        .card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.25rem;
            box-shadow: 0 10px 30px rgb(15 23 42 / 5%);
        }
        .card h2 { margin: 0 0 .4rem; font-size: 1rem; }
        .card p { margin: 0; color: #64748b; font-size: .875rem; }
        footer { padding: 1.25rem 1.5rem; text-align: center; color: #64748b; font-size: .78rem; }
        .notice {
            margin-top: 2rem;
            border-left: 3px solid #2563eb;
            background: #eff6ff;
            padding: .75rem 1rem;
            border-radius: 0 8px 8px 0;
            color: #1e3a8a;
            font-size: .85rem;
        }
    </style>
</head>
<body>
<header>
    <span class="brand"><span class="brand-mark">PAO</span> PAO Semantic</span>
    @auth
        <a class="btn btn-primary" href="{{ route('dashboard') }}">Buka dashboard</a>
    @else
        <a class="btn btn-primary" href="{{ route('login') }}">Masuk</a>
    @endauth
</header>

<main>
    <span class="eyebrow">Semantic Web · Administrasi Kependudukan</span>
    <h1>Pencarian informasi administrasi yang akurat dan terlindungi.</h1>
    <p class="lead">
        PAO Semantic membantu petugas menemukan informasi kependudukan melalui pencocokan
        multi-atribut, dilengkapi provenance dokumen dan ontologi populasi. Data disajikan
        secara minimal: identitas sensitif selalu disamarkan.
    </p>

    <div class="actions">
        @auth
            <a class="btn btn-primary" href="{{ route('dashboard') }}">Lanjut ke dashboard</a>
        @else
            <a class="btn btn-primary" href="{{ route('login') }}">Masuk ke aplikasi</a>
        @endauth
        <a class="btn" href="{{ route('health') }}">Status layanan</a>
    </div>

    <div class="grid">
        <article class="card">
            <h2>Pencarian multi-atribut</h2>
            <p>Gabungkan nama lengkap, tanggal lahir, nama ibu, atau nomor identitas dengan validasi minimal dua atribut.</p>
        </article>
        <article class="card">
            <h2>Resolusi entitas</h2>
            <p>Kandidat diberi peringkat dan hasil ambigu tidak pernah dipilih otomatis tanpa verifikasi petugas.</p>
        </article>
        <article class="card">
            <h2>Provenance &amp; audit</h2>
            <p>Sumber data, status historis dokumen, dan jejak pencarian tercatat tanpa menyimpan nilai identitas mentah.</p>
        </article>
    </div>

    <p class="notice">
        Aplikasi ini menggunakan data sintetis untuk pengembangan. Akses hanya diberikan kepada
        pengguna terautentikasi sesuai peran.
    </p>
</main>

<footer>PAO Semantic · Sistem informasi administrasi kependudukan berbasis ontologi</footer>
</body>
</html>
