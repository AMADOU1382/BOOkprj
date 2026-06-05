@extends('layouts.app')
@section('title', 'Nouvelle réservation — BookNet')
@section('page-title', 'Nouvelle réservation')

@section('content')

<div class="breadcrumb">
    <a href="{{ route('reservations.index') }}">Réservations</a>
    <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
    <span>Nouvelle réservation</span>
</div>

<div style="max-width:600px;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="fas fa-bookmark"></i> Enregistrer une réservation
            </div>
        </div>
        <div class="card-body">
            @if(! Auth::user()->isAdmin() && ! $etudiantConnecte)
                <div class="empty-state" style="padding:2rem;">
                    <div class="empty-icon"><i class="fas fa-id-card"></i></div>
                    <h3>Profil étudiant introuvable</h3>
                    <p>Votre compte n'est pas encore lié à une fiche étudiant.</p>
                </div>
            @else
            <form method="POST" action="{{ route('reservations.store') }}">
                @csrf

                @if(Auth::user()->isAdmin())
                    <div class="form-group">
                        <label class="form-label" for="etudiant_id">Étudiant <span style="color:var(--danger)">*</span></label>
                        <select name="etudiant_id" id="etudiant_id"
                                class="form-control @error('etudiant_id') is-invalid @enderror">
                            <option value="">— Sélectionner un étudiant —</option>
                            @foreach($etudiants as $etudiant)
                                <option value="{{ $etudiant->id }}"
                                    {{ old('etudiant_id') == $etudiant->id ? 'selected' : '' }}>
                                    {{ $etudiant->prenom }} {{ $etudiant->nom }} — {{ $etudiant->email }}
                                </option>
                            @endforeach
                        </select>
                        @error('etudiant_id')
                            <div class="invalid-msg"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                @else
                    <div class="soft-note" style="margin-bottom:1.2rem;">
                        <i class="fas fa-user-graduate"></i>
                        <span>{{ $etudiantConnecte->prenom }} {{ $etudiantConnecte->nom }} — {{ $etudiantConnecte->email }}</span>
                    </div>
                @endif

                <div class="form-group">
                    <label class="form-label" for="livre_id">Livre <span style="color:var(--danger)">*</span></label>
                    <select name="livre_id" id="livre_id"
                            class="form-control @error('livre_id') is-invalid @enderror">
                        <option value="">— Sélectionner un livre —</option>
                        @foreach($livres as $livre)
                            <option value="{{ $livre->id }}"
                                {{ (old('livre_id', $livrePreselect) == $livre->id) ? 'selected' : '' }}>
                                {{ $livre->titre }} — {{ $livre->auteur }}
                                ({{ $livre->stock > 0 ? $livre->stock . ' dispo.' : 'Épuisé' }})
                            </option>
                        @endforeach
                    </select>
                    @error('livre_id')
                        <div class="invalid-msg"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="date_reservation">Date de réservation <span style="color:var(--danger)">*</span></label>
                    <input type="date" id="date_reservation" name="date_reservation"
                           class="form-control @error('date_reservation') is-invalid @enderror"
                           value="{{ old('date_reservation', now()->toDateString()) }}">
                    @error('date_reservation')
                        <div class="invalid-msg"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div style="background:rgba(20,184,166,.06);border:1px solid rgba(20,184,166,.15);border-radius:10px;padding:0.85rem 1rem;margin-bottom:1.2rem;font-size:0.82rem;color:rgba(255,255,255,.55);">
                    <i class="fas fa-info-circle" style="color:var(--accent);margin-right:0.4rem;"></i>
                    Quand ce livre sera retourné, la réservation passera automatiquement en statut
                    <strong style="color:var(--success);">Disponible</strong> pour notifier l'emprunt prioritaire.
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-bookmark"></i> Enregistrer la réservation
                    </button>
                    <a href="{{ route('reservations.index') }}" class="btn btn-ghost">Annuler</a>
                </div>
            </form>
            @endif
        </div>
    </div>
</div>

@endsection
