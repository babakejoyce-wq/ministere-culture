@extends('layouts.admin')

@section('title', 'Nouvel artiste')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Nouvel artiste</h1>

    <form action="{{ route('admin.artistes.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-white rounded shadow-sm p-6">
        @csrf
        @include('admin.artistes._form')
    </form>
@endsection
