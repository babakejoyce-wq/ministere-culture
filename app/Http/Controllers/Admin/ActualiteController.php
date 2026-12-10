<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ActualiteRequest;
use App\Models\Actualite;
use App\Models\Categorie;
use Illuminate\Support\Facades\Storage;

class ActualiteController extends Controller
{
    public function index()
    {
        $actualites = Actualite::with('categorie')
            ->orderByDesc('date_publication')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.actualites.index', compact('actualites'));
    }

    public function create()
    {
        $categories = Categorie::orderBy('nom')->get();

        return view('admin.actualites.create', compact('categories'));
    }

    public function store(ActualiteRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('actualites', 'public');
        }

        // Une actualité publiée sans date prend la date du jour
        if ($data['statut'] === 'publie' && empty($data['date_publication'])) {
            $data['date_publication'] = now()->toDateString();
        }

        $data['user_id'] = auth()->id();

        Actualite::create($data);

        return redirect()
            ->route('admin.actualites.index')
            ->with('success', 'Actualité créée avec succès.');
    }

    public function edit(Actualite $actualite)
    {
        $categories = Categorie::orderBy('nom')->get();

        return view('admin.actualites.edit', compact('actualite', 'categories'));
    }

    public function update(ActualiteRequest $request, Actualite $actualite)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            // Remplacer l'ancienne image
            if ($actualite->image) {
                Storage::disk('public')->delete($actualite->image);
            }
            $data['image'] = $request->file('image')->store('actualites', 'public');
        }

        if ($data['statut'] === 'publie' && empty($data['date_publication'])) {
            $data['date_publication'] = now()->toDateString();
        }

        $actualite->update($data);

        return redirect()
            ->route('admin.actualites.index')
            ->with('success', 'Actualité modifiée avec succès.');
    }

    public function destroy(Actualite $actualite)
    {
        if ($actualite->image) {
            Storage::disk('public')->delete($actualite->image);
        }

        $actualite->delete();

        return redirect()
            ->route('admin.actualites.index')
            ->with('success', 'Actualité supprimée.');
    }
}
