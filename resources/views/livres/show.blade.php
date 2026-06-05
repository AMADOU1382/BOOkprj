@extends('layouts.app')
@section('title', $livre->titre . ' — BookNet')
@section('page-title', 'Détail du livre')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('catalogue') }}">Catalogue</a>
    <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
    <span>{{ Str::limit($livre->titre, 40) }}</span>
</div>

<div class="page-header">
    <div class="page-header-left">
        <h2>{{ $livre->titre }}</h2>
        <p>{{ $livre->auteur }} · {{ $livre->categorie?->libelle ?? 'Non classé' }} · {{ $livre->annee_publication }}</p>
    </div>
    <div class="action-row">
        @auth
            @if($livre->stock > 0)
                <a href="{{ route('emprunts.create') }}?livre_id={{ $livre->id }}" class="btn btn-primary">
                    <i class="fas fa-hand-holding-heart"></i> Emprunter
                </a>
            @endif
            @if(Auth::user()->isAdmin())
                <a href="{{ route('livres.edit', $livre) }}" class="btn btn-ghost">
                    <i class="fas fa-pen"></i> Modifier
                </a>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn btn-primary">
                <i class="fas fa-sign-in-alt"></i> Se connecter pour emprunter
            </a>
        @endauth
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon {{ $livre->stock > 0 ? 'si-green' : 'si-red' }}">
            <i class="fas {{ $livre->stock > 0 ? 'fa-check-circle' : 'fa-ban' }}"></i>
        </div>
        <div>
            <div class="stat-val">{{ $livre->stock }}</div>
            <div class="stat-lbl">Exemplaires disponibles</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-blue"><i class="fas fa-hand-holding-heart"></i></div>
        <div>
            <div class="stat-val">{{ $livre->emprunts_actifs_count }}</div>
            <div class="stat-lbl">Emprunts en cours</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-teal"><i class="fas fa-history"></i></div>
        <div>
            <div class="stat-val">{{ $livre->emprunts_count }}</div>
            <div class="stat-lbl">Emprunts historiques</div>
        </div>
    </div>
</div>

<div class="detail-grid">
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-clock-rotate-left"></i> Historique récent</div>
        </div>
        <div class="card-body" style="padding:0.5rem 0;">
            @forelse($empruntsRecents as $emprunt)
                <div class="activity-item" style="padding:0.75rem 1.4rem;">
                    <div class="activity-dot {{ $emprunt->retour ? 'dot-green' : 'dot-blue' }}"></div>
                    <div class="activity-body">
                        <div class="activity-title">{{ $emprunt->etudiant->prenom }} {{ $emprunt->etudiant->nom }}</div>
                        <div class="activity-sub">Emprunté le {{ $emprunt->date_emprunt->format('d/m/Y') }}</div>
                    </div>
                    <div class="activity-time">
                        @if($emprunt->retour)
                            <span class="badge {{ $emprunt->retour->retard ? 'badge-danger' : 'badge-success' }}">
                                {{ $emprunt->retour->retard ? 'Retard' : 'Retourné' }}
                            </span>
                        @elseif(now()->gt($emprunt->date_retour_prevue))
                            <span class="badge badge-warning">En retard</span>
                        @else
                            <span class="badge badge-info">En cours</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="empty-state" style="padding:2rem;">
                    <div class="empty-icon"><i class="fas fa-inbox"></i></div>
                    <p>Aucun emprunt enregistré pour ce livre.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-book"></i> Informations</div>
        </div>
        <div class="card-body">
            <div class="meta-list">
                <div class="meta-item">
                    <div class="meta-label">Titre</div>
                    <div class="meta-value">{{ $livre->titre }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Auteur</div>
                    <div class="meta-value">{{ $livre->auteur }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">ISBN</div>
                    <div class="meta-value">{{ $livre->isbn ?? 'Non renseigné' }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Catégorie</div>
                    <div class="meta-value">{{ $livre->categorie?->libelle ?? 'Non classé' }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Publication</div>
                    <div class="meta-value">{{ $livre->annee_publication }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Statut</div>
                    <div class="meta-value">
                        {{ $livre->stock > 0 ? 'Disponible' : 'Indisponible' }}
                    </div>
                </div>
            </div>

            @auth
                @if(Auth::user()->isAdmin())
                    <div class="form-actions" style="margin-top:1.5rem;">
                        <form method="POST" action="{{ route('livres.destroy', $livre) }}"
                              onsubmit="return confirm('Supprimer ce livre du catalogue ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Supprimer
                            </button>
                        </form>
                    </div>
                    <div class="soft-note" style="margin-top:1rem;">
                        <i class="fas fa-info-circle"></i>
                        <span>La suppression est bloquée si le livre possède un historique d’emprunts.</span>
                    </div>
                @endif
            @endauth
        </div>
    </div>
</div>
@endsection
