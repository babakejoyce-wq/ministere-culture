<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('public.contact.index');
    }

    // Enregistre le message dans la table « messages » (lue par l'espace administration)
    public function envoyer(Request $request)
    {
        // Champ « piège » invisible : un robot le remplit, une personne non.
        if ($request->filled('site_web')) {
            return redirect()->route('contact')->with('succes', true);
        }

        $donnees = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'sujet' => ['required', 'string', 'max:255'],
            'contenu' => ['required', 'string', 'min:10', 'max:5000'],
        ], [
            'nom.required' => 'Veuillez indiquer votre nom.',
            'email.required' => 'Veuillez indiquer votre adresse électronique.',
            'email.email' => 'Cette adresse électronique n\'est pas valide.',
            'sujet.required' => 'Veuillez indiquer l\'objet de votre message.',
            'contenu.required' => 'Veuillez écrire votre message.',
            'contenu.min' => 'Votre message est trop court (10 caractères minimum).',
            'contenu.max' => 'Votre message est trop long (5000 caractères maximum).',
        ]);

        Message::create([
            'nom' => $donnees['nom'],
            'email' => $donnees['email'],
            'sujet' => $donnees['sujet'],
            'contenu' => $donnees['contenu'],
            'date_envoi' => now(),
            'lu' => false,
        ]);

        return redirect()->route('contact')->with('succes', true);
    }
}
