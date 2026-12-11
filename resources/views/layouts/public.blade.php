<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Ministère de la Culture et des Industries Créatives')</title>
    <meta name="description" content="@yield('description', 'Site du Ministère de la Culture et des Industries Créatives : actualités, événements, documents et appels à projets.')">

    {{-- Polices : Inter (texte), Playfair Display (titres), Material Symbols (icônes) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface font-body text-on-surface antialiased selection:bg-gold-soft selection:text-on-gold-soft">

@php
    // Menu principal. Un lien n'apparaît que si sa route existe déjà :
    // le menu se complète tout seul au fur et à mesure de tes pages.
    $menu = [
        ['route' => 'accueil',          'actif' => 'accueil',        'libelle' => 'Accueil'],
        ['route' => 'ministere',        'actif' => 'ministere',      'libelle' => 'Le ministère'],
        ['route' => 'actualites.index', 'actif' => 'actualites.*',   'libelle' => 'Actualités'],
        ['route' => 'agenda',           'actif' => 'agenda',         'libelle' => 'Agenda'],
        ['route' => 'galerie',          'actif' => 'galerie',        'libelle' => 'Galerie'],
        ['route' => 'documents',        'actif' => 'documents',      'libelle' => 'Documents'],
        ['route' => 'appels.index',     'actif' => 'appels.*',       'libelle' => 'Appels à projets'],
        ['route' => 'contact',          'actif' => 'contact',        'libelle' => 'Contact'],
    ];
    $menu = array_filter($menu, fn ($lien) => Route::has($lien['route']));
@endphp

<div class="relative flex min-h-screen flex-col overflow-x-hidden">

    {{-- Écran de chargement (uniquement sur les pages qui le demandent, ex. l'accueil) --}}
    @yield('preloader')

    {{-- Barre de progression de lecture --}}
    <div id="reading-progress" class="fixed left-0 top-0 z-50 h-1 w-0 bg-gold transition-none" aria-hidden="true"></div>

    {{-- Halo doré qui suit le curseur (ordinateur) --}}
    <div id="cursor-halo" class="hidden lg:block" aria-hidden="true"></div>

    {{-- En-tête fixe : prend un fond flou au défilement --}}
    <header id="site-header" class="fixed inset-x-0 top-0 z-40 bg-primary-deep/70 px-gutter-lg py-gutter-md lg:px-gutter-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-gutter-md">
            <a href="{{ route('accueil') }}" class="group flex items-center gap-gutter-sm rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold">
                <x-logo-ministere class="h-[42px] w-[42px] shrink-0 transition-transform duration-state-change group-hover:scale-105" aria-hidden="true" />
                <span class="leading-tight">
                    <span class="block font-headline text-label-lg text-gold">Ministère de la Culture</span>
                    <span class="block font-body text-label-sm text-on-primary/80">Industries Créatives</span>
                </span>
            </a>

            {{-- Menu ordinateur --}}
            <nav aria-label="Navigation principale" class="hidden items-center gap-gutter-lg xl:flex">
                @foreach ($menu as $lien)
                    @if (request()->routeIs($lien['actif']))
                        <a href="{{ route($lien['route']) }}" aria-current="page" class="border-b-2 border-gold pb-1 font-label text-label-lg text-gold">{{ $lien['libelle'] }}</a>
                    @else
                        <a href="{{ route($lien['route']) }}" class="font-label text-label-lg text-on-primary/90 transition-colors duration-state-change hover:text-gold">{{ $lien['libelle'] }}</a>
                    @endif
                @endforeach
            </nav>

            {{-- Bouton menu mobile --}}
            <button type="button" onclick="document.getElementById('mobile-nav-drawer').showModal()" aria-label="Ouvrir le menu"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-gold/50 text-gold transition-colors hover:bg-primary xl:hidden">
                <span class="material-symbols-outlined" aria-hidden="true">menu</span>
            </button>
        </div>
    </header>

    {{-- Tiroir de navigation mobile --}}
    <dialog id="mobile-nav-drawer" aria-labelledby="drawer-title"
            class="m-0 ml-auto h-full w-full max-w-xs border-l border-gold/40 bg-primary-deep p-gutter-lg text-on-primary-deep">
        <div class="mb-gutter-lg flex items-center justify-between border-b border-gold/30 pb-gutter-md">
            <h2 id="drawer-title" class="font-headline text-title-md text-gold">Menu</h2>
            <button type="button" onclick="this.closest('dialog').close()" aria-label="Fermer le menu"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-full text-on-primary-deep hover:bg-primary">
                <span class="material-symbols-outlined" aria-hidden="true">close</span>
            </button>
        </div>
        <nav class="flex flex-col gap-gutter-sm" aria-label="Navigation mobile">
            @foreach ($menu as $lien)
                <a href="{{ route($lien['route']) }}"
                   class="rounded px-gutter-md py-gutter-sm font-label text-label-lg {{ request()->routeIs($lien['actif']) ? 'bg-primary text-gold' : 'hover:bg-primary' }}">
                    {{ $lien['libelle'] }}
                </a>
            @endforeach
        </nav>
    </dialog>

    {{-- Contenu de la page : chaque page gère sa propre bannière et ses marges --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Pied de page --}}
    <footer class="relative overflow-hidden border-t border-gold/30 bg-primary-deep px-gutter-lg pb-gutter-xl pt-section-sm text-on-primary lg:px-gutter-xl">
        <svg class="pointer-events-none absolute inset-0 h-full w-full opacity-25" viewBox="0 0 1200 320" fill="none" aria-hidden="true">
            <line x1="80" y1="60" x2="220" y2="110" stroke="#C9A227" stroke-width="1"/>
            <line x1="220" y1="110" x2="340" y2="45" stroke="#C9A227" stroke-width="1"/>
            <line x1="860" y1="220" x2="1040" y2="140" stroke="#C9A227" stroke-width="1"/>
            <circle cx="80" cy="60" r="2.5" fill="#ECC246"/>
            <circle cx="220" cy="110" r="3" fill="#C9A227"/>
            <circle cx="340" cy="45" r="2" fill="#ECC246"/>
            <circle cx="860" cy="220" r="2.5" fill="#C9A227"/>
            <circle cx="1040" cy="140" r="3" fill="#ECC246"/>
        </svg>

        <div class="relative z-10 mx-auto grid max-w-7xl grid-cols-1 gap-gutter-xl border-b border-gold/25 pb-gutter-xl md:grid-cols-3">
            <div>
                <div class="mb-gutter-md flex items-center gap-gutter-sm">
                    <x-logo-ministere class="h-9 w-9" aria-hidden="true" />
                    <span class="font-headline text-title-md text-gold">Ministère de la Culture</span>
                </div>
                <p class="max-w-sm text-body-sm text-on-primary/80">
                    Ministère de la Culture et des Industries Créatives (fictif) — 12, avenue des Arts, Cité de la Création. Adresse inventée pour le projet.
                </p>
            </div>

            <div>
                <h3 class="mb-gutter-md font-headline text-title-md text-gold">Navigation</h3>
                <ul class="grid grid-cols-2 gap-gutter-sm text-body-sm">
                    @foreach ($menu as $lien)
                        <li><a href="{{ route($lien['route']) }}" class="transition-colors hover:text-gold">{{ $lien['libelle'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="mb-gutter-md font-headline text-title-md text-gold">Ressources</h3>
                <p class="mb-gutter-sm text-body-sm text-on-primary/80">Données ouvertes · Espace presse</p>
                <ul class="space-y-gutter-sm text-body-sm">
                    @if (Route::has('contact'))
                        <li>
                            <a href="{{ route('contact') }}" class="inline-flex items-center gap-gutter-xs text-label-lg text-gold hover:underline">
                                <span>Contacter nos services</span>
                                <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
                            </a>
                        </li>
                    @endif
                    <li><a href="{{ route('login') }}" class="text-on-primary/80 transition-colors hover:text-gold">Espace administration</a></li>
                </ul>
            </div>
        </div>

        <div class="relative z-10 mx-auto flex max-w-7xl flex-col items-center justify-between gap-gutter-md pt-gutter-lg text-body-sm text-on-primary/75 sm:flex-row">
            <p>Site réalisé dans un cadre pédagogique. Les contenus sont fictifs et ne reflètent pas les informations officielles.</p>
            <p>© 2026 Ministère de la Culture et des Industries Créatives</p>
        </div>
    </footer>

    {{-- Bouton « retour en haut » --}}
    <button id="back-to-top" type="button" aria-label="Retour en haut de page"
            class="pointer-events-none fixed bottom-6 right-6 z-40 flex h-12 w-12 translate-y-4 items-center justify-center rounded-full border border-gold bg-primary text-gold opacity-0 shadow-lg transition-all duration-300 hover:scale-110 hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold">
        <span class="material-symbols-outlined" aria-hidden="true">arrow_upward</span>
    </button>
</div>

</body>
</html>
