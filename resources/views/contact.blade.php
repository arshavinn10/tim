<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hubungi Admin - SMK Analis Kimia Nusa Bangsa</title>
    <style>
        :root { color-scheme: light; --red: #a30d1c; --dark: #720914; --ink: #1c1c20; --muted: #6d6d75; --line: #eadcdf; --pale: #fff5f5; }
        * { box-sizing: border-box; }
        body { margin: 0; color: var(--ink); background: #fff; font-family: Arial, sans-serif; }
        a { color: inherit; text-decoration: none; }
        .topbar { padding: 10px 24px; color: #fff; background: var(--dark); font-size: 13px; }
        .nav { min-height: 76px; display: flex; align-items: center; justify-content: space-between; gap: 20px; width: min(1120px, calc(100% - 40px)); margin: auto; }
        .brand { display: flex; align-items: center; gap: 12px; color: var(--red); font-weight: 800; line-height: 1.2; }
        .mark { display: grid; width: 42px; height: 42px; place-items: center; border-radius: 50%; color: #fff; background: var(--red); font-size: 12px; }
        .nav-link { color: var(--red); font-size: 14px; font-weight: 700; }
        .hero { padding: 64px 20px; text-align: center; background: var(--pale); }
        .eyebrow { color: var(--red); font-size: 12px; font-weight: 800; letter-spacing: 2px; text-transform: uppercase; }
        h1 { margin: 12px 0; color: var(--dark); font-size: clamp(32px, 5vw, 46px); }
        .hero p { max-width: 620px; margin: auto; color: var(--muted); line-height: 1.7; }
        .content { width: min(1020px, calc(100% - 40px)); margin: 48px auto 76px; display: grid; grid-template-columns: .85fr 1.15fr; gap: 44px; align-items: start; }
        .info { padding: 26px; border-radius: 12px; background: var(--pale); }
        .info h2 { margin: 0 0 12px; font-size: 20px; }
        .info p { color: var(--muted); line-height: 1.8; }
        .form-card { padding: 30px; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 12px 32px #4710180d; }
        .form-card h2 { margin: 0 0 8px; font-size: 23px; }
        .hint { margin: 0 0 22px; color: var(--muted); font-size: 14px; line-height: 1.6; }
        .field { margin-bottom: 17px; }
        label { display: block; margin-bottom: 7px; font-size: 14px; font-weight: 700; }
        input, textarea { width: 100%; padding: 12px 13px; border: 1px solid #d8d2d3; border-radius: 7px; color: var(--ink); font: inherit; }
        input:focus, textarea:focus { outline: 2px solid #a30d1c33; border-color: var(--red); }
        textarea { min-height: 150px; resize: vertical; }
        .error { margin-top: 6px; color: #b42318; font-size: 13px; }
        .success { margin-bottom: 18px; padding: 13px 15px; border: 1px solid #a9d8bd; border-radius: 7px; color: #146c43; background: #effaf3; }
        .submit { width: 100%; padding: 14px 18px; border: 0; border-radius: 7px; color: #fff; background: var(--red); font-size: 15px; font-weight: 700; cursor: pointer; }
        .submit:hover { background: var(--dark); }
        footer { padding: 24px 20px; color: #f9e6e8; background: var(--dark); text-align: center; font-size: 13px; }
        @media (max-width: 700px) { .content { grid-template-columns: 1fr; gap: 20px; margin-top: 28px; } .hero { padding: 46px 20px; } .form-card { padding: 22px; } }
    </style>
</head>
<body>
    <div class="topbar">SMK Analis Kimia Nusa Bangsa · Kota Bogor</div>
    <header class="nav">
        <a class="brand" href="{{ route('home') }}">
            <span class="mark">AKNB</span>
            <span>SMK ANALIS KIMIA<br>NUSA BANGSA</span>
        </a>
        <a class="nav-link" href="{{ route('home') }}">Kembali ke Beranda</a>
    </header>
    <section class="hero">
        <div class="eyebrow">Hubungi Kami</div>
        <h1>Ada yang ingin ditanyakan?</h1>
        <p>Kirim pesan kepada admin sekolah. Pesanmu akan masuk ke dashboard admin agar dapat ditindaklanjuti.</p>
    </section>
    <main class="content">
        <aside class="info">
            <h2>Informasi Sekolah</h2>
            <p>Jl. Baru KH. Soleh Iskandar, Km. 4, Kota Bogor, Jawa Barat 16161</p>
            <p>(0251) 7536316<br>smkaknusabangsa@gmail.com</p>
            <p>Alamat email yang kamu isi digunakan agar admin dapat membalas pesanmu.</p>
        </aside>
        <section class="form-card">
            <h2>Kirim pesan ke admin</h2>
            <p class="hint">Isi formulir berikut. Kolom bertanda * wajib diisi.</p>
            @if (session('status'))
                <div class="success" role="status">{{ session('status') }}</div>
            @endif
            <form action="{{ route('contact.store') }}" method="POST">
                @csrf
                <div class="field">
                    <label for="name">Nama *</label>
                    <input id="name" name="name" type="text" maxlength="120" value="{{ old('name') }}" autocomplete="name" required>
                    @error('name')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="email">Email *</label>
                    <input id="email" name="email" type="email" maxlength="255" value="{{ old('email') }}" autocomplete="email" required>
                    @error('email')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="phone">Nomor telepon (opsional)</label>
                    <input id="phone" name="phone" type="tel" maxlength="30" value="{{ old('phone') }}" autocomplete="tel">
                    @error('phone')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="message">Pesan *</label>
                    <textarea id="message" name="message" maxlength="5000" required>{{ old('message') }}</textarea>
                    @error('message')<div class="error">{{ $message }}</div>@enderror
                </div>
                <button class="submit" type="submit">Kirim pesan</button>
            </form>
        </section>
    </main>
    <footer>© {{ date('Y') }} SMK Analis Kimia Nusa Bangsa</footer>
</body>
</html>
