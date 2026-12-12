@extends('layouts.admin')

@section('title', 'Tableau de bord')

@section('content')
    @php
        $cartes = [
            ['cle' => 'actualites', 'label' => 'Actualités', 'route' => 'admin.actualites.index',
             'icon' => '<rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8 9h8M8 13h8M8 17h5"/>'],
            ['cle' => 'evenements', 'label' => 'Événements', 'route' => 'admin.evenements.index',
             'icon' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>'],
            ['cle' => 'documents', 'label' => 'Documents', 'route' => 'admin.documents.index',
             'icon' => '<path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5"/>'],
            ['cle' => 'messages_non_lus', 'label' => 'Messages non lus', 'route' => 'admin.messages.index',
             'icon' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>'],
            ['cle' => 'candidatures_en_attente', 'label' => 'Candidatures en attente', 'route' => 'admin.candidatures.index',
             'icon' => '<path d="M4 13l2-8h12l2 8v6H4z"/><path d="M4 13h5l1 2h4l1-2h5"/>'],
        ];

        $raccourcis = [
            ['route' => 'admin.actualites.create', 'label' => 'Nouvelle actualité'],
            ['route' => 'admin.evenements.create', 'label' => 'Nouvel événement'],
            ['route' => 'admin.documents.create', 'label' => 'Nouveau document'],
        ];
    @endphp

    <section class="adm-hero">
        @include('admin.partials.stars')
        <div class="adm-hero-inner">
            <p class="adm-hero-date">{{ now()->locale('fr')->translatedFormat('l j F Y') }}</p>
            <h2 class="adm-hero-title">Bonjour, {{ auth()->user()->name }}</h2>
            <p class="adm-hero-text">
                Voici un aperçu du site du ministère. Publiez une actualité, planifiez un événement
                ou déposez un document en quelques clics.
            </p>

            <div class="adm-actions">
                @foreach ($raccourcis as $r)
                    @if (\Illuminate\Support\Facades\Route::has($r['route']))
                        <a href="{{ route($r['route']) }}" class="adm-btn">
                            <svg class="adm-ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                            {{ $r['label'] }}
                        </a>
                    @endif
                @endforeach
                <a href="{{ route('accueil') }}" class="adm-btn adm-btn-ghost" target="_blank" rel="noopener">Voir le site public</a>
            </div>
        </div>
    </section>

    <div class="adm-stats">
        @foreach ($cartes as $carte)
            @php
                $existe = \Illuminate\Support\Facades\Route::has($carte['route']);
            @endphp
            <a href="{{ $existe ? route($carte['route']) : '#' }}" class="adm-stat">
                <span class="adm-stat-ico">
                    <svg class="adm-ico" viewBox="0 0 24 24" aria-hidden="true">{!! $carte['icon'] !!}</svg>
                </span>
                <p class="adm-stat-num" data-count="{{ $stats[$carte['cle']] ?? 0 }}">{{ $stats[$carte['cle']] ?? 0 }}</p>
                <p class="adm-stat-label">{{ $carte['label'] }}</p>
            </a>
        @endforeach
    </div>

    {{-- Les chiffres montent de 0 à leur valeur (désactivé si l'utilisateur réduit les animations) --}}
    <script>
        (function () {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            document.querySelectorAll('[data-count]').forEach(function (el) {
                var cible = parseInt(el.dataset.count, 10) || 0;
                if (cible === 0) return;
                var debut = null, duree = 900;
                el.textContent = '0';
                function pas(t) {
                    if (debut === null) debut = t;
                    var p = Math.min((t - debut) / duree, 1);
                    el.textContent = Math.round(cible * (1 - Math.pow(1 - p, 3)));
                    if (p < 1) requestAnimationFrame(pas);
                }
                requestAnimationFrame(pas);
            });
        })();
    </script>
@endsection
