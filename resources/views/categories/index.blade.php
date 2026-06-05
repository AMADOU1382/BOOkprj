@extends('layouts.app')
@section('title', 'Catégories — BookNet')
@section('page-title', 'Catégories')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h2>Catégories de livres</h2>
        <p>{{ $categories->total() }} catégorie{{ $categories->total() > 1 ? 's' : '' }} enregistrée{{ $categories->total() > 1 ? 's' : '' }}</p>
    </div>
</div>

<div class="grid-2" style="align-items:start;">
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-tags"></i> Liste des catégories</div>
        </div>

        @if($categories->isEmpty())
            <div class="empty-state">
                <div class="empty-icon"><i class="fas fa-tags"></i></div>
                <h3>Aucune catégorie</h3>
                <p>Ajoutez une première catégorie pour filtrer le catalogue.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Catégorie</th>
                            <th>Livres</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $categorie)
                            <tr>
                                <td>
                                    <form method="POST" action="{{ route('categories.update', $categorie) }}" class="action-row">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="libelle" class="form-control" value="{{ $categorie->libelle }}" style="min-width:220px;">
                                        <button type="submit" class="btn btn-ghost btn-sm" title="Enregistrer">
                                            <i class="fas fa-save"></i>
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <span class="badge {{ $categorie->livres_count > 0 ? 'badge-info' : 'badge-muted' }}">
                                        {{ $categorie->livres_count }} livre{{ $categorie->livres_count > 1 ? 's' : '' }}
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('categories.destroy', $categorie) }}"
                                          onsubmit="return confirm('Supprimer cette catégorie ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($categories->hasPages())
                <div style="padding:1rem 1.4rem;border-top:1px solid var(--border);">
                    {{ $categories->links() }}
                </div>
            @endif
        @endif
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-plus-circle"></i> Nouvelle catégorie</div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('categories.store') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="libelle">Libellé *</label>
                    <input type="text" id="libelle" name="libelle"
                           class="form-control @error('libelle') is-invalid @enderror"
                           value="{{ old('libelle') }}" placeholder="Ex: Informatique">
                    @error('libelle')
                        <div class="invalid-msg"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Ajouter
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
