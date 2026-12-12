@php
    // Menu : seuls les modules dont la route existe sont affichés.
    // Quand un nouveau module est ajouté dans routes/admin.php, son lien apparaît tout seul.
    $groupes = [
        'Contenu du site' => [
            ['route' => 'admin.actualites.index', 'match' => 'admin.actualites.*', 'label' => 'Actualités',
             'icon' => '<rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8 9h8M8 13h8M8 17h5"/>'],
            ['route' => 'admin.evenements.index', 'match' => 'admin.evenements.*', 'label' => 'Événements',
             'icon' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>'],
            ['route' => 'admin.documents.index', 'match' => 'admin.documents.*', 'label' => 'Documents',
             'icon' => '<path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5"/>'],
        ],
        'Galerie' => [
            ['route' => 'admin.artistes.index', 'match' => 'admin.artistes.*', 'label' => 'Artistes',
             'icon' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>'],
            ['route' => 'admin.oeuvres.index', 'match' => 'admin.oeuvres.*', 'label' => 'Œuvres',
             'icon' => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M3 18l6-5 4 3 3-2 5 4"/>'],
        ],
        'Le ministère' => [
            ['route' => 'admin.directions.index', 'match' => 'admin.directions.*', 'label' => 'Directions',
             'icon' => '<path d="M4 21V8l8-5 8 5v13M9 21v-6h6v6"/>'],
            ['route' => 'admin.membres.index', 'match' => 'admin.membres.*', 'label' => 'Membres',
             'icon' => '<circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-3.5 3-5.5 7-5.5s7 2 7 5.5"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7M18 15c2.5.5 4 2 4 5"/>'],
        ],
        'Échanges' => [
            ['route' => 'admin.appels-projets.index', 'match' => 'admin.appels-projets.*', 'label' => 'Appels à projets',
             'icon' => '<path d="M5 21V4h11l-2 4 2 4H5"/>'],
            ['route' => 'admin.candidatures.index', 'match' => 'admin.candidatures.*', 'label' => 'Candidatures',
             'icon' => '<path d="M4 13l2-8h12l2 8v6H4z"/><path d="M4 13h5l1 2h4l1-2h5"/>'],
            ['route' => 'admin.messages.index', 'match' => 'admin.messages.*', 'label' => 'Messages',
             'icon' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>'],
        ],
        'Paramètres' => [
            ['route' => 'admin.comptes.index', 'match' => 'admin.comptes.*', 'label' => 'Comptes administrateurs',
             'icon' => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/>'],
        ],
    ];

    $utilisateur = auth()->user();
    $initiales = mb_strtoupper(mb_substr($utilisateur->name ?? 'A', 0, 1));
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Administration') — Ministère de la Culture et des Industries Créatives</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('admin.partials.styles')
</head>
<body class="adm-body" x-data="{ open: false }" @keydown.escape.window="open = false">

<div class="adm-shell">

    {{-- ========== Barre latérale ========== --}}
    <aside class="adm-sidebar" :class="{ 'is-open': open }" aria-label="Navigation de l'administration">
        @include('admin.partials.stars')

        <div class="adm-side-inner">
            <a href="{{ route('admin.dashboard') }}" class="adm-brand">
                @include('admin.partials.logo', ['size' => 44])
                <span>
                    <span class="adm-brand-title" style="display:block">Culture et Industries Créatives</span>
                    <span class="adm-brand-sub" style="display:block">Administration</span>
                </span>
            </a>

            <nav>
                <p class="adm-group">Pilotage</p>
                <a href="{{ route('admin.dashboard') }}" class="adm-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                    <svg class="adm-ico" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                    <span>Tableau de bord</span>
                </a>

                @foreach ($groupes as $titre => $liens)
                    @php
                        $visibles = array_filter($liens, fn ($l) => \Illuminate\Support\Facades\Route::has($l['route']));
                    @endphp
                    @if (count($visibles) > 0)
                        <p class="adm-group">{{ $titre }}</p>
                        @foreach ($visibles as $lien)
                            <a href="{{ route($lien['route']) }}"
                               class="adm-link {{ request()->routeIs($lien['match']) ? 'is-active' : '' }}">
                                <svg class="adm-ico" viewBox="0 0 24 24" aria-hidden="true">{!! $lien['icon'] !!}</svg>
                                <span>{{ $lien['label'] }}</span>
                            </a>
                        @endforeach
                    @endif
                @endforeach
            </nav>

            <div class="adm-side-foot">
                <a href="{{ route('accueil') }}" class="adm-link" target="_blank" rel="noopener">
                    <svg class="adm-ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg>
                    <span>Voir le site public</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="adm-link">
                        <svg class="adm-ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 4H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h4M16 8l4 4-4 4M20 12H9"/></svg>
                        <span>Se déconnecter</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="adm-overlay" x-show="open" x-cloak @click="open = false"></div>

    {{-- ========== Contenu ========== --}}
    <div class="adm-content">

        <header class="adm-topbar">
            <button type="button" class="adm-burger" @click="open = !open" aria-label="Ouvrir le menu">
                <svg class="adm-ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
            <span class="adm-topbar-label">Espace administration</span>
            <div class="adm-user">
                <span class="adm-avatar" aria-hidden="true">{{ $initiales }}</span>
                <span>{{ $utilisateur->name }}</span>
            </div>
        </header>

        <main class="adm-main">
            @if (session('success'))
                <div class="adm-alert adm-alert-success" role="status">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="adm-alert adm-alert-error" role="alert">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>

        <p class="adm-note">Site réalisé dans un cadre pédagogique. Les contenus sont fictifs et ne reflètent pas les informations officielles.</p>
    </div>

</div>

</body>
</html>
