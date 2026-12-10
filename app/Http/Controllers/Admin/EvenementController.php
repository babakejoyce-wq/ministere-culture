<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EvenementRequest;
use App\Models\Direction;
use App\Models\Evenement;
use Illuminate\Support\Facades\Storage;

class EvenementController extends Controller
{
    public function index()
    {
        $evenements = Evenement::with('direction')
            ->orderByDesc('date_debut')
            ->paginate(10);

        return view('admin.evenements.index', compact('evenements'));
    }

    public function create()
    {
        $directions = Direction::orderBy('nom')->get();

        return view('admin.evenements.create', compact('directions'));
    }

    public function store(EvenementRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('evenements', 'public');
        }

        Evenement::create($data);

        return redirect()
            ->route('admin.evenements.index')
            ->with('success', 'Événement créé avec succès.');
    }

    public function edit(Evenement $evenement)
    {
        $directions = Direction::orderBy('nom')->get();

        return view('admin.evenements.edit', compact('evenement', 'directions'));
    }

    public function update(EvenementRequest $request, Evenement $evenement)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($evenement->image) {
                Storage::disk('public')->delete($evenement->image);
            }
            $data['image'] = $request->file('image')->store('evenements', 'public');
        }

        $evenement->update($data);

        return redirect()
            ->route('admin.evenements.index')
            ->with('success', 'Événement modifié avec succès.');
    }

    public function destroy(Evenement $evenement)
    {
        if ($evenement->image) {
            Storage::disk('public')->delete($evenement->image);
        }

        $evenement->delete();

        return redirect()
            ->route('admin.evenements.index')
            ->with('success', 'Événement supprimé.');
    }
}
