@extends('layouts.admin')

@section('title', 'Candidature')

@section('content')
    @include('admin.partials.pills')

    <h1 class="mb-6">{{ $candidature->titre_projet }}</h1>

    <div class="bg-white rounded shadow-sm p-6" style="margin-top:20px">
        <dl class="adm-detail">
            <div>
                <dt>Statut</dt>
                <dd>
                    @if ($candidature->statut === 'acceptee')
                        <span class="adm-pill adm-pill-ok">Acceptée</span>
                    @elseif ($candidature->statut === 'refusee')
                        <span class="adm-pill adm-pill-no">Refusée</span>
                    @else
                        <span class="adm-pill adm-pill-wait">En attente</span>
                    @endif
                </dd>
            </div>
            <div>
                <dt>Appel à projets</dt>
                <dd>{{ $candidature->appelProjet->titre }}</dd>
            </div>
            <div>
                <dt>Candidat</dt>
                <dd>
                    {{ $candidature->nom_candidat }} —
                    <a href="mailto:{{ $candidature->email }}" class="text-blue-700">{{ $candidature->email }}</a>
                    @if ($candidature->telephone) — {{ $candidature->telephone }} @endif
                </dd>
            </div>
            <div>
                <dt>Déposée le</dt>
                <dd>{{ $candidature->date_depot?->format('d/m/Y à H:i') ?? '—' }}</dd>
            </div>
            <div>
                <dt>Description du projet</dt>
                <dd>{!! nl2br(e($candidature->description)) !!}</dd>
            </div>
            <div>
                <dt>Fichier joint</dt>
                <dd>
                    @if ($candidature->fichier)
                        <a href="{{ asset('storage/'.$candidature->fichier) }}" target="_blank" class="text-blue-700">Ouvrir le fichier</a>
                    @else
                        Aucun fichier joint
                    @endif
                </dd>
            </div>
        </dl>

        <div class="flex gap-3" style="margin-top:28px;flex-wrap:wrap">
            @foreach ([
                'acceptee' => 'Accepter',
                'refusee' => 'Refuser',
                'en_attente' => 'Remettre en attente',
            ] as $valeur => $libelle)
                @if ($candidature->statut !== $valeur)
                    <form action="{{ route('admin.candidatures.statut', $candidature) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="statut" value="{{ $valeur }}">
                        @if ($valeur === 'acceptee')
                            <button type="submit" class="bg-gray-900 text-white rounded px-4 py-2 text-sm hover:bg-gray-700">{{ $libelle }}</button>
                        @else
                            <button type="submit" class="rounded border px-4 py-2 text-sm">{{ $libelle }}</button>
                        @endif
                    </form>
                @endif
            @endforeach

            <a href="{{ route('admin.candidatures.index', ['appel' => $candidature->appel_projet_id]) }}"
               class="rounded border px-4 py-2 text-sm">Retour à la liste</a>
        </div>
    </div>
@endsection
