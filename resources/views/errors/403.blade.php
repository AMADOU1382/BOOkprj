@extends('layouts.app')
@section('title', 'Accès refusé — BookNet')
@section('page-title', 'Accès refusé')

@section('content')
<div style="display:flex;align-items:center;justify-content:center;min-height:60vh;">
    <div style="text-align:center;max-width:480px;">
        <div style="font-size:5rem;font-weight:900;color:rgba(255,71,87,.25);line-height:1;margin-bottom:1rem;">403</div>
        <div style="width:64px;height:64px;border-radius:16px;background:rgba(255,71,87,.12);border:1px solid rgba(255,71,87,.22);display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;font-size:1.6rem;color:var(--danger);">
            <i class="fas fa-lock"></i>
        </div>
        <h2 style="font-size:1.4rem;font-weight:700;color:#fff;margin-bottom:0.6rem;">Accès refusé</h2>
        <p style="color:var(--muted);font-size:0.9rem;line-height:1.6;margin-bottom:2rem;">
            Vous n'avez pas les permissions nécessaires pour accéder à cette page.
            Si vous pensez qu'il s'agit d'une erreur, contactez un administrateur.
        </p>
        <div style="display:flex;gap:0.75rem;justify-content:center;">
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('dashboard') }}"
               class="btn btn-ghost">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
            <a href="{{ Auth::check() ? route('dashboard') : route('accueil') }}" class="btn btn-primary">
                <i class="fas fa-home"></i> Accueil
            </a>
        </div>
    </div>
</div>
@endsection
