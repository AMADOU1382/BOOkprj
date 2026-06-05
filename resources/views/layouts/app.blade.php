<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BookNet')</title>
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @stack('styles')
</head>
<body>

{{-- ═══════════════════════════ SIDEBAR ═══════════════════════════ --}}
<aside class="sidebar" id="sidebar">

    <a href="{{ Auth::check() ? route('dashboard') : route('accueil') }}" class="sidebar-brand">
        <div class="brand-icon"><i class="fas fa-book-open"></i></div>
        <div>
            <div class="brand-name">BOOKNET</div>
            <div class="brand-sub">Bibliothèque universitaire</div>
        </div>
    </a>

    <nav class="sidebar-nav">

        <div class="nav-section">
            <div class="nav-label">Principal</div>
            @auth
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i> Dashboard
            </a>
            @endauth
            <a href="{{ route('catalogue') }}"
               class="nav-link {{ request()->routeIs('catalogue') ? 'active' : '' }}">
                <i class="fas fa-book-open"></i> Catalogue
            </a>
            @auth
            <a href="{{ route('profile.edit') }}"
               class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="fas fa-user-cog"></i> Profil
            </a>
            @endauth
        </div>

        @auth
        <div class="nav-section">
            <div class="nav-label">Gestion</div>
            <a href="{{ route('emprunts.index') }}"
               class="nav-link {{ request()->routeIs('emprunts.*') ? 'active' : '' }}">
                <i class="fas fa-hand-holding-heart"></i>
                {{ Auth::user()->isAdmin() ? 'Emprunts' : 'Mes emprunts' }}
                @if(Auth::user()->isAdmin())
                    @php
                        $retardCount = \App\Models\Emprunt::whereDoesntHave('retour')
                            ->where('date_retour_prevue', '<', now())->count();
                    @endphp
                    @if($retardCount > 0)
                        <span class="nav-badge">{{ $retardCount }}</span>
                    @endif
                @endif
            </a>
            <a href="{{ route('retours.index') }}"
               class="nav-link {{ request()->routeIs('retours.*') ? 'active' : '' }}">
                <i class="fas fa-undo-alt"></i>
                {{ Auth::user()->isAdmin() ? 'Retours' : 'Mes retours' }}
            </a>
            <a href="{{ route('reservations.index') }}"
               class="nav-link {{ request()->routeIs('reservations.*') ? 'active' : '' }}">
                <i class="fas fa-bookmark"></i>
                {{ Auth::user()->isAdmin() ? 'Réservations' : 'Mes réservations' }}
                @if(Auth::user()->isAdmin())
                    @php
                        $reservationsDisponibles = \App\Models\Reservation::where('statut', 'disponible')->count();
                    @endphp
                    @if($reservationsDisponibles > 0)
                        <span class="nav-badge" style="background:var(--warning);">{{ $reservationsDisponibles }}</span>
                    @endif
                @endif
            </a>
            <a href="{{ route('amendes.index') }}"
               class="nav-link {{ request()->routeIs('amendes.*') ? 'active' : '' }}">
                <i class="fas fa-exclamation-triangle"></i>
                {{ Auth::user()->isAdmin() ? 'Amendes' : 'Mes amendes' }}
            </a>
        </div>

        @if(Auth::user()->isAdmin())
        <div class="nav-section">
            <div class="nav-label">Administration</div>
            <a href="{{ route('etudiants.index') }}"
               class="nav-link {{ request()->routeIs('etudiants.*') ? 'active' : '' }}">
                <i class="fas fa-user-graduate"></i> Étudiants
            </a>
            <a href="{{ route('livres.index') }}"
               class="nav-link {{ request()->routeIs('livres.*') ? 'active' : '' }}">
                <i class="fas fa-book"></i> Livres
            </a>
            <a href="{{ route('categories.index') }}"
               class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <i class="fas fa-tags"></i> Catégories
            </a>
        </div>
        @endif
        @endauth

    </nav>

    <div class="sidebar-footer">
        @auth
        <div class="sidebar-user">
            <div class="s-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            <div style="flex:1;min-width:0;">
                <div class="s-name">{{ Auth::user()->name }}</div>
                <div class="s-role">{{ Auth::user()->isAdmin() ? 'Administrateur' : (Auth::user()->isEtudiant() ? 'Étudiant' : 'Utilisateur') }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="logout-btn" title="Déconnexion">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
        @else
        <a href="{{ route('login') }}" class="btn btn-primary" style="width:100%;justify-content:center;">
            <i class="fas fa-sign-in-alt"></i> Se connecter
        </a>
        @endauth
    </div>

</aside>
<div class="sidebar-overlay" id="overlay"></div>

{{-- ═══════════════════════════ MAIN ═══════════════════════════ --}}
<div class="main-wrapper">

    <header class="topbar">
        <button class="topbar-toggle" id="sidebar-toggle">
            <i class="fas fa-bars"></i>
        </button>
        <div class="topbar-meta">
            <h1>@yield('page-title', 'Dashboard')</h1>
        </div>
        <div class="topbar-actions">
            <a href="{{ route('accueil') }}" class="icon-btn" title="Accueil public">
                <i class="fas fa-home"></i>
            </a>
        </div>
    </header>

    <main class="page-content">
        @yield('content')
    </main>

</div>

{{-- ═══════════════════════════ TOASTS ═══════════════════════════ --}}
<div class="toast-container" id="tc"></div>

<script>
(function () {
    // Mobile sidebar
    const sidebar  = document.getElementById('sidebar');
    const overlay  = document.getElementById('overlay');
    const toggle   = document.getElementById('sidebar-toggle');

    toggle && toggle.addEventListener('click', () => {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('show');
    });
    overlay.addEventListener('click', () => {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
    });

    // Toast system
    const tc = document.getElementById('tc');
    const icons = { success: 'fa-check-circle', error: 'fa-times-circle', warning: 'fa-exclamation-triangle' };

    function showToast(msg, type) {
        const t = document.createElement('div');
        t.className = `toast toast-${type}`;
        t.innerHTML = `<i class="fas ${icons[type]} toast-icon"></i>
            <span class="toast-msg">${msg}</span>
            <button class="toast-x" onclick="closeToast(this.parentElement)"><i class="fas fa-times"></i></button>`;
        tc.appendChild(t);
        setTimeout(() => closeToast(t), 4500);
    }

    window.closeToast = function (t) {
        if (!t || t.classList.contains('out')) return;
        t.classList.add('out');
        setTimeout(() => t.remove(), 220);
    };

    window.showToast = showToast;

    @if(session('success'))
        showToast(@json(session('success')), 'success');
    @endif
    @if(session('error'))
        showToast(@json(session('error')), 'error');
    @endif
    @if(session('warning'))
        showToast(@json(session('warning')), 'warning');
    @endif
})();
</script>

@stack('scripts')
</body>
</html>
