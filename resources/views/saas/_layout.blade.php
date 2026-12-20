<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <style>
        body{margin:0;min-height:100vh;display:grid;place-items:center;background:#f6f7fb;color:#0f172a;
             font-family:"Hind Siliguri","Noto Sans Bengali","Nirmala UI",system-ui,sans-serif;padding:24px}
        .card{max-width:520px;background:#fff;border:1px solid #e2e8f0;border-radius:18px;padding:36px;text-align:center}
        .icon{font-size:46px;margin-bottom:8px}
        h1{font-size:24px;margin:0 0 10px}
        p{color:#475569;line-height:1.7;margin:0 0 8px}
        code{background:#eef2f7;padding:2px 6px;border-radius:5px}
        a{color:#0f766e}
    </style>
</head>
<body>
    <div class="card">@yield('content')</div>
</body>
</html>
