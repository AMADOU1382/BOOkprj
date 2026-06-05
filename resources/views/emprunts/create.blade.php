@extends('layouts.app')
@section('title', 'Nouvel emprunt — BookNet')
@section('page-title', 'Nouvel emprunt')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('emprunts.index') }}">Emprunts</a>
    <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
    <span>Créer</span>
</div>

<div style="max-width:680px;">
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-plus-circle"></i> Informations de l'emprunt</div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('emprunts.store') }}">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Étudiant *</label>
                        <select name="etudiant_id" class="form-control @error('etudiant_id') is-invalid @enderror">
                            <option value="">Sélectionner un étudiant…</option>
                            @foreach($etudiants as $etudiant)
                                <option value="{{ $etudiant->id }}"
                                    {{ old('etudiant_id', request('etudiant_id')) == $etudiant->id ? 'selected' : '' }}
                                    {{ $etudiant->emprunts_actifs_count >= 3 ? 'disabled' : '' }}>
                                    {{ $etudiant->prenom }} {{ $etudiant->nom }}
                                    ({{ $etudiant->emprunts_actifs_count }}/3 emprunt{{ $etudiant->emprunts_actifs_count > 1 ? 's' : '' }})
                                    {{ $etudiant->emprunts_actifs_count >= 3 ? '— limite atteinte' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('etudiant_id')
                            <div class="invalid-msg"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Livre *</label>
                        <select name="livre_id" class="form-control @error('livre_id') is-invalid @enderror">
                            <option value="">Sélectionner un livre…</option>
                            @foreach($livres as $livre)
                                <option value="{{ $livre->id }}" {{ old('livre_id', request('livre_id')) == $livre->id ? 'selected' : '' }}>
                                    {{ Str::limit($livre->titre, 40) }} ({{ $livre->stock }} dispo.)
                                </option>
                            @endforeach
                        </select>
                        @error('livre_id')
                            <div class="invalid-msg"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Date d'emprunt *</label>
                        <input type="date" name="date_emprunt"
                               class="form-control @error('date_emprunt') is-invalid @enderror"
                               value="{{ old('date_emprunt', now()->toDateString()) }}">
                        @error('date_emprunt')
                            <div class="invalid-msg"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Retour prévu *</label>
                        <input type="date" name="date_retour_prevue"
                               class="form-control @error('date_retour_prevue') is-invalid @enderror"
                               value="{{ old('date_retour_prevue', now()->addDays(14)->toDateString()) }}">
                        @error('date_retour_prevue')
                            <div class="invalid-msg"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Enregistrer l'emprunt
                    </button>
                    <a href="{{ route('emprunts.index') }}" class="btn btn-ghost">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
