<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <?php
    /* ── Server-rendered SEO / OG meta tags ──────────────────────────────── */
    try {
        $SettingTitle = \Modules\Management\SettingManagement\WebsiteSettings\Database\Models\Model::class;
        $SettingValue = \Modules\Management\SettingManagement\WebsiteSettings\Database\Models\SettingValueModel::class;

        // every SEO setting in one cached look-up (title => its first value), instead of two queries per setting on every page
        $settingsMap = \App\Support\ShopCache::remember('seo-settings', 600, function () use ($SettingTitle, $SettingValue) {
            $first  = $SettingTitle::query()->orderBy('id')->get(['id', 'title'])->unique('title');
            $values = $SettingValue::query()->whereIn('setting_title_id', $first->pluck('id'))->orderBy('id')->get(['setting_title_id', 'value'])->unique('setting_title_id')->pluck('value', 'setting_title_id');

            return $first->mapWithKeys(fn ($row) => [$row->title => $values[$row->id] ?? null])->all();
        });
        $getSetting = fn (string $key): ?string => isset($settingsMap[$key]) ? (string) $settingsMap[$key] : null;

        $seoTitle    = $getSetting('meta_title')       ?: ($getSetting('site_name')    ?: config('app.name'));
        $seoDesc     = $getSetting('meta_description') ?: '';
        $seoKeywords = $getSetting('meta_keywords')    ?: '';
        $canonical   = $getSetting('canonical_url')    ?: request()->url();
        $siteName    = $getSetting('site_name')        ?: config('app.name');
        $robots      = $getSetting('robots')           ?: 'index, follow';
        $ogType      = $getSetting('og_type')          ?: 'website';

        /* OG image: prefer dedicated og_image, fallback to site logo */
        $ogImageRaw  = $getSetting('og_image') ?: $getSetting('image');
        $ogImage     = '';
        if ($ogImageRaw) {
            $ogImage = str_starts_with($ogImageRaw, 'http')
                ? $ogImageRaw
                : asset($ogImageRaw);
        }

        /* Favicon */
        $faviconRaw  = $getSetting('fabicon') ?: $getSetting('image');
        $faviconUrl  = $faviconRaw
            ? (str_starts_with($faviconRaw, 'http') ? $faviconRaw : asset($faviconRaw))
            : '';
    } catch (\Exception $e) {
        $seoTitle = config('app.name'); $seoDesc = ''; $seoKeywords = '';
        $canonical = request()->url(); $siteName = config('app.name');
        $robots = 'index, follow'; $ogType = 'website';
        $ogImage = ''; $faviconUrl = '';
    }
    ?>

    {{-- Primary SEO --}}
    {{-- inertia attributes: the page's own <Head> replaces these two instead of adding a second one --}}
    <title inertia>{{ $seoTitle }}</title>
    <meta inertia="description" name="description" content="{{ $seoDesc }}">
    @if($seoKeywords)
    <meta name="keywords" content="{{ $seoKeywords }}">
    @endif
    <meta name="robots" content="{{ $robots }}">
    <link rel="canonical" href="{{ $canonical }}">
    @if($faviconUrl)
    <link rel="icon" href="{{ $faviconUrl }}">
    <link rel="shortcut icon" href="{{ $faviconUrl }}">
    @endif

    {{-- Open Graph (Facebook, WhatsApp, LinkedIn) --}}
    <meta property="og:type"        content="{{ $ogType }}">
    <meta property="og:title"       content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDesc }}">
    <meta property="og:url"         content="{{ $canonical }}">
    <meta property="og:site_name"   content="{{ $siteName }}">
    @if($ogImage)
    <meta property="og:image"        content="{{ $ogImage }}">
    <meta property="og:image:width"  content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt"    content="{{ $seoTitle }}">
    @endif

    {{-- Twitter / X Card --}}
    <meta name="twitter:card"        content="{{ $ogImage ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title"       content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDesc }}">
    @if($ogImage)
    <meta name="twitter:image" content="{{ $ogImage }}">
    @endif

    {{-- Links --}}
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

    {{-- Inertia Head (client-side overrides) --}}
    @inertiaHead

    {{-- Initialize Theme Manager --}}
    <script src="{{ asset('js/themeManager.js') }}"></script>
    <style>
        body { margin: 0; padding: 0; }
    </style>
</head>

<body>

    @inertia

    {{-- plugins --}}
    <script src="{{ asset('plugins/js/jquery.min.js') }}"></script>
    {{-- resource & vite --}}
    @vite(['resources/js/frontend/app.js'])
</body>

</html>
