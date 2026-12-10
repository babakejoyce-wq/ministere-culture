@extends('layouts.admin')

@section('title', 'Modifier un document')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Modifier le document</h1>

    <form action="{{ route('admin.documents.update', $document) }}" method="POST" enctype="multipart/form-data"
          class="bg-white rounded shadow-sm p-6">
        @csrf
        @method('PUT')
        @include('admin.documents._form')
    </form>
@endsection
