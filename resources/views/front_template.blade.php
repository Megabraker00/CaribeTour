<!DOCTYPE html>
<html lang="es-ES">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://js.stripe.com https://*.js.stripe.com https://m.stripe.network https://maps.googleapis.com https://maps.gstatic.com; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; font-src 'self' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://js.stripe.com; img-src 'self' data: https:; connect-src 'self' https://api.stripe.com https://js.stripe.com https://r.stripe.com https://q.stripe.com https://merchant-ui-api.stripe.com https://m.stripe.network https://cdn.jsdelivr.net https://maps.googleapis.com https://maps.gstatic.com; frame-src https://js.stripe.com https://*.js.stripe.com https://hooks.stripe.com https://m.stripe.network https://www.google.com https://maps.google.com; manifest-src 'self'; worker-src 'self' blob:;">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $pageTitle = trim($__env->yieldContent('title', 'Especialistas en viajes al Caribe'));
        $pageDescription = trim($__env->yieldContent('description', 'Descubre las mejores ofertas en vuelos y hoteles al Caribe. Viajes personalizados a Punta Cana, Riviera Maya y más con CaribeTour.'));
        $ogTitle = trim($__env->yieldContent('og_title', $pageTitle));
        $ogDescription = trim($__env->yieldContent('og_description', $pageDescription));
        $robots = trim($__env->yieldContent('robots', 'index, follow'));
        $isHttpError = trim($__env->yieldContent('http_error')) !== '';
        $publicCrumbs = request()->route() && ! request()->routeIs('inicio') && ! $isHttpError
            ? \App\Support\PublicBreadcrumbs::items()
            : [];
    @endphp
    <meta name="robots" content="{{ $robots }}" />
    <meta name="application-name" content="CaribeTour.es" />

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Caribetour.es">
    <meta property="og:title" content="{{ $ogTitle }}">
    <meta property="og:description" content="{{ $ogDescription }}">
    <meta property="og:image" content="@yield('og_image', asset('images/og-default.jpg'))">
    <meta property="og:url" content="{{ url()->current() }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $ogTitle }}">
    <meta name="twitter:description" content="{{ $ogDescription }}">
    <meta name="twitter:image" content="@yield('og_image', asset('images/og-default.jpg'))">

    <!-- App -->
    <meta name="theme-color" content="#ff9000">
    <meta name="author" content="CaribeTour.es">
    <meta name="mobile-web-app-capable" content="yes">

    <!-- Apple: instalación / modo pantalla completa -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="CaribeTour">

    <title>{{ $pageTitle }} | CaribeTour.es</title>
    <meta name="description" content="{{ $pageDescription }}" />
    <link rel="canonical" href="{{ url()->current() }}" />

    @if (count($publicCrumbs) > 1)
        <x-json-ld :data="\App\Support\StructuredData::breadcrumbList($publicCrumbs)" />
    @endif
    @stack('jsonld')

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" href="{{ asset('images/favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">

    <!-- Performance -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>

    <!-- Bootstrap 5.0.2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preload" href="{{ asset('fonts/signika/signika-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link href="{{ asset('css/style.css') }}" rel="stylesheet"/>
    <style>
        @font-face {
            font-family: 'Signika';
            font-style: normal;
            font-weight: 400 700;
            font-display: swap;
            src: url('{{ asset('fonts/signika/signika-latin-ext.woff2') }}') format('woff2');
            unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C4, U+2113, U+2C60-2C7F, U+A720-A7FF;
        }

        @font-face {
            font-family: 'Signika';
            font-style: normal;
            font-weight: 400 700;
            font-display: swap;
            src: url('{{ asset('fonts/signika/signika-latin.woff2') }}') format('woff2');
            unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
        }

        a {
            text-decoration: none;
        }

        *:focus:not(:focus-visible) {
            outline: none;
            box-shadow: none;
        }

        *:focus-visible {
            border-color: #ff9000;
            outline: 2px solid #ff9000;
            box-shadow: 0 0 0 .25rem #ff900026;
        }

        a:has(> .card) {
            display: block;
            border-radius: 0.25rem;
        }

        a:has(> .card):focus-visible {
            border-color: #ff9000;
            outline: 2px solid #ff9000;
            box-shadow: 0 0 0 .25rem #ff900026;
        }

        .btn:focus:not(:focus-visible) {
            box-shadow: none;
        }

        footer a,
        footer a:visited,
        footer a:hover,
        footer a:focus {
            color: #fff;
        }

        .tour-search-form {
            background: #fff;
            border: 1px solid rgba(0, 0, 0, 0.125);
            color: #444;
        }

        .tour-search-form .form-title,
        .tour-search-form input,
        .tour-search-form select {
            background: #fff;
            color: #444;
            box-shadow: none;
        }

        .tour-search-form input,
        .tour-search-form select {
            border: 1px solid #dee2e6;
        }

        .tour-search-form .form-title {
            background: rgba(0, 0, 0, 0.03);
        }

        .tour-search-form .form-title h5,
        .tour-search-form .form-title .h5,
        .tour-search-form label {
            color: #444;
            text-shadow: none;
        }

        .tour-search-form .form-control:focus-visible,
        .tour-search-form .form-select:focus-visible {
            color: #444;
            background-color: #fff;
        }

        .tour-search-form .btn-container {
            border-color: transparent;
            box-shadow: none;
        }

        .home-carousel .carousel-caption {
            right: 0;
            bottom: 0;
            left: 0;
            padding: 2.5rem 1.25rem 2.25rem;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.78), rgba(0, 0, 0, 0));
            text-align: left;
        }

        .home-carousel .carousel-caption h5,
        .home-carousel .carousel-caption .h5,
        .home-carousel .carousel-caption p,
        .home-carousel a.home-slide-link,
        .home-carousel a.home-slide-link:hover,
        .home-carousel a.home-slide-link:focus {
            color: #fff;
        }

        .home-carousel .carousel-item img {
            width: 100%;
            height: auto;
            aspect-ratio: 16 / 9;
            object-fit: cover;
            object-position: center;
        }

        .skip-link {
            position: absolute;
            left: 1rem;
            top: 0;
            z-index: 1080;
            padding: 0.5rem 1rem;
            background: #fff;
            color: #333;
            border: 2px solid #333;
            border-radius: 0.25rem;
            transform: translateY(-150%);
        }

        .skip-link:focus {
            transform: translateY(0.5rem);
            color: #333;
        }
    </style>

    <link rel="preload" as="image" href="{{ asset('images/site_bg.jpg') }}" fetchpriority="high">

    <link rel="preload" as="image" href="{{ asset('images/logo.png') }}" fetchpriority="high">

    @yield('head')

</head>
<body class="min-vh-100 d-flex flex-column">

    <a class="skip-link" href="#contenido">Saltar al contenido</a>

    <header class="bg-palm">

        <!-- container -->
        <div class="container my-3">

            <!-- header -->
            <nav class="navbar navbar-expand-lg bg-transparent">

                <!-- Logo -->
                <a class="navbar-brand d-flex align-items-center" href="{{ route('inicio') }}">
                    <img src="{{ asset('images/logo.png') }}" style="min-height: 62px" alt="CaribeTour Logo"
                    width="100%"
                    fetchpriority="high">
                </a>

                <!-- Botón hamburguesa -->
                <button class="navbar-toggler" type="button"
                        data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                        aria-controls="mainNavbar" aria-expanded="false" aria-label="Abrir menú">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Menú -->
                <div class="collapse navbar-collapse justify-content-end" id="mainNavbar">
                    <ul class="navbar-nav nav nav-pills gap-2">

                        <li class="nav-item">
                            <a href="{{ route('inicio') }}"
                            class="nav-link {{ request()->routeIs('inicio') ? 'active' : '' }}"
                            @if (request()->routeIs('inicio')) aria-current="page" @endif>
                                <strong>INICIO</strong>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('destinos') }}"
                            class="nav-link {{ request()->routeIs('destinos*') ? 'active' : '' }}"
                            @if (request()->routeIs('destinos*')) aria-current="page" @endif>
                                <strong>DESTINOS</strong>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('servicios') }}"
                            class="nav-link {{ request()->routeIs('servicios*') ? 'active' : '' }}"
                            @if (request()->routeIs('servicios*')) aria-current="page" @endif>
                                <strong>SERVICIOS</strong>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('blogs') }}"
                            class="nav-link {{ request()->routeIs('blogs*') ? 'active' : '' }}"
                            @if (request()->routeIs('blogs*')) aria-current="page" @endif>
                                <strong>BLOG</strong>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('galeria') }}"
                            class="nav-link {{ request()->routeIs('galeria') ? 'active' : '' }}"
                            @if (request()->routeIs('galeria')) aria-current="page" @endif>
                                <strong>GALERÍA</strong>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('contacto') }}"
                            class="nav-link {{ request()->routeIs('contacto') ? 'active' : '' }}"
                            @if (request()->routeIs('contacto')) aria-current="page" @endif>
                                <strong>CONTACTOS</strong>
                            </a>
                        </li>

                    </ul>
                </div>
            </nav>
            <!-- /header -->

            @yield('hero')

        </div>
        <!-- /container -->

    </header>

    <main id="contenido" tabindex="-1" class="flex-fill top-bottom-shadow">

        @if ($publicCrumbs !== [])
            <x-breadcrumbs :crumbs="$publicCrumbs" />
        @endif

        @yield('content')
    </main>

    <!-- footer -->
    <footer class="py-3 bg-palm text-light">
        <div class="container">
            <div class="row"><span>CaribeTour.es © 2024 - Todos los derechos reservados.</span></div>
            <div>
                <a href="{{ route('legal.show', 'condiciones-de-uso') }}" title="Condiciones de uso">Condiciones de uso</a> | <a href="{{ route('legal.show', 'aviso-legal') }}" title="Aviso Legal">Aviso Legal</a> | <a href="{{ route('legal.show', 'politica-de-privacidad') }}" title="Política de Privacidad">Política de Privacidad</a> | <a href="{{ route('legal.show', 'uso-de-cookies') }}" title="Uso de Cookies">Uso de Cookies</a> | <a href="{{ route('reservation.lookup') }}" title="Consultar reserva">Consultar reserva</a>
            </div>
        </div>
    </footer>
    <!-- /footer -->

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <!-- Service Worker -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js')
                .catch(err => console.error('[serviceWorker] Error registering the SW', err));
            });
        }
    </script>
    @yield('custom-js')
    @stack('scripts')
    <script>
        const firstInvalidField = document.querySelector('[aria-invalid="true"]');
        if (firstInvalidField) {
            firstInvalidField.focus();
        }

        document.querySelectorAll('form[data-disable-on-submit]').forEach(function (form) {
            form.addEventListener('submit', function () {
                form.querySelectorAll('[type="submit"]').forEach(function (button) {
                    button.disabled = true;
                });
            });
        });
    </script>

</body>
</html>