<?php

namespace App\Http\Controllers;

use App\Models\Amende;
use App\Models\Emprunt;
use App\Models\Reservation;
use App\Models\Retour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RetourController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user()->load('etudiant');

        $retours = Retour::with(['emprunt.etudiant', 'emprunt.livre', 'amende'])
            ->when(! $user->isAdmin(), function ($q) use ($user) {
                $q->whereHas('emprunt', fn ($e) => $e->where('etudiant_id', $user->etudiant?->id ?? 0));
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->whereHas('emprunt', fn ($e) => $e->whereHas('etudiant', fn ($et) => $et
                    ->where('nom', 'like', "%{$request->search}%")
                    ->orWhere('prenom', 'like', "%{$request->search}%"))
                    ->orWhereHas('livre', fn ($l) => $l->where('titre', 'like', "%{$request->search}%")));
            })
            ->when($request->filled('retard'), fn ($q) => $q->where('retard', $request->retard === '1'))
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('retours.index', compact('retours'));
    }

    public function create(): View
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $emprunts = Emprunt::with(['etudiant', 'livre'])
            ->whereDoesntHave('retour')
            ->orderBy('date_retour_prevue')
            ->get();

        return view('retours.create', compact('emprunts'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $validated = $request->validate([
            'emprunt_id'  => ['required', 'exists:emprunts,id'],
            'date_retour' => ['required', 'date'],
        ]);

        $emprunt = Emprunt::with('livre')->findOrFail($validated['emprunt_id']);

        if ($emprunt->retour) {
            return back()->withErrors(['emprunt_id' => 'Ce livre a déjà été retourné.']);
        }

        $dateRetour = \Carbon\Carbon::parse($validated['date_retour']);
        $estEnRetard = $dateRetour->gt($emprunt->date_retour_prevue);

        $retour = Retour::create([
            'emprunt_id'  => $emprunt->id,
            'date_retour' => $validated['date_retour'],
            'retard'      => $estEnRetard,
        ]);

        $emprunt->livre->increment('stock');

        if ($estEnRetard) {
            $joursRetard = abs($dateRetour->diffInDays($emprunt->date_retour_prevue));
            Amende::create([
                'emprunt_id'         => $emprunt->id,
                'retour_id'          => $retour->id,
                'prix'               => $joursRetard * 100,
                'date_amende'        => now(),
                'date_retour_prevue' => $emprunt->date_retour_prevue,
            ]);
        }

        $premiereReservation = Reservation::where('livre_id', $emprunt->livre_id)
            ->where('statut', 'en_attente')
            ->orderBy('date_reservation')
            ->first();

        if ($premiereReservation) {
            $premiereReservation->update(['statut' => 'disponible']);
            $nomEtudiant = "{$premiereReservation->etudiant->prenom} {$premiereReservation->etudiant->nom}";
            $suffixe = " — Réservation de {$nomEtudiant} maintenant disponible.";
        } else {
            $suffixe = '';
        }

        return redirect()->route('retours.index')
            ->with('success', 'Retour enregistré' . ($estEnRetard ? ' avec amende' : ' sans retard') . '.' . $suffixe);
    }
}
