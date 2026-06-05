@extends('layouts.app')
@section('title', 'Amendes — BookNet')
@section('page-title', 'Amendes')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h2>{{ Auth::user()->isAdmin() ? 'Amendes' : 'Mes amendes' }}</h2>
        <p>{{ $amendes->total() }} amende{{ $amendes->total() > 1 ? 's' : '' }}</p>
    </div>
    <div class="flex items-center gap-2">
        <form method="GET" action="{{ route('amendes.index') }}" class="search-wrap">
            <input type="text" name="search" class="search-input"
                   placeholder="Étudiant ou livre…" value="{{ request('search') }}">
            <select name="payee" class="search-input" style="width:130px;" onchange="this.form.submit()">
                <option value="">Toutes</option>
                <option value="0" {{ request('payee') === '0' ? 'selected' : '' }}>Impayées</option>
                <option value="1" {{ request('payee') === '1' ? 'selected' : '' }}>Payées</option>
            </select>
            <button type="submit" class="btn btn-ghost btn-sm"><i class="fas fa-search"></i></button>
            @if(request('search') || (request('payee') !== null && request('payee') !== ''))
                <a href="{{ route('amendes.index') }}" class="btn btn-ghost btn-sm"><i class="fas fa-times"></i></a>
            @endif
        </form>
        @if($amendes->total() > 0)
            <div class="stat-card" style="margin:0;padding:0.6rem 1rem;min-width:auto;">
                <div class="stat-icon si-orange" style="width:32px;height:32px;font-size:0.85rem;">
                    <i class="fas fa-coins"></i>
                </div>
                <div>
                    <div class="stat-val" style="font-size:1rem;color:var(--danger);">
                        {{ number_format($amendes->where('payee', false)->sum('prix'), 0, ',', ' ') }} FCFA
                    </div>
                    <div class="stat-lbl">impayés</div>
                </div>
            </div>
        @endif
    </div>
</div>

<div class="card">
    @if($amendes->isEmpty())
        <div class="empty-state">
            <div class="empty-icon" style="color:var(--success);border-color:rgba(46,213,115,.2);background:rgba(46,213,115,.06);">
                <i class="fas fa-check-double"></i>
            </div>
            <h3>Aucune amende</h3>
            <p>{{ request('search') || request('payee') !== '' ? 'Aucune amende ne correspond aux critères.' : (Auth::user()->isAdmin() ? 'Aucune amende enregistrée pour le moment.' : 'Vous n\'avez aucune amende. Continuez ainsi !') }}</p>
            @if(request('search') || (request('payee') !== null && request('payee') !== ''))
                <a href="{{ route('amendes.index') }}" class="btn btn-ghost">Effacer les filtres</a>
            @endif
        </div>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        @if(Auth::user()->isAdmin())
                            <th>Étudiant</th>
                        @endif
                        <th>Livre</th>
                        <th>Retour prévu</th>
                        <th>Retourné le</th>
                        <th>Retard</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        @if(Auth::user()->isAdmin())
                            <th>Action</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($amendes as $amende)
                        <tr style="{{ $amende->payee ? 'opacity:0.55;' : '' }}">
                            @if(Auth::user()->isAdmin())
                                <td>
                                    <div class="td-bold">{{ $amende->emprunt->etudiant->prenom }} {{ $amende->emprunt->etudiant->nom }}</div>
                                    <div class="td-muted">{{ $amende->emprunt->etudiant->email }}</div>
                                </td>
                            @endif
                            <td>
                                <div class="td-bold">{{ Str::limit($amende->emprunt->livre->titre, 35) }}</div>
                                <div class="td-muted">{{ $amende->emprunt->livre->auteur }}</div>
                            </td>
                            <td>{{ $amende->date_retour_prevue->format('d/m/Y') }}</td>
                            <td>{{ $amende->retour->date_retour->format('d/m/Y') }}</td>
                            <td>
                                @php $jours = abs($amende->retour->date_retour->diffInDays($amende->date_retour_prevue)); @endphp
                                <span class="badge badge-danger">{{ $jours }}j</span>
                            </td>
                            <td>
                                <span class="fw-700" style="color:{{ $amende->payee ? 'var(--success)' : 'var(--danger)' }};font-size:0.95rem;">
                                    {{ number_format($amende->prix, 0, ',', ' ') }} FCFA
                                </span>
                            </td>
                            <td>
                                @if($amende->payee)
                                    <span class="badge badge-success">
                                        <i class="fas fa-check-circle"></i> Payée
                                    </span>
                                    <div class="td-muted" style="font-size:0.72rem;margin-top:0.2rem;">
                                        {{ $amende->date_paiement->format('d/m/Y') }}
                                    </div>
                                @else
                                    <span class="badge badge-danger">
                                        <i class="fas fa-exclamation-circle"></i> Impayée
                                    </span>
                                @endif
                            </td>
                            @if(Auth::user()->isAdmin())
                                <td>
                                    @if(! $amende->payee)
                                        <form method="POST"
                                              action="{{ route('amendes.payer', $amende) }}"
                                              onsubmit="return confirm('Confirmer le paiement de {{ (int) $amende->prix }} FCFA ?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="fas fa-hand-holding-usd"></i> Encaisser
                                            </button>
                                        </form>
                                    @else
                                        <span class="td-muted">—</span>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($amendes->hasPages())
            <div style="padding:1rem 1.4rem;border-top:1px solid var(--border);">
                {{ $amendes->withQueryString()->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
