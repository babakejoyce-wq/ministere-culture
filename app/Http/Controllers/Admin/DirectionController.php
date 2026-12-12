<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DirectionRequest;
use App\Models\Direction;
use Illuminate\Support\Facades\Storage;

class DirectionController extends Controller
{
    public function index()
    {
        $directions = Direction::withCount('membres')
            ->orderBy('nom')
            ->paginate(10);

        return view('admin.directions.index', compact('directions'));
    }

    public function create()
    {
        return view('admin.directions.create');
    }

    public function store(DirectionRequest $request)
    {
        Direction::create($request->validated());

        return redirect()
            ->route('admin.directions.index')
            ->with('success', 'Direction créée avec succès.');
    }

    public function edit(Direction $direction)
    {
        return view('admin.directions.edit', compact('direction'));
    }

    public function update(DirectionRequest $request, Direction $direction)
    {
        $direction->update($request->validated());

        return redirect()
            ->route('admin.directions.index')
            ->with('success', 'Direction modifiée avec succès.');
    }

    public function destroy(Direction $direction)
    {
        // Les appels à projets dépendent obligatoirement d'une direction :
        // on refuse la suppression plutôt que de provoquer une erreur en base.
        if ($direction->appelsProjets()->exists()) {
            return redirect()
                ->route('admin.directions.index')
                ->with('error', 'Impossible de supprimer cette direction : des appels à projets en dépendent.');
        }

        // Les membres sont supprimés en base (cascade) : on supprime aussi leurs photos.
        foreach ($direction->membres as $membre) {
            if ($membre->photo) {
                Storage::disk('public')->delete($membre->photo);
            }
        }

        $direction->delete();

        return redirect()
            ->route('admin.directions.index')
            ->with('success', 'Direction supprimée (ainsi que ses membres).');
    }
}
