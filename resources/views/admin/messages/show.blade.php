@extends('layouts.admin')

@section('title', 'Message')

@section('content')
    @include('admin.partials.pills')

    <h1 class="mb-6">{{ $message->sujet }}</h1>

    <div class="bg-white rounded shadow-sm p-6" style="margin-top:20px">
        <dl class="adm-detail">
            <div>
                <dt>De</dt>
                <dd>{{ $message->nom }} — <a href="mailto:{{ $message->email }}" class="text-blue-700">{{ $message->email }}</a></dd>
            </div>
            <div>
                <dt>Reçu le</dt>
                <dd>{{ $message->date_envoi?->format('d/m/Y à H:i') ?? '—' }}</dd>
            </div>
            <div>
                <dt>Message</dt>
                <dd>{!! nl2br(e($message->contenu)) !!}</dd>
            </div>
        </dl>

        <div class="flex gap-3" style="margin-top:28px;flex-wrap:wrap">
            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re : '.$message->sujet) }}"
               class="bg-gray-900 text-white rounded px-4 py-2 text-sm hover:bg-gray-700">Répondre par e-mail</a>

            <form action="{{ route('admin.messages.non-lu', $message) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="rounded border px-4 py-2 text-sm">Marquer comme non lu</button>
            </form>

            <a href="{{ route('admin.messages.index') }}" class="rounded border px-4 py-2 text-sm">Retour à la liste</a>
        </div>
    </div>
@endsection
