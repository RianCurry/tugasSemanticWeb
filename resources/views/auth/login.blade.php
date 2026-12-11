<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — PAO Semantic</title>
    <style>
        :root { color-scheme: light; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: #f1f5f9;
            color: #0f172a;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
        }
        main {
            width: min(420px, 92vw);
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgb(15 23 42 / 8%);
        }
        h1 { margin: 0 0 .25rem; font-size: 1.5rem; }
        p.subtitle { margin: 0 0 1.5rem; color: #64748b; font-size: .9rem; }
        label { display: block; margin-bottom: .35rem; font-weight: 600; font-size: .9rem; }
        input[type="email"], input[type="password"] {
            width: 100%;
            padding: .65rem .75rem;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 1rem;
            margin-bottom: 1rem;
        }
        input:focus { outline: 2px solid #2563eb; outline-offset: 1px; border-color: #2563eb; }
        .remember { display: flex; align-items: center; gap: .5rem; margin-bottom: 1rem; }
        .remember label { margin: 0; font-weight: 400; }
        button {
            width: 100%;
            padding: .7rem 1rem;
            border: 0;
            border-radius: 8px;
            background: #2563eb;
            color: #fff;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover { background: #1d4ed8; }
        .alert {
            border-radius: 8px;
            padding: .75rem 1rem;
            margin-bottom: 1rem;
            font-size: .9rem;
        }
        .alert-error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .alert-status { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        ul { margin: 0; padding-left: 1.1rem; }
    </style>
</head>
<body>
<main>
    <h1>PAO Semantic</h1>
    <p class="subtitle">Masuk untuk mengakses informasi administrasi kependudukan.</p>

    @if (session('status'))
        <div class="alert alert-status">{{ session('status') }}</div>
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

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">

        <label for="password">Kata sandi</label>
        <input id="password" type="password" name="password" required autocomplete="current-password">

        <div class="remember">
            <input id="remember" type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
            <label for="remember">Ingat saya</label>
        </div>

        <button type="submit">Masuk</button>
    </form>
</main>
</body>
</html>
