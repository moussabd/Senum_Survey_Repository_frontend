<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gestion des Utilisateurs - SENUM Survey</title>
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

        /* Styles spécifiques aux utilisateurs */
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-color), var(--primary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            color: white;
            font-weight: 600;
            flex-shrink: 0;
        }

        .user-avatar-sm {
            width: 32px;
            height: 32px;
            font-size: 0.9rem;
        }

        .user-avatar-lg {
            width: 60px;
            height: 60px;
            font-size: 1.4rem;
        }

        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .role-badge-admin {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(239, 68, 68, 0.1));
            color: #dc2626;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .role-badge-agent {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(16, 185, 129, 0.1));
            color: #059669;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-active {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(16, 185, 129, 0.1));
            color: #059669;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .status-inactive {
            background: linear-gradient(135deg, rgba(148, 163, 184, 0.15), rgba(148, 163, 184, 0.1));
            color: #64748b;
            border: 1px solid rgba(148, 163, 184, 0.3);
        }

        .status-suspended {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(239, 68, 68, 0.1));
            color: #dc2626;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .status-pending {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.15), rgba(245, 158, 11, 0.1));
            color: #d97706;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }

        /* Card pour invitation */
        .invitation-card {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border: 2px dashed #bae6fd;
            border-radius: var(--border-radius);
            padding: 24px;
            text-align: center;
            margin-bottom: 24px;
            transition: var(--transition);
        }

        .invitation-card:hover {
            background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
            transform: translateY(-2px);
        }

        /* Bulk actions */
        .bulk-actions-container {
            background: white;
            border-radius: var(--border-radius);
            padding: 20px;
            box-shadow: var(--card-shadow);
            margin-bottom: 24px;
            display: none;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .bulk-actions-container.active {
            display: flex;
            animation: fadeIn 0.3s ease;
        }

        .user-selection-count {
            font-weight: 600;
            color: var(--primary-color);
            background: #eff6ff;
            padding: 6px 12px;
            border-radius: 20px;
        }

        /* Stats cards spécifiques */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 24px;
            box-shadow: var(--card-shadow);
            text-align: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--card-shadow-hover);
        }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 16px;
            color: var(--primary-color);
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

        /* Filtres améliorés */
        .filters-bar {
            background: white;
            border-radius: var(--border-radius);
            padding: 20px;
            box-shadow: var(--card-shadow);
            margin-bottom: 24px;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            align-items: flex-end;
        }

        .filter-group {
            flex: 1;
            min-width: 200px;
        }

        .filter-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 8px;
            display: block;
        }

        .filter-select {
            width: 100%;
            padding: 10px 14px;
            border: 2px solid var(--border-color);
            border-radius: var(--border-radius);
            font-size: 0.9rem;
            background-color: white;
            transition: var(--transition);
            font-family: inherit;
        }

        .filter-select:focus {
            outline: none;
            border-color: var(--primary-color);
        }

        /* Users table */
        .users-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 0.95rem;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .users-table th,
        .users-table td {
            border: none;
            padding: 16px 20px;
            text-align: left;
            vertical-align: middle;
        }

        .users-table th {
            background: linear-gradient(135deg, var(--header-bg) 0%, var(--header-light) 100%);
            color: white;
            font-weight: 600;
            text-align: left;
            position: relative;
            font-size: 0.9rem;
        }

        .users-table th:after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: var(--accent-color);
        }

        .users-table tr {
            transition: var(--transition);
        }

        .users-table tr:hover {
            background-color: #f1f5f9;
            transform: translateY(-1px);
        }

        .users-table tr:nth-child(even) {
            background-color: #f8fafc;
        }

        /* Action buttons */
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

        /* Dropdown */
        .dropdown {
            position: relative;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            display: none;
            z-index: 1000;
            min-width: 150px;
        }

        .dropdown-item {
            padding: 8px 12px;
            display: block;
            color: var(--text-color);
            text-decoration: none;
            border-bottom: 1px solid var(--border-color);
            transition: var(--transition);
        }

        .dropdown-item:hover {
            background: #f8fafc;
        }

        .dropdown-item:last-child {
            border-bottom: none;
        }

        /* Section header */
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

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid var(--border-color);
        }

        .page-list {
            display: flex;
            gap: 6px;
            list-style: none;
            padding: 0;
            margin: 0;
            align-items: center;
        }

        .page-item {
            display: flex;
        }

        .page-link {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 40px;
            height: 40px;
            padding: 8px 12px;
            border: 2px solid var(--border-color);
            border-radius: var(--border-radius);
            color: var(--text-color);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .page-item.active .page-link {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            border-color: var(--primary-color);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        /* Responsive */
        @media (max-width: 768px) {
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
            
            .filter-group {
                min-width: 100%;
            }
            
            .users-table {
                display: block;
                overflow-x: auto;
            }
            
            .action-buttons {
                justify-content: center;
            }
            
            .bulk-actions-container {
                flex-direction: column;
                align-items: stretch;
            }
        }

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

        .fade-in {
            animation: fadeIn 0.3s ease;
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
        <a href="{{ route('admin.dashboard') }}"><i class="fas fa-shield-alt"></i> Administration</a> &gt;
        <strong><i class="fas fa-users"></i> Utilisateurs</strong>
    </div>

    <!-- Header -->
    <header class="main-header">
        <div class="header-content">
            <div class="header-brand">
                <img src="{{ asset('images/logo.png') }}" alt="Logo SENUM Survey" class="header-logo">
                <div class="header-title">
                    <h1 class="main-title">
                        <i class="fas fa-users-cog"></i> Gestion des Utilisateurs
                    </h1>
                    <p class="subtitle">
                        <i class="fas fa-user-shield"></i> Administration complète des comptes utilisateurs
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

    <!-- Main Content -->
    <main class="main-content">
        <div class="dashboard-container">
            <!-- Alerts -->
            @if(session('success'))
                <div class="alert alert-success fade-in">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error fade-in">
                    <i class="fas fa-times-circle"></i>
                    {{ session('error') }}
                </div>
            @endif

            <!-- Quick Stats -->
            <div class="stats-grid fade-in">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-value">{{ $stats['total'] ?? 0 }}</div>
                    <div class="stat-label">Utilisateurs Total</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div class="stat-value">{{ $stats['admins'] ?? 0 }}</div>
                    <div class="stat-label">Administrateurs</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div class="stat-value">{{ $stats['agents'] ?? 0 }}</div>
                    <div class="stat-label">Agents Terrain</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div class="stat-value">{{ $pendingInvitations ?? 0 }}</div>
                    <div class="stat-label">Invitations en attente</div>
                </div>
            </div>

            <!-- User Management Section -->
            <section class="surveys-section fade-in">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="fas fa-users"></i> Liste des Utilisateurs
                    </h2>
                    <div class="section-actions">
                        <button class="btn btn-primary" onclick="toggleBulkActions()">
                            <i class="fas fa-layer-group"></i> Actions en masse
                        </button>
                        <button class="btn btn-accent" onclick="openInviteModal()">
                            <i class="fas fa-envelope"></i> Inviter des utilisateurs
                        </button>
                        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Nouvel utilisateur
                        </a>
                        <button class="btn btn-outline" onclick="toggleFilters()">
                            <i class="fas fa-filter"></i> Filtres
                        </button>
                        <a href="{{ route('admin.users.export') }}" class="btn btn-outline">
                            <i class="fas fa-download"></i> Exporter
                        </a>
                    </div>
                </div>

                <!-- Bulk Actions -->
                <div class="bulk-actions-container" id="bulkActions">
                    <div class="user-selection-count" id="selectedCount">0 sélectionné(s)</div>
                    <select class="filter-select" id="bulkActionSelect" style="min-width: 180px;">
                        <option value="">Action...</option>
                        <option value="activate">Activer</option>
                        <option value="deactivate">Désactiver</option>
                        <option value="suspend">Suspendre</option>
                        <option value="assign_role">Assigner rôle</option>
                        <option value="delete">Supprimer</option>
                    </select>
                    <select class="filter-select" id="bulkRoleSelect" style="min-width: 180px; display: none;">
                        <option value="">Sélectionner rôle</option>
                        <option value="admin">Administrateur</option>
                        <option value="agent">Agent</option>
                    </select>
                    <button class="btn btn-primary btn-sm" onclick="executeBulkAction()">
                        <i class="fas fa-play"></i> Exécuter
                    </button>
                    <button class="btn btn-outline btn-sm" onclick="clearSelection()">
                        <i class="fas fa-times"></i> Annuler
                    </button>
                </div>

                <!-- Filters -->
                <form method="GET" action="{{ route('admin.users.index') }}" id="filtersForm">
                    <div class="filters-bar" id="filtersBar" style="display: none;">
                        <div class="filter-group">
                            <label class="filter-label">Recherche</label>
                            <div style="position: relative;">
                                <i class="fas fa-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-light);"></i>
                                <input type="text" class="filter-select" name="search" value="{{ request('search') }}" placeholder="Nom, email, matricule..." style="padding-left: 40px;">
                            </div>
                        </div>

                        <div class="filter-group">
                            <label class="filter-label">Rôle</label>
                            <select class="filter-select" name="role">
                                <option value="">Tous les rôles</option>
                                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administrateur</option>
                                <option value="agent" {{ request('role') == 'agent' ? 'selected' : '' }}>Agent</option>
                            </select>
                        </div>

                        <div class="filter-group">
                            <label class="filter-label">Statut</label>
                            <select class="filter-select" name="status">
                                <option value="">Tous les statuts</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actif</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactif</option>
                                <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspendu</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                            </select>
                        </div>

                        <div class="filter-group">
                            <label class="filter-label">Actions</label>
                            <div style="display: flex; gap: 8px;">
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="fas fa-search"></i> Appliquer
                                </button>
                                <a href="{{ route('admin.users.index') }}" class="btn btn-outline btn-sm">
                                    <i class="fas fa-redo"></i> Réinitialiser
                                </a>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Users Table -->
                <div class="table-responsive">
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th width="40">
                                    <input type="checkbox" id="selectAll">
                                </th>
                                <th>Utilisateur</th>
                                <th>Contact</th>
                                <th>Rôle</th>
                                <th>Statut</th>
                                <th>Enquêtes</th>
                                <th>Date d'inscription</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                            @php
                                $userInitials = strtoupper(substr($user->prenom, 0, 1) . substr($user->nom, 0, 1));
                                $statusColors = [
                                    'active' => 'status-active',
                                    'inactive' => 'status-inactive',
                                    'suspended' => 'status-suspended',
                                    'pending' => 'status-pending',
                                    'deleted' => 'status-suspended'
                                ];
                                $statusLabels = [
                                    'active' => 'Actif',
                                    'inactive' => 'Inactif',
                                    'suspended' => 'Suspendu',
                                    'pending' => 'En attente',
                                    'deleted' => 'Supprimé'
                                ];
                            @endphp
                            <tr>
                                <td>
                                    <input type="checkbox" class="user-checkbox" value="{{ $user->id }}" {{ $user->id == $currentUser->id ? 'disabled' : '' }}>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div class="user-avatar user-avatar-sm">
                                            {{ $userInitials }}
                                        </div>
                                        <div>
                                            <div style="font-weight: 600; color: var(--text-color);">
                                                {{ $user->prenom }} {{ $user->nom }}
                                            </div>
                                            @if($user->matricule)
                                            <div style="font-size: 0.85rem; color: var(--text-light);">
                                                {{ $user->matricule }}
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight: 500;">{{ $user->email }}</div>
                                    @if($user->telephone)
                                    <div style="font-size: 0.85rem; color: var(--text-light);">{{ $user->telephone }}</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="role-badge {{ $user->isAdmin() ? 'role-badge-admin' : 'role-badge-agent' }}">
                                        <i class="fas {{ $user->isAdmin() ? 'fa-shield-alt' : 'fa-user-tie' }}"></i>
                                        {{ $user->isAdmin() ? 'Administrateur' : 'Agent' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge {{ $statusColors[$user->status ?? 'active'] }}">
                                        <i class="fas fa-circle" style="font-size: 0.6rem;"></i>
                                        {{ $statusLabels[$user->status ?? 'active'] }}
                                    </span>
                                </td>
                                <td>
                                    <div style="text-align: center;">
                                        <div style="font-weight: 700; color: var(--primary-color); font-size: 1.1rem;">
                                            {{ $user->enquetes_count ?? 0 }}
                                        </div>
                                        <div style="font-size: 0.8rem; color: var(--text-light);">
                                            enquêtes
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    {{ $user->created_at->format('d/m/Y') }}
                                    <div style="font-size: 0.85rem; color: var(--text-light);">
                                        {{ $user->created_at->format('H:i') }}
                                    </div>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline btn-sm btn-icon" title="Voir">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline btn-sm btn-icon" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <div class="dropdown">
                                            <button class="btn btn-outline btn-sm btn-icon" onclick="toggleDropdown(this)">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                @if($user->id != $currentUser->id)
                                                    @if($user->status != 'active')
                                                        <a href="#" class="dropdown-item" onclick="updateUserStatus('{{ $user->id }}', 'active')">
                                                            <i class="fas fa-check-circle"></i> Activer
                                                        </a>
                                                    @endif
                                                    @if($user->status != 'inactive')
                                                        <a href="#" class="dropdown-item" onclick="updateUserStatus('{{ $user->id }}', 'inactive')">
                                                            <i class="fas fa-pause-circle"></i> Désactiver
                                                        </a>
                                                    @endif
                                                    @if($user->status != 'suspended')
                                                        <a href="#" class="dropdown-item" onclick="updateUserStatus('{{ $user->id }}', 'suspended')">
                                                            <i class="fas fa-ban"></i> Suspendre
                                                        </a>
                                                    @endif
                                                    <a href="#" class="dropdown-item" onclick="resetPassword('{{ $user->id }}')">
                                                        <i class="fas fa-key"></i> Réinitialiser mot de passe
                                                    </a>
                                                    <div class="dropdown-divider"></div>
                                                    <a href="#" class="dropdown-item text-danger" onclick="confirmDelete('{{ $user->id }}')">
                                                        <i class="fas fa-trash"></i> Supprimer
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 40px;">
                                    <i class="fas fa-users-slash" style="font-size: 3rem; color: var(--text-light); margin-bottom: 16px;"></i>
                                    <div style="color: var(--text-light);">Aucun utilisateur trouvé</div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($users->hasPages())
                <div class="pagination">
                    <ul class="page-list">
                        @if(!$users->onFirstPage())
                        <li class="page-item page-prev">
                            <a href="{{ $users->previousPageUrl() }}" class="page-link">
                                <i class="fas fa-chevron-left"></i>
                                <span>Précédent</span>
                            </a>
                        </li>
                        @endif

                        @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                            @if ($page == $users->currentPage())
                                <li class="page-item active">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @elseif (($page >= $users->currentPage() - 2 && $page <= $users->currentPage() + 2) || $page == 1 || $page == $users->lastPage())
                                <li class="page-item">
                                    <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                                </li>
                            @elseif ($page == $users->currentPage() - 3 || $page == $users->currentPage() + 3)
                                <li class="page-item">
                                    <span class="page-link">...</span>
                                </li>
                            @endif
                        @endforeach

                        @if($users->hasMorePages())
                        <li class="page-item page-next">
                            <a href="{{ $users->nextPageUrl() }}" class="page-link">
                                <span>Suivant</span>
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                @endif
            </section>
        </div>
    </main>

    <!-- Invite Modal -->
    <div id="inviteModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
        <div style="background: white; border-radius: var(--border-radius); width: 90%; max-width: 500px; padding: 30px; box-shadow: var(--card-shadow-hover);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="margin: 0; color: var(--header-bg);">
                    <i class="fas fa-envelope"></i> Inviter des utilisateurs
                </h3>
                <button onclick="closeInviteModal()" style="background: none; border: none; font-size: 1.2rem; cursor: pointer; color: var(--text-light);">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="inviteForm" method="POST" action="{{ route('admin.users.invite') }}">
                @csrf
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--secondary-color);">
                        Adresses email (séparées par des virgules)
                    </label>
                    <textarea name="emails" rows="4" style="width: 100%; padding: 12px; border: 2px solid var(--border-color); border-radius: var(--border-radius); font-family: inherit;" placeholder="email1@exemple.com, email2@exemple.com, ..." required></textarea>
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--secondary-color);">
                        Rôle
                    </label>
                    <div style="display: flex; gap: 12px;">
                        <label style="display: flex; align-items: center; gap: 8px;">
                            <input type="radio" name="role" value="admin" required>
                            <span>Administrateur</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 8px;">
                            <input type="radio" name="role" value="agent" checked>
                            <span>Agent Terrain</span>
                        </label>
                    </div>
                </div>
                <div style="margin-bottom: 25px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--secondary-color);">
                        Message de bienvenue (optionnel)
                    </label>
                    <textarea name="welcome_message" rows="3" style="width: 100%; padding: 12px; border: 2px solid var(--border-color); border-radius: var(--border-radius); font-family: inherit;" placeholder="Message personnalisé..."></textarea>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 12px;">
                    <button type="button" onclick="closeInviteModal()" class="btn btn-outline">
                        Annuler
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Envoyer les invitations
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Bulk actions
        let selectedUsers = new Set();

        function toggleBulkActions() {
            const container = document.getElementById('bulkActions');
            container.classList.toggle('active');
        }

        function clearSelection() {
            selectedUsers.clear();
            updateSelectionCount();
            document.querySelectorAll('.user-checkbox').forEach(cb => cb.checked = false);
            document.getElementById('selectAll').checked = false;
            toggleBulkActions();
        }

        function updateSelectionCount() {
            document.getElementById('selectedCount').textContent = `${selectedUsers.size} sélectionné(s)`;
        }

        document.getElementById('selectAll').addEventListener('change', function(e) {
            const checkboxes = document.querySelectorAll('.user-checkbox:not(:disabled)');
            checkboxes.forEach(cb => {
                cb.checked = e.target.checked;
                if (e.target.checked) {
                    selectedUsers.add(cb.value);
                } else {
                    selectedUsers.delete(cb.value);
                }
            });
            updateSelectionCount();
        });

        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('user-checkbox')) {
                if (e.target.checked) {
                    selectedUsers.add(e.target.value);
                } else {
                    selectedUsers.delete(e.target.value);
                    document.getElementById('selectAll').checked = false;
                }
                updateSelectionCount();
            }
        });

        document.getElementById('bulkActionSelect').addEventListener('change', function(e) {
            const roleSelect = document.getElementById('bulkRoleSelect');
            roleSelect.style.display = e.target.value === 'assign_role' ? 'block' : 'none';
        });

        function executeBulkAction() {
            const action = document.getElementById('bulkActionSelect').value;
            const role = document.getElementById('bulkRoleSelect').value;
            
            if (!action) {
                alert('Veuillez sélectionner une action');
                return;
            }

            if (action === 'assign_role' && !role) {
                alert('Veuillez sélectionner un rôle');
                return;
            }

            if (selectedUsers.size === 0) {
                alert('Veuillez sélectionner au moins un utilisateur');
                return;
            }

            if (confirm(`Confirmer l'action "${action}" sur ${selectedUsers.size} utilisateur(s) ?`)) {
                const formData = new FormData();
                formData.append('action', action);
                formData.append('users', Array.from(selectedUsers));
                if (role) formData.append('role', role);
                formData.append('_token', '{{ csrf_token() }}');

                fetch('{{ route("admin.users.bulk.actions") }}', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        window.location.reload();
                    } else {
                        alert('Erreur: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Erreur lors de l\'exécution de l\'action');
                    console.error(error);
                });
            }
        }

        // Individual actions
        function updateUserStatus(userId, status) {
            if (confirm(`Confirmer le changement de statut ?`)) {
                fetch(`/admin/users/${userId}/update-status`, {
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

        function resetPassword(userId) {
            if (confirm('Confirmer la réinitialisation du mot de passe ?')) {
                fetch(`/admin/users/${userId}/reset-password`, {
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

        function confirmDelete(userId) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')) {
                fetch(`/admin/users/${userId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(() => window.location.reload());
            }
        }

        // Modal functions
        function openInviteModal() {
            document.getElementById('inviteModal').style.display = 'flex';
        }

        function closeInviteModal() {
            document.getElementById('inviteModal').style.display = 'none';
        }

        // Dropdown functions
        function toggleDropdown(button) {
            const menu = button.nextElementSibling;
            menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
            
            // Close other dropdowns
            document.querySelectorAll('.dropdown-menu').forEach(otherMenu => {
                if (otherMenu !== menu) {
                    otherMenu.style.display = 'none';
                }
            });
        }

        document.addEventListener('click', function(e) {
            if (!e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    menu.style.display = 'none';
                });
            }
        });

        // Filter toggle
        function toggleFilters() {
            const filtersBar = document.getElementById('filtersBar');
            filtersBar.style.display = filtersBar.style.display === 'none' ? 'flex' : 'none';
        }

        // Auto-submit search after delay
        let searchTimeout;
        document.querySelector('input[name="search"]').addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                document.getElementById('filtersForm').submit();
            }, 500);
        });
    </script>
</body>
</html>