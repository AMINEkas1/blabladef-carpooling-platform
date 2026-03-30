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

    @vite(['resources/css/app.css', 'resources/js/app.js'])

     
</head>

<body style="background-color: var(--background-default-grey); min-height: 100vh;">
    <div class="fr-container fr-my-6w">
        <div class="fr-grid-row fr-grid-row--center">
            <div class="fr-col-12 fr-col-md-8 fr-col-lg-6">
                <div class="fr-text--center fr-mb-4w">
                    <a href="/">
                        <img src="{{ asset('images/blabladef-color.png') }}" alt="Application Logo" style="height:12rem;width:12rem;">
                    </a>
                </div>

                <div class="fr-card fr-card--shadow fr-p-4w">
                    <div class="fr-card__body">
                        <div class="fr-card__content">
                            {{ $slot }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>