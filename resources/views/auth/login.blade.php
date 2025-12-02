<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - SENUM Survey</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="{{ asset('css/auth/login.css') }}" rel="stylesheet">
</head>
<body>
    <div class="login-container">
        <!-- Section de présentation -->
        <div class="login-hero">
            <div class="hero-content">
                <div class="hero-logo">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo SENUM Survey" class="logo-image">
                    <span class="logo-text">SENUM Survey</span>
                </div>
                <h1 class="hero-title">Plateforme de Gestion des Enquêtes Terrain</h1>
                <p class="hero-subtitle">Accédez à la plateforme de gestion et suivi des enquêtes terrain pour optimiser votre collecte de données avec nos outils avancés.</p>

                <ul class="hero-features">
                    <li>
                        <i class="fas fa-check-circle feature-icon"></i>
                        <span>Gestion centralisée des enquêtes</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle feature-icon"></i>
                        <span>Suivi en temps réel des enquêteurs</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle feature-icon"></i>
                        <span>Rapports détaillés et exportables</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle feature-icon"></i>
                        <span>Interface intuitive et moderne</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Section de connexion -->
        <div class="login-form-section">
            <div class="form-header">
                <h2 class="form-title">Connexion</h2>
                <p class="form-subtitle">Accédez à votre espace personnel</p>
            </div>

            <form class="login-form" id="loginForm" method="POST" action="{{ route('login') }}">
                @csrf
                
                <!-- Messages d'erreur généraux -->
                @if($errors->any())
                    <div class="error-message general-error">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                @if(session('status'))
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                <div class="form-group">
                    <label class="form-label" for="email">
                        <i class="fas fa-envelope"></i> Email
                    </label>
                    <div class="input-with-icon">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="Votre adresse email" required>
                    </div>
                    @error('email')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">
                        <i class="fas fa-lock"></i> Mot de passe
                    </label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Votre mot de passe" required>
                    </div>
                    @error('password')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-options">
                    <div class="remember-me">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Se souvenir de moi</label>
                    </div>
                    <a href="{{ route('password.request') }}" class="forgot-password">Mot de passe oublié ?</a>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-sign-in-alt"></i> Se connecter
                </button>

                <div class="separator">
                    <span class="separator-text">Ou continuer avec</span>
                </div>

                <div class="social-login">
                    <button type="button" class="social-btn" id="googleLogin">
                        <i class="fab fa-google"></i> Google
                    </button>
                    <button type="button" class="social-btn" id="microsoftLogin">
                        <i class="fab fa-microsoft"></i> Microsoft
                    </button>
                </div>

                <div class="other-options">
                    <p>Vous n'avez pas de compte ? <a href="{{ route('register') }}" class="register-link">Créer un compte</a></p>
                </div>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/auth/login.js') }}"></script>
</body>
</html>