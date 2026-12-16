<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - SMK Analis Kimia Nusa Bangsa</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; color: #1c1c20; background: #fff5f5; font-family: Arial, sans-serif; }
        main { width: min(440px, 100%); padding: 32px; border: 1px solid #eadcdf; border-radius: 12px; background: #fff; box-shadow: 0 12px 32px #4710180d; }
        a { color: #a30d1c; }
        h1 { margin: 0 0 8px; color: #720914; font-size: 28px; }
        .intro { margin: 0 0 24px; color: #6d6d75; line-height: 1.6; }
        .field { margin-bottom: 17px; }
        label { display: block; margin-bottom: 7px; font-size: 14px; font-weight: 700; }
        input { width: 100%; padding: 12px 13px; border: 1px solid #d8d2d3; border-radius: 7px; font: inherit; }
        input:focus { outline: 2px solid #a30d1c33; border-color: #a30d1c; }
        .remember { display: flex; align-items: center; gap: 8px; margin: 0 0 18px; font-size: 14px; }
        .remember input { width: auto; }
        .error { margin-top: 6px; color: #b42318; font-size: 13px; }
        button { width: 100%; padding: 13px 18px; border: 0; border-radius: 7px; color: #fff; background: #a30d1c; font-size: 15px; font-weight: 700; cursor: pointer; }
        .switch { margin: 22px 0 0; color: #6d6d75; text-align: center; font-size: 14px; }
        .home { display: block; margin-top: 22px; text-align: center; font-size: 14px; }
    </style>
</head>
<body>
    <main>
        <h1>@yield('heading')</h1>
        <p class="intro">@yield('intro')</p>
        @yield('content')
        <a class="home" href="{{ route('home') }}">Kembali ke beranda</a>
    </main>
</body>
</html>
