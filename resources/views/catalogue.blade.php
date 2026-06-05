@extends('layouts.app')
@section('title', 'Catalogue — BookNet')
@section('page-title', 'Catalogue')

@push('styles')
<style>
.books-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1rem; }
.book-card {
    background: var(--bg-card); border: 1px solid var(--border);
    border-radius: var(--radius); overflow: hidden;
    transition: border-color .25s, transform .25s, box-shadow .25s;
    display: flex; flex-direction: column;
}
.book-card:hover {
    border-color: rgba(20,184,166,.4);
    transform: translateY(-4px);
    box-shadow: 0 12px 32px rgba(20,184,166,.12);
}
.book-cover {
    height: 150px;
    background: linear-gradient(135deg, rgba(20,184,166,.18), rgba(15,118,110,.1));
    display: flex; align-items: center; justify-content: center;
    font-size: 2.5rem; color: rgba(20,184,166,.6);
    position: relative; border-bottom: 1px solid var(--border);
}
.avail-badge {
    position: absolute; top: 0.6rem; right: 0.6rem;
    font-size: 0.68rem; font-weight: 700;
    padding: 0.22rem 0.6rem; border-radius: 20px; border: 1px solid;
}
.avail-yes { background: rgba(46,213,115,.15); color: var(--success); border-color: rgba(46,213,115,.25); }
.avail-no  { background: rgba(255,71,87,.12);  color: var(--danger);  border-color: rgba(255,71,87,.22); }
.book-body { padding: 0.9rem; flex: 1; display: flex; flex-direction: column; gap: 0.3rem; }
.book-title { font-size: 0.88rem; font-weight: 700; color: #fff; line-height: 1.35; }
.book-author { font-size: 0.78rem; color: var(--muted); }
.book-year { font-size: 0.74rem; color: var(--muted); }
.book-footer { padding: 0.75rem 0.9rem; border-top: 1px solid var(--border); }
.book-actions { display: grid; grid-template-columns: 1fr; gap: 0.45rem; }
.book-actions.two { grid-template-columns: 0.85fr 1fr; }
.guest-notice {
    background: rgba(20,184,166,.07);
    border: 1px solid rgba(20,184,166,.15);
    border-radius: 10px;
    padding: 0.65rem 1rem;
    font-size: 0.8rem;
    color: rgba(255,255,255,.55);
    display: flex; align-items: center; gap: 0.5rem;
    margin-bottom: 1.25rem;
}
.guest-notice a { color: var(--accent); font-weight: 600; }
.guest-notice a:hover { text-decoration: underline; }
</style>
@endpush

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <h2>Catalogue des livres</h2>
        <p>{{ $livres->total() }} livre{{ $livres->total() > 1 ? 's' : '' }} dans la bibliothèque</p>
    </div>
    <div class="flex items-center gap-2">
        <form method="GET" action="{{ route('catalogue') }}" class="search-wrap">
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
            <button type="submit" class="btn btn-ghost btn-sm"><i class="fas fa-search"></i></button>
            @if(request('search') || request('categorie_id'))
                <a href="{{ route('catalogue') }}" class="btn btn-ghost btn-sm">
                    <i class="fas fa-times"></i>
                </a>
            @endif
        </form>
        @auth
            @if(Auth::user()->isAdmin())
                <a href="{{ route('livres.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Ajouter un livre
                </a>
            @endif
        @endauth
    </div>
</div>

@guest
    <div class="guest-notice">
        <i class="fas fa-info-circle" style="color:var(--accent);flex-shrink:0;"></i>
        Vous consultez le catalogue en mode visiteur.
        <a href="{{ route('login') }}">Connectez-vous</a> pour emprunter un livre.
    </div>
@endguest

@if(request('search') || request('categorie_id'))
    <div style="margin-bottom:1rem;font-size:0.84rem;color:var(--muted);">
        <i class="fas fa-search"></i>
        {{ $livres->total() }} résultat{{ $livres->total() > 1 ? 's' : '' }}
        @if(request('search'))
            pour <strong style="color:rgba(255,255,255,.7);">"{{ request('search') }}"</strong>
        @endif
    </div>
@endif

@if($livres->isEmpty())
    <div class="card">
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-book-open"></i></div>
            <h3>{{ request('search') ? 'Aucun résultat' : 'Catalogue vide' }}</h3>
            <p>{{ request('search') ? 'Aucun livre ne correspond à votre recherche.' : 'Aucun livre dans le catalogue pour le moment.' }}</p>
            @if(request('search'))
                <a href="{{ route('catalogue') }}" class="btn btn-ghost">Voir tous les livres</a>
            @elseif(Auth::check() && Auth::user()->isAdmin())
                <a href="{{ route('livres.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Ajouter le premier livre
                </a>
            @endif
        </div>
    </div>
@else
    <div class="books-grid">
        @foreach($livres as $livre)
            <div class="book-card">
                <div class="book-cover">
                    <i class="fas fa-book-open"></i>
                    @if($livre->stock > 0)
                        <span class="avail-badge avail-yes">{{ $livre->stock }} dispo.</span>
                    @else
                        <span class="avail-badge avail-no">Indisponible</span>
                    @endif
                </div>
                <div class="book-body">
                    <div class="book-title">{{ $livre->titre }}</div>
                    <div class="book-author"><i class="fas fa-user-edit" style="font-size:0.7rem;margin-right:0.3rem;color:var(--accent);"></i>{{ $livre->auteur }}</div>
                    <div class="book-year"><i class="fas fa-tag" style="font-size:0.7rem;margin-right:0.3rem;color:var(--muted);"></i>{{ $livre->categorie?->libelle ?? 'Non classé' }}</div>
                    @if($livre->isbn)
                        <div class="book-year"><i class="fas fa-barcode" style="font-size:0.7rem;margin-right:0.3rem;color:var(--muted);"></i>{{ $livre->isbn }}</div>
                    @endif
                    <div class="book-year"><i class="fas fa-calendar" style="font-size:0.7rem;margin-right:0.3rem;color:var(--muted);"></i>{{ $livre->annee_publication }}</div>
                </div>
                <div class="book-footer">
                    @auth
                        @if($livre->stock > 0)
                            <div class="book-actions two">
                                <a href="{{ route('livres.show', $livre) }}"
                                   class="btn btn-ghost btn-sm" style="justify-content:center;">
                                    <i class="fas fa-eye"></i> Détails
                                </a>
                                <a href="{{ route('emprunts.create') }}?livre_id={{ $livre->id }}"
                                   class="btn btn-primary btn-sm" style="justify-content:center;">
                                    <i class="fas fa-hand-holding-heart"></i> Emprunter
                                </a>
                            </div>
                        @else
                            <div class="book-actions two">
                                <a href="{{ route('livres.show', $livre) }}"
                                   class="btn btn-ghost btn-sm" style="justify-content:center;">
                                    <i class="fas fa-eye"></i> Détails
                                </a>
                                <a href="{{ route('reservations.create') }}?livre_id={{ $livre->id }}"
                                   class="btn btn-sm" style="justify-content:center;background:rgba(255,165,2,.15);color:var(--warning);border:1px solid rgba(255,165,2,.3);">
                                    <i class="fas fa-bookmark"></i> Réserver
                                </a>
                            </div>
                        @endif
                    @else
                        @if($livre->stock > 0)
                            <div class="book-actions">
                                <a href="{{ route('login') }}"
                                   class="btn btn-primary btn-sm" style="width:100%;justify-content:center;">
                                    <i class="fas fa-sign-in-alt"></i> Connexion pour emprunter
                                </a>
                            </div>
                        @else
                            <div class="book-actions">
                                <a href="{{ route('login') }}"
                                   class="btn btn-sm" style="width:100%;justify-content:center;background:rgba(255,165,2,.12);color:var(--warning);border:1px solid rgba(255,165,2,.25);">
                                    <i class="fas fa-bookmark"></i> Connexion pour réserver
                                </a>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
        @endforeach
    </div>

    @if($livres->hasPages())
        <div style="display:flex;justify-content:center;margin-top:1.5rem;">
            {{ $livres->withQueryString()->links() }}
        </div>
    @endif
@endif

@endsection
