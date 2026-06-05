@extends('layouts.app')
@section('title', 'Retours — BookNet')
@section('page-title', 'Retours')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h2>{{ Auth::user()->isAdmin() ? 'Retours' : 'Mes retours' }}</h2>
        <p>{{ $retours->total() }} retour{{ $retours->total() > 1 ? 's' : '' }} enregistré{{ $retours->total() > 1 ? 's' : '' }}</p>
    </div>
    <div class="flex items-center gap-2">
        <form method="GET" action="{{ route('retours.index') }}" class="search-wrap">
            <input type="text" name="search" class="search-input"
                   placeholder="Étudiant ou livre…" value="{{ request('search') }}">
            <select name="retard" class="search-input" style="width:140px;" onchange="this.form.submit()">
                <option value="">Tous</option>
                <option value="0" {{ request('retard') === '0' ? 'selected' : '' }}>À temps</option>
                <option value="1" {{ request('retard') === '1' ? 'selected' : '' }}>En retard</option>
            </select>
            <button type="submit" class="btn btn-ghost btn-sm"><i class="fas fa-search"></i></button>
            @if(request('search') || request('retard') !== null && request('retard') !== '')
                <a href="{{ route('retours.index') }}" class="btn btn-ghost btn-sm"><i class="fas fa-times"></i></a>
            @endif
        </form>
        @if(Auth::user()->isAdmin())
            <a href="{{ route('retours.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Enregistrer un retour
            </a>
        @endif
    </div>
</div>

<div class="card">
    @if($retours->isEmpty())
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-undo-alt"></i></div>
            <h3>Aucun retour</h3>
            <p>{{ request('search') || request('retard') !== '' ? 'Aucun retour ne correspond aux critères.' : (Auth::user()->isAdmin() ? 'Aucun retour enregistré pour le moment.' : 'Vous n\'avez aucun retour dans votre historique.') }}</p>
            @if(request('search') || request('retard') !== '')
                <a href="{{ route('retours.index') }}" class="btn btn-ghost">Effacer les filtres</a>
            @elseif(Auth::user()->isAdmin())
                <a href="{{ route('retours.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Enregistrer un retour
                </a>
            @endif
        </div>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        <th>Livre</th>
                        <th>Retour prévu</th>
                        <th>Date retour</th>
                        <th>Statut</th>
                        <th>Amende</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($retours as $retour)
                        <tr>
                            <td>
                                <div class="td-bold">{{ $retour->emprunt->etudiant->prenom }} {{ $retour->emprunt->etudiant->nom }}</div>
                                <div class="td-muted">{{ $retour->emprunt->etudiant->email }}</div>
                            </td>
                            <td>
                                <div class="td-bold">{{ Str::limit($retour->emprunt->livre->titre, 35) }}</div>
                                <div class="td-muted">{{ $retour->emprunt->livre->auteur }}</div>
                            </td>
                            <td>{{ $retour->emprunt->date_retour_prevue->format('d/m/Y') }}</td>
                            <td>{{ $retour->date_retour->format('d/m/Y') }}</td>
                            <td>
                                @if($retour->retard)
                                    <span class="badge badge-danger"><i class="fas fa-clock"></i> En retard</span>
                                @else
                                    <span class="badge badge-success"><i class="fas fa-check"></i> À temps</span>
                                @endif
                            </td>
                            <td>
                                @if($retour->amende)
                                    <span class="fw-600" style="color:{{ $retour->amende->payee ? 'var(--success)' : 'var(--danger)' }}">
                                        {{ number_format($retour->amende->prix, 0, ',', ' ') }} FCFA
                                    </span>
                                    @if($retour->amende->payee)
                                        <div class="td-muted" style="font-size:0.72rem;">Payée</div>
                                    @endif
                                @else
                                    <span class="td-muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($retours->hasPages())
            <div style="padding:1rem 1.4rem;border-top:1px solid var(--border);">
                {{ $retours->withQueryString()->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
