<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — BookNet</title>
    <link rel="stylesheet" href="{{ asset('css/accueil.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="auth-page">
    <section class="auth-card auth-card-wide">
        <div class="auth-logo">
            <div class="public-brand-icon"><i class="fas fa-user-graduate"></i></div>
            <h1>INSCRIPTION</h1>
            <p>Créer un compte étudiant BookNet</p>
        </div>

        @if ($errors->any())
            <div class="auth-alert">
                <i class="fas fa-exclamation-circle"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="auth-grid">
                <div class="form-group">
                    <label class="form-label" for="prenom">Prénom</label>
                    <div class="input-wrap">
                        <i class="fas fa-user"></i>
                        <input type="text" id="prenom" name="prenom"
                               class="form-control @error('prenom') is-invalid @enderror"
                               value="{{ old('prenom') }}" placeholder="Votre prénom" autofocus>
                    </div>
                    @error('prenom')
                        <div class="invalid-feedback"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="nom">Nom</label>
                    <div class="input-wrap">
                        <i class="fas fa-user"></i>
                        <input type="text" id="nom" name="nom"
                               class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom') }}" placeholder="Votre nom">
                    </div>
                    @error('nom')
                        <div class="invalid-feedback"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="auth-grid">
                <div class="form-group">
                    <label class="form-label" for="email">Adresse e-mail</label>
                    <div class="input-wrap">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="exemple@universite.com">
                    </div>
                    @error('email')
                        <div class="invalid-feedback"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="telephone">Téléphone</label>
                    <div class="input-wrap">
                        <i class="fas fa-phone"></i>
                        <input type="text" id="telephone" name="telephone"
                               class="form-control @error('telephone') is-invalid @enderror"
                               value="{{ old('telephone') }}" placeholder="07XXXXXXXX">
                    </div>
                    @error('telephone')
                        <div class="invalid-feedback"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="auth-grid">
                <div class="form-group">
                    <label class="form-label" for="password">Mot de passe</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Minimum 8 caractères">
                    </div>
                    @error('password')
                        <div class="invalid-feedback"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Confirmation</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="form-control" placeholder="Répéter le mot de passe">
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;">
                <i class="fas fa-user-plus"></i> Créer mon compte
            </button>
        </form>

        <div class="auth-footer">
            <a href="{{ route('login') }}"><i class="fas fa-sign-in-alt"></i> Déjà inscrit</a>
            <span>·</span>
            <a href="{{ route('catalogue') }}"><i class="fas fa-book-open"></i> Catalogue</a>
        </div>
    </section>
</body>
</html>
