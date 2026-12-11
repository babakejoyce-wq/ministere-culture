@extends('layouts.admin')

@section('title', 'Modifier une œuvre')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Modifier l'œuvre</h1>

    <form action="{{ route('admin.oeuvres.update', $oeuvre) }}" method="POST" enctype="multipart/form-data"
          class="bg-white rounded shadow-sm p-6">
        @csrf
        @method('PUT')
        @include('admin.oeuvres._form')
    </form>
@endsection
