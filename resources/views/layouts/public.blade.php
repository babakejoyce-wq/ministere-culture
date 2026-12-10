<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Ministère de la Culture et des Industries Créatives')</title>
    <meta name="description" content="@yield('description', 'Site du Ministère de la Culture et des Industries Créatives : actualités, événements, documents et appels à projets.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-creme font-sans text-gray-800">

@php
    // Menu principal. Un lien n'apparaît que si sa route existe déjà :
    // le menu se complète tout seul au fur et à mesure de tes pages.
    $menu = [
        ['route' => 'accueil',        'libelle' => 'Accueil'],
        ['route' => 'ministere',      'libelle' => 'Le ministère'],
        ['route' => 'actualites.index', 'libelle' => 'Actualités'],
        ['route' => 'agenda',         'libelle' => 'Agenda'],
        ['route' => 'galerie',        'libelle' => 'Galerie'],
        ['route' => 'appels.index',   'libelle' => 'Appels à projets'],
        ['route' => 'documents',      'libelle' => 'Documents'],
        ['route' => 'contact',        'libelle' => 'Contact'],
    ];
    $menu = array_filter($menu, fn ($lien) => Route::has($lien['route']));
@endphp

    {{-- Bandeau fin du haut --}}
    <div class="bg-bordeaux-900 text-xs text-or-100">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-1.5">
            <span>Projet pédagogique — contenus fictifs</span>
            <a href="{{ route('login') }}" class="hover:text-white hover:underline">Espace administration</a>
        </div>
    </div>

    {{-- En-tête et navigation --}}
    <header class="border-b-4 border-or-500 bg-white shadow-sm" x-data="{ ouvert: false }">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4">
            <a href="{{ route('accueil') }}" class="flex items-center gap-3">
                <x-logo-ministere class="h-12 w-12 shrink-0" />
                <span class="font-serif leading-tight text-bordeaux-800">
                    <span class="block text-lg font-bold">Ministère de la Culture</span>
                    <span class="block text-sm">et des Industries Créatives</span>
                </span>
            </a>

            {{-- Bouton menu mobile --}}
            <button type="button" @click="ouvert = !ouvert" class="rounded-md p-2 text-bordeaux-800 hover:bg-bordeaux-50 lg:hidden" aria-label="Ouvrir le menu" :aria-expanded="ouvert">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path x-show="!ouvert" stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="ouvert" x-cloak stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/>
                </svg>
            </button>

            {{-- Menu ordinateur --}}
            <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigation principale">
                @foreach ($menu as $lien)
                    <a href="{{ route($lien['route']) }}"
                       class="rounded-md px-3 py-2 text-sm font-medium transition hover:bg-bordeaux-50 hover:text-bordeaux-700
                              {{ request()->routeIs($lien['route']) ? 'bg-bordeaux-50 text-bordeaux-700' : 'text-gray-700' }}">
                        {{ $lien['libelle'] }}
                    </a>
                @endforeach
            </nav>
        </div>

        {{-- Menu mobile --}}
        <nav x-show="ouvert" x-cloak class="border-t border-gray-200 lg:hidden" aria-label="Navigation mobile">
            <div class="mx-auto max-w-6xl space-y-1 px-4 py-3">
                @foreach ($menu as $lien)
                    <a href="{{ route($lien['route']) }}"
                       class="block rounded-md px-3 py-2 text-sm font-medium text-gray-700 hover:bg-bordeaux-50 hover:text-bordeaux-700">
                        {{ $lien['libelle'] }}
                    </a>
                @endforeach
            </div>
        </nav>
    </header>

    {{-- Contenu de la page --}}
    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-10">
        @yield('content')
    </main>

    {{-- Pied de page --}}
    <footer class="mt-10 bg-bordeaux-900 text-or-100">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 md:grid-cols-3">
            <div>
                <p class="font-serif text-lg font-bold text-white">Ministère de la Culture et des Industries Créatives</p>
                <p class="mt-2 text-sm">Musique et spectacle vivant, cinéma et animation, manga et bande dessinée, édition, mode et design, jeux vidéo, droits d'auteur.</p>
            </div>
            <div>
                <p class="font-semibold text-white">Navigation</p>
                <ul class="mt-2 space-y-1 text-sm">
                    @foreach ($menu as $lien)
                        <li><a href="{{ route($lien['route']) }}" class="hover:text-white hover:underline">{{ $lien['libelle'] }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <p class="font-semibold text-white">Administration</p>
                <p class="mt-2 text-sm"><a href="{{ route('login') }}" class="hover:text-white hover:underline">Connexion à l'espace administration</a></p>
            </div>
        </div>
        <div class="border-t border-bordeaux-700">
            <p class="mx-auto max-w-6xl px-4 py-4 text-xs">
                Site réalisé dans un cadre pédagogique. Les contenus sont fictifs et ne reflètent pas les informations officielles.
            </p>
        </div>
    </footer>

</body>
</html>