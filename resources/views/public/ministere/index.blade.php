@extends('layouts.public')

@section('title', 'Le ministère — Ministère de la Culture et des Industries Créatives')
@section('description', 'Missions, organigramme et valeurs du Ministère de la Culture et des Industries Créatives.')

@section('content')
    <x-page-banner titre="Le ministère et ses missions" surtitre="Institution"
        description="Garant de la liberté de création, le ministère fédère l'action publique en faveur des arts et des industries créatives." />

    {{-- Mission --}}
    <section class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-gutter-xl px-gutter-lg py-section-lg lg:grid-cols-12 lg:px-gutter-xl">
        <div class="reveal-on-scroll lg:col-span-7">
            <h2 class="mb-gutter-md font-headline text-headline-lg text-primary">Notre mission</h2>
            <p class="mb-gutter-md max-w-prose text-body-md text-on-surface-muted">
                Nous accompagnons la structuration des filières créatives : musique et spectacle vivant, cinéma et animation, manga et bande dessinée, édition, mode et design, jeux vidéo, sans oublier la protection des droits d'auteur.
            </p>
            <p class="max-w-prose text-body-md text-on-surface-muted">
                Nos six directions soutiennent les créateurs, les lieux indépendants et les jeunes talents, et veillent à ce que la culture soit accessible à toutes et à tous.
            </p>
        </div>
        <div class="reveal-on-scroll rounded-lg border border-gold/40 bg-surface-card p-gutter-xl shadow-sm lg:col-span-5">
            <p class="mb-gutter-xs font-label text-label-sm uppercase tracking-widest text-gold-text">Notre engagement</p>
            <blockquote class="mb-gutter-md font-headline text-headline-md text-primary">
                « Faire de chaque talent créatif une force vive d'innovation et de cohésion. »
            </blockquote>
            <p class="text-body-sm text-on-surface-muted">Charte du ministère (texte fictif)</p>
        </div>
    </section>

    {{-- Organigramme : les directions viennent de la base de données --}}
    <section class="border-y border-outline-subtle bg-surface-muted px-gutter-lg py-section-lg lg:px-gutter-xl">
        <div class="mx-auto max-w-5xl">
            <div class="reveal-on-scroll mb-gutter-xl text-center">
                <p class="mb-gutter-xs font-label text-label-sm uppercase tracking-widest text-gold-text">Gouvernance</p>
                <h2 class="font-headline text-display-lg-mobile text-primary md:text-display-lg">Organigramme</h2>
                <p class="mt-gutter-xs text-body-md text-on-surface-muted">Cliquez sur une direction pour afficher ses attributions et son responsable.</p>
            </div>

            <div class="flex flex-col items-center gap-gutter-lg">
                <div class="reveal-on-scroll rounded-md border border-gold bg-primary px-gutter-xl py-gutter-md text-center text-on-primary shadow-md">
                    <p class="font-label text-label-sm text-gold">Cabinet ministériel</p>
                    <h3 class="font-headline text-title-md">Ministre de la Culture et des Industries Créatives</h3>
                </div>

                <div class="h-8 w-0.5 bg-gold/60" aria-hidden="true"></div>

                <div class="grid w-full grid-cols-1 gap-gutter-md md:grid-cols-2">
                    @forelse ($directions as $i => $direction)
                        @php $responsable = $direction->membres->first(); @endphp
                        <details class="reveal-on-scroll overflow-hidden rounded-md border border-gold/35 bg-surface-card shadow-sm">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-gutter-md p-gutter-lg hover:bg-surface-muted/40">
                                <div>
                                    <span class="block font-label text-label-sm text-gold-text">Direction {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}@if ($direction->sigle) · {{ $direction->sigle }}@endif</span>
                                    <span class="font-headline text-title-md text-primary">{{ $direction->nom }}</span>
                                </div>
                                <span class="accordion-plus material-symbols-outlined text-gold-text transition-transform duration-state-change" aria-hidden="true">add</span>
                            </summary>
                            <div class="space-y-gutter-xs border-t border-outline-subtle px-gutter-lg pb-gutter-lg pt-gutter-sm text-body-sm text-on-surface-muted">
                                <p>{{ $direction->description }}</p>
                                @if ($responsable)
                                    <p class="font-semibold text-on-surface">{{ $responsable->fonction }} : {{ $responsable->nom }}</p>
                                @endif
                            </div>
                        </details>
                    @empty
                        <p class="text-on-surface-muted md:col-span-2">Aucune direction pour le moment.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- Valeurs : cartes qui se retournent --}}
    <section class="mx-auto max-w-7xl px-gutter-lg py-section-lg lg:px-gutter-xl">
        <div class="reveal-on-scroll mb-gutter-xl text-center">
            <p class="mb-gutter-xs font-label text-label-sm uppercase tracking-widest text-gold-text">Principes</p>
            <h2 class="font-headline text-display-lg-mobile text-primary md:text-display-lg">Nos valeurs en action</h2>
            <p class="mt-gutter-xs text-body-md text-on-surface-muted">Survolez ou touchez une carte pour découvrir son engagement concret.</p>
        </div>

        <div class="grid grid-cols-1 gap-gutter-lg md:grid-cols-3">
            @foreach ([
                ['diversity_3', 'Diversité créative', 'Nous soutenons toutes les disciplines et toutes les voix, des grandes institutions aux collectifs indépendants.'],
                ['shield_person', 'Protection des auteurs', 'Nous informons et défendons les droits des créateurs pour que chaque œuvre soit reconnue et rémunérée.'],
                ['eco', 'Transition durable', 'Nous encourageons des productions et des événements plus sobres, pour une culture responsable.'],
            ] as [$icone, $titre, $texte])
                <div class="flip-card reveal-on-scroll h-64 cursor-pointer" tabindex="0" role="button" aria-label="{{ $titre }}">
                    <div class="flip-inner h-full w-full">
                        <div class="flip-front absolute inset-0 flex flex-col items-center justify-center rounded-md border border-gold/40 bg-surface-card p-gutter-xl text-center shadow-sm">
                            <span class="material-symbols-outlined mb-gutter-sm text-display-lg text-gold-text" aria-hidden="true">{{ $icone }}</span>
                            <h3 class="font-headline text-headline-md text-primary">{{ $titre }}</h3>
                        </div>
                        <div class="flip-back absolute inset-0 flex flex-col justify-center rounded-md border border-gold bg-primary p-gutter-xl text-center text-on-primary shadow-md">
                            <h3 class="mb-gutter-sm font-headline text-title-md text-gold">{{ $titre }}</h3>
                            <p class="text-body-sm text-on-primary/90">{{ $texte }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
