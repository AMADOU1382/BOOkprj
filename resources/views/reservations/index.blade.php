@extends('layouts.app')
@section('title', 'Réservations — BookNet')
@section('page-title', 'Réservations')

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <h2>{{ Auth::user()->isAdmin() ? 'Réservations' : 'Mes réservations' }}</h2>
        <p>{{ $reservations->total() }} réservation{{ $reservations->total() > 1 ? 's' : '' }} enregistrée{{ $reservations->total() > 1 ? 's' : '' }}</p>
    </div>
    <div class="flex items-center gap-2">
        <form method="GET" action="{{ route('reservations.index') }}" class="search-wrap">
            <input type="text" name="search" class="search-input"
                   placeholder="Étudiant ou livre…" value="{{ request('search') }}">
            <select name="statut" class="search-input" style="width:140px;"
                    onchange="this.form.submit()">
                <option value="">Tous les statuts</option>
                <option value="en_attente" {{ request('statut') === 'en_attente' ? 'selected' : '' }}>En attente</option>
                <option value="disponible" {{ request('statut') === 'disponible' ? 'selected' : '' }}>Disponible</option>
                <option value="annulée" {{ request('statut') === 'annulée' ? 'selected' : '' }}>Annulées</option>
            </select>
            <button type="submit" class="btn btn-ghost btn-sm"><i class="fas fa-search"></i></button>
            @if(request('search') || request('statut'))
                <a href="{{ route('reservations.index') }}" class="btn btn-ghost btn-sm">
                    <i class="fas fa-times"></i>
                </a>
            @endif
        </form>
        <a href="{{ route('reservations.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nouvelle réservation
        </a>
    </div>
</div>

@if($reservations->isEmpty())
    <div class="card">
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-bookmark"></i></div>
            <h3>Aucune réservation</h3>
            <p>Aucune réservation ne correspond aux critères sélectionnés.</p>
            <a href="{{ route('reservations.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Créer la première réservation
            </a>
        </div>
    </div>
@else
    <div class="card">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        <th>Livre</th>
                        <th>Date réservation</th>
                        <th>Stock actuel</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reservations as $reservation)
                        <tr>
                            <td>
                                <div class="td-bold">{{ $reservation->etudiant->prenom }} {{ $reservation->etudiant->nom }}</div>
                                <div class="td-muted">{{ $reservation->etudiant->email }}</div>
                            </td>
                            <td>
                                <div class="td-bold">{{ $reservation->livre->titre }}</div>
                                <div class="td-muted">{{ $reservation->livre->auteur }}</div>
                            </td>
                            <td>{{ $reservation->date_reservation->format('d/m/Y') }}</td>
                            <td>
                                @if($reservation->livre->stock > 0)
                                    <span class="badge badge-success">{{ $reservation->livre->stock }} disponible{{ $reservation->livre->stock > 1 ? 's' : '' }}</span>
                                @else
                                    <span class="badge badge-danger">Épuisé</span>
                                @endif
                            </td>
                            <td>
                                @if($reservation->statut === 'disponible')
                                    <span class="badge badge-success"><i class="fas fa-check-circle"></i> Disponible</span>
                                @elseif($reservation->statut === 'en_attente')
                                    <span class="badge badge-warning"><i class="fas fa-clock"></i> En attente</span>
                                @else
                                    <span class="badge badge-muted"><i class="fas fa-ban"></i> Annulée</span>
                                @endif
                            </td>
                            <td>
                                @if($reservation->isActive())
                                    <div class="flex items-center gap-2">
                                        @if($reservation->statut === 'disponible')
                                            @if(Auth::user()->isAdmin())
                                                <a href="{{ route('emprunts.create') }}?etudiant_id={{ $reservation->etudiant_id }}&livre_id={{ $reservation->livre_id }}"
                                                   class="btn btn-success btn-sm">
                                                    <i class="fas fa-hand-holding-heart"></i> Emprunter
                                                </a>
                                            @else
                                                <span class="badge badge-success"><i class="fas fa-check-circle"></i> Disponible</span>
                                            @endif
                                        @endif
                                        <form method="POST"
                                              action="{{ route('reservations.destroy', $reservation) }}"
                                              onsubmit="return confirm('Annuler cette réservation ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-times"></i> Annuler
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="td-muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if($reservations->hasPages())
        <div style="display:flex;justify-content:center;margin-top:1.5rem;">
            {{ $reservations->withQueryString()->links() }}
        </div>
    @endif
@endif

@endsection
