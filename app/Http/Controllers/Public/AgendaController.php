<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Evenement;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    // Agenda : événements à venir (par défaut) ou passés (?periode=passes)
    public function index(Request $request)
    {
        $passes = $request->query('periode') === 'passes';

        $evenements = $passes
            ? Evenement::with('direction')->where('date_debut', '<', now())->orderByDesc('date_debut')
            : Evenement::with('direction')->aVenir();

        $evenements = $evenements->paginate(6)->withQueryString();

        return view('public.agenda.index', compact('evenements', 'passes'));
    }
}