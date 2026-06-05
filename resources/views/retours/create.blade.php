@extends('layouts.app')
@section('title', 'Enregistrer un retour — BookNet')
@section('page-title', 'Enregistrer un retour')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('retours.index') }}">Retours</a>
    <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
    <span>Nouveau retour</span>
</div>

<div style="max-width:680px;">
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-undo-alt"></i> Retour de livre</div>
        </div>
        <div class="card-body">
            @if($emprunts->isEmpty())
                <div class="empty-state" style="padding:2rem;">
                    <div class="empty-icon"><i class="fas fa-check-double"></i></div>
                    <h3>Aucun emprunt en attente</h3>
                    <p>Tous les livres empruntés ont déjà été retournés.</p>
                    <a href="{{ route('emprunts.index') }}" class="btn btn-ghost">Voir les emprunts</a>
                </div>
            @else
                <form method="POST" action="{{ route('retours.store') }}">
                    @csrf

                    <div class="form-group">
                        <label class="form-label">Emprunt à retourner *</label>
                        <select name="emprunt_id" class="form-control @error('emprunt_id') is-invalid @enderror">
                            <option value="">Sélectionner un emprunt actif…</option>
                            @foreach($emprunts as $emprunt)
                                @php $enRetard = now()->gt($emprunt->date_retour_prevue); @endphp
                                <option value="{{ $emprunt->id }}"
                                    {{ old('emprunt_id', request('emprunt_id')) == $emprunt->id ? 'selected' : '' }}>
                                    {{ $emprunt->etudiant->prenom }} {{ $emprunt->etudiant->nom }}
                                    — {{ Str::limit($emprunt->livre->titre, 30) }}
                                    (prévu {{ $emprunt->date_retour_prevue->format('d/m/Y') }})
                                    {{ $enRetard ? '[EN RETARD]' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('emprunt_id')
                            <div class="invalid-msg"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Date de retour effective *</label>
                        <input type="date" name="date_retour"
                               class="form-control @error('date_retour') is-invalid @enderror"
                               value="{{ old('date_retour', now()->toDateString()) }}">
                        @error('date_retour')
                            <div class="invalid-msg"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                        <div style="font-size:0.78rem;color:var(--muted);margin-top:0.4rem;">
                            <i class="fas fa-info-circle"></i>
                            Une amende de 100 FCFA/jour sera générée automatiquement si la date dépasse le retour prévu.
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Enregistrer le retour
                        </button>
                        <a href="{{ route('retours.index') }}" class="btn btn-ghost">Annuler</a>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
