@extends('layouts.app')
@section('title', $etudiant->prenom . ' ' . $etudiant->nom . ' — BookNet')
@section('page-title', 'Détail étudiant')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('etudiants.index') }}">Étudiants</a>
    <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
    <span>{{ $etudiant->prenom }} {{ $etudiant->nom }}</span>
</div>

<div class="page-header">
    <div class="page-header-left">
        <h2>{{ $etudiant->prenom }} {{ $etudiant->nom }}</h2>
        <p>{{ $etudiant->email }}</p>
    </div>
    <div class="action-row">
        <a href="{{ route('emprunts.create') }}?etudiant_id={{ $etudiant->id }}" class="btn btn-primary">
            <i class="fas fa-hand-holding-heart"></i> Nouvel emprunt
        </a>
        <a href="{{ route('etudiants.edit', $etudiant) }}" class="btn btn-ghost">
            <i class="fas fa-pen"></i> Modifier
        </a>
    </div>
</div>

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon si-blue"><i class="fas fa-hand-holding-heart"></i></div>
        <div>
            <div class="stat-val">{{ $etudiant->emprunts_actifs_count }}</div>
            <div class="stat-lbl">Emprunts actifs</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-teal"><i class="fas fa-history"></i></div>
        <div>
            <div class="stat-val">{{ $etudiant->emprunts_count }}</div>
            <div class="stat-lbl">Total historique</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(255,165,2,.15);color:var(--warning);width:46px;height:46px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.05rem;flex-shrink:0;">
            <i class="fas fa-bookmark"></i>
        </div>
        <div>
            <div class="stat-val">{{ $etudiant->reservations_actives_count }}</div>
            <div class="stat-lbl">Réservations actives</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-orange"><i class="fas fa-exclamation-triangle"></i></div>
        <div>
            <div class="stat-val" style="color:{{ $amendesImpayees->count() > 0 ? 'var(--danger)' : 'inherit' }}">
                {{ number_format($amendesImpayees->sum('prix'), 0, ',', ' ') }}
            </div>
            <div class="stat-lbl">FCFA impayés</div>
        </div>
    </div>
</div>

{{-- Contenu principal --}}
<div class="detail-grid">

    {{-- Colonne gauche --}}
    <div style="display:flex;flex-direction:column;gap:1rem;">

        {{-- Emprunts actifs --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title"><i class="fas fa-hand-holding-heart"></i> Emprunts en cours</div>
                <span class="badge {{ $etudiant->emprunts_actifs_count >= 3 ? 'badge-danger' : 'badge-info' }}">
                    {{ $etudiant->emprunts_actifs_count }}/3
                </span>
            </div>
            @if($empruntsActifs->isEmpty())
                <div style="padding:1.5rem 1.4rem;color:var(--muted);font-size:0.85rem;">
                    <i class="fas fa-check-circle" style="color:var(--success);margin-right:0.4rem;"></i> Aucun emprunt en cours.
                </div>
            @else
                <div class="card-body" style="padding:0.5rem 0;">
                    @foreach($empruntsActifs as $e)
                        @php $enRetard = now()->gt($e->date_retour_prevue); @endphp
                        <div class="activity-item" style="padding:0.75rem 1.4rem;">
                            <div class="activity-dot {{ $enRetard ? 'dot-orange' : 'dot-blue' }}"></div>
                            <div class="activity-body">
                                <div class="activity-title">{{ $e->livre->titre }}</div>
                                <div class="activity-sub">Retour prévu le {{ $e->date_retour_prevue->format('d/m/Y') }}</div>
                            </div>
                            <div class="activity-time">
                                @if($enRetard)
                                    <span class="badge badge-warning">{{ now()->diffInDays($e->date_retour_prevue) }}j retard</span>
                                @else
                                    <span class="badge badge-info">En cours</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Historique récent --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title"><i class="fas fa-history"></i> Historique récent</div>
                <a href="{{ route('emprunts.index') }}?search={{ urlencode($etudiant->prenom . ' ' . $etudiant->nom) }}" class="btn btn-ghost btn-sm">Voir tout</a>
            </div>
            @if($empruntsHistorique->isEmpty())
                <div style="padding:1.5rem 1.4rem;color:var(--muted);font-size:0.85rem;">Aucun retour enregistré.</div>
            @else
                <div class="card-body" style="padding:0.5rem 0;">
                    @foreach($empruntsHistorique as $e)
                        <div class="activity-item" style="padding:0.65rem 1.4rem;">
                            <div class="activity-dot {{ $e->retour->retard ? 'dot-red' : 'dot-green' }}"></div>
                            <div class="activity-body">
                                <div class="activity-title">{{ $e->livre->titre }}</div>
                                <div class="activity-sub">Retourné le {{ $e->retour->date_retour->format('d/m/Y') }}</div>
                            </div>
                            <div class="activity-time">
                                <span class="badge {{ $e->retour->retard ? 'badge-danger' : 'badge-success' }}">
                                    {{ $e->retour->retard ? 'Retard' : 'À temps' }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>

    {{-- Colonne droite --}}
    <div style="display:flex;flex-direction:column;gap:1rem;">

        {{-- Profil --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title"><i class="fas fa-user-graduate"></i> Profil</div>
            </div>
            <div class="card-body">
                <div class="meta-list">
                    <div class="meta-item">
                        <div class="meta-label">Nom</div>
                        <div class="meta-value">{{ $etudiant->nom }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Prénom</div>
                        <div class="meta-value">{{ $etudiant->prenom }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">E-mail</div>
                        <div class="meta-value">{{ $etudiant->email }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Téléphone</div>
                        <div class="meta-value">{{ $etudiant->telephone }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Compte lié</div>
                        <div class="meta-value">
                            @if($etudiant->user)
                                <span class="badge badge-success"><i class="fas fa-check"></i> Oui</span>
                            @else
                                <span class="badge badge-muted">Non</span>
                            @endif
                        </div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Inscrit le</div>
                        <div class="meta-value">{{ $etudiant->created_at->format('d/m/Y') }}</div>
                    </div>
                </div>
                <div class="form-actions" style="margin-top:1.2rem;">
                    <form method="POST" action="{{ route('etudiants.destroy', $etudiant) }}"
                          onsubmit="return confirm('Supprimer cet étudiant ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </form>
                </div>
                <div class="soft-note" style="margin-top:0.8rem;">
                    <i class="fas fa-info-circle"></i>
                    <span>Suppression bloquée si l'étudiant a un historique d'emprunts.</span>
                </div>
            </div>
        </div>

        {{-- Réservations actives --}}
        @if($reservationsActives->isNotEmpty())
        <div class="card">
            <div class="card-header">
                <div class="card-title"><i class="fas fa-bookmark"></i> Réservations actives</div>
            </div>
            <div class="card-body" style="padding:0.5rem 0;">
                @foreach($reservationsActives as $r)
                    <div class="activity-item" style="padding:0.65rem 1.4rem;">
                        <div class="activity-dot {{ $r->statut === 'disponible' ? 'dot-green' : 'dot-orange' }}"></div>
                        <div class="activity-body">
                            <div class="activity-title">{{ $r->livre->titre }}</div>
                            <div class="activity-sub">Depuis le {{ $r->date_reservation->format('d/m/Y') }}</div>
                        </div>
                        <div class="activity-time">
                            @if($r->statut === 'disponible')
                                <span class="badge badge-success"><i class="fas fa-check"></i> Disponible</span>
                            @else
                                <span class="badge badge-warning"><i class="fas fa-clock"></i> En attente</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Amendes impayées --}}
        @if($amendesImpayees->isNotEmpty())
        <div class="card" style="border-color:rgba(255,71,87,.25);">
            <div class="card-header">
                <div class="card-title" style="color:var(--danger);">
                    <i class="fas fa-exclamation-triangle"></i> Amendes impayées
                </div>
                <span class="badge badge-danger">{{ number_format($amendesImpayees->sum('prix'), 0, ',', ' ') }} FCFA</span>
            </div>
            <div class="card-body" style="padding:0.5rem 0;">
                @foreach($amendesImpayees as $a)
                    <div class="activity-item" style="padding:0.65rem 1.4rem;">
                        <div class="activity-dot dot-red"></div>
                        <div class="activity-body">
                            <div class="activity-title">{{ $a->emprunt->livre->titre }}</div>
                            <div class="activity-sub">Amende du {{ $a->date_amende->format('d/m/Y') }}</div>
                        </div>
                        <div class="activity-time">
                            <span class="fw-700" style="color:var(--danger);">{{ number_format($a->prix, 0, ',', ' ') }} FCFA</span>
                        </div>
                    </div>
                @endforeach
            </div>
            <div style="padding:0.75rem 1.4rem;border-top:1px solid rgba(255,71,87,.2);">
                <a href="{{ route('amendes.index') }}?search={{ urlencode($etudiant->prenom . ' ' . $etudiant->nom) }}&payee=0" class="btn btn-danger btn-sm">
                    <i class="fas fa-hand-holding-usd"></i> Encaisser les amendes
                </a>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
