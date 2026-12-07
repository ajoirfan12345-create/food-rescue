<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Food Rescue</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f3f6f4; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: #fff; padding: 32px; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); width: 100%; max-width: 380px; }
        h2 { margin: 0 0 8px; color: #164e33; }
        p.sub { margin: 0 0 24px; color: #666; font-size: 14px; }
        label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; color: #333; }
        input { width: 100%; padding: 10px 12px; border: 1px solid #ccc; border-radius: 8px; margin-bottom: 16px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #164e33; color: #fff; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }
        button:hover { background: #103b26; }
        .error { background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
        .back { display: block; text-align: center; margin-top: 16px; font-size: 13px; color: #164e33; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Login Admin</h2>
        <p class="sub">Masuk untuk mengelola produk, mitra, dan pesanan Food Rescue.</p>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <label>Email</label>
            <input type="email" name="email" placeholder="Masukkan email admin" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>

            <button type="submit">Masuk ke Dashboard</button>
        </form>
        <a href="/" class="back">← Kembali ke Beranda</a>
    </div>
</body>
</html>