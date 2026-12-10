<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DocumentRequest;
use App\Models\Direction;
use App\Models\Document;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    // Types disponibles : valeur enregistrée => libellé affiché
    public const TYPES = [
        'guide' => 'Guide',
        'reglement' => 'Règlement',
        'rapport' => 'Rapport',
        'communique' => 'Communiqué',
    ];

    public function index()
    {
        $documents = Document::with('direction')
            ->orderByDesc('date_publication')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.documents.index', [
            'documents' => $documents,
            'types' => self::TYPES,
        ]);
    }

    public function create()
    {
        return view('admin.documents.create', [
            'directions' => Direction::orderBy('nom')->get(),
            'types' => self::TYPES,
        ]);
    }

    public function store(DocumentRequest $request)
    {
        $data = $request->validated();

        $data['fichier'] = $request->file('fichier')->store('documents', 'public');

        if (empty($data['date_publication'])) {
            $data['date_publication'] = now()->toDateString();
        }

        Document::create($data);

        return redirect()
            ->route('admin.documents.index')
            ->with('success', 'Document ajouté avec succès.');
    }

    public function edit(Document $document)
    {
        return view('admin.documents.edit', [
            'document' => $document,
            'directions' => Direction::orderBy('nom')->get(),
            'types' => self::TYPES,
        ]);
    }

    public function update(DocumentRequest $request, Document $document)
    {
        $data = $request->validated();

        if ($request->hasFile('fichier')) {
            if ($document->fichier) {
                Storage::disk('public')->delete($document->fichier);
            }
            $data['fichier'] = $request->file('fichier')->store('documents', 'public');
        } else {
            unset($data['fichier']);
        }

        $document->update($data);

        return redirect()
            ->route('admin.documents.index')
            ->with('success', 'Document modifié avec succès.');
    }

    public function destroy(Document $document)
    {
        if ($document->fichier) {
            Storage::disk('public')->delete($document->fichier);
        }

        $document->delete();

        return redirect()
            ->route('admin.documents.index')
            ->with('success', 'Document supprimé.');
    }
}
