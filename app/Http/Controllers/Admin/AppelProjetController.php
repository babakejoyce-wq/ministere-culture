<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AppelProjetRequest;
use App\Models\AppelProjet;
use App\Models\Direction;
use Illuminate\Support\Facades\Storage;

class AppelProjetController extends Controller
{
    public function index()
    {
        $appels = AppelProjet::with('direction')
            ->withCount('candidatures')
            ->orderByDesc('date_limite')
            ->paginate(10);

        return view('admin.appels-projets.index', compact('appels'));
    }

    public function create()
    {
        $directions = Direction::orderBy('nom')->get();

        return view('admin.appels-projets.create', compact('directions'));
    }

    public function store(AppelProjetRequest $request)
    {
        AppelProjet::create($request->validated());

        return redirect()
            ->route('admin.appels-projets.index')
            ->with('success', 'Appel à projets créé avec succès.');
    }

    public function edit(AppelProjet $appelProjet)
    {
        $directions = Direction::orderBy('nom')->get();

        return view('admin.appels-projets.edit', compact('appelProjet', 'directions'));
    }

    public function update(AppelProjetRequest $request, AppelProjet $appelProjet)
    {
        $appelProjet->update($request->validated());

        return redirect()
            ->route('admin.appels-projets.index')
            ->with('success', 'Appel à projets modifié avec succès.');
    }

    public function destroy(AppelProjet $appelProjet)
    {
        // Les candidatures sont supprimées en base (cascade) :
        // on supprime aussi leurs fichiers pour ne pas laisser de documents orphelins.
        foreach ($appelProjet->candidatures as $candidature) {
            if ($candidature->fichier) {
                Storage::disk('public')->delete($candidature->fichier);
            }
        }

        $appelProjet->delete();

        return redirect()
            ->route('admin.appels-projets.index')
            ->with('success', 'Appel à projets supprimé (ainsi que ses candidatures).');
    }
}
