<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OeuvreRequest;
use App\Models\Artiste;
use App\Models\Oeuvre;
use Illuminate\Support\Facades\Storage;

class OeuvreController extends Controller
{
    public function index()
    {
        $oeuvres = Oeuvre::with('artiste')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.oeuvres.index', compact('oeuvres'));
    }

    public function create()
    {
        $artistes = Artiste::orderBy('nom')->get();

        return view('admin.oeuvres.create', compact('artistes'));
    }

    public function store(OeuvreRequest $request)
    {
        $data = $request->validated();

        $data['image'] = $request->file('image')->store('oeuvres', 'public');

        Oeuvre::create($data);

        return redirect()
            ->route('admin.oeuvres.index')
            ->with('success', 'Œuvre ajoutée avec succès.');
    }

    public function edit(Oeuvre $oeuvre)
    {
        $artistes = Artiste::orderBy('nom')->get();

        return view('admin.oeuvres.edit', compact('oeuvre', 'artistes'));
    }

    public function update(OeuvreRequest $request, Oeuvre $oeuvre)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($oeuvre->image) {
                Storage::disk('public')->delete($oeuvre->image);
            }
            $data['image'] = $request->file('image')->store('oeuvres', 'public');
        } else {
            unset($data['image']);
        }

        $oeuvre->update($data);

        return redirect()
            ->route('admin.oeuvres.index')
            ->with('success', 'Œuvre modifiée avec succès.');
    }

    public function destroy(Oeuvre $oeuvre)
    {
        if ($oeuvre->image) {
            Storage::disk('public')->delete($oeuvre->image);
        }

        $oeuvre->delete();

        return redirect()
            ->route('admin.oeuvres.index')
            ->with('success', 'Œuvre supprimée.');
    }
}
