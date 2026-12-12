<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Administration') — MCIC</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 text-gray-900">

    <div class="flex min-h-screen flex-col md:flex-row">

        <aside class="md:w-64 bg-gray-900 text-gray-100 p-4">
            <p class="font-bold mb-6">Administration</p>
            <nav class="flex flex-col gap-2 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="hover:underline">Tableau de bord</a>
                <a href="{{ route('admin.actualites.index') }}" class="hover:underline">Actualités</a>
                <a href="{{ route('admin.evenements.index') }}" class="hover:underline">Événements</a>
                <a href="{{ route('admin.documents.index') }}" class="hover:underline">Documents</a>
                <a href="{{ route('accueil') }}" class="hover:underline mt-4">Voir le site public</a>
                <a href="{{ route('admin.artistes.index') }}" class="hover:underline">Artistes</a>
                <a href="{{ route('admin.oeuvres.index') }}" class="hover:underline">Œuvres</a>
                <a href="{{ route('admin.directions.index') }}" class="hover:underline">Directions</a>
                <a href="{{ route('admin.membres.index') }}" class="hover:underline">Membres</a>
            </nav>

            <form method="POST" action="{{ route('logout') }}" class="mt-8">
                @csrf
                <button type="submit" class="text-sm underline">Se déconnecter</button>
            </form>
        </aside>

        <main class="flex-1 p-6">
            <p class="text-sm text-gray-500 mb-4">Connecté : {{ auth()->user()->name }}</p>

            @if (session('success'))
                <div class="mb-4 rounded bg-green-100 text-green-800 px-4 py-2">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 rounded bg-red-100 text-red-800 px-4 py-2">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>

    </div>

</body>
</html>
