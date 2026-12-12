@extends('layouts.admin')

@section('title', 'Modifier une direction')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Modifier la direction</h1>

    <form action="{{ route('admin.directions.update', $direction) }}" method="POST" class="bg-white rounded shadow-sm p-6">
        @csrf
        @method('PUT')
        @include('admin.directions._form')
    </form>
@endsection
