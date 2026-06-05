@extends('layouts.app')
@section('title', 'Modifier un étudiant — BookNet')
@section('page-title', 'Modifier un étudiant')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('etudiants.index') }}">Étudiants</a>
    <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
    <a href="{{ route('etudiants.show', $etudiant) }}">{{ $etudiant->prenom }} {{ $etudiant->nom }}</a>
    <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
    <span>Modifier</span>
</div>

<div style="max-width:600px;">
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-user-pen"></i> Informations de l'étudiant</div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('etudiants.update', $etudiant) }}">
                @csrf
                @method('PUT')
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Prénom *</label>
                        <input type="text" name="prenom"
                               class="form-control @error('prenom') is-invalid @enderror"
                               value="{{ old('prenom', $etudiant->prenom) }}" placeholder="Ex: Amadou" autofocus>
                        @error('prenom')
                            <div class="invalid-msg"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nom *</label>
                        <input type="text" name="nom"
                               class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom', $etudiant->nom) }}" placeholder="Ex: Coulibaly">
                        @error('nom')
                            <div class="invalid-msg"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Adresse e-mail *</label>
                    <input type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $etudiant->email) }}" placeholder="etudiant@universite.com">
                    @error('email')
                        <div class="invalid-msg"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Téléphone *</label>
                    <input type="text" name="telephone"
                           class="form-control @error('telephone') is-invalid @enderror"
                           value="{{ old('telephone', $etudiant->telephone) }}" placeholder="07XXXXXXXX">
                    @error('telephone')
                        <div class="invalid-msg"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                    @enderror
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Enregistrer les changements
                    </button>
                    <a href="{{ route('etudiants.show', $etudiant) }}" class="btn btn-ghost">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
