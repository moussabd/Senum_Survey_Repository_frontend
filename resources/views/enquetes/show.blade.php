<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Visualisation d'Enquête - SENUM Survey</title>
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

        .survey-info {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            padding: 24px;
            border-radius: var(--border-radius-lg);
            border: 1px solid rgba(255, 255, 255, 0.2);
            min-width: 300px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .survey-info::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--accent-color), var(--primary-color));
        }

        .survey-info:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }

        .survey-meta {
            margin: 0;
        }

        .survey-meta-item {
            margin-bottom: 14px;
            display: flex;
            align-items: center;
        }

        .survey-meta-item:last-child {
            margin-bottom: 0;
        }

        .meta-label {
            font-weight: 600;
            color: #e2e8f0;
            min-width: 70px;
            margin-right: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .meta-value {
            color: white;
            font-weight: 500;
        }

        .enumerator-info {
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.3) 0%, rgba(37, 99, 235, 0.2) 100%);
            padding: 14px 18px;
            border-radius: var(--border-radius);
            margin-top: 18px;
            font-size: 0.9rem;
            border-left: 4px solid var(--accent-color);
            display: flex;
            align-items: center;
            gap: 8px;
            backdrop-filter: blur(10px);
        }

        /* Conteneur principal */
        .survey-container {
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 24px;
        }

        /* Onglets */
        .tabs-container {
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--card-shadow);
            overflow: hidden;
            margin-bottom: 40px;
        }

        .tabs-header {
            display: flex;
            background: linear-gradient(135deg, var(--header-light) 0%, var(--header-bg) 100%);
            border-bottom: 1px solid var(--border-color);
            overflow-x: auto;
        }

        .tab-button {
            padding: 20px 32px;
            background: transparent;
            border: none;
            color: #cbd5e1;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 10px;
            white-space: nowrap;
            position: relative;
        }

        .tab-button:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }

        .tab-button.active {
            color: white;
            background: rgba(255, 255, 255, 0.15);
        }

        .tab-button.active::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--accent-color);
        }

        .tab-content {
            padding: 40px;
            animation: fadeIn 0.5s ease-in-out;
        }

        .tab-pane {
            display: none;
        }

        .tab-pane.active {
            display: block;
        }

        /* Cartes d'information */
        .info-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 28px;
            box-shadow: var(--card-shadow);
            margin-bottom: 24px;
            transition: var(--transition);
            border-left: 5px solid var(--primary-color);
            position: relative;
            overflow: hidden;
        }

        .info-card::before {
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

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--card-shadow-hover);
        }

        .info-card:hover::before {
            transform: scaleX(1);
        }

        .info-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .info-card-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--secondary-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }

        /* Styles pour les données en lecture seule */
        .data-group {
            margin-bottom: 24px;
        }

        .data-label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--secondary-color);
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1rem;
        }

        .data-label i {
            color: var(--primary-color);
            width: 20px;
        }

        .data-value {
            display: block;
            padding: 14px 16px;
            border: 2px solid var(--border-color);
            border-radius: var(--border-radius);
            font-size: 1rem;
            background-color: #f8fafc;
            color: var(--text-color);
            word-break: break-word;
        }

        .data-value-array {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .data-tag {
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary-color) 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* Badges et indicateurs */
        .status-indicator {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            padding: 8px 16px;
            border-radius: 20px;
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #065f46;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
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

        /* Section Récapitulatif */
        .recap-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }

        .recap-item {
            background: #f8fafc;
            border-radius: var(--border-radius);
            padding: 24px;
            text-align: center;
            border-left: 4px solid var(--primary-color);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .recap-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .recap-icon {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 16px;
        }

        .recap-label {
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .recap-value {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--primary-color);
        }

        /* Historique */
        .timeline {
            position: relative;
            padding: 20px 0;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 20px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(180deg, var(--primary-color), var(--accent-color));
        }

        .timeline-item {
            position: relative;
            padding-left: 50px;
            margin-bottom: 24px;
        }

        .timeline-dot {
            position: absolute;
            left: 12px;
            top: 5px;
            width: 20px;
            height: 20px;
            background: var(--primary-color);
            border-radius: 50%;
            border: 4px solid white;
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.3);
        }

        .timeline-content {
            background: white;
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            border-left: 4px solid var(--primary-color);
        }

        .timeline-date {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .timeline-action {
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--text-color);
        }

        .timeline-user {
            color: var(--text-light);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Images */
        .image-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 16px;
            margin-top: 20px;
        }

        .image-item {
            position: relative;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
        }

        .image-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--card-shadow-hover);
        }

        .image-item img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            display: block;
        }

        .image-caption {
            padding: 12px;
            background: white;
            font-size: 0.9rem;
            color: var(--text-color);
        }

        /* Boutons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 24px;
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

        /* Animations */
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

        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                padding: 0;
            }
            .header-content {
                flex-direction: column;
            }
            .header-title,
            .survey-info {
                width: 100%;
            }
            .tabs-header {
                flex-direction: column;
            }
            .tab-button {
                padding: 16px 24px;
            }
            .tab-content {
                padding: 24px;
            }
            .info-grid {
                grid-template-columns: 1fr;
            }
            .recap-grid {
                grid-template-columns: 1fr;
            }
            .image-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .tab-content {
                padding: 20px;
            }
            .main-title {
                font-size: 1.6rem;
            }
            .image-grid {
                grid-template-columns: 1fr;
            }
            .breadcrumb {
                padding: 12px 16px;
                font-size: 0.8rem;
            }
            .header-content {
                padding: 0 16px;
            }
            .info-card {
                padding: 20px;
            }
        }

        /* Utilitaires */
        .text-center { text-align: center; }
        .mb-4 { margin-bottom: 24px; }
        .mt-4 { margin-top: 24px; }
        .p-4 { padding: 24px; }
        .flex { display: flex; }
        .flex-col { flex-direction: column; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-4 { gap: 16px; }
    </style>
</head>

<body>
    <!-- Barre de navigation -->
    <div class="breadcrumb">
        <a href="{{ route('home') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a> &gt;
        <a href="{{ route('enquetes.index') }}"><i class="fas fa-list"></i> Enquêtes</a> &gt;
        <strong><i class="fas fa-eye"></i> Consultation : {{ $enquete->etablissement->nom ?? 'Enquête' }}</strong>
    </div>

    <!-- En-tête principal -->
    <header class="main-header">
        <div class="header-content">
            <div class="header-title">
                <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 12px;">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo SENUM Survey" class="header-logo" style="width: 60px; height: 60px; border-radius: 12px; border: 3px solid rgba(255, 255, 255, 0.2);">
                    <div>
                        <h1 class="main-title">
                            <i class="fas fa-eye"></i> VISUALISATION D'ENQUÊTE
                            <span class="status-indicator status-{{ $enquete->statut }}">
                                <i class="fas fa-{{ $enquete->statut == 'brouillon' ? 'edit' : ($enquete->statut == 'en_cours' ? 'clock' : ($enquete->statut == 'valide' ? 'check-circle' : 'times-circle')) }}"></i>
                                {{ $enquete->statut == 'brouillon' ? 'Brouillon' : ($enquete->statut == 'en_cours' ? 'En cours' : ($enquete->statut == 'valide' ? 'Validée' : 'Rejetée')) }}
                            </span>
                        </h1>
                        <p class="subtitle">
                            <i class="fas fa-project-diagram"></i> SENUM Survey - Système d'Information Géographique
                        </p>
                    </div>
                </div>
            </div>
            <div class="survey-info">
                <div class="survey-meta">
                    <div class="survey-meta-item">
                        <span class="meta-label"><i class="far fa-calendar"></i> Date:</span>
                        <span class="meta-value">{{ $enquete->date_creation->format('d/m/Y') }}</span>
                    </div>
                    <div class="survey-meta-item">
                        <span class="meta-label"><i class="fas fa-map-marker-alt"></i> Localisation:</span>
                        <span class="meta-value">{{ $enquete->etablissement->ville ?? 'Non spécifiée' }}</span>
                    </div>
                    <div class="survey-meta-item">
                        <span class="meta-label"><i class="fas fa-hashtag"></i> Référence:</span>
                        <span class="meta-value">{{ $enquete->numero ?? 'N/A' }}</span>
                    </div>
                </div>
                <div class="enumerator-info">
                    <i class="fas fa-user-check"></i> Enquêteur : 
                    <strong>{{ $enquete->agent->nom ?? 'N/A' }} {{ $enquete->agent->prenom ?? '' }}</strong>
                    @if($enquete->agent && $enquete->agent->matricule)
                        (Matricule: {{ $enquete->agent->matricule }})
                    @endif
                </div>
            </div>
        </div>
    </header>

    <!-- Contenu principal -->
    <div class="survey-container">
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

        <!-- Onglets -->
        <div class="tabs-container">
            <div class="tabs-header">
                <button class="tab-button active" data-tab="overview">
                    <i class="fas fa-chart-pie"></i> Vue d'ensemble
                </button>
                <button class="tab-button" data-tab="general">
                    <i class="fas fa-info-circle"></i> Informations
                </button>
                @if($enquete->images && $enquete->images->count() > 0)
                <button class="tab-button" data-tab="images">
                    <i class="fas fa-images"></i> Images ({{ $enquete->images->count() }})
                </button>
                @endif
                <button class="tab-button" data-tab="history">
                    <i class="fas fa-history"></i> Historique
                </button>
                <button class="tab-button" data-tab="stats">
                    <i class="fas fa-chart-bar"></i> Statistiques
                </button>
            </div>

            <div class="tab-content">
                <!-- Onglet 1: Vue d'ensemble -->
                <div class="tab-pane active" id="overview">
                    <div class="info-card">
                        <h2 class="info-card-title mb-4">
                            <i class="fas fa-clipboard-check"></i> Récapitulatif de l'enquête
                        </h2>

                        <div class="recap-grid">
                            <div class="recap-item">
                                <div class="recap-icon">
                                    <i class="fas fa-building"></i>
                                </div>
                                <div class="recap-label">Établissement</div>
                                <div class="recap-value">{{ $enquete->etablissement->nom ?? 'N/A' }}</div>
                                @if($enquete->etablissement->code)
                                    <div style="color: var(--text-light); font-size: 0.9rem; margin-top: 5px;">
                                        Code: {{ $enquete->etablissement->code }}
                                    </div>
                                @endif
                            </div>

                            <div class="recap-item">
                                <div class="recap-icon">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                                <div class="recap-label">Agent enquêteur</div>
                                <div class="recap-value">{{ $enquete->agent->nom ?? 'N/A' }} {{ $enquete->agent->prenom ?? '' }}</div>
                                @if($enquete->agent && $enquete->agent->matricule)
                                    <div style="color: var(--text-light); font-size: 0.9rem; margin-top: 5px;">
                                        {{ $enquete->agent->matricule }}
                                    </div>
                                @endif
                            </div>

                            <div class="recap-item">
                                <div class="recap-icon">
                                    <i class="far fa-calendar-alt"></i>
                                </div>
                                <div class="recap-label">Date de création</div>
                                <div class="recap-value">{{ $enquete->date_creation->format('d/m/Y') }}</div>
                            </div>

                            <div class="recap-item">
                                <div class="recap-icon">
                                    <i class="fas fa-percentage"></i>
                                </div>
                                <div class="recap-label">Complétion</div>
                                <div class="recap-value">{{ $statistics['completion'] ?? 0 }}%</div>
                            </div>
                        </div>

                        <div class="info-grid mt-4">
                            <div class="data-group">
                                <label class="data-label">
                                    <i class="fas fa-map-marker-alt"></i> Adresse
                                </label>
                                <div class="data-value">{{ $enquete->etablissement->adresse ?? 'Non spécifiée' }}</div>
                            </div>

                            <div class="data-group">
                                <label class="data-label">
                                    <i class="fas fa-phone"></i> Téléphone
                                </label>
                                <div class="data-value">{{ $enquete->etablissement->telephone ?? 'Non spécifié' }}</div>
                            </div>

                            <div class="data-group">
                                <label class="data-label">
                                    <i class="fas fa-check-circle"></i> Statut
                                </label>
                                <div class="data-value">
                                    <span class="status-indicator status-{{ $enquete->statut }}">
                                        {{ $enquete->getStatutLabelAttribute() }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        @if($enquete->informationsGenerales && $enquete->informationsGenerales->lien_google_maps)
                        <div class="data-group mt-4">
                            <label class="data-label">
                                <i class="fas fa-map-marked-alt"></i> Localisation GPS
                            </label>
                            <div class="data-value">
                                <a href="{{ $enquete->informationsGenerales->lien_google_maps }}" target="_blank" class="btn btn-outline btn-sm">
                                    <i class="fas fa-external-link-alt"></i> Voir sur Google Maps
                                </a>
                                @if($enquete->informationsGenerales->latitude && $enquete->informationsGenerales->longitude)
                                <div style="margin-top: 8px; font-size: 0.9rem; color: var(--text-light);">
                                    Coordonnées: {{ $enquete->informationsGenerales->latitude }}, {{ $enquete->informationsGenerales->longitude }}
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Statistiques rapides -->
                    <div class="info-card">
                        <h2 class="info-card-title mb-4">
                            <i class="fas fa-chart-line"></i> Statistiques rapides
                        </h2>
                        <div class="info-grid">
                            <div class="data-group">
                                <label class="data-label">
                                    <i class="fas fa-images"></i> Nombre d'images
                                </label>
                                <div class="data-value">{{ $statistics['images_count'] ?? 0 }}</div>
                            </div>

                            <div class="data-group">
                                <label class="data-label">
                                    <i class="fas fa-clipboard-list"></i> Sections complétées
                                </label>
                                <div class="data-value">{{ count($statistics['sections_completed'] ?? []) }}/{{ count($statistics['sections_completed'] ?? []) + count($statistics['sections_missing'] ?? []) }}</div>
                            </div>

                            <div class="data-group">
                                <label class="data-label">
                                    <i class="fas fa-calendar-alt"></i> Créée il y a
                                </label>
                                <div class="data-value">{{ $statistics['days_since_creation'] ?? 0 }} jours</div>
                            </div>

                            <div class="data-group">
                                <label class="data-label">
                                    <i class="fas fa-shopping-cart"></i> Inventaire
                                </label>
                                <div class="data-value">
                                    @if($statistics['has_inventaire'] ?? false)
                                        <span style="color: var(--success-color);"><i class="fas fa-check-circle"></i> Complet</span>
                                    @else
                                        <span style="color: var(--warning-color);"><i class="fas fa-exclamation-circle"></i> Manquant</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Onglet 2: Informations détaillées -->
                <div class="tab-pane" id="general">
                    @if($enquete->informationsGenerales)
                    <div class="info-card">
                        <h2 class="info-card-title mb-4">
                            <i class="fas fa-info-circle"></i> 2.1. Informations Générales
                        </h2>
                        <div class="info-grid">
                            <div class="data-group">
                                <label class="data-label">
                                    <i class="fas fa-user-tie"></i> Nom du directeur
                                </label>
                                <div class="data-value">{{ $enquete->informationsGenerales->nom_directeur ?? 'Non renseigné' }}</div>
                            </div>

                            <div class="data-group">
                                <label class="data-label">
                                    <i class="fas fa-phone"></i> Téléphone du directeur
                                </label>
                                <div class="data-value">{{ $enquete->informationsGenerales->telephone_directeur ?? 'Non renseigné' }}</div>
                            </div>

                            <div class="data-group">
                                <label class="data-label">
                                    <i class="fas fa-envelope"></i> Email
                                </label>
                                <div class="data-value">{{ $enquete->informationsGenerales->email ?? 'Non renseigné' }}</div>
                            </div>

                            <div class="data-group">
                                <label class="data-label">
                                    <i class="fas fa-user-check"></i> Interlocuteur est le directeur
                                </label>
                                <div class="data-value">
                                    @if($enquete->informationsGenerales->interlocuteur_directeur == 1)
                                        <span style="color: var(--success-color);"><i class="fas fa-check"></i> Oui</span>
                                    @else
                                        <span style="color: var(--danger-color);"><i class="fas fa-times"></i> Non</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if($enquete->informationsGenerales->observations)
                        <div class="data-group mt-4">
                            <label class="data-label">
                                <i class="fas fa-binoculars"></i> Observations
                            </label>
                            <div class="data-value">{{ $enquete->informationsGenerales->observations }}</div>
                        </div>
                        @endif
                    </div>
                    @endif

                    @if($enquete->connectivite)
                    <div class="info-card">
                        <h2 class="info-card-title mb-4">
                            <i class="fas fa-wifi"></i> 2.2. Connectivité
                        </h2>
                        <div class="info-grid">
                            <div class="data-group">
                                <label class="data-label">
                                    <i class="fas fa-user-cog"></i> Responsable du site
                                </label>
                                <div class="data-value">{{ $enquete->connectivite->responsable_site ?? 'Non renseigné' }}</div>
                            </div>

                            <div class="data-group">
                                <label class="data-label">
                                    <i class="fas fa-user-tie"></i> Correspondant technique
                                </label>
                                <div class="data-value">{{ $enquete->connectivite->correspondant_technique ?? 'Non renseigné' }}</div>
                            </div>

                            <div class="data-group">
                                <label class="data-label">
                                    <i class="fas fa-network-wired"></i> Connexion Internet disponible
                                </label>
                                <div class="data-value">
                                    @if($enquete->connectivite->connexion_internet == 1)
                                        <span style="color: var(--success-color);"><i class="fas fa-check"></i> Oui</span>
                                    @else
                                        <span style="color: var(--danger-color);"><i class="fas fa-times"></i> Non</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if($enquete->connectivite->observations)
                        <div class="data-group mt-4">
                            <label class="data-label">
                                <i class="fas fa-binoculars"></i> Observations
                            </label>
                            <div class="data-value">{{ $enquete->connectivite->observations }}</div>
                        </div>
                        @endif
                    </div>
                    @endif

                    @if($enquete->caracteristiquesBatiment)
                    <div class="info-card">
                        <h2 class="info-card-title mb-4">
                            <i class="fas fa-building"></i> 2.3. Caractéristiques du Bâtiment
                        </h2>
                        <div class="info-grid">
                            <div class="data-group">
                                <label class="data-label">
                                    <i class="fas fa-layer-group"></i> Nombre d'étages
                                </label>
                                <div class="data-value">{{ $enquete->caracteristiquesBatiment->nombre_etages ?? 'Non renseigné' }}</div>
                            </div>

                            <div class="data-group">
                                <label class="data-label">
                                    <i class="fas fa-door-open"></i> Pièces par étage
                                </label>
                                <div class="data-value">{{ $enquete->caracteristiquesBatiment->nombre_pieces_par_etage ?? 'Non renseigné' }}</div>
                            </div>

                            <div class="data-group">
                                <label class="data-label">
                                    <i class="fas fa-cube"></i> Type de structure
                                </label>
                                <div class="data-value">{{ ucfirst($enquete->caracteristiquesBatiment->type_structure ?? 'Non renseigné') }}</div>
                            </div>

                            <div class="data-group">
                                <label class="data-label">
                                    <i class="fas fa-vector-square"></i> Faux plafonds
                                </label>
                                <div class="data-value">
                                    @if($enquete->caracteristiquesBatiment->faux_plafonds == 1)
                                        <span style="color: var(--success-color);"><i class="fas fa-check"></i> Oui</span>
                                    @else
                                        <span style="color: var(--danger-color);"><i class="fas fa-times"></i> Non</span>
                                    @endif
                                </div>
                            </div>

                            <div class="data-group">
                                <label class="data-label">
                                    <i class="fas fa-ruler-combined"></i> Surface totale
                                </label>
                                <div class="data-value">{{ $enquete->caracteristiquesBatiment->surface_totale ?? 'Non renseigné' }} m²</div>
                            </div>

                            <div class="data-group">
                                <label class="data-label">
                                    <i class="fas fa-tools"></i> Gaines techniques
                                </label>
                                <div class="data-value">
                                    @if($enquete->caracteristiquesBatiment->gaines_techniques == 1)
                                        <span style="color: var(--success-color);"><i class="fas fa-check"></i> Oui</span>
                                    @else
                                        <span style="color: var(--danger-color);"><i class="fas fa-times"></i> Non</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if($enquete->caracteristiquesBatiment->observations)
                        <div class="data-group mt-4">
                            <label class="data-label">
                                <i class="fas fa-binoculars"></i> Observations
                            </label>
                            <div class="data-value">{{ $enquete->caracteristiquesBatiment->observations }}</div>
                        </div>
                        @endif
                    </div>
                    @endif

                    <!-- Ajouter d'autres sections ici selon vos besoins -->
                </div>

                <!-- Onglet 3: Images -->
                @if($enquete->images && $enquete->images->count() > 0)
                <div class="tab-pane" id="images">
                    <div class="info-card">
                        <h2 class="info-card-title mb-4">
                            <i class="fas fa-images"></i> Galerie d'images ({{ $enquete->images->count() }})
                        </h2>
                        <div class="image-grid">
    @foreach($enquete->images as $image)
    <div class="image-item">
        @if(!is_null($image->chemin) && Storage::exists($image->chemin))
        <img src="{{ Storage::url($image->chemin) }}" alt="{{ $image->description ?? 'Image enquête' }}" 
             onclick="openImageModal('{{ Storage::url($image->chemin) }}', '{{ $image->description ?? '' }}')">
        @else
        <div style="height: 180px; background: #f8fafc; display: flex; align-items: center; justify-content: center;">
            <i class="fas fa-image" style="font-size: 3rem; color: var(--text-light);"></i>
        </div>
        @endif
        <div class="image-caption">
            <div style="font-weight: 600;">{{ ucfirst(str_replace('_', ' ', $image->categorie)) }}</div>
            @if($image->description)
            <div style="margin-top: 4px; font-size: 0.85rem; color: var(--text-light);">
                {{ Str::limit($image->description, 50) }}
            </div>
            @endif
        </div>
    </div>
    @endforeach
</div>
                    </div>
                </div>
                @endif

                <!-- Onglet 4: Historique -->
                <div class="tab-pane" id="history">
                    <div class="info-card">
                        <h2 class="info-card-title mb-4">
                            <i class="fas fa-history"></i> Historique des modifications
                        </h2>
                        
                        @if($historiqueFormate && count($historiqueFormate) > 0)
                        <div class="timeline">
                            @foreach($historiqueFormate as $event)
                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <div class="timeline-date">
                                        <i class="far fa-calendar"></i> {{ $event['date'] }} à {{ $event['time'] }}
                                    </div>
                                    <div class="timeline-action">{{ $event['action'] }}</div>
                                    @if($event['user'])
                                    <div class="timeline-user">
                                        <i class="fas fa-user"></i> {{ $event['user'] }}
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="text-center p-4">
                            <i class="fas fa-history" style="font-size: 3rem; color: var(--text-light); margin-bottom: 16px;"></i>
                            <div style="color: var(--text-light);">Aucun historique disponible</div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Onglet 5: Statistiques -->
                <div class="tab-pane" id="stats">
                    <div class="info-card">
                        <h2 class="info-card-title mb-4">
                            <i class="fas fa-chart-bar"></i> Analyse détaillée
                        </h2>

                        <div class="recap-grid">
                            <div class="recap-item">
                                <div class="recap-icon">
                                    <i class="fas fa-percentage"></i>
                                </div>
                                <div class="recap-label">Complétion totale</div>
                                <div class="recap-value">{{ $statistics['completion'] ?? 0 }}%</div>
                            </div>

                            <div class="recap-item">
                                <div class="recap-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="recap-label">Sections complétées</div>
                                <div class="recap-value">{{ count($statistics['sections_completed'] ?? []) }}</div>
                            </div>

                            <div class="recap-item">
                                <div class="recap-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="recap-label">Sections manquantes</div>
                                <div class="recap-value">{{ count($statistics['sections_missing'] ?? []) }}</div>
                            </div>

                            <div class="recap-item">
                                <div class="recap-icon">
                                    <i class="fas fa-calendar"></i>
                                </div>
                                <div class="recap-label">Âge de l'enquête</div>
                                <div class="recap-value">{{ $statistics['days_since_creation'] ?? 0 }} jours</div>
                            </div>
                        </div>

                        @if($statistics['sections_completed'] ?? false)
                        <div class="data-group mt-4">
                            <label class="data-label">
                                <i class="fas fa-check-square"></i> Sections complétées
                            </label>
                            <div class="data-value data-value-array">
                                @foreach($statistics['sections_completed'] as $section)
                                <span class="data-tag">{{ ucfirst(str_replace('_', ' ', $section)) }}</span>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        @if($statistics['sections_missing'] ?? false)
                        <div class="data-group mt-4">
                            <label class="data-label">
                                <i class="fas fa-exclamation-triangle"></i> Sections manquantes
                            </label>
                            <div class="data-value data-value-array">
                                @foreach($statistics['sections_missing'] as $section)
                                <span class="data-tag" style="background: linear-gradient(135deg, #fef3c7, #fde68a); color: #92400e;">
                                    {{ ucfirst(str_replace('_', ' ', $section)) }}
                                </span>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-between items-center mt-8">
            <div>
                <a href="{{ route('enquetes.index') }}" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> Retour à la liste
                </a>
            </div>
            <div class="flex gap-4">
                @can('update', $enquete)
                    @if(!$enquete->isValidated() && !$enquete->isRejected())
                    <a href="{{ route('enquetes.edit', $enquete) }}" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Modifier l'enquête
                    </a>
                    @endif
                @endcan
                
                @can('export', $enquete)
                <div class="dropdown" style="position: relative; display: inline-block;">
                    <button class="btn btn-accent" onclick="toggleExportMenu()">
                        <i class="fas fa-download"></i> Exporter
                    </button>
                    <div id="exportMenu" class="dropdown-menu" style="display: none; position: absolute; right: 0; top: 100%; background: white; border: 1px solid var(--border-color); border-radius: var(--border-radius); box-shadow: var(--card-shadow); z-index: 1000; min-width: 150px;">
                        <a href="{{ route('enquetes.export.excel', $enquete) }}" class="dropdown-item">
                            <i class="fas fa-file-excel"></i> Excel
                        </a>
                        <a href="{{ route('enquetes.export.pdf', $enquete) }}" class="dropdown-item">
                            <i class="fas fa-file-pdf"></i> PDF
                        </a>
                    </div>
                </div>
                @endcan
            </div>
        </div>
    </div>

    <!-- Modal pour les images -->
    <div id="imageModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.9); z-index: 2000; align-items: center; justify-content: center;">
        <div style="position: relative; max-width: 90%; max-height: 90%;">
            <button onclick="closeImageModal()" style="position: absolute; top: -40px; right: 0; background: none; border: none; color: white; font-size: 2rem; cursor: pointer;">
                <i class="fas fa-times"></i>
            </button>
            <img id="modalImage" src="" alt="" style="max-width: 100%; max-height: 80vh; border-radius: var(--border-radius);">
            <div id="modalCaption" style="color: white; text-align: center; margin-top: 10px;"></div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Gestion des onglets
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('.tab-button');
            const tabPanes = document.querySelectorAll('.tab-pane');

            tabButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const tabId = this.getAttribute('data-tab');
                    
                    // Retirer la classe active de tous les boutons et panneaux
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    tabPanes.forEach(pane => pane.classList.remove('active'));
                    
                    // Ajouter la classe active au bouton cliqué et au panneau correspondant
                    this.classList.add('active');
                    document.getElementById(tabId).classList.add('active');
                });
            });

            // Gestion du menu d'export
            window.toggleExportMenu = function() {
                const menu = document.getElementById('exportMenu');
                menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
            };

            // Fermer le menu d'export en cliquant ailleurs
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.dropdown')) {
                    document.getElementById('exportMenu').style.display = 'none';
                }
            });
        });

        // Gestion de la modal d'images
        function openImageModal(src, caption) {
            const modal = document.getElementById('imageModal');
            const modalImage = document.getElementById('modalImage');
            const modalCaption = document.getElementById('modalCaption');
            
            modalImage.src = src;
            modalCaption.textContent = caption || '';
            modal.style.display = 'flex';
            
            // Empêcher le défilement de la page
            document.body.style.overflow = 'hidden';
        }

        function closeImageModal() {
            const modal = document.getElementById('imageModal');
            modal.style.display = 'none';
            
            // Restaurer le défilement de la page
            document.body.style.overflow = 'auto';
        }

        // Fermer la modal en cliquant sur le fond
        document.getElementById('imageModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeImageModal();
            }
        });

        // Fermer la modal avec la touche Échap
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeImageModal();
            }
        });
    </script>
</body>
</html>