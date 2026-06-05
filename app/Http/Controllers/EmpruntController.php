<?php

namespace App\Http\Controllers;

use App\Models\Emprunt;
use App\Models\Etudiant;
use App\Models\Livre;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EmpruntController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user()->load('etudiant');

        $emprunts = Emprunt::with(['etudiant', 'livre', 'retour'])
            ->when(! $user->isAdmin(), function ($q) use ($user) {
                $q->where('etudiant_id', $user->etudiant?->id ?? 0);
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where(function ($inner) use ($request) {
                    $inner->whereHas('etudiant', fn ($e) => $e->where('nom', 'like', "%{$request->search}%")
                        ->orWhere('prenom', 'like', "%{$request->search}%"))
                        ->orWhereHas('livre', fn ($l) => $l->where('titre', 'like', "%{$request->search}%"));
                });
            })
            ->when($request->filled('statut'), function ($q) use ($request) {
                match ($request->statut) {
                    'en_cours'  => $q->whereDoesntHave('retour')->where('date_retour_prevue', '>=', now()),
                    'retard'    => $q->whereDoesntHave('retour')->where('date_retour_prevue', '<', now()),
                    'retourne'  => $q->whereHas('retour'),
                    default     => null,
                };
            })
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('emprunts.index', compact('emprunts'));
    }

    public function create(): View
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $etudiants = Etudiant::withCount(['emprunts as emprunts_actifs_count' => function ($q) {
            $q->whereDoesntHave('retour');
        }])->orderBy('nom')->get();

        $livres = Livre::where('stock', '>', 0)->orderBy('titre')->get();

        return view('emprunts.create', compact('etudiants', 'livres'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $validated = $request->validate([
            'etudiant_id'       => ['required', 'exists:etudiants,id'],
            'livre_id'          => ['required', 'exists:livres,id'],
            'date_emprunt'      => ['required', 'date'],
            'date_retour_prevue' => ['required', 'date', 'after:date_emprunt'],
        ]);

        $livre = Livre::findOrFail($validated['livre_id']);

        if ($livre->stock <= 0) {
            return back()->withErrors(['livre_id' => 'Ce livre n\'est plus disponible.']);
        }

        $empruntsActifs = Emprunt::where('etudiant_id', $validated['etudiant_id'])
            ->whereDoesntHave('retour')
            ->count();

        if ($empruntsActifs >= 3) {
            return back()->withErrors(['etudiant_id' => 'Cet étudiant a déjà 3 emprunts en cours (limite atteinte).']);
        }

        Emprunt::create($validated);
        $livre->decrement('stock');

        return redirect()->route('emprunts.index')
            ->with('success', 'Emprunt enregistré avec succès.');
    }
}
