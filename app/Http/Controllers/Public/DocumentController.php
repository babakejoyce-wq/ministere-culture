<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentController extends Controller
{
    // Liste des documents officiels, avec filtre par type
    public function index(Request $request)
    {
        $types = Document::whereNotNull('type')->distinct()->orderBy('type')->pluck('type');
        $type = $request->query('type');

        $documents = Document::with('direction')
            ->when($type, fn ($query) => $query->where('type', $type))
            ->orderByDesc('date_publication')
            ->paginate(8)
            ->withQueryString();

        // Pour chaque document : le fichier existe-t-il, quelle taille, quel format ?
        $documents->getCollection()->each(function (Document $document) {
            $existe = $document->fichier && Storage::disk('public')->exists($document->fichier);
            $document->disponible = $existe;
            $document->taille = $existe ? $this->formaterTaille(Storage::disk('public')->size($document->fichier)) : null;
            $document->format = $existe ? strtoupper(pathinfo($document->fichier, PATHINFO_EXTENSION)) : null;
        });

        return view('public.documents.index', compact('documents', 'types', 'type'));
    }

    // Téléchargement : le chemin vient toujours de la base de données, jamais de l'URL
    public function telecharger(int $id)
    {
        $document = Document::findOrFail($id);

        abort_unless($document->fichier && Storage::disk('public')->exists($document->fichier), 404, 'Fichier introuvable.');

        $extension = pathinfo($document->fichier, PATHINFO_EXTENSION);

        return Storage::disk('public')->download($document->fichier, Str::slug($document->titre) . '.' . $extension);
    }

    private function formaterTaille(int $octets): string
    {
        return $octets >= 1048576
            ? number_format($octets / 1048576, 1, ',', ' ') . ' Mo'
            : number_format($octets / 1024, 0, ',', ' ') . ' Ko';
    }
}
