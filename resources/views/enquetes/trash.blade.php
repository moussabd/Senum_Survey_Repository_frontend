<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Corbeille des Enquêtes - SENUM Survey</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Variables CSS modernisées */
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

        /* Styles généraux */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--text-color);
            background: linear-gradient(135deg, #f0f4f8 0%, #e2e8f0 100%);
            min-height: 100vh;
        }

        /* Barre de navigation */
        .breadcrumb {
            background: linear-gradient(135deg, var(--header-bg) 0%, var(--header-dark) 100%);
            color: white;
            padding: 14px 24px;
            font-size: 0.9rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 100;
        }

        .breadcrumb a {
            color: #cbd5e1;
            text-decoration: none;
            transition: var(--transition);
            padding: 4px 8px;
            border-radius: 6px;
        }

        .breadcrumb a:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }

        /* En-tête principal */
        .main-header {
            background: linear-gradient(135deg, var(--header-bg) 0%, var(--header-dark) 100%);
            padding: 30px 0;
            color: white;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            position: relative;
            overflow: hidden;
        }

        .main-header::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #ef4444, #dc2626, #ef4444);
            background-size: 200% 100%;
            animation: shimmer 3s infinite linear;
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        .header-content {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 20px;
            padding: 0 24px;
        }

        .header-title {
            flex: 1;
            min-width: 300px;
        }

        .main-title {
            color: white;
            margin: 0 0 12px 0;
            font-size: 2rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 12px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .main-title i {
            color: #f87171;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
        }

        .subtitle {
            color: #cbd5e1;
            margin: 0;
            font-size: 1.1rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Conteneur principal */
        .trash-container {
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 24px;
        }

        /* Statistiques */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: var(--border-radius-lg);
            padding: 28px;
            box-shadow: var(--card-shadow);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: var(--transition);
            border-left: 5px solid #ef4444;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--card-shadow-hover);
        }

        .stat-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #ef4444, #dc2626);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.5s ease;
        }

        .stat-card:hover::before {
            transform: scaleX(1);
        }

        .stat-icon {
            font-size: 2.5rem;
            color: #ef4444;
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(220, 38, 38, 0.05) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-content h3 {
            font-size: 1.1rem;
            color: var(--secondary-color);
            margin-bottom: 8px;
        }

        .stat-content .number {
            font-size: 2.2rem;
            font-weight: 800;
            color: #dc2626;
        }

        /* Filtres et recherche */
        .filters-card {
            background: white;
            border-radius: var(--border-radius-lg);
            padding: 24px;
            box-shadow: var(--card-shadow);
            margin-bottom: 30px;
        }

        .search-container {
            display: flex;
            gap: 12px;
        }

        .search-input {
            flex: 1;
            padding: 14px 20px;
            border: 2px solid var(--border-color);
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
            font-family: inherit;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .search-button {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            border: none;
            border-radius: var(--border-radius);
            padding: 0 24px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-button:hover {
            background: linear-gradient(135deg, var(--primary-dark) 0%, #1e40af 100%);
            transform: translateY(-2px);
        }

        /* Tableau */
        .table-container {
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--card-shadow);
            overflow: hidden;
            margin-bottom: 40px;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .enquetes-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .enquetes-table thead {
            background: linear-gradient(135deg, var(--header-light) 0%, var(--header-bg) 100%);
        }

        .enquetes-table th {
            padding: 18px 20px;
            text-align: left;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .enquetes-table tbody tr {
            border-bottom: 1px solid var(--border-color);
            transition: var(--transition);
        }

        .enquetes-table tbody tr:hover {
            background: #f8fafc;
        }

        .enquetes-table td {
            padding: 18px 20px;
            vertical-align: middle;
        }

        /* Badges et indicateurs */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-trash {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #991b1b;
        }

        /* Boutons d'action */
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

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
            white-space: nowrap;
        }

        .btn-restore {
            background: linear-gradient(135deg, var(--success-color) 0%, #0d9668 100%);
            color: white;
        }

        .btn-restore:hover {
            background: linear-gradient(135deg, #0d9668 0%, #0b7a56 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .btn-delete {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }

        .btn-delete:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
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

        /* Pagination */
        .pagination-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 16px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .pagination-info {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .pagination-links {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 40px;
            height: 40px;
            padding: 0 12px;
            background: white;
            border: 2px solid var(--border-color);
            border-radius: var(--border-radius);
            color: var(--text-color);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }

        .page-link:hover {
            background: #f8fafc;
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .page-link.active {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            border-color: var(--primary-color);
            color: white;
        }

        /* Alertes */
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

        .alert-warning {
            background: #fffbeb;
            border-color: var(--warning-color);
            color: var(--warning-color);
        }

        .alert-error {
            background: #fef2f2;
            border-color: var(--danger-color);
            color: var(--danger-color);
        }

        .alert-info {
            background: #f0f9ff;
            border-color: var(--info-color);
            color: var(--info-color);
        }

        /* Animation pour les lignes */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .enquetes-table tbody tr {
            animation: fadeIn 0.3s ease-out;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
            }
            
            .header-title {
                width: 100%;
            }
            
            .search-container {
                flex-direction: column;
            }
            
            .enquetes-table th,
            .enquetes-table td {
                padding: 12px 16px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .main-title {
                font-size: 1.6rem;
            }
            
            .subtitle {
                font-size: 1rem;
            }
            
            .breadcrumb {
                padding: 12px 16px;
                font-size: 0.8rem;
            }
            
            .header-content {
                padding: 0 16px;
            }
            
            .trash-container {
                padding: 0 16px;
            }
            
            .stat-card {
                padding: 20px;
            }
            
            .stat-icon {
                width: 60px;
                height: 60px;
                font-size: 2rem;
            }
        }

        /* Utilitaires */
        .text-center { text-align: center; }
        .mb-4 { margin-bottom: 24px; }
        .mt-4 { margin-top: 24px; }
        .p-4 { padding: 24px; }
        .flex { display: flex; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-4 { gap: 16px; }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-light);
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: #cbd5e1;
        }
    </style>
</head>

<body>
    <!-- Barre de navigation -->
    <div class="breadcrumb">
        <a href="{{ route('home') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a> &gt;
        <a href="{{ route('enquetes.index') }}"><i class="fas fa-list"></i> Enquêtes</a> &gt;
        <strong><i class="fas fa-trash"></i> Corbeille</strong>
    </div>

    <!-- En-tête principal -->
    <header class="main-header">
        <div class="header-content">
            <div class="header-title">
                <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 12px;">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo SENUM Survey" class="header-logo" style="width: 60px; height: 60px; border-radius: 12px; border: 3px solid rgba(255, 255, 255, 0.2);">
                    <div>
                        <h1 class="main-title">
                            <i class="fas fa-trash-restore"></i> CORBEILLE DES ENQUÊTES
                        </h1>
                        <p class="subtitle">
                            <i class="fas fa-exclamation-triangle"></i> Enquêtes supprimées - Restauration possible
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Contenu principal -->
    <div class="trash-container">
        <!-- Alertes -->
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('warning'))
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i>
                {{ session('warning') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <i class="fas fa-times-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-trash"></i>
                </div>
                <div class="stat-content">
                    <h3>Enquêtes dans la corbeille</h3>
                    <div class="number">{{ $enquetes->total() }}</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-calendar-times"></i>
                </div>
                <div class="stat-content">
                    <h3>Supprimées récemment</h3>
                    <div class="number">{{ $enquetes->where('deleted_at', '>=', now()->subDays(7))->count() }}</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="stat-content">
                    <h3>Suppression définitive dans</h3>
                    <div class="number">30 jours</div>
                </div>
            </div>
        </div>

        <!-- Filtres et recherche -->
        <div class="filters-card">
            <form action="{{ route('enquetes.trash') }}" method="GET">
                <div class="search-container">
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}"
                           placeholder="Rechercher une enquête (ID, Établissement, Agent)..."
                           class="search-input">
                    <button type="submit" class="search-button">
                        <i class="fas fa-search"></i> Rechercher
                    </button>
                    @if(request('search'))
                        <a href="{{ route('enquetes.trash') }}" class="btn btn-outline">
                            <i class="fas fa-times"></i> Effacer
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tableau des enquêtes -->
        <div class="table-container">
            @if($enquetes->count() > 0)
                <div class="table-responsive">
                    <table class="enquetes-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Établissement</th>
                                <th>Agent enquêteur</th>
                                <th>Date de suppression</th>
                                <th>Statut avant suppression</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($enquetes as $enquete)
                                <tr>
                                    <td>
                                        <strong>#{{ $enquete->id }}</strong>
                                    </td>
                                    <td>
                                        <div style="font-weight: 600;">{{ $enquete->etablissement->nom ?? 'N/A' }}</div>
                                        @if($enquete->etablissement->code ?? false)
                                            <div style="color: var(--text-light); font-size: 0.85rem;">
                                                Code: {{ $enquete->etablissement->code }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div style="font-weight: 500;">
                                            {{ $enquete->agent->nom ?? 'N/A' }} {{ $enquete->agent->prenom ?? '' }}
                                        </div>
                                        @if($enquete->agent && $enquete->agent->matricule)
                                            <div style="color: var(--text-light); font-size: 0.85rem;">
                                                {{ $enquete->agent->matricule }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div style="font-weight: 500;">
                                            {{ $enquete->deleted_at->format('d/m/Y H:i') }}
                                        </div>
                                        <div style="color: var(--text-light); font-size: 0.85rem;">
                                            Il y a {{ $enquete->deleted_at->diffForHumans() }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="status-badge status-{{ $enquete->statut ?? 'brouillon' }}">
                                            <i class="fas fa-{{ $enquete->statut == 'brouillon' ? 'edit' : ($enquete->statut == 'en_cours' ? 'clock' : ($enquete->statut == 'valide' ? 'check-circle' : 'times-circle')) }}"></i>
                                            {{ $enquete->statut == 'brouillon' ? 'Brouillon' : ($enquete->statut == 'en_cours' ? 'En cours' : ($enquete->statut == 'valide' ? 'Validée' : 'Rejetée')) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <!-- Restaurer -->
                                            <form action="{{ route('enquetes.restore', $enquete->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" 
                                                        class="btn btn-restore"
                                                        onclick="return confirm('Voulez-vous vraiment restaurer cette enquête ?')">
                                                    <i class="fas fa-trash-restore"></i> Restaurer
                                                </button>
                                            </form>
                                            
                                            <!-- Supprimer définitivement -->
                                            <form action="{{ route('enquetes.force-delete', $enquete->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-delete"
                                                        onclick="return confirm('⚠️ ATTENTION ! Cette action est irréversible.\n\nVoulez-vous vraiment supprimer définitivement cette enquête ?')">
                                                    <i class="fas fa-trash-alt"></i> Supprimer
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-trash"></i>
                    <h3 style="margin-bottom: 10px; color: var(--text-color);">Corbeille vide</h3>
                    <p style="margin-bottom: 20px; color: var(--text-light);">
                        @if(request('search'))
                            Aucune enquête ne correspond à votre recherche.
                        @else
                            Aucune enquête n'a été supprimée récemment.
                        @endif
                    </p>
                    @if(request('search'))
                        <a href="{{ route('enquetes.trash') }}" class="btn btn-outline">
                            <i class="fas fa-arrow-left"></i> Voir toutes les enquêtes
                        </a>
                    @endif
                </div>
            @endif
        </div>

        <!-- Pagination -->
        @if($enquetes->hasPages())
            <div class="pagination-container">
                <div class="pagination-info">
                    Affichage de {{ $enquetes->firstItem() }} à {{ $enquetes->lastItem() }} sur {{ $enquetes->total() }} enquêtes
                </div>
                <div class="pagination-links">
                    {{ $enquetes->withQueryString()->links('vendor.pagination.simple-tailwind') }}
                </div>
            </div>
        @endif

        <!-- Actions -->
        <div class="flex justify-between items-center mt-8">
            <div>
                <a href="{{ route('enquetes.index') }}" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> Retour aux enquêtes
                </a>
            </div>
            @if($enquetes->count() > 0)
                <div class="flex gap-4">
                    <!-- Restaurer toutes les enquêtes -->
                    <form action="{{ route('enquetes.restore-all') }}" method="POST" onsubmit="return confirmRestoreAll()">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-restore">
                            <i class="fas fa-trash-restore"></i> Tout restaurer
                        </button>
                    </form>
                    
                    <!-- Vider la corbeille -->
                    <form action="{{ route('enquetes.empty-trash') }}" method="POST" onsubmit="return confirmEmptyTrash()">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete">
                            <i class="fas fa-broom"></i> Vider la corbeille
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <script>
        // Confirmation pour restaurer toutes les enquêtes
        function confirmRestoreAll() {
            return confirm('Voulez-vous restaurer toutes les enquêtes de la corbeille ?');
        }

        // Confirmation pour vider la corbeille
        function confirmEmptyTrash() {
            return confirm('⚠️ ATTENTION ! Cette action est irréversible.\n\nVoulez-vous vraiment supprimer définitivement TOUTES les enquêtes de la corbeille ?');
        }

        // Auto-dismiss alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    alert.style.transition = 'opacity 0.5s ease';
                    alert.style.opacity = '0';
                    setTimeout(function() {
                        alert.style.display = 'none';
                    }, 500);
                });
            }, 5000);
        });
    </script>
</body>
</html>