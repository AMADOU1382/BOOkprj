<?php

namespace App\Http\Controllers;

use App\Models\Emprunt;
use App\Models\Etudiant;
use App\Models\Livre;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user()->load('etudiant');

        $reservations = Reservation::with(['etudiant', 'livre'])
            ->when(! $user->isAdmin(), function ($q) use ($user) {
                $q->where('etudiant_id', $user->etudiant?->id ?? 0);
            })
            ->when($request->filled('statut'), fn ($q) => $q->where('statut', $request->statut))
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where(function ($query) use ($request) {
                    $query->whereHas('etudiant', function ($inner) use ($request) {
                        $inner->where('nom', 'like', "%{$request->search}%")
                            ->orWhere('prenom', 'like', "%{$request->search}%");
                    })->orWhereHas('livre', function ($inner) use ($request) {
                        $inner->where('titre', 'like', "%{$request->search}%");
                    });
                });
            })
            ->orderByRaw("CASE statut WHEN 'disponible' THEN 0 WHEN 'en_attente' THEN 1 ELSE 2 END")
            ->orderBy('date_reservation')
            ->paginate(15);

        return view('reservations.index', compact('reservations'));
    }

    public function create(Request $request): View
    {
        $user = Auth::user()->load('etudiant');
        $etudiants = $user->isAdmin() ? Etudiant::orderBy('nom')->get() : collect();
        $livres = Livre::orderBy('titre')->get();
        $livrePreselect = $request->query('livre_id');
        $etudiantConnecte = $user->etudiant;

        return view('reservations.create', compact('etudiants', 'livres', 'livrePreselect', 'etudiantConnecte'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user()->load('etudiant');

        $validated = $request->validate([
            'etudiant_id'      => [$user->isAdmin() ? 'required' : 'nullable', 'exists:etudiants,id'],
            'livre_id'         => ['required', 'exists:livres,id'],
            'date_reservation' => ['required', 'date'],
        ]);

        if (! $user->isAdmin()) {
            if (! $user->etudiant) {
                return back()->with('error', 'Aucun profil étudiant n’est rattaché à votre compte.');
            }

            $validated['etudiant_id'] = $user->etudiant->id;
        }

        $reservationActive = Reservation::where('etudiant_id', $validated['etudiant_id'])
            ->where('livre_id', $validated['livre_id'])
            ->whereIn('statut', ['en_attente', 'disponible'])
            ->exists();

        if ($reservationActive) {
            return back()->withErrors(['etudiant_id' => 'Cet étudiant a déjà une réservation active pour ce livre.'])->withInput();
        }

        $empruntActif = Emprunt::where('etudiant_id', $validated['etudiant_id'])
            ->where('livre_id', $validated['livre_id'])
            ->whereDoesntHave('retour')
            ->exists();

        if ($empruntActif) {
            return back()->withErrors(['etudiant_id' => 'Cet étudiant a déjà ce livre en cours d\'emprunt.'])->withInput();
        }

        $livre = Livre::findOrFail($validated['livre_id']);

        Reservation::create([
            ...$validated,
            'statut' => $livre->stock > 0 ? 'disponible' : 'en_attente',
        ]);

        return redirect()->route('reservations.index')
            ->with('success', 'Réservation enregistrée avec succès.');
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        $user = Auth::user()->load('etudiant');

        abort_unless(
            $user->isAdmin() || $reservation->etudiant_id === $user->etudiant?->id,
            403
        );

        if (! $reservation->isActive()) {
            return back()->with('error', 'Cette réservation ne peut plus être annulée.');
        }

        $reservation->update(['statut' => 'annulée']);

        return back()->with('success', 'Réservation annulée.');
    }
}
