<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    {{-- Base Meta Tags --}}
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Custom Meta Tags --}}
    @yield('meta_tags')

    {{-- Title --}}
    <title>
        @yield('title_prefix', config('adminlte.title_prefix', ''))
        @yield('title', config('adminlte.title', 'AdminLTE 3'))
        @yield('title_postfix', config('adminlte.title_postfix', ''))
    </title>

    {{-- Custom stylesheets (pre AdminLTE) --}}
    @yield('adminlte_css_pre')

    {{-- Base Stylesheets (depends on Laravel asset bundling tool) --}}
    @if(config('adminlte.enabled_laravel_mix', false))
        <link rel="stylesheet" href="{{ mix(config('adminlte.laravel_mix_css_path', 'css/app.css')) }}">
    @else
        @switch(config('adminlte.laravel_asset_bundling', false))
            @case('mix')
                <link rel="stylesheet" href="{{ mix(config('adminlte.laravel_css_path', 'css/app.css')) }}">
            @break

            @case('vite')
                @vite([config('adminlte.laravel_css_path', 'resources/css/app.css'), config('adminlte.laravel_js_path', 'resources/js/app.js')])
            @break

            @case('vite_js_only')
                @vite(config('adminlte.laravel_js_path', 'resources/js/app.js'))
            @break

            @default
                <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">
                <link rel="stylesheet" href="{{ asset('vendor/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
                <link rel="stylesheet" href="{{ asset('vendor/adminlte/dist/css/adminlte.min.css') }}">

                @if(config('adminlte.google_fonts.allowed', true))
                    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
                @endif
        @endswitch
    @endif

    {{-- Extra Configured Plugins Stylesheets --}}
    @include('adminlte::plugins', ['type' => 'css'])

    {{-- Livewire Styles --}}
    @if(config('adminlte.livewire'))
        @if(intval(app()->version()) >= 7)
            @livewireStyles
        @else
            <livewire:styles />
        @endif
    @endif

    {{-- Custom Stylesheets (post AdminLTE) --}}
    @yield('adminlte_css')

    <style>
        body.login-page,
        body.register-page,
        body.verify-page {
            min-height: 100vh;
            padding: 24px;
            background:
                radial-gradient(ellipse at 9% 12%, rgba(226, 190, 215, .22), transparent 34%),
                radial-gradient(ellipse at 92% 88%, rgba(122, 143, 205, .16), transparent 36%),
                #f5f5fa;
        }

        body.login-page .login-box,
        body.register-page .register-box {
            width: min(420px, 100%);
            margin: 0 auto;
        }

        body.login-page .card,
        body.register-page .card,
        body.verify-page .card {
            overflow: hidden;
            border: 1px solid #dfe3ec;
            border-radius: 14px;
            box-shadow: 0 18px 48px rgba(34, 49, 84, .12);
        }

        body.login-page .card-header,
        body.register-page .card-header,
        body.verify-page .card-header {
            padding: 16px 20px;
            color: #fff;
            background: linear-gradient(145deg, #223967 0%, #344c7e 56%, #4b6094 100%);
            border-bottom: 0;
        }

        body.login-page .card-title,
        body.register-page .card-title,
        body.verify-page .card-title {
            color: inherit;
            font-size: 17px;
            font-weight: 700;
        }

        body.login-page .card-body,
        body.register-page .card-body,
        body.verify-page .card-body {
            padding: 22px;
            background: #fff;
        }

        body.login-page .card-footer,
        body.register-page .card-footer,
        body.verify-page .card-footer {
            padding: 14px 20px;
            background: #fff;
            border-top: 1px solid #e4e5ef;
        }

        body.login-page .btn-primary,
        body.register-page .btn-primary,
        body.verify-page .btn-primary {
            color: #fff;
            background: #74639c;
            border-color: #74639c;
        }

        body.login-page .btn-primary:hover,
        body.register-page .btn-primary:hover,
        body.verify-page .btn-primary:hover {
            background: #625286;
            border-color: #625286;
        }

        body.login-page .form-control:focus,
        body.register-page .form-control:focus,
        body.verify-page .form-control:focus {
            border-color: #7088c8;
            box-shadow: 0 0 0 .2rem rgba(112, 136, 200, .2);
        }

        body.login-page .input-group-text,
        body.register-page .input-group-text,
        body.verify-page .input-group-text {
            color: #526fb0;
            background: #f7f7fb;
            border-color: #dfe3ec;
        }

        .password-page-return {
            display: inline-block;
            color: #40588b;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .password-page-return:hover { color: #74639c; text-decoration: underline; }
        .password-page-return:focus-visible { outline: 2px solid #7088c8; outline-offset: 3px; }

        @media (max-width: 480px) {
            body.login-page,
            body.register-page,
            body.verify-page { padding: 16px; }

            body.login-page .card-body,
            body.register-page .card-body,
            body.verify-page .card-body { padding: 18px; }
        }
    </style>

    {{-- Favicon --}}
    @if(config('adminlte.use_ico_only'))
        <link rel="shortcut icon" href="{{ asset('favicons/favicon.ico') }}" />
    @elseif(config('adminlte.use_full_favicon'))
        <link rel="shortcut icon" href="{{ asset('favicons/favicon.ico') }}" />
        <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('favicons/apple-icon-57x57.png') }}">
        <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('favicons/apple-icon-60x60.png') }}">
        <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('favicons/apple-icon-72x72.png') }}">
        <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('favicons/apple-icon-76x76.png') }}">
        <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('favicons/apple-icon-114x114.png') }}">
        <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('favicons/apple-icon-120x120.png') }}">
        <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('favicons/apple-icon-144x144.png') }}">
        <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('favicons/apple-icon-152x152.png') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicons/apple-icon-180x180.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicons/favicon-16x16.png') }}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicons/favicon-32x32.png') }}">
        <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('favicons/favicon-96x96.png') }}">
        <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicons/android-icon-192x192.png') }}">
        <link rel="manifest" crossorigin="use-credentials" href="{{ asset('favicons/manifest.json') }}">
        <meta name="msapplication-TileColor" content="#ffffff">
        <meta name="msapplication-TileImage" content="{{ asset('favicon/ms-icon-144x144.png') }}">
    @endif

</head>

<body class="@yield('classes_body')" @yield('body_data')>

    {{-- Body Content --}}
    @yield('body')
    @include('partials.app-dialog')

    {{-- Base Scripts (depends on Laravel asset bundling tool) --}}
    @if(config('adminlte.enabled_laravel_mix', false))
        <script src="{{ mix(config('adminlte.laravel_mix_js_path', 'js/app.js')) }}"></script>
    @else
        @switch(config('adminlte.laravel_asset_bundling', false))
            @case('mix')
                <script src="{{ mix(config('adminlte.laravel_js_path', 'js/app.js')) }}"></script>
            @break

            @case('vite')
            @case('vite_js_only')
            @break

            @default
                <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
                <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
                <script src="{{ asset('vendor/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
                <script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>
        @endswitch
    @endif

    {{-- Extra Configured Plugins Scripts --}}
    @include('adminlte::plugins', ['type' => 'js'])

    {{-- Livewire Script --}}
    @if(config('adminlte.livewire'))
        @if(intval(app()->version()) >= 7)
            @livewireScripts
        @else
            <livewire:scripts />
        @endif
    @endif

    {{-- Custom Scripts --}}
    @yield('adminlte_js')

</body>

</html>
