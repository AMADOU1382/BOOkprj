<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookNet — Bibliothèque universitaire</title>
    <link rel="stylesheet" href="{{ asset('css/accueil.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="public-page">
    @php
        $stats = $stats ?? ['livres' => 0, 'disponibles' => 0, 'etudiants' => 0];
        $featuredLivres = $featuredLivres ?? collect();
    @endphp

    <header class="public-nav">
        <div class="public-nav-inner">
            <a href="{{ route('accueil') }}" class="public-brand">
                <span class="public-brand-icon"><i class="fas fa-book-open"></i></span>
                <span>
                    <span class="public-brand-name">BOOKNET</span>
                    <span class="public-brand-sub">Bibliothèque universitaire</span>
                </span>
            </a>

            <nav class="public-nav-links">
                <a href="{{ route('accueil') }}" class="public-nav-link">Accueil</a>
                <a href="{{ route('catalogue') }}" class="public-nav-link">Catalogue</a>
                <a href="#disciplines" class="public-nav-link">Disciplines</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="public-icon-link">
                        <i class="fas fa-chart-pie"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="public-nav-link">Inscription</a>
                    <a href="{{ route('login') }}" class="public-icon-link">
                        <i class="fas fa-sign-in-alt"></i> Connexion
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        <section class="public-shell public-hero">
            <div>
                <span class="eyebrow"><i class="fas fa-bookmark"></i> Lire, apprendre, grandir</span>
                <h1 class="hero-title">Une bibliothèque universitaire <span>clairement organisée</span>.</h1>
                <p class="hero-text">
                    BookNet centralise le catalogue, les emprunts, les retours et les amendes dans une interface
                    sobre pensée pour les étudiants, bibliothécaires et administrateurs.
                </p>

                <div class="hero-actions">
                    <a href="{{ route('catalogue') }}" class="btn btn-primary">
                        <i class="fas fa-book-open"></i> Explorer le catalogue
                    </a>
                    @auth
                        <a href="{{ route('emprunts.create') }}" class="btn btn-ghost">
                            <i class="fas fa-hand-holding-heart"></i> Nouvel emprunt
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-ghost">
                            <i class="fas fa-user-plus"></i> Créer un compte étudiant
                        </a>
                    @endauth
                </div>

                <div class="public-stats" aria-label="Statistiques BookNet">
                    <div class="public-stat">
                        <div class="public-stat-value">{{ number_format($stats['livres']) }}</div>
                        <div class="public-stat-label">Livres référencés</div>
                    </div>
                    <div class="public-stat">
                        <div class="public-stat-value">{{ number_format($stats['disponibles']) }}</div>
                        <div class="public-stat-label">Titres disponibles</div>
                    </div>
                    <div class="public-stat">
                        <div class="public-stat-value">{{ number_format($stats['etudiants']) }}</div>
                        <div class="public-stat-label">Étudiants inscrits</div>
                    </div>
                </div>
            </div>

            <div class="hero-media">
                <div class="hero-media-frame">
                    <img src="{{ asset('images/accueill.jpeg') }}" alt="Étudiante lisant dans une bibliothèque">
                </div>
                <div class="hero-floating-card">
                    <div class="hero-floating-title">
                        <i class="fas fa-clock"></i>
                        Suivi des retards en temps réel
                    </div>
                    <p>Les emprunts en retard sont signalés dans le tableau de bord et dans la navigation.</p>
                </div>
            </div>
        </section>

        <section class="public-section">
            <div class="public-shell">
                <div class="section-heading">
                    <div>
                        <h2>Ce que BookNet simplifie</h2>
                        <p>Des workflows courts, des statuts visibles et une gestion cohérente du catalogue.</p>
                    </div>
                    <a href="{{ route('catalogue') }}" class="btn btn-ghost">
                        <i class="fas fa-arrow-right"></i> Voir les livres
                    </a>
                </div>

                <div class="feature-grid">
                    <article class="public-card">
                        <div class="public-card-icon"><i class="fas fa-search"></i></div>
                        <h3>Recherche rapide</h3>
                        <p>Retrouvez un livre par titre ou auteur depuis le catalogue public.</p>
                    </article>
                    <article class="public-card">
                        <div class="public-card-icon"><i class="fas fa-hand-holding-heart"></i></div>
                        <h3>Emprunts suivis</h3>
                        <p>Chaque prêt garde ses dates clés et son statut jusqu’au retour.</p>
                    </article>
                    <article class="public-card">
                        <div class="public-card-icon"><i class="fas fa-undo-alt"></i></div>
                        <h3>Retours structurés</h3>
                        <p>Un retour remet automatiquement le stock à jour et calcule l’éventuel retard.</p>
                    </article>
                    <article class="public-card">
                        <div class="public-card-icon"><i class="fas fa-coins"></i></div>
                        <h3>Amendes lisibles</h3>
                        <p>Les pénalités générées restent consultables dans un écran dédié.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="public-section">
            <div class="public-shell">
                <div class="section-heading">
                    <div>
                        <h2>Livres récents</h2>
                        <p>Un aperçu des derniers livres enregistrés dans le catalogue.</p>
                    </div>
                </div>

                <div class="book-grid">
                    @forelse($featuredLivres as $livre)
                        <article class="public-book-card">
                            <div class="public-book-cover"><i class="fas fa-book-open"></i></div>
                            <div class="public-book-body">
                                <h3 class="public-book-title">{{ $livre->titre }}</h3>
                                <p class="public-book-meta">{{ $livre->auteur }} · {{ $livre->annee_publication }}</p>
                            </div>
                            <div class="public-book-footer">
                                <a href="{{ route('livres.show', $livre) }}" class="btn btn-ghost" style="width:100%;">
                                    <i class="fas fa-eye"></i> Détails
                                </a>
                            </div>
                        </article>
                    @empty
                        <article class="public-card">
                            <div class="public-card-icon"><i class="fas fa-book"></i></div>
                            <h3>Catalogue en préparation</h3>
                            <p>Les prochains livres ajoutés apparaîtront ici automatiquement.</p>
                        </article>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="public-section" id="disciplines">
            <div class="public-shell">
                <div class="section-heading">
                    <div>
                        <h2>Domaines académiques</h2>
                        <p>Une base prête à évoluer vers des filtres par disciplines et catégories.</p>
                    </div>
                </div>

                <div class="discipline-grid">
                    <article class="public-card">
                        <div class="public-card-icon"><i class="fas fa-atom"></i></div>
                        <h3>Sciences</h3>
                        <p>Physique, chimie, biologie et recherche appliquée.</p>
                    </article>
                    <article class="public-card">
                        <div class="public-card-icon"><i class="fas fa-code"></i></div>
                        <h3>Informatique</h3>
                        <p>Programmation, données, réseaux et systèmes.</p>
                    </article>
                    <article class="public-card">
                        <div class="public-card-icon"><i class="fas fa-landmark"></i></div>
                        <h3>Droit</h3>
                        <p>Textes juridiques, institutions et sciences politiques.</p>
                    </article>
                    <article class="public-card">
                        <div class="public-card-icon"><i class="fas fa-language"></i></div>
                        <h3>Lettres</h3>
                        <p>Littérature, langues et sciences humaines.</p>
                    </article>
                    <article class="public-card">
                        <div class="public-card-icon"><i class="fas fa-chart-line"></i></div>
                        <h3>Gestion</h3>
                        <p>Économie, management et finance.</p>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <footer class="public-footer">
        <div class="public-footer-inner">
            <span>&copy; 2026 BookNet · Bibliothèque universitaire</span>
            <div class="footer-links">
                <a href="{{ route('catalogue') }}">Catalogue</a>
                @auth
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                @else
                    <a href="{{ route('login') }}">Connexion</a>
                @endauth
            </div>
        </div>
    </footer>
</body>
</html>
