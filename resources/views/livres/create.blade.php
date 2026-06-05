@extends('layouts.app')
@section('title', 'Ajouter un livre — BookNet')
@section('page-title', 'Ajouter un livre')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('livres.index') }}">Livres</a>
    <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
    <span>Ajouter un livre</span>
</div>

<div style="max-width:600px;">
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-book-medical"></i> Informations du livre</div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('livres.store') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Titre *</label>
                    <input type="text" name="titre"
                           class="form-control @error('titre') is-invalid @enderror"
                           value="{{ old('titre') }}" placeholder="Ex: Introduction à l'algorithmique" autofocus>
                    @error('titre')
                        <div class="invalid-msg"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">ISBN</label>
                    <input type="text" name="isbn"
                           class="form-control @error('isbn') is-invalid @enderror"
                           value="{{ old('isbn') }}" placeholder="Ex: 978-2-1234-5678-9">
                    @error('isbn')
                        <div class="invalid-msg"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Auteur *</label>
                    <input type="text" name="auteur"
                           class="form-control @error('auteur') is-invalid @enderror"
                           value="{{ old('auteur') }}" placeholder="Ex: Thomas Cormen">
                    @error('auteur')
                        <div class="invalid-msg"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Catégorie</label>
                    <select name="categorie_id" class="form-control @error('categorie_id') is-invalid @enderror">
                        <option value="">Non classé</option>
                        @foreach($categories as $categorie)
                            <option value="{{ $categorie->id }}" {{ (string) old('categorie_id') === (string) $categorie->id ? 'selected' : '' }}>
                                {{ $categorie->libelle }}
                            </option>
                        @endforeach
                    </select>
                    @error('categorie_id')
                        <div class="invalid-msg"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                    @enderror
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Année de publication *</label>
                        <input type="number" name="annee_publication"
                               class="form-control @error('annee_publication') is-invalid @enderror"
                               value="{{ old('annee_publication', date('Y')) }}"
                               min="1800" max="{{ date('Y') }}">
                        @error('annee_publication')
                            <div class="invalid-msg"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Stock (exemplaires) *</label>
                        <input type="number" name="stock"
                               class="form-control @error('stock') is-invalid @enderror"
                               value="{{ old('stock', 1) }}" min="0">
                        @error('stock')
                            <div class="invalid-msg"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Ajouter au catalogue
                    </button>
                    <a href="{{ route('livres.index') }}" class="btn btn-ghost">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
