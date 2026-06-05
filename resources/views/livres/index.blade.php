@extends('layouts.app')
@section('title', 'Livres — BookNet')
@section('page-title', 'Livres')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h2>Gestion des livres</h2>
        <p>{{ $livres->total() }} livre{{ $livres->total() > 1 ? 's' : '' }} dans le catalogue</p>
    </div>
    <div class="action-row">
        <form method="GET" action="{{ route('livres.index') }}" class="search-wrap">
            <input type="text" name="search" class="search-input"
                   placeholder="Titre, auteur ou ISBN…" value="{{ request('search') }}">
            <select name="categorie_id" class="search-input" style="width:175px;">
                <option value="">Toutes catégories</option>
                @foreach($categories as $categorie)
                    <option value="{{ $categorie->id }}" {{ (string) request('categorie_id') === (string) $categorie->id ? 'selected' : '' }}>
                        {{ $categorie->libelle }}
                    </option>
                @endforeach
            </select>
            <select name="availability" class="search-input" style="width:170px;">
                <option value="">Tous les stocks</option>
                <option value="available" {{ request('availability') === 'available' ? 'selected' : '' }}>Disponibles</option>
                <option value="unavailable" {{ request('availability') === 'unavailable' ? 'selected' : '' }}>Indisponibles</option>
            </select>
            <button type="submit" class="btn btn-ghost btn-sm"><i class="fas fa-search"></i></button>
            @if(request('search') || request('categorie_id') || request('availability'))
                <a href="{{ route('livres.index') }}" class="btn btn-ghost btn-sm">
                    <i class="fas fa-times"></i>
                </a>
            @endif
        </form>
        <a href="{{ route('livres.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter un livre
        </a>
    </div>
</div>

<div class="card">
    @if($livres->isEmpty())
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-book-open"></i></div>
            <h3>{{ request('search') || request('availability') ? 'Aucun résultat' : 'Aucun livre enregistré' }}</h3>
            <p>{{ request('search') || request('availability') ? 'Aucun livre ne correspond aux filtres.' : 'Ajoutez le premier livre du catalogue.' }}</p>
            <a href="{{ route('livres.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Ajouter un livre
            </a>
        </div>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Livre</th>
                        <th>Catégorie</th>
                        <th>Année</th>
                        <th>Stock</th>
                        <th>Emprunts</th>
                        <th>Ajouté le</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($livres as $livre)
                        <tr>
                            <td class="td-muted">#{{ $livre->id }}</td>
                            <td>
                                <div class="fw-600" style="color:#fff;">{{ Str::limit($livre->titre, 42) }}</div>
                                <div class="td-muted">{{ $livre->auteur }}</div>
                                @if($livre->isbn)
                                    <div class="td-muted">ISBN {{ $livre->isbn }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $livre->categorie ? 'badge-info' : 'badge-muted' }}">
                                    {{ $livre->categorie?->libelle ?? 'Non classé' }}
                                </span>
                            </td>
                            <td>{{ $livre->annee_publication }}</td>
                            <td>
                                @if($livre->stock > 0)
                                    <span class="badge badge-success">{{ $livre->stock }} dispo.</span>
                                @else
                                    <span class="badge badge-danger">Indisponible</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $livre->emprunts_count > 0 ? 'badge-info' : 'badge-muted' }}">
                                    {{ $livre->emprunts_count }} emprunt{{ $livre->emprunts_count > 1 ? 's' : '' }}
                                </span>
                            </td>
                            <td class="td-muted">{{ $livre->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="action-row">
                                    <a href="{{ route('livres.show', $livre) }}" class="btn btn-ghost btn-sm" title="Détails">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('livres.edit', $livre) }}" class="btn btn-ghost btn-sm" title="Modifier">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form method="POST" action="{{ route('livres.destroy', $livre) }}"
                                          onsubmit="return confirm('Supprimer ce livre du catalogue ?');">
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
        @if($livres->hasPages())
            <div style="padding:1rem 1.4rem;border-top:1px solid var(--border);">
                {{ $livres->withQueryString()->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
