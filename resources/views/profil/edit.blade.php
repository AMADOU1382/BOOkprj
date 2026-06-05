@extends('layouts.app')
@section('title', 'Profil — BookNet')
@section('page-title', 'Profil')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h2>Mon profil</h2>
        <p>Modifier vos informations de connexion</p>
    </div>
</div>

<div class="detail-grid">
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-user-cog"></i> Informations du compte</div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label" for="name">Nom affiché *</label>
                    <input type="text" id="name" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}">
                    @error('name')
                        <div class="invalid-msg"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Adresse e-mail *</label>
                    <input type="email" id="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email) }}">
                    @error('email')
                        <div class="invalid-msg"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="current_password">Mot de passe actuel</label>
                        <input type="password" id="current_password" name="current_password"
                               class="form-control @error('current_password') is-invalid @enderror"
                               autocomplete="current-password">
                        @error('current_password')
                            <div class="invalid-msg"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">Nouveau mot de passe</label>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               autocomplete="new-password">
                        @error('password')
                            <div class="invalid-msg"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Confirmer le nouveau mot de passe</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="form-control" autocomplete="new-password">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-id-card"></i> Récapitulatif</div>
        </div>
        <div class="card-body">
            <div class="meta-list">
                <div class="meta-item">
                    <div class="meta-label">Rôle</div>
                    <div class="meta-value">{{ $user->isAdmin() ? 'Administrateur' : ($user->isEtudiant() ? 'Étudiant' : 'Utilisateur') }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Compte créé</div>
                    <div class="meta-value">{{ $user->created_at->format('d/m/Y') }}</div>
                </div>
                @if($user->etudiant)
                    <div class="meta-item">
                        <div class="meta-label">Téléphone</div>
                        <div class="meta-value">{{ $user->etudiant->telephone }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
