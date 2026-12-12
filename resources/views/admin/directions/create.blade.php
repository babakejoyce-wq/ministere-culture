@extends('layouts.admin')

@section('title', 'Nouvelle direction')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Nouvelle direction</h1>

    <form action="{{ route('admin.directions.store') }}" method="POST" class="bg-white rounded shadow-sm p-6">
        @csrf
        @include('admin.directions._form')
    </form>
@endsection
