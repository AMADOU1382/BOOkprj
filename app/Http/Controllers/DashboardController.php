<?php

namespace App\Http\Controllers;

use App\Models\Amende;
use App\Models\Emprunt;
use App\Models\Etudiant;
use App\Models\Livre;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user()->load('etudiant');

        if ($user->isAdmin()) {
            $stats = [
                'total_livres'          => Livre::count(),
                'livres_disponibles'    => Livre::where('stock', '>', 0)->count(),
                'emprunts_actifs'       => Emprunt::whereDoesntHave('retour')->count(),
                'emprunts_en_retard'    => Emprunt::whereDoesntHave('retour')
                    ->where('date_retour_prevue', '<', now())->count(),
                'total_etudiants'       => Etudiant::count(),
                'total_amendes'         => Amende::sum('prix'),
                'reservations_attente'  => Reservation::where('statut', 'en_attente')->count(),
            ];

            $emprunts_recents = Emprunt::with(['etudiant', 'livre', 'retour'])
                ->latest()
                ->limit(6)
                ->get();
        } else {
            $etudiantId = $user->etudiant?->id ?? 0;

            $stats = [
                'total_livres'         => Livre::count(),
                'livres_disponibles'   => Livre::where('stock', '>', 0)->count(),
                'emprunts_actifs'      => Emprunt::where('etudiant_id', $etudiantId)->whereDoesntHave('retour')->count(),
                'emprunts_en_retard'   => Emprunt::where('etudiant_id', $etudiantId)->whereDoesntHave('retour')
                    ->where('date_retour_prevue', '<', now())->count(),
                'mes_reservations'     => Reservation::where('etudiant_id', $etudiantId)->whereIn('statut', ['en_attente', 'disponible'])->count(),
                'mes_amendes'          => Amende::whereHas('emprunt', fn ($q) => $q->where('etudiant_id', $etudiantId))->sum('prix'),
            ];

            $emprunts_recents = Emprunt::with(['etudiant', 'livre', 'retour'])
                ->where('etudiant_id', $etudiantId)
                ->latest()
                ->limit(6)
                ->get();
        }

        return view('dashboard', compact('stats', 'emprunts_recents'));
    }
}
