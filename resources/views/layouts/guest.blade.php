<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion — Ministère de la Culture et des Industries Créatives</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('admin.partials.styles')
</head>
<body class="adm-body adm-guest">

    <div class="adm-guest-wrap">
        @include('admin.partials.stars')

        <div class="adm-guest-card">
            <div class="adm-guest-head">
                @include('admin.partials.logo', ['size' => 64])
                <h1>Espace administration</h1>
                <p>Ministère de la Culture et des Industries Créatives</p>
            </div>

            {{ $slot }}
        </div>

        <a href="{{ route('accueil') }}" class="adm-back">← Retour au site public</a>
        <p class="adm-guest-note">Site réalisé dans un cadre pédagogique. Les contenus sont fictifs et ne reflètent pas les informations officielles.</p>
    </div>

</body>
</html>
