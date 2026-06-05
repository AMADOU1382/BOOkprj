<?php

namespace App\Http\Controllers;

use App\Models\Amende;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AmendeController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user()->load('etudiant');

        $amendes = Amende::with(['emprunt.etudiant', 'emprunt.livre', 'retour'])
            ->when(! $user->isAdmin(), function ($q) use ($user) {
                $q->whereHas('emprunt', fn ($e) => $e->where('etudiant_id', $user->etudiant?->id ?? 0));
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->whereHas('emprunt', fn ($e) => $e->whereHas('etudiant', fn ($et) => $et
                    ->where('nom', 'like', "%{$request->search}%")
                    ->orWhere('prenom', 'like', "%{$request->search}%"))
                    ->orWhereHas('livre', fn ($l) => $l->where('titre', 'like', "%{$request->search}%")));
            })
            ->when($request->filled('payee'), fn ($q) => $q->where('payee', $request->payee === '1'))
            ->orderByRaw('payee ASC, created_at DESC')
            ->paginate(15);

        return view('amendes.index', compact('amendes'));
    }

    public function payer(Amende $amende): RedirectResponse
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        if ($amende->payee) {
            return back()->with('error', 'Cette amende est déjà marquée comme payée.');
        }

        $amende->update([
            'payee'         => true,
            'date_paiement' => now()->toDateString(),
        ]);

        return back()->with('success', 'Amende marquée comme payée.');
    }
}
