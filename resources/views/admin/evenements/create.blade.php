@extends('layouts.admin')

@section('title', 'Nouvel événement')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Nouvel événement</h1>

    <form action="{{ route('admin.evenements.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-white rounded shadow-sm p-6">
        @csrf
        @include('admin.evenements._form')
    </form>
@endsection
