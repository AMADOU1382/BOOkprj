<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Livre;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LivreController extends Controller
{
    public function index(Request $request): View
    {
        $livres = Livre::query()
            ->with('categorie')
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where(function ($inner) use ($request) {
                    $inner->where('titre', 'like', "%{$request->search}%")
                        ->orWhere('auteur', 'like', "%{$request->search}%")
                        ->orWhere('isbn', 'like', "%{$request->search}%");
                });
            })
            ->when($request->filled('categorie_id'), fn ($q) => $q->where('categorie_id', $request->categorie_id))
            ->orderBy('titre')
            ->paginate(12);

        $categories = Categorie::orderBy('libelle')->get();

        return view('catalogue', compact('livres', 'categories'));
    }

    public function manage(Request $request): View
    {
        $this->ensureAdmin();

        $livres = Livre::query()
            ->with('categorie')
            ->withCount('emprunts')
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where(function ($inner) use ($request) {
                    $inner->where('titre', 'like', "%{$request->search}%")
                        ->orWhere('auteur', 'like', "%{$request->search}%")
                        ->orWhere('isbn', 'like', "%{$request->search}%");
                });
            })
            ->when($request->filled('categorie_id'), fn ($q) => $q->where('categorie_id', $request->categorie_id))
            ->when($request->availability === 'available', fn ($q) => $q->where('stock', '>', 0))
            ->when($request->availability === 'unavailable', fn ($q) => $q->where('stock', '<=', 0))
            ->orderBy('titre')
            ->paginate(15);

        $categories = Categorie::orderBy('libelle')->get();

        return view('livres.index', compact('livres', 'categories'));
    }

    public function show(Livre $livre): View
    {
        $livre->loadCount([
            'emprunts',
            'emprunts as emprunts_actifs_count' => fn ($q) => $q->whereDoesntHave('retour'),
        ]);

        $empruntsRecents = $livre->emprunts()
            ->with(['etudiant', 'retour'])
            ->latest()
            ->limit(6)
            ->get();

        return view('livres.show', compact('livre', 'empruntsRecents'));
    }

    public function create(): View
    {
        $this->ensureAdmin();

        $categories = Categorie::orderBy('libelle')->get();

        return view('livres.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'isbn'             => ['nullable', 'string', 'max:32', 'unique:livres,isbn'],
            'titre'            => ['required', 'string', 'max:255'],
            'auteur'           => ['required', 'string', 'max:255'],
            'categorie_id'     => ['nullable', 'exists:categories,id'],
            'annee_publication'=> ['required', 'integer', 'min:1800', 'max:' . date('Y')],
            'stock'            => ['required', 'integer', 'min:0'],
        ]);

        Livre::create($validated);

        return redirect()->route('livres.index')
            ->with('success', "«\u{00A0}{$validated['titre']}\u{00A0}» ajouté au catalogue.");
    }

    public function edit(Livre $livre): View
    {
        $this->ensureAdmin();

        $categories = Categorie::orderBy('libelle')->get();

        return view('livres.edit', compact('livre', 'categories'));
    }

    public function update(Request $request, Livre $livre): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'isbn'             => ['nullable', 'string', 'max:32', Rule::unique('livres', 'isbn')->ignore($livre)],
            'titre'            => ['required', 'string', 'max:255'],
            'auteur'           => ['required', 'string', 'max:255'],
            'categorie_id'     => ['nullable', 'exists:categories,id'],
            'annee_publication'=> ['required', 'integer', 'min:1800', 'max:' . date('Y')],
            'stock'            => ['required', 'integer', 'min:0'],
        ]);

        $livre->update($validated);

        return redirect()->route('livres.show', $livre)
            ->with('success', "«\u{00A0}{$validated['titre']}\u{00A0}» mis à jour.");
    }

    public function destroy(Livre $livre): RedirectResponse
    {
        $this->ensureAdmin();

        if ($livre->emprunts()->exists()) {
            return back()->with('error', 'Ce livre possède un historique d’emprunts et ne peut pas être supprimé.');
        }

        $titre = $livre->titre;
        $livre->delete();

        return redirect()->route('livres.index')
            ->with('success', "«\u{00A0}{$titre}\u{00A0}» supprimé du catalogue.");
    }

    private function ensureAdmin(): void
    {
        abort_unless(Auth::user()?->isAdmin(), 403);
    }
}
