<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MembreRequest;
use App\Models\Direction;
use App\Models\Membre;
use Illuminate\Support\Facades\Storage;

class MembreController extends Controller
{
    public function index()
    {
        $membres = Membre::with('direction')
            ->orderBy('direction_id')
            ->orderBy('nom')
            ->paginate(10);

        return view('admin.membres.index', compact('membres'));
    }

    public function create()
    {
        $directions = Direction::orderBy('nom')->get();

        return view('admin.membres.create', compact('directions'));
    }

    public function store(MembreRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('membres', 'public');
        }

        Membre::create($data);

        return redirect()
            ->route('admin.membres.index')
            ->with('success', 'Membre ajouté avec succès.');
    }

    public function edit(Membre $membre)
    {
        $directions = Direction::orderBy('nom')->get();

        return view('admin.membres.edit', compact('membre', 'directions'));
    }

    public function update(MembreRequest $request, Membre $membre)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            if ($membre->photo) {
                Storage::disk('public')->delete($membre->photo);
            }
            $data['photo'] = $request->file('photo')->store('membres', 'public');
        }

        $membre->update($data);

        return redirect()
            ->route('admin.membres.index')
            ->with('success', 'Membre modifié avec succès.');
    }

    public function destroy(Membre $membre)
    {
        if ($membre->photo) {
            Storage::disk('public')->delete($membre->photo);
        }

        $membre->delete();

        return redirect()
            ->route('admin.membres.index')
            ->with('success', 'Membre supprimé.');
    }
}
