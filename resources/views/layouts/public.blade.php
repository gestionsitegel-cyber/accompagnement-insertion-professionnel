
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Une plateforme d'accompagnement professionnel et d'insertion proposée par GEL Sud Bénin.">

    <meta name="theme-color" content="#071E50">

    <title>@yield('title', 'Mon parcours professionnel')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="min-h-screen antialiased">

    <x-public.navbar />

    <main id="main-content">
        @yield('content')
    </main>

    <x-public.footer />

    @stack('scripts')
</body>
</html>
