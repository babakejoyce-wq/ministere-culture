<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Direction;

class MinistereController extends Controller
{
    // Présentation du ministère : mission, organigramme (directions et responsables), valeurs
    public function index()
    {
        $directions = Direction::with('membres')->orderBy('nom')->get();

        return view('public.ministere.index', compact('directions'));
    }
}
