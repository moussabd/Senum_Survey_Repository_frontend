<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $user->prenom }} {{ $user->nom }} - SENUM Survey</title>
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

        /* Profile specific styles */
        .profile-header {
            background: linear-gradient(135deg, var(--header-bg) 0%, var(--header-dark) 100%);
            padding: 40px 0;
            color: white;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }

        .profile-header::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--accent-color), var(--primary-color), var(--accent-color));
            background-size: 200% 100%;
            animation: shimmer 3s infinite linear;
        }

        .profile-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 40px;
            align-items: center;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-color), var(--primary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: white;
            font-weight: 700;
            border: 4px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
        }

        .profile-info h1 {
            font-size: 2.2rem;
            margin: 0 0 10px 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .profile-meta {
            display: flex;
            gap: 20px;
            margin-top: 15px;
        }

        .profile-meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #cbd5e1;
        }

        .profile-meta-item i {
            color: var(--accent-color);
        }

        /* Dashboard layout */
        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px 40px;
        }

        /* Stats grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 24px;
            box-shadow: var(--card-shadow);
            text-align: center;
            transition: var(--transition);
            border-left: 5px solid var(--primary-color);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--card-shadow-hover);
        }

        .stat-icon {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 16px;
        }

        .stat-value {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 8px;
        }

        .stat-label {
            color: var(--text-light);
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Info cards */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        .info-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 24px;
            box-shadow: var(--card-shadow);
        }

        .info-card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid var(--border-color);
        }

        .info-card-header i {
            color: var(--primary-color);
            font-size: 1.2rem;
        }

        .info-card-header h3 {
            margin: 0;
            color: var(--header-bg);
            font-size: 1.1rem;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid var(--border-color);
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            color: var(--text-light);
            font-weight: 500;
        }

        .info-value {
            color: var(--text-color);
            font-weight: 600;
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge-admin {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(239, 68, 68, 0.1));
            color: #dc2626;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .badge-agent {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(16, 185, 129, 0.1));
            color: #059669;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .badge-active {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(16, 185, 129, 0.1));
            color: #059669;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .badge-inactive {
            background: linear-gradient(135deg, rgba(148, 163, 184, 0.15), rgba(148, 163, 184, 0.1));
            color: #64748b;
            border: 1px solid rgba(148, 163, 184, 0.3);
        }

        .badge-suspended {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(239, 68, 68, 0.1));
            color: #dc2626;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        /* Activity section */
        .activity-section {
            background: white;
            border-radius: var(--border-radius);
            padding: 24px;
            box-shadow: var(--card-shadow);
            margin-bottom: 40px;
        }

        .activity-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .activity-item {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            padding: 16px;
            border-bottom: 1px solid var(--border-color);
            transition: var(--transition);
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-item:hover {
            background: #f8fafc;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-light), var(--primary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .activity-content {
            flex: 1;
        }

        .activity-title {
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 4px;
        }

        .activity-description {
            font-size: 0.9rem;
            color: var(--text-light);
            margin-bottom: 6px;
        }

        .activity-time {
            font-size: 0.8rem;
            color: var(--text-light);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border: none;
            border-radius: var(--border-radius);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            font-size: 0.9rem;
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

        .action-buttons {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .profile-content {
                grid-template-columns: 1fr;
                text-align: center;
            }
            
            .profile-meta {
                justify-content: center;
                flex-wrap: wrap;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .profile-avatar {
                width: 80px;
                height: 80px;
                font-size: 1.8rem;
            }
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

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

        .fade-in {
            animation: fadeIn 0.6s ease;
        }
    </style>
</head>
<body>
    @php
        $currentUser = Auth::user();
        $userInitials = strtoupper(substr($currentUser->prenom, 0, 1) . substr($currentUser->nom, 0, 1));
        $targetUserInitials = strtoupper(substr($user->prenom, 0, 1) . substr($user->nom, 0, 1));
        
        $statusColors = [
            'active' => 'badge-active',
            'inactive' => 'badge-inactive',
            'suspended' => 'badge-suspended',
            'pending' => 'badge-inactive'
        ];
        
        $statusLabels = [
            'active' => 'Actif',
            'inactive' => 'Inactif',
            'suspended' => 'Suspendu',
            'pending' => 'En attente'
        ];
    @endphp

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="{{ route('home') }}"><i class="fas fa-tachometer-alt"></i> Tableau de Bord</a> &gt;
        <a href="{{ route('admin.users.index') }}"><i class="fas fa-users"></i> Utilisateurs</a> &gt;
        <strong><i class="fas fa-user"></i> {{ $user->prenom }} {{ $user->nom }}</strong>
    </div>

    <!-- Profile Header -->
    <div class="profile-header">
        <div class="profile-content">
            <div class="profile-avatar">
                {{ $targetUserInitials }}
            </div>
            <div class="profile-info">
                <h1>
                    {{ $user->prenom }} {{ $user->nom }}
                    <span class="badge {{ $user->isAdmin() ? 'badge-admin' : 'badge-agent' }}">
                        <i class="fas {{ $user->isAdmin() ? 'fa-shield-alt' : 'fa-user-tie' }}"></i>
                        {{ $user->isAdmin() ? 'Administrateur' : 'Agent Terrain' }}
                    </span>
                    <span class="badge {{ $statusColors[$user->status ?? 'active'] }}">
                        <i class="fas fa-circle" style="font-size: 0.6rem;"></i>
                        {{ $statusLabels[$user->status ?? 'active'] }}
                    </span>
                </h1>
                
                <div class="profile-meta">
                    <div class="profile-meta-item">
                        <i class="fas fa-envelope"></i>
                        <span>{{ $user->email }}</span>
                    </div>
                    @if($user->telephone)
                    <div class="profile-meta-item">
                        <i class="fas fa-phone"></i>
                        <span>{{ $user->telephone }}</span>
                    </div>
                    @endif
                    @if($user->matricule)
                    <div class="profile-meta-item">
                        <i class="fas fa-id-card"></i>
                        <span>Matricule: {{ $user->matricule }}</span>
                    </div>
                    @endif
                    <div class="profile-meta-item">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Membre depuis {{ $user->created_at->format('d/m/Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="dashboard-container">
        <!-- Action Buttons -->
        <div class="action-buttons fade-in">
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Modifier le profil
            </a>
            @if($user->id != $currentUser->id)
                @if($user->status != 'active')
                    <button onclick="updateUserStatus('active')" class="btn btn-outline">
                        <i class="fas fa-check-circle"></i> Activer
                    </button>
                @endif
                @if($user->status != 'inactive')
                    <button onclick="updateUserStatus('inactive')" class="btn btn-outline">
                        <i class="fas fa-pause-circle"></i> Désactiver
                    </button>
                @endif
                @if($user->status != 'suspended')
                    <button onclick="updateUserStatus('suspended')" class="btn btn-outline">
                        <i class="fas fa-ban"></i> Suspendre
                    </button>
                @endif
                <button onclick="resetPassword()" class="btn btn-outline">
                    <i class="fas fa-key"></i> Réinitialiser mot de passe
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> Retour à la liste
                </a>
            @endif
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid fade-in">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="stat-value">{{ $user->enquetes_count ?? 0 }}</div>
                <div class="stat-label">Enquêtes Total</div>
            </div>

            @if($user->isAgent() && isset($enqueteStats))
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-value">{{ $enqueteStats['validees'] ?? 0 }}</div>
                <div class="stat-label">Enquêtes Validées</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-value">{{ $enqueteStats['en_cours'] ?? 0 }}</div>
                <div class="stat-label">En Cours</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-history"></i>
                </div>
                <div class="stat-value">{{ $user->historique_modifications_count ?? 0 }}</div>
                <div class="stat-label">Activités</div>
            </div>
            @endif
        </div>

        <!-- Information Grid -->
        <div class="info-grid fade-in">
            <!-- Personal Information -->
            <div class="info-card">
                <div class="info-card-header">
                    <i class="fas fa-user-circle"></i>
                    <h3>Informations Personnelles</h3>
                </div>
                <div class="info-items">
                    <div class="info-item">
                        <span class="info-label">Nom complet</span>
                        <span class="info-value">{{ $user->prenom }} {{ $user->nom }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email</span>
                        <span class="info-value">{{ $user->email }}</span>
                    </div>
                    @if($user->telephone)
                    <div class="info-item">
                        <span class="info-label">Téléphone</span>
                        <span class="info-value">{{ $user->telephone }}</span>
                    </div>
                    @endif
                    @if($user->matricule)
                    <div class="info-item">
                        <span class="info-label">Matricule</span>
                        <span class="info-value">{{ $user->matricule }}</span>
                    </div>
                    @endif
                    @if($user->date_embauche)
                    <div class="info-item">
                        <span class="info-label">Date d'embauche</span>
                        <span class="info-value">{{ $user->date_embauche->format('d/m/Y') }}</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Account Information -->
            <div class="info-card">
                <div class="info-card-header">
                    <i class="fas fa-cog"></i>
                    <h3>Informations du Compte</h3>
                </div>
                <div class="info-items">
                    <div class="info-item">
                        <span class="info-label">Rôle</span>
                        <span class="info-value">
                            <span class="badge {{ $user->isAdmin() ? 'badge-admin' : 'badge-agent' }}">
                                {{ $user->isAdmin() ? 'Administrateur' : 'Agent Terrain' }}
                            </span>
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Statut</span>
                        <span class="info-value">
                            <span class="badge {{ $statusColors[$user->status ?? 'active'] }}">
                                {{ $statusLabels[$user->status ?? 'active'] }}
                            </span>
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Date de création</span>
                        <span class="info-value">{{ $user->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Dernière mise à jour</span>
                        <span class="info-value">{{ $user->updated_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Permissions (for admins) -->
        @if($user->isAdmin() && !empty($user->permissions))
            <div class="info-card fade-in">
                <div class="info-card-header">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Permissions Spéciales</h3>
                </div>
                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                    @foreach(json_decode($user->permissions, true) as $permission)
                        <span class="badge" style="background: #eff6ff; color: var(--primary-color); border-color: #bfdbfe;">
                            <i class="fas fa-check-circle"></i> {{ $permission }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif


        <!-- Recent Activity -->
        @if($activityLog->isNotEmpty())
        <div class="activity-section fade-in">
            <div class="info-card-header" style="margin-bottom: 20px;">
                <i class="fas fa-history"></i>
                <h3>Activité Récente</h3>
            </div>
            <ul class="activity-list">
                @foreach($activityLog as $activity)
                @php
                    $activityIcons = [
                        'created' => 'fa-plus-circle',
                        'updated' => 'fa-edit',
                        'deleted' => 'fa-trash',
                        'validated' => 'fa-check-circle',
                        'rejected' => 'fa-times-circle',
                        'submitted' => 'fa-paper-plane'
                    ];
                @endphp
                <li class="activity-item">
                    <div class="activity-icon">
                        <i class="fas {{ $activityIcons[$activity->action] ?? 'fa-bell' }}"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">{{ $activity->description }}</div>
                        @if($activity->enquete)
                        <div class="activity-description">
                            Enquête: {{ $activity->enquete->etablissement->nom ?? 'N/A' }}
                        </div>
                        @endif
                        <div class="activity-time">
                            <i class="far fa-clock"></i>
                            {{ $activity->created_at->format('d/m/Y H:i') }}
                        </div>
                    </div>
                </li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Recent Enquetes (for agents) -->
        @if($user->isAgent() && $user->enquetes->isNotEmpty())
        <div class="activity-section fade-in">
            <div class="info-card-header" style="margin-bottom: 20px;">
                <i class="fas fa-list"></i>
                <h3>Enquêtes Récentes</h3>
            </div>
            <ul class="activity-list">
                @foreach($user->enquetes->take(10) as $enquete)
                @php
                    $statusClasses = [
                        'brouillon' => 'status-brouillon',
                        'en_cours' => 'status-en_cours',
                        'valide' => 'status-valide',
                        'rejete' => 'status-rejete'
                    ];
                    $statusIcons = [
                        'brouillon' => 'fa-edit',
                        'en_cours' => 'fa-clock',
                        'valide' => 'fa-check-circle',
                        'rejete' => 'fa-times-circle'
                    ];
                @endphp
                <li class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">
                            Enquête #{{ $enquete->id }} - {{ $enquete->etablissement->nom ?? 'N/A' }}
                        </div>
                        <div class="activity-description" style="display: flex; gap: 12px; align-items: center;">
                            <span class="{{ $statusClasses[$enquete->statut] }}" style="font-size: 0.8rem; padding: 4px 8px;">
                                <i class="fas {{ $statusIcons[$enquete->statut] }}"></i>
                                {{ $enquete->getStatutLabelAttribute() }}
                            </span>
                            <span style="font-size: 0.85rem; color: var(--text-light);">
                                Créée le {{ $enquete->date_creation->format('d/m/Y') }}
                            </span>
                        </div>
                        <div class="activity-time">
                            <a href="{{ route('enquetes.show', $enquete) }}" class="btn btn-outline" style="padding: 4px 8px; font-size: 0.8rem;">
                                <i class="fas fa-eye"></i> Voir
                            </a>
                        </div>
                    </div>
                </li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>

    <script>
        function updateUserStatus(status) {
            if (confirm(`Confirmer le changement de statut ?`)) {
                fetch(`/admin/users/{{ $user->id }}/update-status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ status: status })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        window.location.reload();
                    } else {
                        alert('Erreur: ' + data.message);
                    }
                });
            }
        }

        function resetPassword() {
            if (confirm('Confirmer la réinitialisation du mot de passe ?')) {
                fetch(`/admin/users/{{ $user->id }}/reset-password`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(`Mot de passe réinitialisé. Nouveau mot de passe : ${data.password}`);
                    } else {
                        alert('Erreur: ' + data.message);
                    }
                });
            }
        }
    </script>
</body>
</html>