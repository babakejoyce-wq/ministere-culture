<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppelProjet;
use App\Models\Candidature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CandidatureController extends Controller
{
    // Statuts possibles : valeur enregistrée => libellé affiché
    public const STATUTS = [
        'en_attente' => 'En attente',
        'acceptee' => 'Acceptée',
        'refusee' => 'Refusée',
    ];

    public function index(Request $request)
    {
        $query = Candidature::with('appelProjet')->orderByDesc('date_depot');

        if ($request->filled('appel')) {
            $query->where('appel_projet_id', $request->input('appel'));
        }

        if ($request->filled('statut') && array_key_exists($request->input('statut'), self::STATUTS)) {
            $query->where('statut', $request->input('statut'));
        }

        return view('admin.candidatures.index', [
            'candidatures' => $query->paginate(10)->withQueryString(),
            'appels' => AppelProjet::orderByDesc('date_limite')->get(),
            'statuts' => self::STATUTS,
        ]);
    }

    public function show(Candidature $candidature)
    {
        $candidature->load('appelProjet');

        return view('admin.candidatures.show', [
            'candidature' => $candidature,
            'statuts' => self::STATUTS,
        ]);
    }

    public function changerStatut(Request $request, Candidature $candidature)
    {
        $request->validate([
            'statut' => ['required', 'in:en_attente,acceptee,refusee'],
        ], [
            'statut.required' => 'Le statut est obligatoire.',
            'statut.in' => 'Ce statut n\'existe pas.',
        ]);

        $candidature->update(['statut' => $request->input('statut')]);

        return redirect()
            ->route('admin.candidatures.show', $candidature)
            ->with('success', 'Statut mis à jour : '.self::STATUTS[$candidature->statut].'.');
    }

    public function destroy(Candidature $candidature)
    {
        if ($candidature->fichier) {
            Storage::disk('public')->delete($candidature->fichier);
        }

        $candidature->delete();

        return redirect()
            ->route('admin.candidatures.index')
            ->with('success', 'Candidature supprimée.');
    }
}
