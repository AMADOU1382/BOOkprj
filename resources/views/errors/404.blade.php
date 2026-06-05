@extends('layouts.app')
@section('title', 'Page introuvable — BookNet')
@section('page-title', 'Page introuvable')

@section('content')
<div style="display:flex;align-items:center;justify-content:center;min-height:60vh;">
    <div style="text-align:center;max-width:480px;">
        <div style="font-size:5rem;font-weight:900;color:rgba(20,184,166,.18);line-height:1;margin-bottom:1rem;">404</div>
        <div style="width:64px;height:64px;border-radius:16px;background:rgba(20,184,166,.08);border:1px solid rgba(20,184,166,.18);display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;font-size:1.6rem;color:var(--accent);">
            <i class="fas fa-book-open"></i>
        </div>
        <h2 style="font-size:1.4rem;font-weight:700;color:#fff;margin-bottom:0.6rem;">Page introuvable</h2>
        <p style="color:var(--muted);font-size:0.9rem;line-height:1.6;margin-bottom:2rem;">
            La page que vous cherchez n'existe pas ou a été déplacée.
            Vérifiez l'adresse ou revenez à l'accueil.
        </p>
        <div style="display:flex;gap:0.75rem;justify-content:center;">
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('catalogue') }}"
               class="btn btn-ghost">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
            <a href="{{ route('catalogue') }}" class="btn btn-primary">
                <i class="fas fa-book-open"></i> Catalogue
            </a>
        </div>
    </div>
</div>
@endsection
