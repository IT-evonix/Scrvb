<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Symbiosis Centre for Research in Vaccines and Biologicals (SCRVB)')</title>
    <meta name="description" content="@yield('meta_description', 'Symbiosis Centre for Research in Vaccines & Biologicals (SCRVB) – advancing research in vaccines, biologicals and biopharmaceutical technologies through industry–academia collaboration.')">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="preload" href="{{ asset('fonts/roboto-latin-var.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="@yield('body_class')">
    @include('partials.header')

    <main id="main-content">
        @yield('content')
    </main>

    @include('partials.footer')

    <button type="button" class="go-top" id="go-top" aria-label="Back to top">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 19V5"/>
            <path d="M5 12l7-7 7 7"/>
        </svg>
    </button>

    @stack('scripts')
    <script src="{{ asset('js/main.js') }}" defer></script>
</body>
</html>
