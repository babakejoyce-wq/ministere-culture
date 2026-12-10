@extends('layouts.admin')

@section('title', 'Nouvelle actualité')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Nouvelle actualité</h1>

    <form action="{{ route('admin.actualites.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-white rounded shadow-sm p-6">
        @csrf
        @include('admin.actualites._form')
    </form>
@endsection
