<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AppelProjet;
use App\Models\Candidature;
use Illuminate\Http\Request;

class AppelProjetController extends Controller
{
    // Liste : appels ouverts d'abord, puis appels clos
    public function index()
    {
        $appels = AppelProjet::with('direction')->orderBy('date_limite')->get()
            ->each(fn (AppelProjet $appel) => $this->preparer($appel));

        $ouverts = $appels->where('ouvert', true)->values();
        $clos = $appels->where('ouvert', false)->sortByDesc('date_limite')->values();

        return view('public.appels.index', compact('ouverts', 'clos'));
    }

    // Détail d'un appel + formulaire de candidature en 3 étapes
    public function show(int $id)
    {
        $appel = AppelProjet::with('direction')->findOrFail($id);
        $this->preparer($appel);

        return view('public.appels.show', compact('appel'));
    }

    // Enregistre la candidature dans la table « candidatures » (traitée par l'espace administration)
    public function candidater(Request $request, int $id)
    {
        $appel = AppelProjet::findOrFail($id);
        $this->preparer($appel);

        // Champ « piège » invisible : un robot le remplit, une personne non.
        if ($request->filled('site_web')) {
            return redirect()->route('appels.show', $appel->id)->with('succes', true);
        }

        if (! $appel->ouvert) {
            return redirect()->route('appels.show', $appel->id)
                ->with('erreur', 'Cet appel à projets est clos : les candidatures ne sont plus acceptées.');
        }

        $donnees = $request->validate([
            'nom_candidat' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'telephone' => ['required', 'string', 'regex:/^[0-9+().\s-]{6,30}$/'],
            'titre_projet' => ['required', 'string', 'max:255'],
            'fichier' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'description' => ['required', 'string', 'min:30', 'max:5000'],
        ], [
            'nom_candidat.required' => 'Veuillez indiquer votre nom ou celui de votre structure.',
            'email.required' => 'Veuillez indiquer votre adresse électronique.',
            'email.email' => 'Cette adresse électronique n\'est pas valide.',
            'telephone.required' => 'Veuillez indiquer un numéro de téléphone.',
            'telephone.regex' => 'Ce numéro de téléphone n\'est pas valide.',
            'titre_projet.required' => 'Veuillez indiquer l\'intitulé du projet.',
            'fichier.mimes' => 'Le dossier doit être au format PDF, DOC ou DOCX.',
            'fichier.max' => 'Le dossier ne doit pas dépasser 5 Mo.',
            'description.required' => 'Veuillez décrire votre projet.',
            'description.min' => 'La note d\'intention est trop courte (30 caractères minimum).',
            'description.max' => 'La note d\'intention est trop longue (5000 caractères maximum).',
        ]);

        // Dossier joint (facultatif) : stocké dans storage/app/public/candidatures
        $chemin = $request->hasFile('fichier')
            ? $request->file('fichier')->store('candidatures', 'public')
            : null;

        Candidature::create([
            'nom_candidat' => $donnees['nom_candidat'],
            'email' => $donnees['email'],
            'telephone' => $donnees['telephone'],
            'titre_projet' => $donnees['titre_projet'],
            'description' => $donnees['description'],
            'fichier' => $chemin,
            'date_depot' => now(),
            'statut' => 'en_attente',
            'appel_projet_id' => $appel->id,
        ]);

        return redirect()->route('appels.show', $appel->id)->with('succes', true);
    }

    // Calcule : appel ouvert ?, jours restants, progression du temps écoulé (0 à 100)
    private function preparer(AppelProjet $appel): void
    {
        $aujourdhui = today();
        $limite = $appel->date_limite->copy()->startOfDay();

        $appel->ouvert = $appel->statut === 'ouvert' && $limite->gte($aujourdhui);
        $appel->jours_restants = max(0, (int) $aujourdhui->diffInDays($limite, false));

        $duree = max(1, (int) $appel->date_ouverture->copy()->startOfDay()->diffInDays($limite, false));
        $ecoule = (int) $appel->date_ouverture->copy()->startOfDay()->diffInDays($aujourdhui, false);
        $appel->progression = (int) max(0, min(100, round($ecoule / $duree * 100)));
    }
}
