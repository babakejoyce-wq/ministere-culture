@extends('layouts.admin')

@section('title', 'Nouveau membre')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Nouveau membre</h1>

    <form action="{{ route('admin.membres.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-white rounded shadow-sm p-6">
        @csrf
        @include('admin.membres._form')
    </form>
@endsection
