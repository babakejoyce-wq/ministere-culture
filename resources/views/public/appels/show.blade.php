@extends('layouts.public')

@section('title', $appel->titre . ' — Ministère de la Culture et des Industries Créatives')
@section('description', \Illuminate\Support\Str::limit($appel->description, 150))

@php
    $champ = 'w-full rounded border-outline focus:border-gold focus:ring-gold';
    $etiquette = 'mb-gutter-xs block font-label text-label-lg text-primary';

    // En cas d'erreurs, on rouvre l'étape qui contient le premier champ à corriger
    $etapeDepart = 1;
    if ($errors->hasAny(['description'])) { $etapeDepart = 3; }
    if ($errors->hasAny(['titre_projet', 'fichier'])) { $etapeDepart = 2; }
    if ($errors->hasAny(['nom_candidat', 'email', 'telephone'])) { $etapeDepart = 1; }
@endphp

@section('content')
    <x-page-banner :titre="$appel->titre"
        :surtitre="'Appel à projets' . ($appel->direction ? ' · ' . $appel->direction->nom : '')" />

    <section class="mx-auto grid max-w-7xl grid-cols-1 gap-gutter-xl px-gutter-lg py-section-sm lg:grid-cols-12 lg:px-gutter-xl">

        {{-- Informations sur l'appel --}}
        <aside class="lg:col-span-5">
            <nav class="mb-gutter-lg text-body-sm text-on-surface-muted" aria-label="Fil d'Ariane">
                <a href="{{ route('accueil') }}" class="hover:text-primary hover:underline">Accueil</a> /
                <a href="{{ route('appels.index') }}" class="hover:text-primary hover:underline">Appels à projets</a>
            </nav>

            <div class="rounded-md border border-gold/35 bg-surface-card p-gutter-lg shadow-sm">
                <div class="mb-gutter-md flex items-center justify-between gap-gutter-sm">
                    <span class="rounded-full px-gutter-sm py-gutter-xs font-label text-label-sm {{ $appel->ouvert ? 'bg-gold-soft text-on-gold-soft' : 'bg-outline-subtle text-on-surface-muted' }}">
                        {{ $appel->ouvert ? 'Ouvert' : 'Clos' }}
                    </span>
                    @if ($appel->ouvert)
                        <span class="font-label text-label-sm tabular-nums {{ $appel->jours_restants <= 14 ? 'text-error' : 'text-gold-text' }}">
                            {{ $appel->jours_restants }} jour{{ $appel->jours_restants > 1 ? 's' : '' }} restant{{ $appel->jours_restants > 1 ? 's' : '' }}
                        </span>
                    @endif
                </div>

                <p class="mb-gutter-lg text-body-md text-on-surface-muted">{{ $appel->description }}</p>

                <dl class="space-y-gutter-sm text-body-sm">
                    <div class="flex justify-between gap-gutter-md border-t border-outline-subtle pt-gutter-sm">
                        <dt class="text-on-surface-muted">Ouverture</dt>
                        <dd class="font-semibold text-on-surface">{{ $appel->date_ouverture->locale('fr')->translatedFormat('j F Y') }}</dd>
                    </div>
                    <div class="flex justify-between gap-gutter-md border-t border-outline-subtle pt-gutter-sm">
                        <dt class="text-on-surface-muted">Date limite</dt>
                        <dd class="font-semibold text-on-surface">{{ $appel->date_limite->locale('fr')->translatedFormat('j F Y') }}</dd>
                    </div>
                    @if ($appel->direction)
                        <div class="flex justify-between gap-gutter-md border-t border-outline-subtle pt-gutter-sm">
                            <dt class="text-on-surface-muted">Direction</dt>
                            <dd class="text-right font-semibold text-on-surface">{{ $appel->direction->nom }}</dd>
                        </div>
                    @endif
                </dl>

                <div class="mt-gutter-lg h-2 w-full overflow-hidden rounded-full bg-surface-muted" role="progressbar" aria-valuenow="{{ $appel->progression }}" aria-valuemin="0" aria-valuemax="100" aria-label="Temps écoulé">
                    <div class="h-full rounded-full bg-gold" style="width: {{ $appel->progression }}%"></div>
                </div>
            </div>

            <a href="{{ route('appels.index') }}" class="mt-gutter-lg inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-gold-text">
                <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
                <span>Tous les appels à projets</span>
            </a>
        </aside>

        {{-- Candidature --}}
        <div class="rounded-lg border border-gold/40 bg-surface-card p-gutter-xl shadow-sm lg:col-span-7">
            <h2 class="mb-gutter-xs font-headline text-headline-md text-primary">Déposer une candidature</h2>

            @if (session('succes'))
                <div class="success-pop py-gutter-xl text-center" role="status">
                    <span class="material-symbols-outlined mb-gutter-sm text-display-lg text-success" aria-hidden="true">check_circle</span>
                    <h3 class="mb-gutter-xs font-headline text-headline-md text-primary">Candidature enregistrée</h3>
                    <p class="mb-gutter-lg text-body-md text-on-surface-muted">Votre dossier a bien été transmis. Il sera examiné par la commission.</p>
                    <a href="{{ route('appels.index') }}" class="inline-flex items-center gap-gutter-xs rounded border border-primary px-gutter-lg py-gutter-sm font-label text-label-lg text-primary transition-colors hover:bg-primary-container">Retour aux appels à projets</a>
                </div>
            @elseif (! $appel->ouvert)
                <div class="rounded-md border border-outline bg-surface-muted p-gutter-lg text-body-md text-on-surface-muted">
                    Cet appel à projets est clos : les candidatures ne sont plus acceptées.
                </div>
            @else
                @if (session('erreur'))
                    <p class="mb-gutter-md rounded border border-error/40 bg-primary-container p-gutter-md text-body-sm text-error" role="alert">{{ session('erreur') }}</p>
                @endif

                <p class="mb-gutter-lg text-body-sm text-on-surface-muted">Complétez les trois étapes pour soumettre votre projet (les champs vérifiés avant de passer à l'étape suivante).</p>

                <form method="POST" action="{{ route('appels.candidater', $appel->id) }}" enctype="multipart/form-data"
                      data-stepper data-start-step="{{ $etapeDepart }}">
                    @csrf

                    {{-- Barre de progression --}}
                    <div class="mb-gutter-xl">
                        <div class="mb-gutter-xs flex justify-between font-label text-label-sm text-primary">
                            <span data-step-label>Étape 1 sur 3</span>
                            <span data-step-pct class="tabular-nums">33 %</span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-surface-muted">
                            <div data-step-bar class="h-full rounded-full bg-gold transition-all duration-300" style="width: 33%"></div>
                        </div>
                    </div>

                    {{-- Champ piège anti-robots : invisible pour les visiteurs --}}
                    <div class="absolute -left-[9999px]" aria-hidden="true">
                        <label for="site_web">Ne pas remplir</label>
                        <input type="text" id="site_web" name="site_web" tabindex="-1" autocomplete="off">
                    </div>

                    {{-- Étape 1 --}}
                    <div data-step data-titre="Porteur de projet" class="flex flex-col gap-gutter-md">
                        <div>
                            <label for="nom_candidat" class="{{ $etiquette }}">Nom du porteur ou de la structure</label>
                            <input id="nom_candidat" name="nom_candidat" type="text" value="{{ old('nom_candidat') }}" required maxlength="255" placeholder="Ex. Studio Lumière Indépendante" class="{{ $champ }}">
                            @error('nom_candidat') <p class="mt-gutter-xs text-body-sm text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="email" class="{{ $etiquette }}">Adresse électronique</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" placeholder="vous@exemple.com" class="{{ $champ }}">
                            @error('email') <p class="mt-gutter-xs text-body-sm text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="telephone" class="{{ $etiquette }}">Téléphone</label>
                            <input id="telephone" name="telephone" type="tel" value="{{ old('telephone') }}" required maxlength="30" placeholder="Ex. 90 00 00 00" class="{{ $champ }}">
                            @error('telephone') <p class="mt-gutter-xs text-body-sm text-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="flex justify-end pt-gutter-sm">
                            <button type="button" data-step-next class="rounded bg-primary px-gutter-lg py-gutter-sm font-label text-label-lg text-on-primary hover:bg-primary-hover">Étape suivante</button>
                        </div>
                    </div>

                    {{-- Étape 2 --}}
                    <div data-step data-titre="Le projet" class="hidden flex-col gap-gutter-md">
                        <div>
                            <label for="titre_projet" class="{{ $etiquette }}">Intitulé du projet</label>
                            <input id="titre_projet" name="titre_projet" type="text" value="{{ old('titre_projet') }}" required maxlength="255" placeholder="Ex. Court-métrage Les Étoiles d'Argile" class="{{ $champ }}">
                            @error('titre_projet') <p class="mt-gutter-xs text-body-sm text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="fichier" class="{{ $etiquette }}">Dossier de présentation (facultatif)</label>
                            <input id="fichier" name="fichier" type="file" accept=".pdf,.doc,.docx" class="block w-full rounded border border-outline text-body-sm file:mr-gutter-md file:border-0 file:bg-primary file:px-gutter-md file:py-gutter-sm file:text-on-primary">
                            <p class="mt-gutter-xs text-body-sm text-on-surface-muted">PDF, DOC ou DOCX, 5 Mo maximum.</p>
                            @error('fichier') <p class="mt-gutter-xs text-body-sm text-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="flex justify-between pt-gutter-sm">
                            <button type="button" data-step-prev class="rounded border border-outline px-gutter-lg py-gutter-sm font-label text-label-lg text-on-surface hover:bg-surface-muted">Précédent</button>
                            <button type="button" data-step-next class="rounded bg-primary px-gutter-lg py-gutter-sm font-label text-label-lg text-on-primary hover:bg-primary-hover">Étape suivante</button>
                        </div>
                    </div>

                    {{-- Étape 3 --}}
                    <div data-step data-titre="Note d'intention" class="hidden flex-col gap-gutter-md">
                        <div>
                            <label for="description" class="{{ $etiquette }}">Note d'intention</label>
                            <textarea id="description" name="description" rows="6" required minlength="30" maxlength="5000" placeholder="Décrivez les objectifs et l'impact de votre projet (30 caractères minimum)." class="{{ $champ }}">{{ old('description') }}</textarea>
                            @error('description') <p class="mt-gutter-xs text-body-sm text-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="flex justify-between pt-gutter-sm">
                            <button type="button" data-step-prev class="rounded border border-outline px-gutter-lg py-gutter-sm font-label text-label-lg text-on-surface hover:bg-surface-muted">Précédent</button>
                            <button type="submit" class="rounded bg-gold px-gutter-lg py-gutter-sm font-label text-label-lg text-on-gold hover:bg-gold-light">Transmettre le dossier</button>
                        </div>
                    </div>
                </form>
            @endif
        </div>
    </section>
@endsection
