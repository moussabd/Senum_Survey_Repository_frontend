<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Nouvel Utilisateur - SENUM Survey</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Variables CSS */
        :root {
            --primary-color: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-light: #3b82f6;
            --secondary-color: #475569;
            --accent-color: #06b6d4;
            --accent-hover: #0891b2;
            --header-bg: #1e293b;
            --header-dark: #0f172a;
            --header-light: #334155;
            --border-color: #e2e8f0;
            --background-color: #f8fafc;
            --text-color: #1e293b;
            --text-light: #64748b;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --info-color: #3b82f6;
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --card-shadow-hover: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --border-radius: 12px;
            --border-radius-lg: 16px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Form specific styles */
        .form-container {
            max-width: 800px;
            margin: 40px auto;
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--card-shadow);
            overflow: hidden;
            animation: fadeIn 0.6s ease;
        }

        .form-header {
            background: linear-gradient(135deg, var(--header-bg) 0%, var(--header-dark) 100%);
            padding: 30px 40px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .form-header::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--accent-color), var(--primary-color));
        }

        .form-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0 0 10px 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .form-subtitle {
            color: #cbd5e1;
            margin: 0;
            font-size: 1rem;
        }

        .form-content {
            padding: 40px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--secondary-color);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-label i {
            color: var(--primary-color);
            width: 20px;
        }

        .required::after {
            content: " *";
            color: var(--danger-color);
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid var(--border-color);
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
            background: white;
            font-family: inherit;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        .form-select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid var(--border-color);
            border-radius: var(--border-radius);
            font-size: 1rem;
            background: white;
            transition: var(--transition);
            font-family: inherit;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23475569' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px;
            padding-right: 40px;
        }

        .form-select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        .radio-group {
            display: flex;
            gap: 20px;
            margin-top: 8px;
        }

        .radio-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .radio-item input[type="radio"] {
            width: 18px;
            height: 18px;
            accent-color: var(--primary-color);
        }

        .radio-item label {
            font-weight: 500;
            color: var(--text-color);
            cursor: pointer;
        }

        .permissions-section {
            background: #f8fafc;
            border-radius: var(--border-radius);
            padding: 24px;
            margin-bottom: 30px;
            border: 1px solid var(--border-color);
        }

        .permissions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 12px;
            margin-top: 16px;
        }

        .permission-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            transition: var(--transition);
        }

        .permission-item:hover {
            border-color: var(--primary-color);
            background: #f0f9ff;
        }

        .permission-item input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--primary-color);
        }

        .permission-item label {
            font-size: 0.9rem;
            color: var(--text-color);
            cursor: pointer;
            flex: 1;
        }

        .form-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            padding-top: 24px;
            border-top: 1px solid var(--border-color);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 24px;
            border: none;
            border-radius: var(--border-radius);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            font-size: 1rem;
            font-family: inherit;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-dark) 0%, #1e40af 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.4);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--border-color);
            color: var(--text-color);
        }

        .btn-outline:hover {
            background: #f8fafc;
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .alert {
            padding: 16px 24px;
            border-radius: var(--border-radius);
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 4px solid;
        }

        .alert-success {
            background: #f0fdf4;
            border-color: var(--success-color);
            color: var(--success-color);
        }

        .alert-error {
            background: #fef2f2;
            border-color: var(--danger-color);
            color: var(--danger-color);
        }

        .error-message {
            color: var(--danger-color);
            font-size: 0.9rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .password-generator {
            display: flex;
            gap: 10px;
            margin-top: 8px;
        }

        .password-generator input {
            flex: 1;
        }

        .password-generator button {
            padding: 12px 16px;
            background: var(--border-color);
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
        }

        .password-generator button:hover {
            background: #cbd5e1;
        }

        .password-strength {
            height: 4px;
            background: var(--border-color);
            border-radius: 2px;
            margin-top: 8px;
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            transition: width 0.3s ease;
        }

        .strength-weak { background: var(--danger-color); width: 25%; }
        .strength-fair { background: var(--warning-color); width: 50%; }
        .strength-good { background: #3b82f6; width: 75%; }
        .strength-strong { background: var(--success-color); width: 100%; }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    @php
        $currentUser = Auth::user();
        $userInitials = strtoupper(substr($currentUser->prenom, 0, 1) . substr($currentUser->nom, 0, 1));
    @endphp

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="{{ route('home') }}"><i class="fas fa-tachometer-alt"></i> Tableau de Bord</a> &gt;
        <a href="{{ route('admin.users.index') }}"><i class="fas fa-users"></i> Utilisateurs</a> &gt;
        <strong><i class="fas fa-user-plus"></i> Nouvel Utilisateur</strong>
    </div>

    <!-- Header -->
    <header class="main-header">
        <div class="header-content">
            <div class="header-brand">
                <img src="{{ asset('images/logo.png') }}" alt="Logo SENUM Survey" class="header-logo">
                <div class="header-title">
                    <h1 class="main-title">
                        <i class="fas fa-user-plus"></i> Création d'Utilisateur
                    </h1>
                    <p class="subtitle">
                        <i class="fas fa-user-shield"></i> Ajouter un nouvel utilisateur au système
                    </p>
                </div>
            </div>
            <div class="user-info-panel">
                <div class="user-info-header">
                    <div class="user-avatar">
                        {{ $userInitials }}
                    </div>
                    <div class="user-details">
                        <div class="user-name">{{ $currentUser->prenom }} {{ $currentUser->nom }}</div>
                        <div class="user-role">
                            <i class="fas fa-shield-alt"></i> Administrateur
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Form Container -->
    <div class="form-container">
        <div class="form-header">
            <h2 class="form-title">
                <i class="fas fa-user-circle"></i> Informations du nouvel utilisateur
            </h2>
            <p class="form-subtitle">
                Remplissez tous les champs requis pour créer un nouveau compte utilisateur
            </p>
        </div>

        <div class="form-content">
            <!-- Alerts -->
            @if($errors->any())
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        <strong>Veuillez corriger les erreurs suivantes :</strong>
                        <ul style="margin-top: 8px; padding-left: 20px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.users.store') }}" id="userForm">
                @csrf

                <!-- Basic Information -->
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label required">
                            <i class="fas fa-user"></i> Nom
                        </label>
                        <input type="text" class="form-control" name="nom" value="{{ old('nom') }}" required>
                        @error('nom')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label required">
                            <i class="fas fa-user"></i> Prénom
                        </label>
                        <input type="text" class="form-control" name="prenom" value="{{ old('prenom') }}" required>
                        @error('prenom')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label required">
                            <i class="fas fa-envelope"></i> Email
                        </label>
                        <input type="email" class="form-control" name="email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-phone"></i> Téléphone
                        </label>
                        <input type="tel" class="form-control" name="telephone" value="{{ old('telephone') }}">
                        @error('telephone')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label class="form-label required">
                        <i class="fas fa-key"></i> Mot de passe
                    </label>
                    <div class="password-generator">
                        <input type="password" class="form-control" name="password" id="password" required>
                        <button type="button" onclick="generatePassword()" title="Générer un mot de passe">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                    <div class="password-strength">
                        <div class="password-strength-bar" id="passwordStrength"></div>
                    </div>
                    @error('password')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label required">
                        <i class="fas fa-key"></i> Confirmer le mot de passe
                    </label>
                    <input type="password" class="form-control" name="password_confirmation" id="password_confirmation" required>
                </div>

                <!-- Role and Additional Info -->
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label required">
                            <i class="fas fa-user-tag"></i> Rôle
                        </label>
                        <select class="form-select" name="role" required>
                            <option value="">Sélectionnez un rôle</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrateur</option>
                            <option value="agent" {{ old('role') == 'agent' ? 'selected' : '' }}>Agent Terrain</option>
                        </select>
                        @error('role')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-id-card"></i> Matricule
                        </label>
                        <input type="text" class="form-control" name="matricule" value="{{ old('matricule') }}">
                        @error('matricule')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <!-- Additional Info -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-calendar-alt"></i> Date d'embauche
                    </label>
                    <input type="date" class="form-control" name="date_embauche" value="{{ old('date_embauche') }}">
                    @error('date_embauche')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Permissions (for admins) -->
                <div class="permissions-section">
                    <h3 style="color: var(--header-bg); margin-bottom: 16px; font-size: 1.1rem;">
                        <i class="fas fa-shield-alt"></i> Permissions Spéciales
                        <span style="font-size: 0.9rem; color: var(--text-light); font-weight: normal;">
                            (Optionnel - pour les administrateurs seulement)
                        </span>
                    </h3>
                    
                    <div class="permissions-grid">
                        @foreach($availablePermissions as $permission)
                        <div class="permission-item">
                            <input type="checkbox" name="permissions[]" value="{{ $permission }}" 
                                   id="perm_{{ $loop->index }}" 
                                   {{ in_array($permission, old('permissions', $defaultPermissions['admin'] ?? [])) ? 'checked' : '' }}>
                            <label for="perm_{{ $loop->index }}">{{ $permission }}</label>
                        </div>
                        @endforeach
                    </div>
                    <div style="margin-top: 12px; font-size: 0.85rem; color: var(--text-light);">
                        <i class="fas fa-info-circle"></i> Les permissions par défaut seront appliquées selon le rôle
                    </div>
                </div>

                <!-- Status -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-power-off"></i> Statut du compte
                    </label>
                    <div class="radio-group">
                        <div class="radio-item">
                            <input type="radio" name="status" value="active" id="status_active" checked>
                            <label for="status_active">Actif</label>
                        </div>
                        <div class="radio-item">
                            <input type="radio" name="status" value="inactive" id="status_inactive">
                            <label for="status_inactive">Inactif</label>
                        </div>
                        <div class="radio-item">
                            <input type="radio" name="status" value="pending" id="status_pending">
                            <label for="status_pending">En attente</label>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline">
                        <i class="fas fa-times"></i> Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Créer l'utilisateur
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function generatePassword() {
            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*()_+';
            let password = '';
            for (let i = 0; i < 12; i++) {
                password += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            
            document.getElementById('password').value = password;
            document.getElementById('password_confirmation').value = password;
            checkPasswordStrength(password);
            
            // Show password briefly
            const passwordField = document.getElementById('password');
            const originalType = passwordField.type;
            passwordField.type = 'text';
            setTimeout(() => {
                passwordField.type = originalType;
            }, 1000);
        }

        function checkPasswordStrength(password) {
            let strength = 0;
            const strengthBar = document.getElementById('passwordStrength');
            
            if (password.length >= 8) strength++;
            if (/[a-z]/.test(password)) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;
            
            strengthBar.className = 'password-strength-bar';
            if (strength <= 2) {
                strengthBar.classList.add('strength-weak');
            } else if (strength === 3) {
                strengthBar.classList.add('strength-fair');
            } else if (strength === 4) {
                strengthBar.classList.add('strength-good');
            } else {
                strengthBar.classList.add('strength-strong');
            }
        }

        document.getElementById('password').addEventListener('input', function(e) {
            checkPasswordStrength(e.target.value);
        });

        // Form validation
        document.getElementById('userForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Les mots de passe ne correspondent pas');
                return;
            }
            
            if (password.length < 8) {
                e.preventDefault();
                alert('Le mot de passe doit contenir au moins 8 caractères');
                return;
            }
        });

        // Auto-show password on focus
        document.getElementById('password').addEventListener('focus', function() {
            this.type = 'text';
        });

        document.getElementById('password').addEventListener('blur', function() {
            this.type = 'password';
        });
    </script>
</body>
</html>