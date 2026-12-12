@extends('layouts.admin')

@section('title', 'Modifier un membre')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Modifier le membre</h1>

    <form action="{{ route('admin.membres.update', $membre) }}" method="POST" enctype="multipart/form-data"
          class="bg-white rounded shadow-sm p-6">
        @csrf
        @method('PUT')
        @include('admin.membres._form')
    </form>
@endsection
