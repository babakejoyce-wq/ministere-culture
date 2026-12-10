@extends('layouts.admin')

@section('title', 'Modifier une actualité')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Modifier l'actualité</h1>

    <form action="{{ route('admin.actualites.update', $actualite) }}" method="POST" enctype="multipart/form-data"
          class="bg-white rounded shadow-sm p-6">
        @csrf
        @method('PUT')
        @include('admin.actualites._form')
    </form>
@endsection
