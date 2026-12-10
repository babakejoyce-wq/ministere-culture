@extends('layouts.admin')

@section('title', 'Tableau de bord')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Tableau de bord</h1>

    {{-- A : à enrichir (derniers messages, candidatures à traiter, raccourcis) --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div class="bg-white rounded p-4 shadow-sm">
            <p class="text-sm text-gray-500">Actualités</p>
            <p class="text-3xl font-bold">{{ $stats['actualites'] }}</p>
        </div>
        <div class="bg-white rounded p-4 shadow-sm">
            <p class="text-sm text-gray-500">Événements</p>
            <p class="text-3xl font-bold">{{ $stats['evenements'] }}</p>
        </div>
        <div class="bg-white rounded p-4 shadow-sm">
            <p class="text-sm text-gray-500">Documents</p>
            <p class="text-3xl font-bold">{{ $stats['documents'] }}</p>
        </div>
        <div class="bg-white rounded p-4 shadow-sm">
            <p class="text-sm text-gray-500">Messages non lus</p>
            <p class="text-3xl font-bold">{{ $stats['messages_non_lus'] }}</p>
        </div>
        <div class="bg-white rounded p-4 shadow-sm">
            <p class="text-sm text-gray-500">Candidatures en attente</p>
            <p class="text-3xl font-bold">{{ $stats['candidatures_en_attente'] }}</p>
        </div>
    </div>
@endsection
