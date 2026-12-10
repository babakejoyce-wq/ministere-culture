@extends('layouts.admin')

@section('title', 'Nouveau document')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Nouveau document</h1>

    <form action="{{ route('admin.documents.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-white rounded shadow-sm p-6">
        @csrf
        @include('admin.documents._form')
    </form>
@endsection
