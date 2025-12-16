@extends('layouts.app')

@section('title', 'Tableau de Bord - SENUM Survey')

@section('styles')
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
        background: linear-gradient(90deg, var(--accent-color), var(--primary-color), var(--accent-color));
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
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        padding: 0 24px;
    }

    .header-brand {
        display: flex;
        align-items: center;
        gap: 16px;
        flex: 1;
        min-width: 300px;
    }

    .header-logo {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        object-fit: cover;
        border: 3px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        transition: var(--transition);
    }

    .header-logo:hover {
        transform: scale(1.05);
        border-color: var(--accent-color);
    }

    .header-title {
        flex: 1;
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
        color: var(--accent-color);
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

    .header-actions {
        display: flex;
        gap: 16px;
    }

    /* Conteneur principal */
    .dashboard-container {
        max-width: 1400px;
        margin: 40px auto;
        padding: 0 24px;
    }

    /* Section de bienvenue */
    .welcome-section {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        border-radius: var(--border-radius-lg);
        padding: 40px;
        color: white;
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
        box-shadow: var(--card-shadow-hover);
    }

    .welcome-content {
        max-width: 1400px;
        margin: 0 auto;
    }

    .welcome-header {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        align-items: center;
    }

    .welcome-text {
        max-width: 100%;
    }

    .welcome-title {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 20px;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        line-height: 1.2;
    }

    .welcome-subtitle {
        font-size: 1.3rem;
        margin-bottom: 30px;
        opacity: 0.9;
        line-height: 1.5;
    }

    .welcome-stats {
        display: flex;
        gap: 40px;
        margin-top: 30px;
    }

    .welcome-stat {
        text-align: left;
    }

    .stat-value {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 8px;
        background: linear-gradient(135deg, #ffffff, #e2e8f0);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .stat-label {
        font-size: 1rem;
        opacity: 0.8;
        font-weight: 600;
    }

    /* Section des KPI */
    .kpi-section {
        margin-bottom: 40px;
    }

    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 24px;
        margin-bottom: 30px;
    }

    .kpi-card {
        background: white;
        border-radius: var(--border-radius);
        padding: 24px;
        box-shadow: var(--card-shadow);
        transition: var(--transition);
        border-left: 5px solid var(--primary-color);
        position: relative;
        overflow: hidden;
    }

    .kpi-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.5s ease;
    }

    .kpi-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--card-shadow-hover);
    }

    .kpi-card:hover::before {
        transform: scaleX(1);
    }

    .kpi-icon {
        font-size: 2.5rem;
        color: var(--primary-color);
        margin-bottom: 16px;
    }

    .kpi-value {
        font-size: 2.2rem;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 8px;
    }

    .kpi-label {
        font-weight: 600;
        color: var(--secondary-color);
        margin-bottom: 8px;
        font-size: 1rem;
    }

    .kpi-trend {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.9rem;
        color: var(--text-light);
    }

    .trend-up {
        color: var(--success-color);
    }

    .trend-down {
        color: var(--danger-color);
    }

    /* Section des enquêtes */
    .surveys-section {
        background: white;
        border-radius: var(--border-radius);
        padding: 24px;
        box-shadow: var(--card-shadow);
        margin-bottom: 40px;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 2px solid var(--border-color);
        position: relative;
    }

    .section-header::after {
        content: "";
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 80px;
        height: 2px;
        background: linear-gradient(90deg, var(--primary-color), transparent);
    }

    .section-title {
        color: var(--header-bg);
        font-size: 1.5rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-title i {
        color: var(--primary-color);
        font-size: 1.3em;
    }

    .section-actions {
        display: flex;
        gap: 12px;
    }

    /* Filtres et recherche */
    .filters-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
        padding: 16px;
        background: #f8fafc;
        border-radius: var(--border-radius);
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .filter-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--secondary-color);
    }

    .filter-select {
        padding: 10px 14px;
        border: 2px solid var(--border-color);
        border-radius: var(--border-radius);
        font-size: 0.9rem;
        background-color: white;
        transition: var(--transition);
        font-family: inherit;
        min-width: 150px;
    }

    .filter-select:focus {
        outline: none;
        border-color: var(--primary-color);
    }

    .search-box {
        position: relative;
        flex: 1;
        min-width: 250px;
    }

    .search-input {
        width: 100%;
        padding: 10px 14px 10px 40px;
        border: 2px solid var(--border-color);
        border-radius: var(--border-radius);
        font-size: 0.9rem;
        transition: var(--transition);
        background-color: white;
    }

    .search-input:focus {
        outline: none;
        border-color: var(--primary-color);
    }

    .search-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-light);
    }

    /* Table des enquêtes */
    .surveys-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 0.95rem;
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .surveys-table th,
    .surveys-table td {
        border: none;
        padding: 16px 20px;
        text-align: left;
        vertical-align: middle;
    }

    .surveys-table th {
        background: linear-gradient(135deg, var(--header-bg) 0%, var(--header-light) 100%);
        color: white;
        font-weight: 600;
        text-align: left;
        position: relative;
        font-size: 0.9rem;
    }

    .surveys-table th:after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 2px;
        background: var(--accent-color);
    }

    .surveys-table tr:nth-child(even) {
        background-color: #f8fafc;
    }

    .surveys-table tr {
        transition: var(--transition);
    }

    .surveys-table tr:hover {
        background-color: #f1f5f9;
        transform: translateY(-1px);
    }

    /* Badges et statuts */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.8rem;
        padding: 6px 12px;
        border-radius: 16px;
        font-weight: 600;
    }

    .status-brouillon {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #92400e;
    }

    .status-en_cours {
        background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
        color: #3730a3;
    }

    .status-valide {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #065f46;
    }

    .status-rejete {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        color: #991b1b;
    }

    /* Barre de progression */
    .progress-container {
        width: 100%;
        height: 8px;
        background: #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        position: relative;
    }

    .progress-bar {
        height: 100%;
        background: linear-gradient(90deg, var(--accent-color), var(--primary-color));
        border-radius: 10px;
        transition: width 0.6s ease;
    }

    .progress-text {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--primary-color);
        margin-top: 4px;
    }

    /* Actions */
    .action-buttons {
        display: flex;
        gap: 8px;
    }

    /* Boutons */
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

    .btn-accent {
        background: linear-gradient(135deg, var(--accent-color) 0%, var(--accent-hover) 100%);
        color: white;
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
    }

    .btn-accent:hover {
        background: linear-gradient(135deg, var(--accent-hover) 0%, #0e7490 100%);
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(6, 182, 212, 0.4);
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

    .btn-sm {
        padding: 6px 12px;
        font-size: 0.8rem;
    }

    .btn-icon {
        padding: 8px;
        width: 36px;
        height: 36px;
        justify-content: center;
    }

    /* Pagination */
    .pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid var(--border-color);
    }

    .pagination-info {
        font-size: 0.9rem;
        color: var(--text-light);
    }

    .pagination-controls {
        display: flex;
        gap: 8px;
    }

    .page-item {
        list-style: none;
    }

    .page-link {
        padding: 8px 12px;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        color: var(--text-color);
        text-decoration: none;
        transition: var(--transition);
    }

    .page-link:hover {
        background: #f8fafc;
        border-color: var(--primary-color);
    }

    .page-item.active .page-link {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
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

    /* Animation de chargement */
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
        animation: fadeIn 0.6s ease-in-out;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .welcome-header {
            grid-template-columns: 1fr;
            gap: 30px;
            text-align: center;
        }
        .welcome-stats {
            justify-content: center;
            flex-wrap: wrap;
        }
        .section-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }
        .section-actions {
            width: 100%;
            justify-content: flex-end;
        }
        .filters-bar {
            flex-direction: column;
        }
        .search-box {
            min-width: 100%;
        }
        .surveys-table {
            display: block;
            overflow-x: auto;
        }
    }

    @media (max-width: 480px) {
        .main-title {
            font-size: 1.6rem;
        }
        .section-title {
            font-size: 1.3rem;
        }
        .breadcrumb {
            padding: 12px 16px;
            font-size: 0.8rem;
        }
        .header-content {
            padding: 0 16px;
        }
        .header-logo {
            width: 50px;
            height: 50px;
        }
        .kpi-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('breadcrumb')
<a href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt"></i> Tableau de Bord</a> &gt;
<strong><i class="fas fa-list"></i> Enquêtes</strong>
@endsection

@section('header')
<div class="header-content">
    <div class="header-brand">
        <img src="{{ asset('images/logo.png') }}" alt="Logo SENUM Survey" class="header-logo">
        <div class="header-title">
            <h1 class="main-title">
                <i class="fas fa-chart-line"></i> Tableau de Bord des Enquêtes
            </h1>
            <p class="subtitle">
                <i class="fas fa-project-diagram"></i> SENUM Survey - Suivi et analyse des enquêtes réseau
            </p>
        </div>
    </div>
    <div class="header-actions">
        @can('create', App\Models\Enquete::class)
        <a href="{{ route('enquetes.create') }}" class="btn btn-accent">
            <i class="fas fa-plus"></i> Nouvelle Enquête
        </a>
        @endcan
        @can('viewTrash', App\Models\Enquete::class)
        <a href="{{ route('enquetes.trash') }}" class="btn btn-outline">
            <i class="fas fa-trash"></i> Corbeille
        </a>
        @endcan
    </div>
</div>
@endsection

@section('content')
<div class="dashboard-container">
    <!-- Alertes -->
    @if(session('success'))
        <div class="alert alert-success fade-in">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning fade-in">
            <i class="fas fa-exclamation-triangle"></i>
            {{ session('warning') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error fade-in">
            <i class="fas fa-times-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    <!-- Section de bienvenue -->
    <section class="welcome-section fade-in">
        <div class="welcome-content">
            <div class="welcome-header">
                <div class="welcome-text">
                    <h2 class="welcome-title">Bienvenue {{ Auth::user()->name }} !</h2>
                    <p class="welcome-subtitle">
                        Gérez et suivez vos enquêtes terrain - Optimisez votre collecte de données
                    </p>
                    <div class="welcome-stats">
                        <div class="welcome-stat">
                            <div class="stat-value">{{ $stats['total'] ?? 0 }}</div>
                            <div class="stat-label">Enquêtes Totales</div>
                        </div>
                        <div class="welcome-stat">
                            <div class="stat-value">{{ $stats['valide'] ?? 0 }}</div>
                            <div class="stat-label">Enquêtes Validées</div>
                        </div>
                        <div class="welcome-stat">
                            <div class="stat-value">{{ $stats['en_cours'] ?? 0 }}</div>
                            <div class="stat-label">En Cours de Validation</div>
                        </div>
                    </div>
                </div>
                <div class="welcome-image">
                    <div class="image-container">
                        <img src="{{ asset('images/survey-hero.png') }}" alt="SENUM Survey - Plateforme d'enquêtes" class="featured-image">
                        <div class="image-badge">
                            <i class="fas fa-chart-line"></i> Données en temps réel
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section des KPI -->
    <section class="kpi-section fade-in">
        <div class="kpi-grid">
            <div class="kpi-card">
                <div class="kpi-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="kpi-value">{{ $stats['total'] ?? 0 }}</div>
                <div class="kpi-label">Enquêtes totales</div>
                <div class="kpi-trend trend-up">
                    <i class="fas fa-chart-line"></i> Vue d'ensemble
                </div>
            </div>

            <div class="kpi-card">
                <div class="kpi-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="kpi-value">{{ $stats['valide'] ?? 0 }}</div>
                <div class="kpi-label">Enquêtes validées</div>
                <div class="kpi-trend trend-up">
                    <i class="fas fa-thumbs-up"></i> Complétées
                </div>
            </div>

            <div class="kpi-card">
                <div class="kpi-icon">
                    <i class="fas fa-edit"></i>
                </div>
                <div class="kpi-value">{{ $stats['brouillon'] ?? 0 }}</div>
                <div class="kpi-label">Brouillons</div>
                <div class="kpi-trend trend-up">
                    <i class="fas fa-pen"></i> En attente
                </div>
            </div>

            <div class="kpi-card">
                <div class="kpi-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="kpi-value">{{ $stats['en_cours'] ?? 0 }}</div>
                <div class="kpi-label">En cours de validation</div>
                <div class="kpi-trend">
                    <i class="fas fa-hourglass-half"></i> En traitement
                </div>
            </div>

            <div class="kpi-card">
                <div class="kpi-icon">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="kpi-value">{{ $stats['rejete'] ?? 0 }}</div>
                <div class="kpi-label">Enquêtes rejetées</div>
                <div class="kpi-trend trend-down">
                    <i class="fas fa-exclamation-triangle"></i> À corriger
                </div>
            </div>

            <div class="kpi-card">
                <div class="kpi-icon">
                    <i class="fas fa-percentage"></i>
                </div>
                <div class="kpi-value">{{ $stats['completion_moyenne'] ?? 0 }}%</div>
                <div class="kpi-label">Complétion moyenne</div>
                <div class="kpi-trend trend-up">
                    <i class="fas fa-tasks"></i> Progression
                </div>
            </div>
        </div>
    </section>

    <!-- Section des enquêtes -->
    <section class="surveys-section fade-in">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-list"></i> Liste des enquêtes
            </h2>
            <div class="section-actions">
                @can('create', App\Models\Enquete::class)
                <a href="{{ route('enquetes.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Nouvelle Enquête
                </a>
                @endcan
                <button class="btn btn-outline" onclick="toggleFilters()">
                    <i class="fas fa-filter"></i> Filtres
                </button>
            </div>
        </div>

        <!-- Filtres et recherche -->
        <form method="GET" action="{{ route('enquetes.index') }}" id="filtersForm">
            <div class="filters-bar" id="filtersBar" style="display: none;">
                <div class="search-box">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" class="search-input" name="search" value="{{ request('search') }}" placeholder="Rechercher une enquête...">
                </div>

                @if($etablissements->isNotEmpty())
                <div class="filter-group">
                    <div class="filter-label">Établissement</div>
                    <select class="filter-select" name="etablissement">
                        <option value="">Tous les établissements</option>
                        @foreach($etablissements as $id => $nom)
                            <option value="{{ $id }}" {{ request('etablissement') == $id ? 'selected' : '' }}>{{ $nom }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div class="filter-group">
                    <div class="filter-label">Statut</div>
                    <select class="filter-select" name="statut">
                        <option value="">Tous les statuts</option>
                        @foreach($statuts as $key => $label)
                            <option value="{{ $key }}" {{ request('statut') == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <div class="filter-label">Date début</div>
                    <input type="date" class="filter-select" name="date_debut" value="{{ request('date_debut') }}">
                </div>

                <div class="filter-group">
                    <div class="filter-label">Date fin</div>
                    <input type="date" class="filter-select" name="date_fin" value="{{ request('date_fin') }}">
                </div>

                <div class="filter-group">
                    <div class="filter-label">Actions</div>
                    <div style="display: flex; gap: 8px;">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-search"></i> Appliquer
                        </button>
                        <a href="{{ route('enquetes.index') }}" class="btn btn-outline btn-sm">
                            <i class="fas fa-redo"></i> Réinitialiser
                        </a>
                    </div>
                </div>
            </div>
        </form>

        <!-- Tableau des enquêtes -->
        <div class="table-responsive">
            <table class="surveys-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Établissement</th>
                        <th>Enquêteur</th>
                        <th>Date création</th>
                        <th>Statut</th>
                        <th>Progression</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($enquetes as $enquete)
                    <tr>
                        <td>
                            <div style="font-weight: 600;">#{{ $enquete->id }}</div>
                            <div style="font-size: 0.85rem; color: var(--text-light);">{{ $enquete->numero ?? 'N/A' }}</div>
                        </td>
                        <td>
                            <div style="font-weight: 600;">{{ $enquete->etablissement->nom ?? 'N/A' }}</div>
                            <div style="font-size: 0.85rem; color: var(--text-light);">{{ $enquete->etablissement->code ?? '' }}</div>
                        </td>
                        <td>
                            @if($enquete->agent)
                                {{ $enquete->agent->nom }} {{ $enquete->agent->prenom }}
                            @else
                                N/A
                            @endif
                        </td>
                        <td>{{ $enquete->date_creation->format('d/m/Y') }}</td>
                        <td>
                            @php
                                $statusClass = 'status-' . $enquete->statut;
                                $statusIcons = [
                                    'brouillon' => 'fas fa-edit',
                                    'en_cours' => 'fas fa-clock',
                                    'valide' => 'fas fa-check-circle',
                                    'rejete' => 'fas fa-times-circle'
                                ];
                            @endphp
                            <span class="status-badge {{ $statusClass }}">
                                <i class="{{ $statusIcons[$enquete->statut] ?? 'fas fa-question' }}"></i>
                                {{ $enquete->getStatutLabel() }}
                            </span>
                        </td>
                        <td>
                            @php
                                $completion = $enquete->completion ?? 0;
                            @endphp
                            <div class="progress-container">
                                <div class="progress-bar" style="width: {{ $completion }}%"></div>
                            </div>
                            <div class="progress-text">{{ $completion }}%</div>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('enquetes.show', $enquete) }}" class="btn btn-outline btn-sm btn-icon" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @can('update', $enquete)
                                <a href="{{ route('enquetes.edit', $enquete) }}" class="btn btn-outline btn-sm btn-icon" title="Éditer">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endcan
                                @can('export', $enquete)
                                <div class="dropdown" style="position: relative;">
                                    <button class="btn btn-outline btn-sm btn-icon" title="Exporter">
                                        <i class="fas fa-download"></i>
                                    </button>
                                    <div class="dropdown-menu" style="position: absolute; top: 100%; right: 0; background: white; border: 1px solid var(--border-color); border-radius: var(--border-radius); box-shadow: var(--card-shadow); display: none; z-index: 1000; min-width: 120px;">
                                        <a href="{{ route('enquetes.export.excel', $enquete) }}" class="dropdown-item" style="padding: 8px 12px; display: block; color: var(--text-color); text-decoration: none; border-bottom: 1px solid var(--border-color);">
                                            <i class="fas fa-file-excel"></i> Excel
                                        </a>
                                        <a href="{{ route('enquetes.export.pdf', $enquete) }}" class="dropdown-item" style="padding: 8px 12px; display: block; color: var(--text-color); text-decoration: none;">
                                            <i class="fas fa-file-pdf"></i> PDF
                                        </a>
                                    </div>
                                </div>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px;">
                            <i class="fas fa-inbox" style="font-size: 3rem; color: var(--text-light); margin-bottom: 16px;"></i>
                            <div style="color: var(--text-light);">Aucune enquête trouvée</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="pagination">
            <div class="pagination-info">
                Affichage de {{ $enquetes->firstItem() ?? 0 }} à {{ $enquetes->lastItem() ?? 0 }} sur {{ $enquetes->total() }} enquêtes
            </div>
            <div class="pagination-controls">
                {{ $enquetes->links() }}
            </div>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    function toggleFilters() {
        const filtersBar = document.getElementById('filtersBar');
        filtersBar.style.display = filtersBar.style.display === 'none' ? 'flex' : 'none';
    }

    // Gestion des dropdowns d'export
    document.addEventListener('DOMContentLoaded', function() {
        const exportButtons = document.querySelectorAll('.dropdown .btn-icon');
        exportButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.stopPropagation();
                const dropdown = this.closest('.dropdown');
                const menu = dropdown.querySelector('.dropdown-menu');
                menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
            });
        });

        // Fermer les dropdowns en cliquant ailleurs
        document.addEventListener('click', function() {
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                menu.style.display = 'none';
            });
        });
    });
</script>
@endsection