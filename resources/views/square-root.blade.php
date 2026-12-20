<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Akar Kuadrat - DevOps Math Lab</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; max-width: 640px; margin: 40px auto; padding: 0 20px; background: #f8fafc; color: #1e293b; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        h1 { margin-top: 0; font-size: 1.5rem; }
        label { display: block; font-weight: 600; margin-bottom: 6px; }
        input[type="text"], input[type="number"] { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-size: 1rem; }
        button { margin-top: 12px; background: #2563eb; color: #fff; border: none; padding: 10px 18px; border-radius: 6px; font-size: 1rem; cursor: pointer; }
        button:hover { background: #1d4ed8; }
        .result { margin-top: 16px; padding: 12px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; border-radius: 6px; }
        .error { margin-top: 16px; padding: 12px; background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; border-radius: 6px; }
        .nav { margin-bottom: 16px; font-size: 0.9rem; }
        .nav a { color: #2563eb; text-decoration: none; }
    </style>
</head>
<body>
    <div class="nav"><a href="/">← Beranda</a></div>
    <div class="card">
        <h1>Fitur 1: Kalkulator Akar Kuadrat (&radic;x)</h1>
        <form method="POST" action="/square-root">
            @csrf
            <label for="number">Masukkan Bilangan (&ge; 0):</label>
            <input type="text" id="number" name="number" value="{{ old('number', $number ?? '') }}" placeholder="Contoh: 16" required>
            <button type="submit">Hitung Akar Kuadrat</button>
        </form>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @isset($result)
            <div class="result">
                Akar kuadrat dari <strong>{{ $number }}</strong> adalah <strong>{{ $result }}</strong>
            </div>
        @endisset
    </div>
</body>
</html>
