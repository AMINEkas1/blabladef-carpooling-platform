
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-fr-scheme="system">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="format-detection" content="telephone=no,date=no,address=no,email=no,url=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <meta name="theme-color" content="#000091">
    <link rel="apple-touch-icon" href="{{ asset('favicon/apple-touch-icon.png') }}">
    <link rel="icon" href="{{ asset('favicon/favicon.svg') }}" type="image/svg+xml">
    <link rel="shortcut icon" href="{{ asset('favicon/favicon.ico') }}" type="image/x-icon">
    <link rel="manifest" href="{{ asset('favicon/manifest.webmanifest') }}" crossorigin="use-credentials">

    <title>Blabladef</title>

    <!-- Script anti-flash mode sombre -->
    <script>
      const e="system",t="dark",c="dark",o="data-fr-theme",a="data-fr-scheme",r=`:root[${o}], :root[${a}]`,m=()=>{document.documentElement.setAttribute(o,c),document.documentElement.style.colorScheme="dark"},n=()=>{window.matchMedia("(prefers-color-scheme: dark)").matches&&m()};(()=>{if(document.documentElement.matches(r)){const c=(()=>{try{return"localStorage"in window&&null!==window.localStorage}catch(e){return!1}})()?localStorage.getItem("scheme"):"",o=document.documentElement.getAttribute(a);switch(!0){case c===t:m();break;case c===e:n();break;case o===t:m();break;case o===e:n()}}})();
    </script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body style="background-color: var(--background-default-grey);">

    <div class="fr-skiplinks">
        <nav role="navigation" aria-label="Accès rapide">
            <ul class="fr-skiplinks__list">
                <li>
                    <a class="fr-link" href="#content">Contenu</a>
                </li>
                <li>
                    <a class="fr-link" href="#navigation">Menu</a>
                </li>
            </ul>
        </nav>
    </div>

    @include('layouts.navigation')

    <!-- Page Heading -->
    @isset($header)
        <div style="background-color: var(--background-default-grey);">
            <div class="fr-container fr-py-3w">
                {{ $header }}
            </div>
        </div>
    @endisset

    @include('layouts.alertes')

    <!-- Page Content -->
    <main id="content">
        {{ $slot }}
    </main>

    <!-- Scripts -->
    @stack('scripts')

    <!-- Modale de sélection du thème -->
    <x-theme-modal />

</body>

</html>