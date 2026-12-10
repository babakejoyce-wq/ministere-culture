<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Actualite;
use App\Models\Candidature;
use App\Models\Document;
use App\Models\Evenement;
use App\Models\Message;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'actualites' => Actualite::count(),
            'evenements' => Evenement::count(),
            'documents' => Document::count(),
            'messages_non_lus' => Message::where('lu', false)->count(),
            'candidatures_en_attente' => Candidature::where('statut', 'en_attente')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
