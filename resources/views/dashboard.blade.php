@extends('layouts.app')
@section('title', 'Dashboard — BookNet')
@section('page-title', 'Dashboard')

@section('content')

{{-- Stats admin --}}
@if(Auth::user()->isAdmin())
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon si-purple"><i class="fas fa-book"></i></div>
        <div>
            <div class="stat-val">{{ $stats['total_livres'] }}</div>
            <div class="stat-lbl">Livres au catalogue</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-green"><i class="fas fa-check-circle"></i></div>
        <div>
            <div class="stat-val">{{ $stats['livres_disponibles'] }}</div>
            <div class="stat-lbl">Livres disponibles</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-blue"><i class="fas fa-hand-holding-heart"></i></div>
        <div>
            <div class="stat-val">{{ $stats['emprunts_actifs'] }}</div>
            <div class="stat-lbl">Emprunts en cours</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-red"><i class="fas fa-clock"></i></div>
        <div>
            <div class="stat-val" style="color:{{ $stats['emprunts_en_retard'] > 0 ? 'var(--danger)' : 'inherit' }}">
                {{ $stats['emprunts_en_retard'] }}
            </div>
            <div class="stat-lbl">En retard</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-teal"><i class="fas fa-user-graduate"></i></div>
        <div>
            <div class="stat-val">{{ $stats['total_etudiants'] }}</div>
            <div class="stat-lbl">Étudiants inscrits</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-orange"><i class="fas fa-exclamation-triangle"></i></div>
        <div>
            <div class="stat-val">{{ number_format($stats['total_amendes'], 0, ',', ' ') }}</div>
            <div class="stat-lbl">Amendes totales (FCFA)</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(255,165,2,.15);color:var(--warning);width:46px;height:46px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.05rem;flex-shrink:0;">
            <i class="fas fa-bookmark"></i>
        </div>
        <div>
            <div class="stat-val">{{ $stats['reservations_attente'] }}</div>
            <div class="stat-lbl">Réservations en attente</div>
        </div>
    </div>
</div>

{{-- Stats étudiant --}}
@else
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon si-blue"><i class="fas fa-hand-holding-heart"></i></div>
        <div>
            <div class="stat-val">{{ $stats['emprunts_actifs'] }}</div>
            <div class="stat-lbl">Mes emprunts en cours</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-red"><i class="fas fa-clock"></i></div>
        <div>
            <div class="stat-val" style="color:{{ $stats['emprunts_en_retard'] > 0 ? 'var(--danger)' : 'inherit' }}">
                {{ $stats['emprunts_en_retard'] }}
            </div>
            <div class="stat-lbl">En retard</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(255,165,2,.15);color:var(--warning);width:46px;height:46px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.05rem;flex-shrink:0;">
            <i class="fas fa-bookmark"></i>
        </div>
        <div>
            <div class="stat-val">{{ $stats['mes_reservations'] }}</div>
            <div class="stat-lbl">Mes réservations actives</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-orange"><i class="fas fa-exclamation-triangle"></i></div>
        <div>
            <div class="stat-val">{{ number_format($stats['mes_amendes'], 0, ',', ' ') }}</div>
            <div class="stat-lbl">Mes amendes (FCFA)</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-green"><i class="fas fa-check-circle"></i></div>
        <div>
            <div class="stat-val">{{ $stats['livres_disponibles'] }}</div>
            <div class="stat-lbl">Livres disponibles</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-purple"><i class="fas fa-book"></i></div>
        <div>
            <div class="stat-val">{{ $stats['total_livres'] }}</div>
            <div class="stat-lbl">Livres au catalogue</div>
        </div>
    </div>
</div>
@endif

{{-- Body --}}
<div class="grid-2" style="gap:1.25rem;">

    {{-- Activité récente --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="fas fa-history"></i>
                {{ Auth::user()->isAdmin() ? 'Emprunts récents' : 'Mes emprunts récents' }}
            </div>
            <a href="{{ route('emprunts.index') }}" class="btn btn-ghost btn-sm">Voir tout</a>
        </div>
        <div class="card-body" style="padding:0.5rem 0;">
            @forelse($emprunts_recents as $e)
                @php
                    $dot = $e->retour ? ($e->retour->retard ? 'dot-red' : 'dot-green')
                           : (now()->gt($e->date_retour_prevue) ? 'dot-orange' : 'dot-blue');
                @endphp
                <div class="activity-item" style="padding:0.75rem 1.4rem;">
                    <div class="activity-dot {{ $dot }}"></div>
                    <div class="activity-body">
                        <div class="activity-title">{{ $e->livre->titre }}</div>
                        <div class="activity-sub">{{ $e->etudiant->prenom }} {{ $e->etudiant->nom }}</div>
                    </div>
                    <div class="activity-time">
                        @if($e->retour)
                            <span class="badge {{ $e->retour->retard ? 'badge-danger' : 'badge-success' }}">
                                {{ $e->retour->retard ? 'En retard' : 'Retourné' }}
                            </span>
                        @elseif(now()->gt($e->date_retour_prevue))
                            <span class="badge badge-warning">En retard</span>
                        @else
                            <span class="badge badge-info">En cours</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="empty-state" style="padding:2rem;">
                    <div class="empty-icon"><i class="fas fa-inbox"></i></div>
                    <p>{{ Auth::user()->isAdmin() ? 'Aucun emprunt enregistré.' : 'Vous n\'avez aucun emprunt pour le moment.' }}</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Actions rapides --}}
    <div style="display:flex;flex-direction:column;gap:1rem;">
        <div class="card">
            <div class="card-header">
                <div class="card-title"><i class="fas fa-bolt"></i> Actions rapides</div>
            </div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:0.65rem;">
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('emprunts.create') }}" class="btn btn-primary" style="justify-content:flex-start;">
                        <i class="fas fa-plus"></i> Nouvel emprunt
                    </a>
                    <a href="{{ route('retours.create') }}" class="btn btn-success" style="justify-content:flex-start;">
                        <i class="fas fa-undo-alt"></i> Enregistrer un retour
                    </a>
                    <a href="{{ route('etudiants.create') }}" class="btn btn-ghost" style="justify-content:flex-start;">
                        <i class="fas fa-user-plus"></i> Ajouter un étudiant
                    </a>
                    <a href="{{ route('livres.create') }}" class="btn btn-ghost" style="justify-content:flex-start;">
                        <i class="fas fa-book-medical"></i> Ajouter un livre
                    </a>
                @else
                    <a href="{{ route('catalogue') }}" class="btn btn-primary" style="justify-content:flex-start;">
                        <i class="fas fa-book-open"></i> Parcourir le catalogue
                    </a>
                    <a href="{{ route('reservations.create') }}" class="btn btn-ghost" style="justify-content:flex-start;">
                        <i class="fas fa-bookmark"></i> Faire une réservation
                    </a>
                    <a href="{{ route('emprunts.index') }}" class="btn btn-ghost" style="justify-content:flex-start;">
                        <i class="fas fa-hand-holding-heart"></i> Mes emprunts
                    </a>
                    <a href="{{ route('amendes.index') }}" class="btn btn-ghost" style="justify-content:flex-start;">
                        <i class="fas fa-exclamation-triangle"></i> Mes amendes
                    </a>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-title"><i class="fas fa-chart-bar"></i> Résumé rapide</div>
            </div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:0.8rem;">
                @php $pct = $stats['total_livres'] > 0 ? round(($stats['livres_disponibles'] / $stats['total_livres']) * 100) : 0; @endphp
                <div>
                    <div class="flex items-center gap-2" style="margin-bottom:0.4rem;">
                        <span style="font-size:0.8rem;color:var(--muted);">Disponibilité du catalogue</span>
                        <span class="ml-auto fw-600" style="font-size:0.85rem;">{{ $pct }}%</span>
                    </div>
                    <div style="height:6px;background:rgba(255,255,255,0.07);border-radius:20px;overflow:hidden;">
                        <div style="height:100%;width:{{ $pct }}%;background:linear-gradient(90deg,var(--accent),var(--success));border-radius:20px;transition:width .8s ease;"></div>
                    </div>
                </div>
                @if(Auth::user()->isAdmin())
                    @php $retardPct = $stats['emprunts_actifs'] > 0 ? round(($stats['emprunts_en_retard'] / $stats['emprunts_actifs']) * 100) : 0; @endphp
                    <div>
                        <div class="flex items-center gap-2" style="margin-bottom:0.4rem;">
                            <span style="font-size:0.8rem;color:var(--muted);">Emprunts en retard</span>
                            <span class="ml-auto fw-600 text-{{ $retardPct > 20 ? 'danger' : 'warning' }}" style="font-size:0.85rem;">{{ $retardPct }}%</span>
                        </div>
                        <div style="height:6px;background:rgba(255,255,255,0.07);border-radius:20px;overflow:hidden;">
                            <div style="height:100%;width:{{ $retardPct }}%;background:var(--danger);border-radius:20px;"></div>
                        </div>
                    </div>
                @else
                    @php $retardPct = $stats['emprunts_actifs'] > 0 ? round(($stats['emprunts_en_retard'] / $stats['emprunts_actifs']) * 100) : 0; @endphp
                    <div>
                        <div class="flex items-center gap-2" style="margin-bottom:0.4rem;">
                            <span style="font-size:0.8rem;color:var(--muted);">Mes emprunts en retard</span>
                            <span class="ml-auto fw-600" style="font-size:0.85rem;color:{{ $retardPct > 0 ? 'var(--danger)' : 'var(--success)' }}">{{ $retardPct }}%</span>
                        </div>
                        <div style="height:6px;background:rgba(255,255,255,0.07);border-radius:20px;overflow:hidden;">
                            <div style="height:100%;width:{{ $retardPct }}%;background:var(--danger);border-radius:20px;"></div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection
