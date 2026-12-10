<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Ministère de la Culture et des Industries Créatives')</title>
    <meta name="description" content="@yield('description', 'Site du Ministère de la Culture et des Industries Créatives : actualités, événements, documents et appels à projets.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-gray-50 text-gray-900">

    {{-- B : à personnaliser (logo, couleurs, menu définitif) --}}
    <header class="bg-white border-b">
        <nav class="max-w-6xl mx-auto px-4 py-4 flex flex-wrap items-center gap-6">
            <a href="{{ route('accueil') }}" class="font-bold text-lg">Culture et Industries Créatives</a>
            <a href="{{ route('accueil') }}" class="hover:underline">Accueil</a>
            {{-- B : ajouter les liens vers les pages publiques au fur et à mesure --}}
            <a href="{{ route('login') }}" class="ml-auto text-sm text-gray-500 hover:underline">Espace administration</a>
        </nav>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-8">
        @yield('content')
    </main>

    <footer class="bg-white border-t">
        <div class="max-w-6xl mx-auto px-4 py-6 text-sm text-gray-600">
            Site réalisé dans un cadre pédagogique. Les contenus sont fictifs et ne reflètent pas les informations officielles.
        </div>
    </footer>

</body>
</html>
