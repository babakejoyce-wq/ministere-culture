@extends('layouts.admin')

@section('title', 'Modifier un artiste')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Modifier l'artiste</h1>

    <form action="{{ route('admin.artistes.update', $artiste) }}" method="POST" enctype="multipart/form-data"
          class="bg-white rounded shadow-sm p-6">
        @csrf
        @method('PUT')
        @include('admin.artistes._form')
    </form>
@endsection
