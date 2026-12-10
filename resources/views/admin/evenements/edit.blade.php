@extends('layouts.admin')

@section('title', 'Modifier un événement')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Modifier l'événement</h1>

    <form action="{{ route('admin.evenements.update', $evenement) }}" method="POST" enctype="multipart/form-data"
          class="bg-white rounded shadow-sm p-6">
        @csrf
        @method('PUT')
        @include('admin.evenements._form')
    </form>
@endsection
