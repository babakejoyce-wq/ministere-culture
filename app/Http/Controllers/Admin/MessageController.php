<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;

class MessageController extends Controller
{
    public function index()
    {
        // Les messages non lus (lu = 0) passent en premier
        $messages = Message::orderBy('lu')
            ->orderByDesc('date_envoi')
            ->paginate(15);

        return view('admin.messages.index', compact('messages'));
    }

    public function show(Message $message)
    {
        // Ouvrir un message le marque comme lu
        if (! $message->lu) {
            $message->update(['lu' => true]);
        }

        return view('admin.messages.show', compact('message'));
    }

    public function marquerNonLu(Message $message)
    {
        $message->update(['lu' => false]);

        return redirect()
            ->route('admin.messages.index')
            ->with('success', 'Message marqué comme non lu.');
    }

    public function destroy(Message $message)
    {
        $message->delete();

        return redirect()
            ->route('admin.messages.index')
            ->with('success', 'Message supprimé.');
    }
}
