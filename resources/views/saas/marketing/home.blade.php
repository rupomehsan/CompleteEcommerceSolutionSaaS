@php
    $appName  = config('app.name');
    $icons = [
        'bolt'    => '<path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/>',
        'layout'  => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/>',
        'cart'    => '<circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/>',
        'truck'   => '<path d="M1 3h15v13H1zM16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>',
        'tag'     => '<path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L2 12V2h10l8.6 8.6a2 2 0 0 1 0 2.8z"/><circle cx="7" cy="7" r="1.5"/>',
        'chart'   => '<path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/>',
        'globe'   => '<circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
        'users'   => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>',
        'star'    => '<path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>',
        'search'  => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
        'phone'   => '<rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/>',
        'shield'  => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
        'lock'    => '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
        'download'=> '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/>',
        'check'   => '<path d="M20 6 9 17l-5-5"/>',
        'x'       => '<path d="M18 6 6 18M6 6l12 12"/>',
        'card'    => '<rect x="1" y="4" width="22" height="16" rx="2"/><path d="M1 10h22"/>',
        'store'   => '<path d="M3 9 4.5 3h15L21 9M3 9v11h18V9M3 9h18M9 20v-6h6v6"/>',
        'megaphone'=> '<path d="M3 11v2a1 1 0 0 0 1 1h2l5 4V6L6 10H4a1 1 0 0 0-1 1zM15.5 8.5a5 5 0 0 1 0 7M18.4 5.6a9 9 0 0 1 0 12.8"/>',
        'box'     => '<path d="M21 16V8a2 2 0 0 0-1-1.7l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.7l7 4a2 2 0 0 0 2 0l7-4a2 2 0 0 0 1-1.7z"/><path d="M3.3 7 12 12l8.7-5M12 22V12"/>',
        'briefcase'=> '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
    ];
    $ic = fn ($name, $size = 22) => '<svg width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$icons[$name].'</svg>';
    $bn = fn ($n) => strtr((string) $n, ['0'=>'০','1'=>'১','2'=>'২','3'=>'৩','4'=>'৪','5'=>'৫','6'=>'৬','7'=>'৭','8'=>'৮','9'=>'৯']);
    $money = fn ($v) => $bn(number_format((float) $v));
    $limitText = fn ($v, $unit = '') => $v === null ? 'আনলিমিটেড' : $bn($v) . $unit;
    $featured = $plans->count() >= 3 ? $plans->values()[1]->slug : $plans->first()?->slug;
@endphp
<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $appName }} — ৫ মিনিটে নিজের অনলাইন শপ, ক্যাশ অন ডেলিভারি অর্ডারসহ</title>
    <meta name="description" content="ফেসবুক ও ইনস্টাগ্রাম সেলার, রেস্টুরেন্ট আর ছোট দোকানের জন্য মাল্টি-প্রোডাক্ট অনলাইন শপ। ক্যাটাগরি, কার্ট, সাইজ ও রং বাছাই, ক্যাশ অন ডেলিভারি অর্ডার, ডেলিভারি চার্জ, প্রোমো কোড আর অর্ডার ম্যানেজমেন্ট। {{ $trialDays }} দিন ফ্রি ট্রায়াল।">
    <meta property="og:title" content="{{ $appName }} — নিজের অনলাইন শপ, ৫ মিনিটে">
    <meta property="og:description" content="বিজ্ঞাপনের ভিজিটরকে অর্ডারে রূপান্তর করুন। কোডিং লাগবে না, {{ $trialDays }} দিন ফ্রি।">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <link rel="canonical" href="{{ url('/') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#0b1220;--muted:#5b6b82;--line:#e5eaf1;--bg:#f7f9fc;--brand:#0f766e;--brand-2:#14b8a6;--brand-d:#0b5a54;--navy:#1e3a8a;--soft:#ecfdf9;--amber:#f59e0b;--radius:16px}
        *{box-sizing:border-box}
        html{scroll-behavior:smooth}
        body{margin:0;font-family:"Hind Siliguri","Noto Sans Bengali","Nirmala UI",system-ui,-apple-system,sans-serif;color:var(--ink);background:#fff;font-size:16.5px;line-height:1.7}
        a{color:inherit;text-decoration:none}
        html,body{overflow-x:hidden}
        .hero .wrap>*,.split>*,.grid>*,.compare>*,.steps>*,.plans>*,.trust-grid>*,.foot>*{min-width:0}
        h1,h2,h3,p{overflow-wrap:anywhere}
        .wrap{max-width:1160px;margin:0 auto;padding:0 22px}
        .btn{display:inline-flex;align-items:center;gap:8px;border-radius:12px;padding:12px 22px;font-weight:600;font-size:16px;transition:transform .15s,box-shadow .15s,background .15s;cursor:pointer;border:0;font-family:inherit}
        .btn:hover{transform:translateY(-1px)}
        .btn-primary{background:var(--brand);color:#fff;box-shadow:0 8px 22px rgba(15,118,110,.28)}
        .btn-primary:hover{background:var(--brand-d)}
        .btn-ghost{background:#fff;color:var(--ink);border:1px solid var(--line)}
        .btn-light{background:#fff;color:var(--brand-d)}
        .eyebrow{display:inline-block;font-size:13.5px;font-weight:600;color:var(--brand);background:var(--soft);border:1px solid #c6f2e8;padding:4px 12px;border-radius:99px;margin-bottom:14px}
        h1,h2,h3{line-height:1.3;margin:0}
        section{padding:84px 0}
        .center{text-align:center}
        .sec-head{max-width:720px;margin:0 auto 46px;text-align:center}
        .sec-head h2{font-size:clamp(26px,3.2vw,36px);margin-bottom:10px}
        .sec-head p{color:var(--muted);margin:0;font-size:17.5px}

        /* Nav */
        .nav{position:sticky;top:0;z-index:50;background:rgba(255,255,255,.88);backdrop-filter:saturate(180%) blur(12px);border-bottom:1px solid var(--line)}
        .nav .wrap{display:flex;align-items:center;gap:26px;height:68px}
        .logo{display:flex;align-items:center;gap:10px;font-weight:700;font-size:19px}
        .logo-mark{width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,var(--brand),var(--navy));display:grid;place-items:center;color:#fff}
        .nav-links{display:flex;gap:22px;margin-left:auto;color:var(--muted);font-weight:500}
        .nav-links a:hover{color:var(--ink)}
        .nav .btn{padding:9px 18px;font-size:15px}
        .menu-btn{display:none;margin-left:auto;background:none;border:0;padding:6px;color:var(--ink)}

        /* Hero */
        .hero{padding:70px 0 80px;background:radial-gradient(1200px 520px at 85% -10%,#d7f7ef 0%,transparent 60%),radial-gradient(900px 500px at -10% 10%,#e3ebff 0%,transparent 55%);overflow:hidden}
        .hero .wrap{display:grid;grid-template-columns:1.05fr .95fr;gap:50px;align-items:center}
        .hero h1{font-size:clamp(32px,4.6vw,52px);letter-spacing:-.5px;margin-bottom:18px}
        .hero h1 span{background:linear-gradient(90deg,var(--brand),var(--navy));-webkit-background-clip:text;background-clip:text;color:transparent}
        .hero p.lead{font-size:19px;color:var(--muted);margin:0 0 28px;max-width:560px}
        .hero-cta{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:22px}
        .trust{display:flex;gap:18px;flex-wrap:wrap;color:var(--muted);font-size:14.5px}
        .trust span{display:inline-flex;align-items:center;gap:6px}
        .trust svg{color:var(--brand)}

        /* Mockup */
        .mock{position:relative}
        .browser{background:#fff;border-radius:18px;border:1px solid var(--line);box-shadow:0 30px 80px rgba(15,23,42,.16);overflow:hidden}
        .browser-bar{display:flex;align-items:center;gap:6px;padding:11px 14px;background:#f3f5f9;border-bottom:1px solid var(--line)}
        .dot{width:10px;height:10px;border-radius:50%;background:#e2e8f0}
        .dot:nth-child(1){background:#fca5a5}.dot:nth-child(2){background:#fcd34d}.dot:nth-child(3){background:#86efac}
        .url{margin-left:10px;flex:1;background:#fff;border:1px solid var(--line);border-radius:8px;padding:4px 10px;font-size:12.5px;color:var(--muted);display:flex;align-items:center;gap:6px}
        .url svg{color:#16a34a}
        .shop{padding:18px}
        .shop-hero{border-radius:12px;background:linear-gradient(135deg,#0f766e,#134e4a);color:#fff;padding:18px;display:grid;grid-template-columns:1fr 92px;gap:12px;align-items:center}
        .shop-hero b{font-size:17px;display:block;line-height:1.35}
        .shop-hero small{opacity:.85;font-size:12.5px}
        .shop-hero .img{height:92px;border-radius:10px;background:linear-gradient(160deg,#fde68a,#f59e0b);display:grid;place-items:center;color:#7c2d12}
        .pill{display:inline-block;margin-top:8px;background:#fff;color:var(--brand-d);font-weight:700;font-size:12.5px;padding:4px 12px;border-radius:99px}
        .shop-row{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-top:12px}
        .shop-row div{border:1px solid var(--line);border-radius:10px;padding:8px;font-size:11.5px;color:var(--muted);text-align:center}
        .shop-row b{display:block;color:var(--ink);font-size:12.5px}
        .shop-form{margin-top:12px;border:1px dashed #cbd5e1;border-radius:10px;padding:10px;display:grid;gap:6px}
        .shop-form i{display:block;height:8px;border-radius:5px;background:#eef2f7}
        .shop-form .go{height:28px;border-radius:7px;background:var(--brand);color:#fff;font-size:12px;font-weight:700;display:grid;place-items:center}
        .float{position:absolute;background:#fff;border:1px solid var(--line);border-radius:14px;box-shadow:0 16px 40px rgba(15,23,42,.14);padding:12px 14px;font-size:13.5px;display:flex;gap:10px;align-items:center}
        .float .ic{width:34px;height:34px;border-radius:10px;display:grid;place-items:center;color:#fff}
        .float b{display:block;font-size:14.5px}
        .float small{color:var(--muted)}
        .f1{left:-34px;bottom:46px}.f1 .ic{background:#16a34a}
        .f2{right:-20px;top:70px}.f2 .ic{background:var(--navy)}

        /* Problem / solution */
        .compare{display:grid;grid-template-columns:1fr 1fr;gap:20px}
        .cmp{border-radius:var(--radius);padding:28px;border:1px solid var(--line)}
        .cmp h3{font-size:20px;margin-bottom:14px;display:flex;align-items:center;gap:10px}
        .cmp ul{list-style:none;padding:0;margin:0;display:grid;gap:10px}
        .cmp li{display:flex;gap:10px;align-items:flex-start}
        .cmp li svg{flex:none;margin-top:4px}
        .cmp.bad{background:#fff7f7;border-color:#fde0e0}.cmp.bad li svg{color:#dc2626}
        .cmp.good{background:var(--soft);border-color:#bdeee2}.cmp.good li svg{color:var(--brand)}

        /* Cards */
        .grid{display:grid;gap:18px}
        .g4{grid-template-columns:repeat(4,1fr)}.g3{grid-template-columns:repeat(3,1fr)}
        .card{background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:24px;transition:box-shadow .2s,transform .2s}
        .card:hover{box-shadow:0 18px 40px rgba(15,23,42,.08);transform:translateY(-2px)}
        .card .ic{width:46px;height:46px;border-radius:12px;background:var(--soft);color:var(--brand);display:grid;place-items:center;margin-bottom:14px}
        .card h3{font-size:18px;margin-bottom:6px}
        .card p{margin:0;color:var(--muted);font-size:15.5px}
        .bg-soft{background:var(--bg)}

        /* Steps */
        .steps{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;counter-reset:s}
        .step{position:relative;padding:26px 22px;border-radius:var(--radius);background:#fff;border:1px solid var(--line)}
        .step::before{counter-increment:s;content:counter(s);position:absolute;top:-16px;left:22px;width:34px;height:34px;border-radius:50%;background:var(--brand);color:#fff;font-weight:700;display:grid;place-items:center;box-shadow:0 6px 16px rgba(15,118,110,.3)}
        .step h3{font-size:17.5px;margin:6px 0}
        .step p{margin:0;color:var(--muted);font-size:15px}
        .step .time{display:inline-block;margin-top:10px;font-size:13px;color:var(--brand);font-weight:600}

        /* Admin split */
        .split{display:grid;grid-template-columns:1fr 1fr;gap:50px;align-items:center}
        .checks{list-style:none;padding:0;margin:22px 0 0;display:grid;gap:12px}
        .checks li{display:flex;gap:12px;align-items:flex-start}
        .checks li .c{flex:none;width:24px;height:24px;border-radius:50%;background:var(--soft);color:var(--brand);display:grid;place-items:center;margin-top:2px}
        .checks b{display:block}
        .checks span{color:var(--muted);font-size:15px}
        .dash{background:#0b1220;border-radius:18px;padding:18px;color:#cbd5e1;box-shadow:0 30px 70px rgba(15,23,42,.25)}
        .dash-k{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:14px}
        .dash-k div{background:#111b2e;border:1px solid #1e2a44;border-radius:12px;padding:12px}
        .dash-k b{display:block;color:#fff;font-size:19px}
        .dash-k small{font-size:12px;color:#94a3b8}
        .bars{display:flex;align-items:flex-end;gap:8px;height:120px;padding:12px;background:#111b2e;border:1px solid #1e2a44;border-radius:12px}
        .bars i{flex:1;border-radius:6px 6px 0 0;background:linear-gradient(180deg,#2dd4bf,#0f766e)}
        .orders{margin-top:12px;background:#111b2e;border:1px solid #1e2a44;border-radius:12px;padding:6px 12px;font-size:13px}
        .orders div{display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px solid #1e2a44}
        .orders div:last-child{border:0}
        .st{font-size:11.5px;padding:1px 8px;border-radius:99px}
        .st.n{background:#1e3a8a;color:#bfdbfe}.st.d{background:#14532d;color:#bbf7d0}.st.s{background:#78350f;color:#fde68a}

        /* Pricing */
        .toggle{display:inline-flex;background:#eef2f7;border-radius:99px;padding:4px;margin:0 auto 36px}
        .toggle button{border:0;background:none;padding:8px 18px;border-radius:99px;font-family:inherit;font-size:15px;font-weight:600;color:var(--muted);cursor:pointer}
        .toggle button.on{background:#fff;color:var(--ink);box-shadow:0 2px 8px rgba(15,23,42,.08)}
        .toggle .save{color:var(--brand);font-size:12.5px;margin-left:4px}
        .plans{display:grid;grid-template-columns:repeat({{ max(1, min(3, $plans->count())) }},1fr);gap:20px;align-items:stretch}
        .plan{position:relative;border:1px solid var(--line);border-radius:20px;padding:30px;background:#fff;display:flex;flex-direction:column}
        .plan.feat{border:2px solid var(--brand);box-shadow:0 24px 60px rgba(15,118,110,.16)}
        .plan .badge{position:absolute;top:-13px;left:50%;transform:translateX(-50%);background:var(--brand);color:#fff;font-size:13px;font-weight:700;padding:3px 14px;border-radius:99px}
        .plan h3{font-size:21px}
        .plan .for{color:var(--muted);font-size:14.5px;margin:4px 0 16px}
        .price{font-size:40px;font-weight:700;line-height:1.1}
        .price small{font-size:15px;color:var(--muted);font-weight:500}
        .plan .yr{font-size:13.5px;color:var(--brand);min-height:22px;margin-bottom:16px}
        .plan ul{list-style:none;padding:0;margin:0 0 24px;display:grid;gap:9px;flex:1}
        .plan li{display:flex;gap:9px;align-items:flex-start;font-size:15.5px}
        .plan li svg{flex:none;margin-top:4px;color:var(--brand)}
        .plan li.off{color:#94a3b8}.plan li.off svg{color:#cbd5e1}
        .plan .btn{justify-content:center}
        .price-note{text-align:center;color:var(--muted);font-size:14.5px;margin-top:22px}

        /* Trust */
        .trust-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
        .tcard{display:flex;gap:14px;align-items:flex-start;padding:22px;border-radius:var(--radius);background:#fff;border:1px solid var(--line)}
        .tcard .ic{flex:none;width:42px;height:42px;border-radius:12px;background:#eef2ff;color:var(--navy);display:grid;place-items:center}
        .tcard h3{font-size:16.5px;margin-bottom:4px}
        .tcard p{margin:0;color:var(--muted);font-size:14.5px}

        /* FAQ */
        .faq{max-width:820px;margin:0 auto;display:grid;gap:12px}
        details{border:1px solid var(--line);border-radius:14px;background:#fff;padding:0 20px}
        summary{cursor:pointer;list-style:none;padding:18px 0;font-weight:600;font-size:17px;display:flex;justify-content:space-between;gap:12px}
        summary::-webkit-details-marker{display:none}
        summary::after{content:"+";font-size:22px;color:var(--brand);line-height:1}
        details[open] summary::after{content:"–"}
        details p{margin:0 0 18px;color:var(--muted)}

        /* CTA */
        .cta{background:linear-gradient(135deg,var(--brand),var(--navy));color:#fff;border-radius:26px;padding:56px 40px;text-align:center;position:relative;overflow:hidden}
        .cta h2{font-size:clamp(26px,3.4vw,38px);margin-bottom:10px}
        .cta p{opacity:.92;margin:0 0 26px;font-size:18px}
        .cta .hero-cta{justify-content:center;margin:0}
        .cta .btn-ghost{background:transparent;color:#fff;border-color:rgba(255,255,255,.45)}

        /* Shop login */
        .login-box{display:flex;gap:8px;max-width:520px;margin:18px auto 0;background:#fff;border:1px solid var(--line);border-radius:14px;padding:6px}
        .login-box input{flex:1;border:0;outline:0;font-family:inherit;font-size:16px;padding:8px 10px;min-width:0}
        .login-box span{align-self:center;color:var(--muted);font-size:15px;padding-right:6px;white-space:nowrap}

        /* Footer */
        footer{background:#0b1220;color:#94a3b8;padding:56px 0 28px;font-size:15px}
        .foot{display:grid;grid-template-columns:1.4fr 1fr 1fr 1fr;gap:30px}
        footer h4{color:#fff;margin:0 0 12px;font-size:15.5px}
        footer ul{list-style:none;padding:0;margin:0;display:grid;gap:8px}
        footer a:hover{color:#fff}
        .foot-bottom{border-top:1px solid #1e293b;margin-top:36px;padding-top:20px;display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px;font-size:13.5px}
        .dev{background:#fffbeb;border:1px dashed #f59e0b;border-radius:12px;padding:10px 14px;font-size:14px;margin-top:18px}

        @media (max-width: 1000px){
            .hero .wrap,.split{grid-template-columns:1fr}
            .g4,.trust-grid,.steps{grid-template-columns:repeat(2,1fr)}
            .g3{grid-template-columns:repeat(2,1fr)}
            .plans{grid-template-columns:1fr;max-width:460px;margin:0 auto}
            .foot{grid-template-columns:1fr 1fr}
            .f1{left:0}.f2{right:0}
        }
        @media (max-width: 680px){
            section{padding:64px 0}
            .nav-links,.nav .btn{display:none}
            .menu-btn{display:block}
            .nav.open .nav-links{display:flex;position:absolute;top:68px;left:0;right:0;flex-direction:column;background:#fff;padding:16px 22px;border-bottom:1px solid var(--line)}
            .compare,.g4,.g3,.trust-grid,.steps{grid-template-columns:1fr}
            .float{display:none}
            .cta{padding:42px 22px}
        }
    </style>
</head>
<body>

<!-- ===== Nav ===== -->
<nav class="nav" id="nav">
    <div class="wrap">
        <a href="/" class="logo"><span class="logo-mark">{!! $ic('store', 20) !!}</span>{{ $appName }}</a>
        <div class="nav-links">
            <a href="#features">ফিচার</a>
            <a href="#how">কীভাবে কাজ করে</a>
            <a href="#pricing">প্রাইসিং</a>
            <a href="#faq">প্রশ্নোত্তর</a>
            <a href="#login">শপে লগইন</a>
        </div>
        <a href="{{ $signupUrl }}" class="btn btn-primary">ফ্রি শুরু করুন</a>
        <button class="menu-btn" type="button" aria-label="মেনু" onclick="document.getElementById('nav').classList.toggle('open')">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
        </button>
    </div>
</nav>

<!-- ===== Hero ===== -->
<header class="hero">
    <div class="wrap">
        <div>
            <span class="eyebrow">ফেসবুক ও ইনস্টাগ্রাম সেলারদের জন্য</span>
            <h1>বিজ্ঞাপনের ভিজিটরকে <span>অর্ডারে রূপান্তর</span> করুন, নিজের অনলাইন শপে</h1>
            <p class="lead">ক্যাটাগরি, কার্ট আর সাইজ-রং বাছাইসহ পুরো প্রোডাক্ট ক্যাটালগের শপ, যা ৫ মিনিটে আপনার নিজের ঠিকানায় চালু হবে। ক্যাশ অন ডেলিভারি ও WhatsApp অর্ডার, ডেলিভারি চার্জ, প্রোমো কোড আর অর্ডার ম্যানেজমেন্ট, সব এক জায়গায়। কোডিং বা ডেভেলপার লাগবে না।</p>
            <div class="hero-cta">
                <a href="{{ $signupUrl }}" class="btn btn-primary">{{ $bn($trialDays) }} দিন ফ্রি ট্রায়াল শুরু করুন →</a>
                @if($demoUrl)
                    <a href="{{ $demoUrl }}" target="_blank" rel="noopener" class="btn btn-ghost">ডেমো শপ দেখুন</a>
                @else
                    <a href="#how" class="btn btn-ghost">কীভাবে কাজ করে</a>
                @endif
            </div>
            <div class="trust">
                <span>{!! $ic('check', 17) !!} কোনো কার্ড লাগবে না</span>
                <span>{!! $ic('check', 17) !!} সম্পূর্ণ বাংলায়</span>
                <span>{!! $ic('check', 17) !!} ফ্রি SSL (https)</span>
            </div>
        </div>

        <div class="mock" aria-hidden="true">
            <div class="browser">
                <div class="browser-bar"><span class="dot"></span><span class="dot"></span><span class="dot"></span>
                    <span class="url">{!! $ic('lock', 12) !!} yourshop.{{ $baseDomain }}</span></div>
                <div class="shop">
                    <div class="shop-hero">
                        <div><b>প্রিমিয়াম অটোমেটিক রিস্টওয়াচ</b><small>ক্যাশ অন ডেলিভারি · সারা দেশে</small><br><span class="pill">৳২,৪৯৯ — অর্ডার করুন</span></div>
                        <div class="img">{!! $ic('box', 40) !!}</div>
                    </div>
                    <div class="shop-row">
                        <div><b>১০০% অরিজিনাল</b>গ্যারান্টি</div>
                        <div><b>৩ দিনে</b>ডেলিভারি</div>
                        <div><b>কম্বো অফার</b>২টিতে ছাড়</div>
                    </div>
                    <div class="shop-form"><i style="width:70%"></i><i></i><i style="width:55%"></i><span class="go">অর্ডার নিশ্চিত করুন</span></div>
                </div>
            </div>
            <div class="float f1"><span class="ic">{!! $ic('cart', 18) !!}</span><div><b>নতুন অর্ডার!</b><small>রহিম, ঢাকা · ৳২,৫৫৯</small></div></div>
            <div class="float f2"><span class="ic">{!! $ic('tag', 18) !!}</span><div><b>প্রোমো কোড</b><small>EID10 · ১০% ছাড়</small></div></div>
        </div>
    </div>
</header>

<!-- ===== Problem vs solution ===== -->
<section>
    <div class="wrap">
        <div class="sec-head">
            <span class="eyebrow">কেন দরকার</span>
            <h2>ইনবক্সে অর্ডার নেওয়া আর কত দিন?</h2>
            <p>বিজ্ঞাপনে টাকা খরচ হয়, কিন্তু অনেক ক্রেতা ইনবক্সে উত্তরের অপেক্ষায় থেকে চলে যান। নিজস্ব শপে ক্রেতা নিজেই প্রোডাক্ট বেছে কার্টে নিয়ে অর্ডার দেন, এই ক্ষতি বন্ধ হয়।</p>
        </div>
        <div class="compare">
            <div class="cmp bad">
                <h3>{!! $ic('x', 22) !!} শুধু ফেসবুক পেজ দিয়ে বিক্রি</h3>
                <ul>
                    <li>{!! $ic('x', 18) !!}<span>প্রতিটি ক্রেতাকে আলাদা করে দাম, ডেলিভারি চার্জ আর ঠিকানা জিজ্ঞেস করতে হয়</span></li>
                    <li>{!! $ic('x', 18) !!}<span>রাতে বা ব্যস্ত সময়ে মেসেজের উত্তর দেরিতে যায়, অর্ডার হাতছাড়া হয়</span></li>
                    <li>{!! $ic('x', 18) !!}<span>অর্ডারের হিসাব খাতা বা এক্সেলে, প্রায়ই ভুল হয়</span></li>
                    <li>{!! $ic('x', 18) !!}<span>সব প্রোডাক্ট, দাম আর সাইজ-রং এক জায়গায় গুছিয়ে দেখানো যায় না</span></li>
                </ul>
            </div>
            <div class="cmp good">
                <h3>{!! $ic('check', 22) !!} {{ $appName }} দিয়ে নিজের শপ</h3>
                <ul>
                    <li>{!! $ic('check', 18) !!}<span>ক্রেতা নিজেই এলাকা বেছে অর্ডার দেন, ডেলিভারি চার্জ নিজে থেকে যোগ হয়</span></li>
                    <li>{!! $ic('check', 18) !!}<span>২৪ ঘণ্টা অর্ডার নেওয়া চলে, আপনি ঘুমালেও</span></li>
                    <li>{!! $ic('check', 18) !!}<span>সব অর্ডার এক ড্যাশবোর্ডে, অবস্থা অনুযায়ী সাজানো</span></li>
                    <li>{!! $ic('check', 18) !!}<span>ক্যাটাগরি অনুযায়ী সাজানো প্রোডাক্ট, কার্ট, রিভিউ আর FAQ সহ বিশ্বাসযোগ্য শপ</span></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ===== Who is it for ===== -->
<section class="bg-soft">
    <div class="wrap">
        <div class="sec-head">
            <span class="eyebrow">কারা ব্যবহার করবেন</span>
            <h2>যাদের অনেক প্রোডাক্ট, কিন্তু অর্ডার আসে ইনবক্সে</h2>
            <p>বড় ই-কমার্স সাইটের জটিলতা নেই, শুধু যা দরকার তাই।</p>
        </div>
        <div class="grid g4">
            <div class="card"><div class="ic">{!! $ic('megaphone') !!}</div><h3>ফেসবুক ও ইনস্টাগ্রাম সেলার</h3><p>বিজ্ঞাপনের লিংক সরাসরি অর্ডার পেজে দিন। ক্রেতা এক পেজেই সব দেখে অর্ডার দেবেন।</p></div>
            <div class="card"><div class="ic">{!! $ic('box') !!}</div><h3>পোশাক, গ্যাজেট ও লাইফস্টাইল দোকান</h3><p>ক্যাটাগরি আর সাব-ক্যাটাগরিতে সাজানো ক্যাটালগ, সাইজ ও রং বাছাই করে কার্টে অর্ডার।</p></div>
            <div class="card"><div class="ic">{!! $ic('truck') !!}</div><h3>রেস্টুরেন্ট ও ক্লাউড কিচেন</h3><p>মেনু অনলাইনে দিন, পোর্শন সাইজ বেছে ক্রেতা অর্ডার করেন, আপনি অ্যাডমিনে সাথে সাথে নোটিফিকেশন পান।</p></div>
            <div class="card"><div class="ic">{!! $ic('briefcase') !!}</div><h3>রিসেলার ও এজেন্সি</h3><p>প্রতিটি ব্র্যান্ড বা ক্লায়েন্টের জন্য আলাদা শপ, আলাদা অর্ডার, হিসাব আর স্টাফ অ্যাকাউন্ট।</p></div>
        </div>
    </div>
</section>

<!-- ===== Features ===== -->
<section id="features">
    <div class="wrap">
        <div class="sec-head">
            <span class="eyebrow">ফিচার</span>
            <h2>একটা শপ চালাতে যা লাগে, সবই আছে</h2>
            <p>প্রতিটি ফিচার বাংলাদেশের অনলাইন বিক্রির কথা ভেবে বানানো।</p>
        </div>
        <div class="grid g3">
            <div class="card"><div class="ic">{!! $ic('layout') !!}</div><h3>ক্যাটালগ ও কার্টসহ শপ</h3><p>হিরো ব্যানার, ক্যাটাগরি ও সাব-ক্যাটাগরি ফিল্টার, প্রোডাক্ট কার্ড, কার্ট, রিভিউ আর FAQ। সব অ্যাডমিন থেকে বদলানো যায়, কোড ছাড়া।</p></div>
            <div class="card"><div class="ic">{!! $ic('cart') !!}</div><h3>ক্যাশ অন ডেলিভারি অর্ডার</h3><p>পেজেই অর্ডার ফর্ম আর কার্ট। দাম সার্ভারে যাচাই হয়, তাই কেউ ভুয়া দামে অর্ডার দিতে পারে না।</p></div>
            <div class="card"><div class="ic">{!! $ic('truck') !!}</div><h3>ডেলিভারি এরিয়া ও চার্জ</h3><p>ঢাকার ভেতরে, ঢাকার বাইরে বা জেলা অনুযায়ী আলাদা চার্জ। ক্রেতা বেছে নিলেই মোট দাম নিজে থেকে হিসাব হয়।</p></div>
            <div class="card"><div class="ic">{!! $ic('tag') !!}</div><h3>প্রোমো কোড ও কম্বো অফার</h3><p>শতাংশ বা নির্দিষ্ট টাকার ছাড়, মেয়াদ, ন্যূনতম অর্ডার আর ব্যবহারের সীমা। কম্বো আর প্রাইস হাইলাইট সেকশনও আছে।</p></div>
            <div class="card"><div class="ic">{!! $ic('chart') !!}</div><h3>অর্ডার ম্যানেজমেন্ট ও ড্যাশবোর্ড</h3><p>Pending থেকে Delivered পর্যন্ত অবস্থা ধরে অর্ডার সাজান। আজকের বিক্রি, মাসিক ট্রেন্ড আর সাম্প্রতিক অর্ডার এক নজরে।</p></div>
            <div class="card"><div class="ic">{!! $ic('globe') !!}</div><h3>নিজের ঠিকানা ও ডোমেইন</h3><p>শুরুতেই yourshop.{{ $baseDomain }}। Growth ও Pro প্ল্যানে নিজের ডোমেইন (যেমন yourbrand.com) যুক্ত করা যায়।</p></div>
            <div class="card"><div class="ic">{!! $ic('star') !!}</div><h3>রিভিউ, টেস্টিমোনিয়াল ও FAQ</h3><p>ক্রেতার রিভিউ, ছবি-রিভিউ আর প্রশ্নোত্তর দেখিয়ে আস্থা তৈরি করুন, যাতে বেশি মানুষ অর্ডার দেন।</p></div>
            <div class="card"><div class="ic">{!! $ic('users') !!}</div><h3>স্টাফ ও রোল-পারমিশন</h3><p>ম্যানেজার আর স্টাফ যোগ করুন। কে কী দেখতে বা বদলাতে পারবে, তা ঠিক করে দিন।</p></div>
            <div class="card"><div class="ic">{!! $ic('search') !!}</div><h3>SEO ও শেয়ার-রেডি</h3><p>মেটা টাইটেল, ডেসক্রিপশন আর ফেসবুকে শেয়ারের ছবি (OG image) নিজে বসান। মোবাইলে দ্রুত লোড হয়।</p></div>
        </div>
    </div>
</section>

<!-- ===== How it works ===== -->
<section id="how" class="bg-soft">
    <div class="wrap">
        <div class="sec-head">
            <span class="eyebrow">কীভাবে কাজ করে</span>
            <h2>আজই শুরু, আজই প্রথম অর্ডার</h2>
            <p>সাইনআপ থেকে লাইভ শপ পর্যন্ত চারটি সহজ ধাপ।</p>
        </div>
        <div class="steps">
            <div class="step"><h3>সাইনআপ করুন</h3><p>শপের নাম আর ঠিকানা বেছে নিন। ইমেইলে আসা কোড দিয়ে যাচাই করুন।</p><span class="time">১ মিনিট</span></div>
            <div class="step"><h3>শপ তৈরি হয়ে যায়</h3><p>ডিজাইন করা শপ, নমুনা ক্যাটাগরি ও প্রোডাক্ট আর অ্যাডমিন প্যানেলসহ শপ নিজে থেকে তৈরি হয়।</p><span class="time">কয়েক সেকেন্ড</span></div>
            <div class="step"><h3>সেটআপ উইজার্ড</h3><p>লোগো, প্রোডাক্ট, দাম, ডেলিভারি এরিয়া আর যোগাযোগের নম্বর দিন, ধাপে ধাপে।</p><span class="time">৩ মিনিট</span></div>
            <div class="step"><h3>লিংক শেয়ার করুন</h3><p>শপের লিংক ফেসবুক পোস্ট বা বিজ্ঞাপনে দিন। অর্ডার এলে ড্যাশবোর্ডে দেখবেন।</p><span class="time">প্রথম অর্ডার!</span></div>
        </div>
    </div>
</section>

<!-- ===== Admin ===== -->
<section>
    <div class="wrap split">
        <div>
            <span class="eyebrow">অ্যাডমিন প্যানেল</span>
            <h2 style="font-size:clamp(26px,3.2vw,36px)">পুরো ব্যবসা এক জায়গা থেকে চালান</h2>
            <p style="color:var(--muted);font-size:17.5px;margin:12px 0 0">মোবাইল বা কম্পিউটার, যেখান থেকে খুশি লগইন করুন।</p>
            <ul class="checks">
                <li><span class="c">{!! $ic('check', 15) !!}</span><div><b>অর্ডার ও কাস্টমার</b><span>অবস্থা বদলান, নোট রাখুন, কাস্টমারের তালিকা দেখুন</span></div></li>
                <li><span class="c">{!! $ic('check', 15) !!}</span><div><b>কনটেন্ট ম্যানেজমেন্ট</b><span>হিরো, গ্যালারি, অফার, FAQ, কোন সেকশন দেখাবে, সব নিজে ঠিক করুন</span></div></li>
                <li><span class="c">{!! $ic('check', 15) !!}</span><div><b>প্রোডাক্ট, ক্যাটাগরি ও অ্যাট্রিবিউট</b><span>রং, সাইজের মতো ভ্যারিয়েন্টসহ</span></div></li>
                <li><span class="c">{!! $ic('check', 15) !!}</span><div><b>বিলিং ও প্ল্যান</b><span>ব্যবহারের হিসাব, ইনভয়েস, bKash/Nagad বা অনলাইনে পেমেন্ট</span></div></li>
                <li><span class="c">{!! $ic('check', 15) !!}</span><div><b>সব ডাটা ডাউনলোড</b><span>যেকোনো সময় নিজের শপের সব তথ্য এক্সপোর্ট করুন</span></div></li>
            </ul>
        </div>
        <div class="dash" aria-hidden="true">
            <div class="dash-k">
                <div><small>আজকের অর্ডার</small><b>২৪</b></div>
                <div><small>আজকের বিক্রি</small><b>৳৫৯,৯৭৬</b></div>
                <div><small>পেন্ডিং</small><b>৭</b></div>
            </div>
            <div class="bars"><i style="height:35%"></i><i style="height:52%"></i><i style="height:44%"></i><i style="height:68%"></i><i style="height:60%"></i><i style="height:82%"></i><i style="height:74%"></i><i style="height:95%"></i></div>
            <div class="orders">
                <div><span>ORD-7F3A · রহিম, মিরপুর</span><span class="st n">নতুন</span></div>
                <div><span>ORD-91C2 · সাবিনা, চট্টগ্রাম</span><span class="st s">শিপড</span></div>
                <div><span>ORD-4B8E · তানভীর, সিলেট</span><span class="st d">ডেলিভারড</span></div>
            </div>
        </div>
    </div>
</section>

<!-- ===== Pricing ===== -->
<section id="pricing" class="bg-soft">
    <div class="wrap">
        <div class="sec-head">
            <span class="eyebrow">প্রাইসিং</span>
            <h2>সহজ, স্বচ্ছ দাম</h2>
            <p>সব প্ল্যানে {{ $bn($trialDays) }} দিনের ফ্রি ট্রায়াল। কোনো লুকানো চার্জ নেই, যেকোনো সময় প্ল্যান বদলানো বা বাতিল করা যায়।</p>
        </div>
        @if($plans->isNotEmpty())
            <div class="center"><div class="toggle" role="tablist">
                <button type="button" class="on" data-cycle="monthly">মাসিক</button>
                <button type="button" data-cycle="yearly">বাৎসরিক <span class="save">২ মাস ফ্রি</span></button>
            </div></div>
            <div class="plans">
                @foreach($plans as $plan)
                    @php $l = $plan->limits ?? []; @endphp
                    <div class="plan {{ $plan->slug === $featured ? 'feat' : '' }}">
                        @if($plan->slug === $featured)<span class="badge">সবচেয়ে জনপ্রিয়</span>@endif
                        <img src="/saas/package-{{ $plan->package }}.svg" alt="" width="240" height="150" style="width:100%;height:auto;border-radius:10px;margin-bottom:12px">
                        <h3>{{ $plan->name }}</h3>
                        <div class="for">
                            @switch($plan->package)
                                @case('basic') এক প্রোডাক্টের ল্যান্ডিং পেজ @break
                                @case('medium') এক পেজে অনেক প্রোডাক্ট, ক্যাটাগরি আর কার্ট @break
                                @case('pro') অনেক পেজের পূর্ণ ই-কমার্স ওয়েবসাইট @break
                            @endswitch
                        </div>
                        <div class="price">
                            <span class="p-month">৳{{ $money($plan->price_monthly) }}<small> /মাস</small></span>
                            <span class="p-year" hidden>৳{{ $money($plan->price_yearly) }}<small> /বছর</small></span>
                        </div>
                        <div class="yr"><span class="p-year" hidden>মাসে প্রায় ৳{{ $money(round($plan->price_yearly / 12)) }}</span></div>
                        <ul>
                            <li>{!! $ic('check', 17) !!}<span>প্রোডাক্ট: {{ $limitText($l['max_products'] ?? null, 'টি') }}</span></li>
                            <li>{!! $ic('check', 17) !!}<span>মাসিক অর্ডার: {{ $limitText($l['max_orders_per_month'] ?? null, 'টি') }}</span></li>
                            <li>{!! $ic('check', 17) !!}<span>অ্যাডমিন ইউজার: {{ $limitText($l['max_staff'] ?? null, ' জন') }}</span></li>
                            <li>{!! $ic('check', 17) !!}<span>স্টোরেজ: {{ isset($l['storage_mb']) ? ($l['storage_mb'] >= 1024 ? $bn(round($l['storage_mb'] / 1024)) . ' GB' : $bn($l['storage_mb']) . ' MB') : 'আনলিমিটেড' }}</span></li>
                            <li>{!! $ic('check', 17) !!}<span>{{ ['basic' => 'ল্যান্ডিং পেজের ১৬টি সেকশন', 'medium' => 'ক্যাটাগরি, সাইজ/কালার, কার্ট', 'pro' => 'শপ, প্রোডাক্ট, চেকআউট ও ব্লগ পেজ'][$plan->package] ?? 'অর্ডার, প্রোমো কোড, ড্যাশবোর্ড' }}</span></li>
                            <li class="{{ !empty($l['custom_domain']) ? '' : 'off' }}">{!! $ic(!empty($l['custom_domain']) ? 'check' : 'x', 17) !!}<span>নিজের ডোমেইন</span></li>
                            <li class="{{ !empty($l['remove_branding']) ? '' : 'off' }}">{!! $ic(!empty($l['remove_branding']) ? 'check' : 'x', 17) !!}<span>"Powered by" ব্যাজ ছাড়া</span></li>
                            <li class="{{ !empty($l['sms_notifications']) ? '' : 'off' }}">{!! $ic(!empty($l['sms_notifications']) ? 'check' : 'x', 17) !!}<span>SMS নোটিফিকেশন</span></li>
                        </ul>
                        <a href="{{ $signupUrl }}?plan={{ $plan->slug }}" class="btn {{ $plan->slug === $featured ? 'btn-primary' : 'btn-ghost' }}">ফ্রি ট্রায়াল শুরু করুন</a>
                        @if($demos[$plan->package] ?? null)<a href="{{ $demos[$plan->package] }}" target="_blank" rel="noopener" style="display:block;text-align:center;margin-top:10px">এই প্যাকেজের ডেমো দেখুন</a>@endif
                    </div>
                @endforeach
            </div>
            <p class="price-note">পেমেন্ট: bKash, Nagad, Rocket বা অনলাইনে কার্ডে। ট্রায়ালের সময় কোনো পেমেন্ট লাগে না।</p>
        @endif
    </div>
</section>

<!-- ===== Trust ===== -->
<section>
    <div class="wrap">
        <div class="sec-head">
            <span class="eyebrow">নিরাপত্তা ও আস্থা</span>
            <h2>আপনার ব্যবসার তথ্য নিরাপদ</h2>
        </div>
        <div class="trust-grid">
            <div class="tcard"><span class="ic">{!! $ic('shield') !!}</span><div><h3>প্রতিটি শপ আলাদা</h3><p>এক শপের অর্ডার বা কাস্টমার অন্য কেউ দেখতে পারে না</p></div></div>
            <div class="tcard"><span class="ic">{!! $ic('lock') !!}</span><div><h3>ফ্রি SSL (https)</h3><p>প্রতিটি শপ নিরাপদ সংযোগে চলে, ব্রাউজারে তালার চিহ্নসহ</p></div></div>
            <div class="tcard"><span class="ic">{!! $ic('card') !!}</span><div><h3>যাচাই করা দাম</h3><p>অর্ডারের দাম সবসময় সার্ভারে হিসাব হয়, ভুয়া দামে অর্ডার হয় না</p></div></div>
            <div class="tcard"><span class="ic">{!! $ic('download') !!}</span><div><h3>ডাটা আপনার</h3><p>যেকোনো সময় সব তথ্য ডাউনলোড করুন, বাতিলের পরেও কিছুদিন</p></div></div>
        </div>
    </div>
</section>

<!-- ===== FAQ ===== -->
<section id="faq" class="bg-soft">
    <div class="wrap">
        <div class="sec-head">
            <span class="eyebrow">প্রশ্নোত্তর</span>
            <h2>সাধারণ জিজ্ঞাসা</h2>
        </div>
        <div class="faq">
            <details open><summary>ফ্রি ট্রায়ালে কি সব ফিচার পাওয়া যায়?</summary><p>হ্যাঁ। আপনার বাছাই করা প্ল্যানের সব ফিচার {{ $bn($trialDays) }} দিন ফ্রি ব্যবহার করতে পারবেন। কোনো কার্ড বা পেমেন্ট তথ্য লাগবে না।</p></details>
            <details><summary>ওয়েবসাইট বানাতে কি কোডিং জানতে হবে?</summary><p>না। সাইনআপের সাথে সাথে ডিজাইন করা শপ তৈরি হয়ে যায়। লেখা, ছবি, দাম, সব অ্যাডমিন প্যানেল থেকে ফর্ম পূরণ করে বদলানো যায়।</p></details>
            <details><summary>ট্রায়াল শেষে পেমেন্ট না করলে কী হবে?</summary><p>শপ সাময়িকভাবে বন্ধ হবে, তবে আপনার সব প্রোডাক্ট, অর্ডার আর কনটেন্ট নিরাপদ থাকবে। পেমেন্ট করলেই আবার আগের মতো চালু হবে।</p></details>
            <details><summary>নিজের ডোমেইন (যেমন mybrand.com) ব্যবহার করা যাবে?</summary><p>হ্যাঁ, Growth ও Pro প্ল্যানে। অ্যাডমিন প্যানেল থেকে ডোমেইন যোগ করলে কোন DNS রেকর্ড বসাতে হবে তা দেখানো হয়, যাচাই হলেই শপ ওই ডোমেইনে চলবে।</p></details>
            <details><summary>পেমেন্ট কীভাবে করব?</summary><p>অ্যাডমিন প্যানেলের "বিলিং" পেজ থেকে bKash, Nagad বা Rocket-এ পাঠিয়ে Transaction ID দিন, অথবা অনলাইনে কার্ডে পেমেন্ট করুন। মাসিক বা বাৎসরিক, যেটা সুবিধা।</p></details>
            <details><summary>প্ল্যান কি পরে বদলানো যায়?</summary><p>হ্যাঁ, যেকোনো সময় বড় বা ছোট প্ল্যানে যেতে পারবেন। ছোট প্ল্যানে যেতে হলে আপনার বর্তমান প্রোডাক্ট আর ইউজারের সংখ্যা নতুন প্ল্যানের সীমার মধ্যে থাকতে হবে।</p></details>
            <details><summary>ক্রেতাদের কি অ্যাকাউন্ট খুলতে হয়?</summary><p>না। ক্রেতা শুধু নাম, ফোন আর ঠিকানা দিয়ে অর্ডার দেন, তাই অর্ডার দেওয়া খুব সহজ।</p></details>
        </div>
    </div>
</section>

<!-- ===== CTA + shop login ===== -->
<section id="login">
    <div class="wrap">
        <div class="cta">
            <h2>আজই আপনার অনলাইন শপ চালু করুন</h2>
            <p>{{ $bn($trialDays) }} দিন ফ্রি। কার্ড লাগবে না। ৫ মিনিটে লাইভ।</p>
            <div class="hero-cta">
                <a href="{{ $signupUrl }}" class="btn btn-light">ফ্রি শপ খুলুন →</a>
                @if($demoUrl)<a href="{{ $demoUrl }}" target="_blank" rel="noopener" class="btn btn-ghost">ডেমো দেখুন</a>@endif
            </div>
        </div>

        <div class="center" style="margin-top:42px">
            <h3 style="font-size:20px">আগে থেকেই শপ আছে?</h3>
            <p style="color:var(--muted);margin:4px 0 0">আপনার শপের নাম লিখে অ্যাডমিন প্যানেলে যান</p>
            <form class="login-box" id="shopLogin">
                <input id="shopSlug" placeholder="yourshop" autocomplete="off" aria-label="শপের নাম" pattern="[a-zA-Z0-9-]{3,40}" required>
                <span>.{{ $baseDomain }}</span>
                <button class="btn btn-primary" type="submit">লগইন</button>
            </form>
        </div>

        @if($devShops->isNotEmpty())
            <div class="dev">লোকাল ডেভেলপমেন্ট, ডেমো শপ:
                @foreach($devShops as $shop)
                    <a style="color:var(--brand)" href="{{ request()->getScheme() }}://{{ $shop->slug }}.{{ $baseDomain }}{{ in_array(request()->getPort(), [80, 443]) ? '' : ':' . request()->getPort() }}">{{ $shop->name }}</a>@if(!$loop->last), @endif
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- ===== Footer ===== -->
<footer>
    <div class="wrap">
        <div class="foot">
            <div>
                <a href="/" class="logo" style="color:#fff"><span class="logo-mark">{!! $ic('store', 20) !!}</span>{{ $appName }}</a>
                <p style="margin:14px 0 0;max-width:320px">বাংলাদেশের অনলাইন সেলার ও দোকানের জন্য মাল্টি-প্রোডাক্ট অনলাইন শপ প্ল্যাটফর্ম।</p>
            </div>
            <div><h4>প্রোডাক্ট</h4><ul><li><a href="#features">ফিচার</a></li><li><a href="#pricing">প্রাইসিং</a></li>@if($demoUrl)<li><a href="{{ $demoUrl }}" target="_blank" rel="noopener">ডেমো শপ</a></li>@endif<li><a href="{{ $signupUrl }}">শপ খুলুন</a></li></ul></div>
            <div><h4>সাহায্য</h4><ul><li><a href="/help">সাহায্য কেন্দ্র</a></li><li><a href="#faq">প্রশ্নোত্তর</a></li><li><a href="#login">শপে লগইন</a></li></ul></div>
            <div><h4>নীতিমালা</h4><ul><li><a href="/terms">ব্যবহারের শর্তাবলি</a></li><li><a href="/privacy">গোপনীয়তা নীতি</a></li><li><a href="/refund">রিফান্ড নীতি</a></li></ul></div>
        </div>
        <div class="foot-bottom">
            <span>© {{ $bn(now()->year) }} {{ $appName }}। সর্বস্বত্ব সংরক্ষিত।</span>
            <span>নিরাপদ সংযোগ (SSL) · বাংলাদেশে তৈরি</span>
        </div>
    </div>
</footer>

<script>
    // Monthly / yearly price toggle
    document.querySelectorAll('.toggle button').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var yearly = btn.dataset.cycle === 'yearly';
            document.querySelectorAll('.toggle button').forEach(function (b) { b.classList.toggle('on', b === btn); });
            document.querySelectorAll('.p-month').forEach(function (el) { el.hidden = yearly; });
            document.querySelectorAll('.p-year').forEach(function (el) { el.hidden = !yearly; });
        });
    });

    // "Already have a shop?" → https://{slug}.{base}/login
    document.getElementById('shopLogin').addEventListener('submit', function (e) {
        e.preventDefault();
        var slug = document.getElementById('shopSlug').value.trim().toLowerCase().replace(/[^a-z0-9-]/g, '');
        if (!slug) return;
        var port = location.port ? ':' + location.port : '';
        location.href = location.protocol + '//' + slug + '.{{ $baseDomain }}' + port + '/login';
    });

    // Close the mobile menu after choosing a section
    document.querySelectorAll('.nav-links a').forEach(function (a) {
        a.addEventListener('click', function () { document.getElementById('nav').classList.remove('open'); });
    });
</script>
</body>
</html>
