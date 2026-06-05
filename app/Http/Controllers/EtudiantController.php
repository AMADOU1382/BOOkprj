<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EtudiantController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensureAdmin();

        $etudiants = Etudiant::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where(function ($inner) use ($request) {
                    $inner->where('nom', 'like', "%{$request->search}%")
                        ->orWhere('prenom', 'like', "%{$request->search}%")
                        ->orWhere('email', 'like', "%{$request->search}%");
                });
            })
            ->withCount('emprunts')
            ->orderBy('nom')
            ->paginate(15);

        return view('etudiants.index', compact('etudiants'));
    }

    public function create(): View
    {
        $this->ensureAdmin();

        return view('etudiants.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'nom'       => ['required', 'string', 'max:100'],
            'prenom'    => ['required', 'string', 'max:100'],
            'email'     => ['required', 'email', 'unique:etudiants,email'],
            'telephone' => ['required', 'string', 'max:20'],
        ]);

        Etudiant::create($validated);

        return redirect()->route('etudiants.index')
            ->with('success', "Étudiant {$validated['prenom']} {$validated['nom']} ajouté avec succès.");
    }

    public function show(Etudiant $etudiant): View
    {
        $this->ensureAdmin();

        $etudiant->loadCount([
            'emprunts',
            'emprunts as emprunts_actifs_count'  => fn ($q) => $q->whereDoesntHave('retour'),
            'reservations as reservations_actives_count' => fn ($q) => $q->whereIn('statut', ['en_attente', 'disponible']),
        ]);

        $empruntsActifs = $etudiant->emprunts()
            ->with(['livre', 'retour'])
            ->whereDoesntHave('retour')
            ->orderBy('date_retour_prevue')
            ->get();

        $empruntsHistorique = $etudiant->emprunts()
            ->with(['livre', 'retour.amende'])
            ->whereHas('retour')
            ->latest()
            ->limit(5)
            ->get();

        $reservationsActives = $etudiant->reservations()
            ->with('livre')
            ->whereIn('statut', ['en_attente', 'disponible'])
            ->orderBy('date_reservation')
            ->get();

        $amendesImpayees = \App\Models\Amende::whereHas('emprunt', fn ($q) => $q->where('etudiant_id', $etudiant->id))
            ->where('payee', false)
            ->with(['emprunt.livre'])
            ->get();

        return view('etudiants.show', compact(
            'etudiant',
            'empruntsActifs',
            'empruntsHistorique',
            'reservationsActives',
            'amendesImpayees',
        ));
    }

    public function edit(Etudiant $etudiant): View
    {
        $this->ensureAdmin();

        return view('etudiants.edit', compact('etudiant'));
    }

    public function update(Request $request, Etudiant $etudiant): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'nom'       => ['required', 'string', 'max:100'],
            'prenom'    => ['required', 'string', 'max:100'],
            'email'     => ['required', 'email', Rule::unique('etudiants', 'email')->ignore($etudiant)],
            'telephone' => ['required', 'string', 'max:20'],
        ]);

        $etudiant->update($validated);

        return redirect()->route('etudiants.show', $etudiant)
            ->with('success', "Étudiant {$validated['prenom']} {$validated['nom']} mis à jour.");
    }

    public function destroy(Etudiant $etudiant): RedirectResponse
    {
        $this->ensureAdmin();

        if ($etudiant->emprunts()->exists()) {
            return back()->with('error', 'Cet étudiant possède un historique d’emprunts et ne peut pas être supprimé.');
        }

        $nom = "{$etudiant->prenom} {$etudiant->nom}";
        $etudiant->delete();

        return redirect()->route('etudiants.index')
            ->with('success', "Étudiant {$nom} supprimé.");
    }

    private function ensureAdmin(): void
    {
        abort_unless(Auth::user()?->isAdmin(), 403);
    }
}
