@extends('layouts.admin')

@section('title', 'Nouvelle œuvre')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Nouvelle œuvre</h1>

    <form action="{{ route('admin.oeuvres.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-white rounded shadow-sm p-6">
        @csrf
        @include('admin.oeuvres._form')
    </form>
@endsection
