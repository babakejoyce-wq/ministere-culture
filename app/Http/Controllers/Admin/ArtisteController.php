<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArtisteRequest;
use App\Models\Artiste;
use Illuminate\Support\Facades\Storage;

class ArtisteController extends Controller
{
    public function index()
    {
        $artistes = Artiste::withCount('oeuvres')
            ->orderBy('nom')
            ->paginate(10);

        return view('admin.artistes.index', compact('artistes'));
    }

    public function create()
    {
        return view('admin.artistes.create');
    }

    public function store(ArtisteRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('artistes', 'public');
        }

        Artiste::create($data);

        return redirect()
            ->route('admin.artistes.index')
            ->with('success', 'Artiste ajouté avec succès.');
    }

    public function edit(Artiste $artiste)
    {
        return view('admin.artistes.edit', compact('artiste'));
    }

    public function update(ArtisteRequest $request, Artiste $artiste)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            if ($artiste->photo) {
                Storage::disk('public')->delete($artiste->photo);
            }
            $data['photo'] = $request->file('photo')->store('artistes', 'public');
        }

        $artiste->update($data);

        return redirect()
            ->route('admin.artistes.index')
            ->with('success', 'Artiste modifié avec succès.');
    }

    public function destroy(Artiste $artiste)
    {
        // Les œuvres de l'artiste sont supprimées en base (cascade) :
        // on supprime aussi leurs images pour ne pas laisser de fichiers orphelins.
        foreach ($artiste->oeuvres as $oeuvre) {
            if ($oeuvre->image) {
                Storage::disk('public')->delete($oeuvre->image);
            }
        }

        if ($artiste->photo) {
            Storage::disk('public')->delete($artiste->photo);
        }

        $artiste->delete();

        return redirect()
            ->route('admin.artistes.index')
            ->with('success', 'Artiste supprimé (ainsi que ses œuvres).');
    }
}
