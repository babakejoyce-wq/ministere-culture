@extends('layouts.public')

@section('title', 'Accueil — Ministère de la Culture et des Industries Créatives')

@section('preloader')
    <x-preloader />
@endsection

@php
    // Un lien n'est actif que si la route existe déjà (sinon « # »)
    $vers = fn (string $nom) => Route::has($nom) ? route($nom) : '#';

    $degrades = [
        'bg-gradient-to-br from-primary via-primary-hover to-primary-deep',
        'bg-gradient-to-tr from-primary-deep via-primary to-gold/50',
        'bg-gradient-to-bl from-primary-hover via-primary-deep to-primary',
    ];
@endphp

@section('content')

    {{-- 1. Héro plein écran + cartes 3D flottantes --}}
    <section id="hero-section" class="relative flex min-h-screen items-center overflow-hidden bg-gradient-to-b from-primary-deep via-primary to-primary-deep px-gutter-lg pb-20 pt-28 text-on-primary lg:px-gutter-xl">
        <svg id="hero-constellation" class="pointer-events-none absolute inset-0 h-full w-full opacity-65 transition-transform duration-300 ease-out" viewBox="0 0 1440 900" fill="none" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <g stroke="#C9A227" stroke-opacity="0.28" stroke-width="1">
                <line x1="120" y1="180" x2="290" y2="120"/>
                <line x1="290" y1="120" x2="410" y2="250"/>
                <line x1="1040" y1="140" x2="1210" y2="210"/>
                <line x1="1210" y1="210" x2="1320" y2="380"/>
                <line x1="180" y1="680" x2="340" y2="760"/>
                <line x1="1090" y1="690" x2="1280" y2="610"/>
            </g>
            <circle cx="120" cy="180" r="2.5" fill="#ECC246" class="star-twinkle"/>
            <circle cx="290" cy="120" r="3.5" fill="#C9A227" class="star-twinkle" style="animation-delay:0.8s"/>
            <circle cx="410" cy="250" r="2" fill="#ECC246" class="star-twinkle" style="animation-delay:1.4s"/>
            <circle cx="1040" cy="140" r="3" fill="#C9A227" class="star-twinkle" style="animation-delay:0.5s"/>
            <circle cx="1210" cy="210" r="4" fill="#ECC246" class="star-twinkle" style="animation-delay:1.9s"/>
            <circle cx="1320" cy="380" r="2.5" fill="#C9A227" class="star-twinkle" style="animation-delay:2.4s"/>
            <circle cx="180" cy="680" r="3" fill="#ECC246" class="star-twinkle" style="animation-delay:1.1s"/>
            <circle cx="340" cy="760" r="2.5" fill="#C9A227" class="star-twinkle" style="animation-delay:2.8s"/>
            <circle cx="1090" cy="690" r="3" fill="#ECC246" class="star-twinkle" style="animation-delay:0.4s"/>
            <circle cx="1280" cy="610" r="3.5" fill="#C9A227" class="star-twinkle" style="animation-delay:1.7s"/>
            <path d="M720 82L723 90L731 93L723 96L720 104L717 96L709 93L717 90L720 82Z" fill="#ECC246" class="star-twinkle"/>
        </svg>

        <div class="relative z-10 mx-auto grid w-full max-w-7xl grid-cols-1 items-center gap-gutter-xl lg:grid-cols-12">
            <div class="text-center lg:col-span-6 lg:text-left">
                <span class="mb-gutter-lg inline-flex items-center gap-gutter-xs rounded-full border border-gold/50 bg-primary-deep/60 px-gutter-md py-gutter-xs font-label text-label-sm text-gold">
                    <span class="material-symbols-outlined text-label-lg" aria-hidden="true">auto_awesome</span>
                    <span>Projet pédagogique · Contenus fictifs</span>
                </span>

                <h1 id="hero-animated-title" class="mb-gutter-lg text-balance font-headline text-display-xl-mobile text-on-primary md:text-display-xl">Faire rayonner la culture et les industries créatives</h1>

                <p class="mx-auto mb-gutter-xl max-w-prose text-pretty font-body text-body-lg text-on-primary/90 lg:mx-0">
                    Accompagner les talents, soutenir la création indépendante et préserver les savoir-faire d'aujourd'hui et de demain.
                </p>

                <div class="flex flex-wrap items-center justify-center gap-gutter-md lg:justify-start">
                    <a href="{{ $vers('appels.index') }}" class="btn-shine magnetic-btn relative inline-flex items-center justify-center gap-gutter-sm overflow-hidden rounded border border-gold-light bg-gold px-gutter-lg py-gutter-md font-label text-label-lg text-on-gold shadow-lg transition-transform duration-state-change ease-state-change hover:-translate-y-0.5 hover:bg-gold-light focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-primary">
                        <span>Découvrir les appels à projets</span>
                        <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a href="{{ $vers('ministere') }}" class="btn-shine magnetic-btn relative inline-flex items-center justify-center gap-gutter-sm overflow-hidden rounded border border-gold/60 bg-primary-deep/80 px-gutter-lg py-gutter-md font-label text-label-lg text-on-primary transition-transform duration-state-change ease-state-change hover:-translate-y-0.5 hover:border-gold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold">
                        <span>Explorer le ministère</span>
                    </a>
                </div>
            </div>

            {{-- 6 cartes 3D flottantes --}}
            @php
                $secteurs = [
                    ['music_note',     'Musique',               'Scènes & labels',        ''],
                    ['movie',          'Cinéma & Animation',    'Studios & salles',       'delay-1'],
                    ['menu_book',      'Manga, BD & édition',   'Auteurs & éditeurs',     'delay-2'],
                    ['checkroom',      'Mode & Design',         'Ateliers & textile',     'delay-3'],
                    ['sports_esports', 'Jeux vidéo',            'Création interactive',   'delay-4'],
                    ['gavel',          "Droits d'auteur",       'Protection & statut',    'delay-5'],
                ];
            @endphp
            <div class="grid grid-cols-2 gap-gutter-md sm:grid-cols-3 lg:col-span-6">
                @foreach ($secteurs as [$icone, $nom, $sous, $delai])
                    <div class="float-card-wrap">
                        <div class="float-card {{ $delai }} tilt-card cursor-pointer rounded-md border border-gold/40 bg-primary-deep/85 p-gutter-md text-center">
                            <span class="material-symbols-outlined mb-gutter-xs text-headline-lg text-gold" aria-hidden="true">{{ $icone }}</span>
                            <h3 class="font-headline text-title-md text-on-primary">{{ $nom }}</h3>
                            <p class="mt-gutter-xs text-body-sm text-on-primary/75">{{ $sous }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 2. Bande des secteurs (défilement infini) --}}
    @php
        $bande = ['Musique & Spectacle vivant', 'Cinéma & Animation', 'Manga & Bande dessinée', 'Édition', 'Mode & Design', 'Jeux vidéo', "Droits d'auteur"];
    @endphp
    <section aria-label="Nos secteurs" class="marquee-wrap overflow-hidden border-y border-gold/30 bg-primary-deep py-gutter-md">
        <div class="marquee-track items-center gap-gutter-xl">
            @foreach ([false, true] as $copie)
                <div class="flex items-center gap-gutter-xl px-gutter-md" @if ($copie) aria-hidden="true" @endif>
                    @foreach ($bande as $i => $secteur)
                        <span class="whitespace-nowrap font-headline text-title-md {{ $i % 2 === 0 ? 'text-gold' : 'text-on-primary' }}">{{ $secteur }}</span>
                        <span class="text-gold/60" aria-hidden="true">✦</span>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>

    {{-- 3. Actualités à la une --}}
    <section class="mx-auto max-w-7xl px-gutter-lg py-section-lg lg:px-gutter-xl">
        <div class="reveal-on-scroll mb-gutter-xl flex flex-col justify-between gap-gutter-md md:flex-row md:items-end">
            <div>
                <p class="mb-gutter-xs font-label text-label-sm uppercase tracking-widest text-gold-text">Vie culturelle</p>
                <h2 class="font-headline text-display-lg-mobile text-primary md:text-display-lg">Actualités à la une</h2>
            </div>
            <a href="{{ $vers('actualites.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary transition-colors hover:text-gold-text">
                <span>Toutes les actualités</span>
                <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        <div class="grid grid-cols-1 items-stretch gap-gutter-lg md:grid-cols-3">
            @forelse ($actualites as $i => $actualite)
                <article class="gold-draw-card group reveal-on-scroll flex h-full flex-col overflow-hidden rounded-md border border-gold/25 bg-surface-card text-on-surface-card shadow-sm transition-transform duration-card-hover ease-card-hover hover:-translate-y-1.5">
                    <a href="{{ route('actualites.show', $actualite->id) }}" class="flex h-full flex-col focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold">
                        <div class="relative h-48 overflow-hidden {{ $degrades[$i % 3] }}">
                            @if ($actualite->image)
                                <img src="{{ asset('storage/' . $actualite->image) }}" alt="{{ $actualite->titre }}" class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                            @else
                                <svg class="h-full w-full transition-transform duration-500 ease-out group-hover:scale-105" viewBox="0 0 400 200" fill="none" aria-hidden="true">
                                    <circle cx="320" cy="48" r="56" stroke="#C9A227" stroke-opacity="0.35" stroke-width="1.5"/>
                                    <path d="M40 160 Q180 60 360 140" stroke="#ECC246" stroke-opacity="0.45" stroke-width="2"/>
                                </svg>
                            @endif
                            @if ($actualite->categorie)
                                <span class="absolute bottom-gutter-md left-gutter-md inline-block rounded-full bg-gold px-gutter-md py-gutter-xs font-label text-label-sm text-on-gold">{{ $actualite->categorie->nom }}</span>
                            @endif
                        </div>
                        <div class="p-gutter-lg pb-gutter-sm">
                            <p class="mb-gutter-xs text-body-sm text-on-surface-muted">{{ $actualite->date_publication->locale('fr')->translatedFormat('j F Y') }}</p>
                            <h3 class="font-headline text-title-md text-primary">{{ $actualite->titre }}</h3>
                        </div>
                        <div class="flex-1 px-gutter-lg pb-gutter-lg">
                            <p class="text-body-md text-on-surface-muted">{{ $actualite->resume }}</p>
                        </div>
                    </a>
                </article>
            @empty
                <p class="text-on-surface-muted md:col-span-3">Aucune actualité pour le moment.</p>
            @endforelse
        </div>
    </section>

    {{-- 4. Vidéos et portraits --}}
    <section class="border-y border-outline-subtle bg-surface-muted px-gutter-lg py-section-lg lg:px-gutter-xl">
        <div class="mx-auto max-w-7xl">
            <div class="reveal-on-scroll mb-gutter-xl">
                <p class="mb-gutter-xs font-label text-label-sm uppercase tracking-widest text-gold-text">Médiathèque</p>
                <h2 class="font-headline text-display-lg-mobile text-primary md:text-display-lg">Vidéos &amp; portraits</h2>
            </div>

            @php
                $videos = [
                    ['Dans les coulisses des ateliers de lutherie', '03:42', 'Métiers d\'art', 'Rencontre avec trois maîtres luthiers soutenus par le programme Patrimoine vivant.', 'bg-gradient-to-br from-primary-deep via-primary to-gold/60'],
                    ['Jeux vidéo indépendants : l\'élan créatif', '04:18', 'Création numérique', 'Immersion au sein des studios lauréats du fonds d\'aide à l\'innovation interactive.', 'bg-gradient-to-tr from-primary via-primary-deep to-gold/50'],
                    ['La Nuit des Constellations en images', '02:55', 'Événement national', 'Des lieux culturels illuminés partout dans le pays pour célébrer la création.', 'bg-gradient-to-bl from-gold/40 via-primary to-primary-deep'],
                ];
            @endphp
            <div class="grid grid-cols-1 gap-gutter-lg md:grid-cols-3">
                @foreach ($videos as [$titre, $duree, $theme, $texte, $fond])
                    <article class="video-card reveal-on-scroll overflow-hidden rounded-md border border-gold/30 bg-surface-card shadow-sm">
                        <button type="button" onclick="openVideoModal({{ Js::from($titre) }}, {{ Js::from($duree . ' · ' . $theme) }})"
                                class="group relative flex h-52 w-full cursor-pointer items-center justify-center {{ $fond }}" aria-label="Lire la vidéo : {{ $titre }}">
                            <span class="relative flex items-center justify-center">
                                <span class="video-pulse absolute h-16 w-16 rounded-full bg-gold/40"></span>
                                <span class="relative flex h-14 w-14 items-center justify-center rounded-full bg-gold text-on-gold shadow-lg transition-transform duration-state-change group-hover:scale-110">
                                    <span class="material-symbols-outlined" aria-hidden="true">play_arrow</span>
                                </span>
                            </span>
                            <span class="absolute right-gutter-md top-gutter-md rounded-full bg-primary-deep/85 px-gutter-sm py-gutter-xs font-label text-label-sm tabular-nums text-gold">{{ $duree }}</span>
                            <span class="absolute inset-x-0 bottom-0 h-1 bg-primary-deep/50"><span class="video-progress-bar block h-full bg-gold"></span></span>
                        </button>
                        <div class="p-gutter-lg">
                            <h3 class="mb-gutter-xs font-headline text-title-md text-primary">{{ $titre }}</h3>
                            <p class="text-body-sm text-on-surface-muted">{{ $texte }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Fenêtre vidéo --}}
    <dialog id="video-modal" aria-labelledby="video-modal-title" class="w-full max-w-2xl overflow-hidden rounded-lg border border-gold/50 bg-surface-card p-0 text-on-surface-card shadow-2xl">
        <div class="flex items-start justify-between gap-gutter-md border-b border-outline-subtle bg-surface p-gutter-lg">
            <div>
                <h2 id="video-modal-title" class="font-headline text-headline-md text-primary">Titre de la vidéo</h2>
                <p id="video-modal-meta" class="mt-gutter-xs text-body-sm text-on-surface-muted">Durée</p>
            </div>
            <button type="button" onclick="this.closest('dialog').close()" aria-label="Fermer la vidéo" class="inline-flex h-9 w-9 items-center justify-center rounded-full text-primary hover:bg-primary-container">
                <span class="material-symbols-outlined" aria-hidden="true">close</span>
            </button>
        </div>
        <div class="flex h-72 flex-col items-center justify-center bg-primary-deep p-gutter-lg text-on-primary">
            <svg class="mb-gutter-sm h-20 w-20 text-gold" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                <circle cx="32" cy="32" r="28" stroke="#C9A227" stroke-width="2"/>
                <polygon points="26,20 46,32 26,44" fill="#ECC246"/>
            </svg>
            <p class="font-body text-body-md text-on-primary/90">Lecteur vidéo institutionnel (démonstration pédagogique)</p>
        </div>
        <div class="flex items-center justify-end border-t border-outline-subtle bg-surface p-gutter-md">
            <button type="button" onclick="this.closest('dialog').close()" class="rounded bg-primary px-gutter-lg py-gutter-sm font-label text-label-lg text-on-primary hover:bg-primary-hover">Fermer</button>
        </div>
    </dialog>

    {{-- 5. Chiffres clés (fictifs) --}}
    <section class="bg-primary px-gutter-lg py-section-lg text-on-primary lg:px-gutter-xl">
        <div class="mx-auto max-w-7xl">
            <div class="reveal-on-scroll mb-gutter-xl text-center">
                <p class="mb-gutter-xs font-label text-label-sm uppercase tracking-widest text-gold">Impact national (chiffres fictifs)</p>
                <h2 class="font-headline text-display-lg-mobile text-on-primary md:text-display-lg">Chiffres clés 2026</h2>
            </div>
            <div class="grid grid-cols-2 gap-gutter-lg text-center lg:grid-cols-4">
                @foreach ([[1420, '', 'Projets soutenus cette année'], [385, ' M€', 'Dotations aux filières créatives'], [18, '', 'Directions & pôles régionaux'], [94, ' %', 'Satisfaction des porteurs de projets']] as [$valeur, $suffixe, $libelle])
                    <div class="reveal-on-scroll rounded-md border border-gold/30 bg-primary-deep/50 p-gutter-lg">
                        <p class="font-headline text-display-lg tabular-nums text-gold"><span class="counter" data-target="{{ $valeur }}">{{ $valeur }}</span>{{ $suffixe }}</p>
                        <p class="mt-gutter-xs font-body text-body-md text-on-primary/85">{{ $libelle }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. Prochains événements : frise chronologique --}}
    <section class="mx-auto max-w-5xl px-gutter-lg py-section-lg lg:px-gutter-xl">
        <div class="reveal-on-scroll mb-gutter-xl flex flex-col justify-between gap-gutter-md md:flex-row md:items-end">
            <div>
                <p class="mb-gutter-xs font-label text-label-sm uppercase tracking-widest text-gold-text">Calendrier</p>
                <h2 class="font-headline text-display-lg-mobile text-primary md:text-display-lg">Prochains événements</h2>
            </div>
            <a href="{{ $vers('agenda') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary transition-colors hover:text-gold-text">
                <span>Voir tout l'agenda</span>
                <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        @if ($evenements->isNotEmpty())
            <ol class="relative flex flex-col gap-gutter-xl border-l-2 border-gold/40 pl-gutter-xl">
                @foreach ($evenements as $evenement)
                    <li class="reveal-left relative">
                        <span class="absolute -left-[41px] top-1 h-4 w-4 rounded-full border-4 border-surface bg-gold"></span>
                        <div class="rounded-md border border-gold/30 bg-surface-card p-gutter-lg shadow-sm">
                            <span class="mb-gutter-xs inline-block rounded-full bg-gold-soft px-gutter-sm py-gutter-xs font-label text-label-sm text-on-gold-soft">
                                {{ $evenement->date_debut->locale('fr')->translatedFormat('j F Y') }} · {{ $evenement->lieu }}
                            </span>
                            <h3 class="font-headline text-title-md text-primary">{{ $evenement->titre }}</h3>
                            <p class="mt-gutter-xs text-body-md text-on-surface-muted">{{ $evenement->description }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        @else
            <p class="text-on-surface-muted">Aucun événement à venir pour le moment.</p>
        @endif
    </section>

    {{-- 7. Questions fréquentes et directions --}}
    <section class="border-t border-outline-subtle bg-surface-muted px-gutter-lg py-section-lg lg:px-gutter-xl">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-gutter-xl lg:grid-cols-2">
            <div class="reveal-on-scroll">
                <h2 class="mb-gutter-lg font-headline text-headline-lg text-primary">Questions fréquentes</h2>
                <div class="flex flex-col gap-gutter-md">
                    @foreach ([
                        ["Qui peut déposer un dossier d'aide à la création ?", "Les artistes-auteurs, associations culturelles, studios indépendants et collectivités partenaires."],
                        ["Quels sont les délais d'instruction des demandes ?", "Les commissions sectorielles rendent leur avis sous six semaines après la date limite de dépôt."],
                    ] as [$question, $reponse])
                        <details class="overflow-hidden rounded-md border border-gold/30 bg-surface-card">
                            <summary class="flex cursor-pointer list-none select-none items-center justify-between gap-gutter-md p-gutter-lg hover:bg-surface-muted/40">
                                <span class="font-headline text-title-md text-primary">{{ $question }}</span>
                                <span class="accordion-plus material-symbols-outlined text-gold-text transition-transform duration-state-change" aria-hidden="true">add</span>
                            </summary>
                            <div class="border-t border-outline-subtle px-gutter-lg pb-gutter-lg pt-gutter-xs">
                                <p class="text-body-md text-on-surface-muted">{{ $reponse }}</p>
                            </div>
                        </details>
                    @endforeach
                </div>
            </div>

            <div class="reveal-on-scroll">
                <h2 class="mb-gutter-lg font-headline text-headline-lg text-primary">Nos directions</h2>
                <div class="flex flex-col gap-gutter-md">
                    @forelse ($directions as $direction)
                        <details class="overflow-hidden rounded-md border border-gold/30 bg-surface-card">
                            <summary class="flex cursor-pointer list-none select-none items-center justify-between gap-gutter-md p-gutter-lg hover:bg-surface-muted/40">
                                <span class="font-headline text-title-md text-primary">{{ $direction->nom }}</span>
                                <span class="accordion-plus material-symbols-outlined text-gold-text transition-transform duration-state-change" aria-hidden="true">add</span>
                            </summary>
                            <div class="border-t border-outline-subtle px-gutter-lg pb-gutter-lg pt-gutter-xs">
                                <p class="text-body-md text-on-surface-muted">{{ $direction->description }}</p>
                            </div>
                        </details>
                    @empty
                        <p class="text-on-surface-muted">Aucune direction pour le moment.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- 8. Appel à projets : bannière animée avec compte à rebours (date fictive) --}}
    <section class="animated-gradient-banner px-gutter-lg py-section-lg text-on-primary lg:px-gutter-xl">
        <div class="mx-auto max-w-5xl text-center">
            <span class="mb-gutter-md inline-block rounded-full bg-gold px-gutter-md py-gutter-xs font-label text-label-sm text-on-gold">Appel à projets ouvert</span>
            <h2 class="mb-gutter-md text-balance font-headline text-display-lg-mobile text-on-primary md:text-display-lg">{{ $appel?->titre ?? 'Fonds « Nouvelles Constellations Créatives 2027 »' }}</h2>
            <p class="mx-auto mb-gutter-xl max-w-2xl text-body-lg text-on-primary/90">
                {{ $appel ? \Illuminate\Support\Str::limit($appel->description, 160) : 'Soutien exceptionnel pour les projets hybrides mêlant arts vivants, numérique et savoir-faire.' }}
            </p>

            <div id="countdown-box" data-date="{{ $appel ? $appel->date_limite->copy()->endOfDay()->format('Y-m-d\TH:i:s') : '2027-02-28T23:59:00' }}" class="mb-gutter-xl inline-grid grid-cols-4 gap-gutter-md" aria-label="Compte à rebours avant clôture">
                @foreach ([['cd-days', 'Jours'], ['cd-hours', 'Heures'], ['cd-mins', 'Min'], ['cd-secs', 'Sec']] as [$id, $nom])
                    <div class="min-w-16 rounded-md border border-gold/40 bg-primary-deep/75 px-gutter-md py-gutter-sm">
                        <span id="{{ $id }}" class="block font-headline text-headline-lg tabular-nums text-gold">00</span>
                        <span class="block font-label text-label-sm text-on-primary/80">{{ $nom }}</span>
                    </div>
                @endforeach
            </div>

            <div>
                <a href="{{ $appel && Route::has('appels.show') ? route('appels.show', $appel->id) : $vers('appels.index') }}" class="btn-shine magnetic-btn relative inline-flex items-center gap-gutter-sm overflow-hidden rounded bg-gold px-gutter-xl py-gutter-md font-label text-label-lg text-on-gold shadow-lg transition-transform duration-state-change hover:-translate-y-0.5 hover:bg-gold-light">
                    <span>Déposer un dossier de candidature</span>
                    <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>
@endsection
