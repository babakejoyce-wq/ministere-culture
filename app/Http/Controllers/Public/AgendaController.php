<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Evenement;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    // Agenda : à venir (défaut), passés (?periode=passes) ou un mois précis (?mois=2027-03)
    public function index(Request $request)
    {
        $passes = $request->query('periode') === 'passes';

        // Mois demandé dans l'URL (format AAAA-MM), sinon null
        $moisDemande = null;
        $valeur = $request->query('mois');
        if (is_string($valeur) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $valeur)) {
            $moisDemande = Carbon::createFromFormat('Y-m-d', $valeur . '-01')->startOfMonth();
        }

        // Mois affiché dans le calendrier : demandé, sinon celui du prochain événement
        $moisCalendrier = $moisDemande
            ?? Evenement::aVenir()->first()?->date_debut->copy()->startOfMonth()
            ?? now()->startOfMonth();

        $debutMois = $moisCalendrier->copy()->startOfMonth();
        $finMois = $moisCalendrier->copy()->endOfMonth();

        // Événements qui touchent ce mois (un événement peut durer plusieurs jours)
        $duMois = fn () => Evenement::with('direction')
            ->where('date_debut', '<=', $finMois)
            ->where(function ($q) use ($debutMois) {
                $q->where('date_fin', '>=', $debutMois)
                  ->orWhere(function ($q2) use ($debutMois) {
                      $q2->whereNull('date_fin')->where('date_debut', '>=', $debutMois);
                  });
            });

        // Jours du calendrier qui ont au moins un événement
        $jours = [];
        foreach ($duMois()->get() as $evenement) {
            $debut = $evenement->date_debut->copy()->startOfDay()->max($debutMois);
            $fin = ($evenement->date_fin ?? $evenement->date_debut)->copy()->startOfDay()->min($finMois->copy()->startOfDay());
            for ($jour = $debut->copy(); $jour->lte($fin); $jour->addDay()) {
                $jours[$jour->day] = true;
            }
        }

        // Liste affichée à droite
        if ($moisDemande) {
            $requete = $duMois()->orderBy('date_debut');
        } elseif ($passes) {
            $requete = Evenement::with('direction')->where('date_debut', '<', now())->orderByDesc('date_debut');
        } else {
            $requete = Evenement::with('direction')->aVenir();
        }

        $evenements = $requete->paginate(6)->withQueryString();

        return view('public.agenda.index', [
            'evenements' => $evenements,
            'passes' => $passes,
            'moisFiltre' => (bool) $moisDemande,
            'moisCalendrier' => $moisCalendrier,
            'jours' => $jours,
            'decalage' => $debutMois->dayOfWeekIso - 1,
            'nbJours' => $moisCalendrier->daysInMonth,
            'moisPrecedent' => $debutMois->copy()->subMonth()->format('Y-m'),
            'moisSuivant' => $debutMois->copy()->addMonth()->format('Y-m'),
        ]);
    }
}
