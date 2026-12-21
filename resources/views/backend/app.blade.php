<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light" data-accent="indigo" data-sidebar="light">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex, nofollow" />
    <meta name="theme-color" content="#ffffff" />
    <meta name="app-context" content="{{ $context }}" />
    <meta name="base-domain" content="{{ config('tenancy.base_domain') }}" />
    <meta name="tenant-id" content="{{ tenancy()->id() }}" />
    <title>{{ config('app.name', 'Laravel') }} · Admin</title>

    {{--
        Apply the saved appearance before first paint, so there is no flash of
        the wrong theme. Keep defaults in sync with resources/js/backend/utils/theme.js.
    --}}
    <script>
        (function () {
            var root = document.documentElement;
            try {
                var store = window.localStorage;
                var mode = store.getItem('app-theme-mode');
                if (mode !== 'light' && mode !== 'dark' && mode !== 'system') {
                    mode = store.getItem('use-system-theme') === 'true' ? 'system'
                        : store.getItem('app-theme') === 'dark-theme' ? 'dark' : 'system';
                }
                var dark = mode === 'dark' || (mode === 'system' && !!window.matchMedia &&
                    window.matchMedia('(prefers-color-scheme: dark)').matches);
                var prefs = JSON.parse(store.getItem('admin-ui-prefs') || '{}') || {};
                root.setAttribute('data-theme', dark ? 'dark' : 'light');
                root.classList.add(dark ? 'dark-theme' : 'light-theme');
                root.style.colorScheme = dark ? 'dark' : 'light';
                if (prefs.accent) root.setAttribute('data-accent', prefs.accent);
                if (prefs.sidebar) root.setAttribute('data-sidebar', prefs.sidebar);
            } catch (e) {
                root.classList.add('light-theme');
            }
        })();
    </script>

    <link rel="icon" href="{{ asset('backend/assets/images/favicon.ico') }}" type="image/x-icon" />

    {{-- Typeface --}}
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin />
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    {{-- Vendor styles --}}
    <link href="{{ asset('backend/assets/css/pace.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/assets/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/assets/css/icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/assets/plugins/summernote/dist/summernote-bs4.css') }}" rel="stylesheet" />

    {{-- Request progress bar (restarted by plugins/axios_setup.js) --}}
    <script src="{{ asset('backend/assets/js/pace.min.js') }}"></script>

    {{-- jQuery plugins used by the rich-text editor and tag inputs; deferred, they run before the app --}}
    <script src="/backend/assets/js/jquery.min.js" defer></script>
    <script src="{{ asset('backend/assets/plugins/summernote/dist/summernote-bs4.min.js') }}" defer></script>
    <script src="{{ asset('backend/assets/plugins/inputtags/js/bootstrap-tagsinput.js') }}" defer></script>

    {{-- Design system (resources/css/admin) + application --}}
    @vite(['resources/css/admin/app.css', 'resources/js/backend/Views/app.js'])
</head>

<body id="body">
    <div id="app">
        <app></app>
    </div>
</body>

</html>
