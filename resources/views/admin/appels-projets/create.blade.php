@extends('layouts.admin')

@section('title', 'Nouvel appel à projets')

@section('content')
    <h1 class="mb-6">Nouvel appel à projets</h1>

    <form action="{{ route('admin.appels-projets.store') }}" method="POST" class="bg-white rounded shadow-sm p-6" style="margin-top:20px">
        @csrf
        @include('admin.appels-projets._form')
    </form>
@endsection
