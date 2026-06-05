<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — BookNet</title>
    <link rel="stylesheet" href="{{ asset('css/accueil.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="auth-page">
    <section class="auth-card">
        <div class="auth-logo">
            <div class="public-brand-icon"><i class="fas fa-book-open"></i></div>
            <h1>BOOKNET</h1>
            <p>Espace de connexion</p>
        </div>

        @if ($errors->any())
            <div class="auth-alert">
                <i class="fas fa-exclamation-circle"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label class="form-label" for="email">Adresse e-mail</label>
                <div class="input-wrap">
                    <i class="fas fa-envelope"></i>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="exemple@universite.com"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        autofocus
                    >
                </div>
                @error('email')
                    <div class="invalid-feedback">
                        <i class="fas fa-times-circle"></i> {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Mot de passe</label>
                <div class="input-wrap">
                    <i class="fas fa-lock"></i>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="••••••••"
                        autocomplete="current-password"
                    >
                </div>
                @error('password')
                    <div class="invalid-feedback">
                        <i class="fas fa-times-circle"></i> {{ $message }}
                    </div>
                @enderror
            </div>

            <label class="form-check" for="remember">
                <input type="checkbox" id="remember" name="remember">
                <span>Se souvenir de moi</span>
            </label>

            <button type="submit" class="btn btn-primary" style="width:100%;">
                <i class="fas fa-sign-in-alt"></i> Se connecter
            </button>
        </form>

        <div class="auth-footer">
            <a href="{{ route('register') }}"><i class="fas fa-user-plus"></i> Inscription</a>
            <span>·</span>
            <a href="{{ route('catalogue') }}"><i class="fas fa-book-open"></i> Catalogue</a>
            <span>·</span>
            <a href="{{ route('accueil') }}"><i class="fas fa-arrow-left"></i> Accueil</a>
        </div>
    </section>
</body>
</html>
