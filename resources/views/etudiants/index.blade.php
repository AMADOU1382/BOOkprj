@extends('layouts.app')
@section('title', 'Étudiants — BookNet')
@section('page-title', 'Étudiants')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h2>Liste des étudiants</h2>
        <p>{{ $etudiants->total() }} étudiant{{ $etudiants->total() > 1 ? 's' : '' }}</p>
    </div>
    <div class="flex items-center gap-2">
        <form method="GET" action="{{ route('etudiants.index') }}" class="search-wrap">
            <input type="text" name="search" class="search-input"
                   placeholder="Rechercher…" value="{{ request('search') }}">
            <button type="submit" class="btn btn-ghost btn-sm"><i class="fas fa-search"></i></button>
            @if(request('search'))
                <a href="{{ route('etudiants.index') }}" class="btn btn-ghost btn-sm">
                    <i class="fas fa-times"></i>
                </a>
            @endif
        </form>
        <a href="{{ route('etudiants.create') }}" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Ajouter
        </a>
    </div>
</div>

<div class="card">
    @if($etudiants->isEmpty())
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-user-graduate"></i></div>
            <h3>{{ request('search') ? 'Aucun résultat pour "'.request('search').'"' : 'Aucun étudiant enregistré' }}</h3>
            <p>{{ request('search') ? 'Essayez un autre terme de recherche.' : 'Commencez par ajouter un étudiant.' }}</p>
            @if(!request('search'))
                <a href="{{ route('etudiants.create') }}" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Ajouter un étudiant
                </a>
            @endif
        </div>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom complet</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Emprunts</th>
                        <th>Inscrit le</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($etudiants as $etudiant)
                        <tr>
                            <td class="td-muted">#{{ $etudiant->id }}</td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <div class="s-avatar" style="width:32px;height:32px;font-size:0.72rem;">
                                        {{ strtoupper(substr($etudiant->prenom, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-600" style="color:#fff;">{{ $etudiant->prenom }} {{ $etudiant->nom }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $etudiant->email }}</td>
                            <td>{{ $etudiant->telephone }}</td>
                            <td>
                                <span class="badge {{ $etudiant->emprunts_count > 0 ? 'badge-info' : 'badge-muted' }}">
                                    {{ $etudiant->emprunts_count }} emprunt{{ $etudiant->emprunts_count > 1 ? 's' : '' }}
                                </span>
                            </td>
                            <td class="td-muted">{{ $etudiant->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="action-row">
                                    <a href="{{ route('etudiants.show', $etudiant) }}" class="btn btn-ghost btn-sm" title="Détails">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('etudiants.edit', $etudiant) }}" class="btn btn-ghost btn-sm" title="Modifier">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form method="POST" action="{{ route('etudiants.destroy', $etudiant) }}"
                                          onsubmit="return confirm('Supprimer cet étudiant ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($etudiants->hasPages())
            <div style="padding:1rem 1.4rem;border-top:1px solid var(--border);">
                {{ $etudiants->withQueryString()->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
