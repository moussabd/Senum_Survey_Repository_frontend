<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - SENUM Survey</title>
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
                <h1 class="hero-title">Rejoignez SENUM Survey</h1>
                <p class="hero-subtitle">Créez votre compte pour accéder à la plateforme de gestion et suivi des enquêtes terrain. Optimisez votre collecte de données avec nos outils avancés.</p>

                <ul class="hero-features">
                    <li>
                        <i class="fas fa-check-circle feature-icon"></i>
                        <span>Création de questionnaires personnalisés</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle feature-icon"></i>
                        <span>Gestion d'équipes d'enquêteurs</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle feature-icon"></i>
                        <span>Analyse de données en temps réel</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle feature-icon"></i>
                        <span>Rapports automatisés et exportables</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Section d'inscription -->
        <div class="login-form-section">
            <div class="form-header">
                <h2 class="form-title">Créer un compte</h2>
                <p class="form-subtitle">Rejoignez notre communauté d'utilisateurs</p>
            </div>

            <form class="login-form" id="registerForm" method="POST" action="{{ route('register') }}">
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

                <!-- Nom complet -->
                <div class="form-group">
                    <label class="form-label" for="name">
                        <i class="fas fa-user"></i> Nom complet
                    </label>
                    <div class="input-with-icon">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Votre nom et prénom" required>
                    </div>
                    @error('name')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Email -->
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

                <!-- Mot de passe -->
                <div class="form-group">
                    <label class="form-label" for="password">
                        <i class="fas fa-lock"></i> Mot de passe
                    </label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Créez un mot de passe sécurisé" required>
                    </div>
                    <div class="password-hints">
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i> Minimum 6 caractères
                        </small>
                    </div>
                    @error('password')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Confirmation du mot de passe -->
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">
                        <i class="fas fa-lock"></i> Confirmer le mot de passe
                    </label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirmez votre mot de passe" required>
                    </div>
                    @error('password_confirmation')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>


                <!-- Bouton d'inscription -->
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Créer mon compte
                </button>

                <div class="separator">
                    <span class="separator-text">Ou s'inscrire avec</span>
                </div>

                <!-- Connexion sociale -->
                <div class="social-login">
                    <button type="button" class="social-btn" id="googleRegister">
                        <i class="fab fa-google"></i> Google
                    </button>
                    <button type="button" class="social-btn" id="microsoftRegister">
                        <i class="fab fa-microsoft"></i> Microsoft
                    </button>
                </div>

                <!-- Lien vers la connexion -->
                <div class="other-options">
                    <p>Vous avez déjà un compte ? <a href="{{ route('login') }}" class="login-link">Se connecter</a></p>
                </div>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/auth/register.js') }}"></script>
</body>
</html>