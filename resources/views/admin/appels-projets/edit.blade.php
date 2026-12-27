@extends('layouts.admin')

@section('title', 'Modifier un appel à projets')

@section('content')
    <h1 class="mb-6">Modifier l'appel à projets</h1>

    <form action="{{ route('admin.appels-projets.update', $appelProjet) }}" method="POST" class="bg-white rounded shadow-sm p-6" style="margin-top:20px">
        @csrf
        @method('PUT')
        @include('admin.appels-projets._form')
    </form>
@endsection
