<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | KRS Kampus</title>
    <style>
        :root { color-scheme: light; font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; color: #172033; background: #f3f6fb; }
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; display: grid; place-items: center; padding: 24px; }
        .card { width: min(100%, 430px); padding: 38px; border: 1px solid #e4e9f2; border-radius: 22px; background: #fff; box-shadow: 0 24px 70px #243a5b12; }
        .brand { display: flex; align-items: center; gap: 12px; margin-bottom: 32px; font-weight: 750; letter-spacing: -.03em; }
        .brand-mark { display: grid; width: 42px; height: 42px; place-items: center; border-radius: 14px; color: #fff; background: #4f46e5; }
        h1 { margin: 0 0 8px; font-size: 1.8rem; letter-spacing: -.04em; }
        .muted { margin: 0 0 28px; color: #718096; line-height: 1.6; }
        label { display: block; margin: 18px 0 8px; font-size: .9rem; font-weight: 650; }
        input { width: 100%; padding: 13px 14px; border: 1px solid #dce3ee; border-radius: 11px; font: inherit; outline: none; }
        input:focus { border-color: #6d65ed; box-shadow: 0 0 0 3px #4f46e51c; }
        button { width: 100%; margin-top: 24px; padding: 14px; border: 0; border-radius: 11px; color: #fff; background: #4f46e5; font: inherit; font-weight: 700; cursor: pointer; }
        button:hover { background: #4338ca; }
        .error { margin-top: 7px; color: #c2413b; font-size: .85rem; }
        @media (max-width: 480px) { .card { padding: 28px 22px; } }
    </style>
</head>
<body>
    <main class="card">
        <div class="brand"><span class="brand-mark">K</span><span>KRS Kampus</span></div>
        <h1>Masuk ke akun</h1>
        <p class="muted">Gunakan akun mahasiswa untuk melihat jadwal dan mengambil mata kuliah.</p>
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <label for="email">Email mahasiswa</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            @error('email') <div class="error">{{ $message }}</div> @enderror

            <label for="password">Kata sandi</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            @error('password') <div class="error">{{ $message }}</div> @enderror

            <button type="submit">Masuk dan lihat kelas</button>
        </form>
    </main>
</body>
</html>
