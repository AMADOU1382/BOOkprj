@extends('layouts.app')
@section('title', 'Emprunts — BookNet')
@section('page-title', 'Emprunts')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h2>{{ Auth::user()->isAdmin() ? 'Emprunts' : 'Mes emprunts' }}</h2>
        <p>{{ $emprunts->total() }} emprunt{{ $emprunts->total() > 1 ? 's' : '' }}</p>
    </div>
    <div class="flex items-center gap-2">
        <form method="GET" action="{{ route('emprunts.index') }}" class="search-wrap">
            <input type="text" name="search" class="search-input"
                   placeholder="Étudiant ou livre…" value="{{ request('search') }}">
            <select name="statut" class="search-input" style="width:145px;" onchange="this.form.submit()">
                <option value="">Tous les statuts</option>
                <option value="en_cours"  {{ request('statut') === 'en_cours'  ? 'selected' : '' }}>En cours</option>
                <option value="retard"    {{ request('statut') === 'retard'    ? 'selected' : '' }}>En retard</option>
                <option value="retourne"  {{ request('statut') === 'retourne'  ? 'selected' : '' }}>Retournés</option>
            </select>
            <button type="submit" class="btn btn-ghost btn-sm"><i class="fas fa-search"></i></button>
            @if(request('search') || request('statut'))
                <a href="{{ route('emprunts.index') }}" class="btn btn-ghost btn-sm"><i class="fas fa-times"></i></a>
            @endif
        </form>
        @if(Auth::user()->isAdmin())
            <a href="{{ route('emprunts.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nouvel emprunt
            </a>
        @endif
    </div>
</div>

<div class="card">
    @if($emprunts->isEmpty())
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-book-reader"></i></div>
            <h3>Aucun emprunt</h3>
            <p>{{ request('search') || request('statut') ? 'Aucun emprunt ne correspond aux critères.' : (Auth::user()->isAdmin() ? 'Aucun emprunt enregistré pour le moment.' : 'Vous n\'avez aucun emprunt en cours.') }}</p>
            @if(request('search') || request('statut'))
                <a href="{{ route('emprunts.index') }}" class="btn btn-ghost">Effacer les filtres</a>
            @elseif(Auth::user()->isAdmin())
                <a href="{{ route('emprunts.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Créer un emprunt
                </a>
            @else
                <a href="{{ route('catalogue') }}" class="btn btn-primary">
                    <i class="fas fa-book-open"></i> Consulter le catalogue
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
                        <th>Date emprunt</th>
                        <th>Retour prévu</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($emprunts as $emprunt)
                        @php $enRetard = !$emprunt->retour && now()->gt($emprunt->date_retour_prevue); @endphp
                        <tr>
                            <td>
                                <div class="td-bold">{{ $emprunt->etudiant->prenom }} {{ $emprunt->etudiant->nom }}</div>
                                <div class="td-muted">{{ $emprunt->etudiant->email }}</div>
                            </td>
                            <td>
                                <div class="td-bold">{{ Str::limit($emprunt->livre->titre, 35) }}</div>
                                <div class="td-muted">{{ $emprunt->livre->auteur }}</div>
                            </td>
                            <td>{{ $emprunt->date_emprunt->format('d/m/Y') }}</td>
                            <td style="{{ $enRetard ? 'color:var(--danger);font-weight:600;' : '' }}">
                                {{ $emprunt->date_retour_prevue->format('d/m/Y') }}
                                @if($enRetard)
                                    <div style="font-size:0.73rem;color:var(--danger);">
                                        {{ now()->diffInDays($emprunt->date_retour_prevue) }}j de retard
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if($emprunt->retour)
                                    <span class="badge {{ $emprunt->retour->retard ? 'badge-danger' : 'badge-success' }}">
                                        <i class="fas {{ $emprunt->retour->retard ? 'fa-clock' : 'fa-check' }}"></i>
                                        {{ $emprunt->retour->retard ? 'Retard' : 'Retourné' }}
                                    </span>
                                @elseif($enRetard)
                                    <span class="badge badge-warning"><i class="fas fa-exclamation"></i> En retard</span>
                                @else
                                    <span class="badge badge-info"><i class="fas fa-sync"></i> En cours</span>
                                @endif
                            </td>
                            <td>
                                @if(! $emprunt->retour && Auth::user()->isAdmin())
                                    <a href="{{ route('retours.create') }}?emprunt_id={{ $emprunt->id }}"
                                       class="btn btn-success btn-sm">
                                        <i class="fas fa-undo-alt"></i> Retourner
                                    </a>
                                @else
                                    <span class="td-muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($emprunts->hasPages())
            <div style="padding:1rem 1.4rem;border-top:1px solid var(--border);">
                {{ $emprunts->withQueryString()->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
