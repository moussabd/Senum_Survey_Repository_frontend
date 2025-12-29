<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tableau de Bord - SENUM Survey</title>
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

        /* Ajout de styles pour les informations utilisateur */
        .user-info-panel {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            padding: 20px;
            border-radius: var(--border-radius);
            border: 1px solid rgba(255, 255, 255, 0.2);
            min-width: 250px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .user-info-panel::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--accent-color), var(--primary-color));
        }

        .user-info-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .user-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-color), var(--primary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: white;
            font-weight: 600;
            flex-shrink: 0;
        }

        .user-details {
            flex: 1;
            min-width: 0;
        }

        .user-name {
            font-size: 1.1rem;
            font-weight: 700;
            color: white;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 16px;
            font-size: 0.75rem;
            font-weight: 600;
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .user-meta {
            margin-top: 12px;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
            color: #cbd5e1;
            font-size: 0.85rem;
        }

        .meta-item:last-child {
            margin-bottom: 0;
        }

        .meta-item i {
            width: 16px;
            color: var(--accent-color);
            flex-shrink: 0;
        }

        .meta-text {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Indicateur de rôle dans la section de bienvenue */
        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-left: 12px;
            vertical-align: middle;
        }

        .role-badge-admin {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(239, 68, 68, 0.1));
            color: #fecaca;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .role-badge-agent {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(16, 185, 129, 0.1));
            color: #a7f3d0;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        /* Quick Stats Panel - Nouveau */
        .quick-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 16px;
            margin-bottom: 30px;
        }

        .quick-stat-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 20px;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            text-align: center;
            border-top: 4px solid var(--primary-color);
        }

        .quick-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--card-shadow-hover);
        }

        .quick-stat-icon {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 12px;
        }

        .quick-stat-value {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--text-color);
            margin-bottom: 4px;
        }

        .quick-stat-label {
            font-size: 0.85rem;
            color: var(--text-light);
            font-weight: 500;
        }

        /* Nouveau: Section d'activité récente */
        .activity-section {
            background: white;
            border-radius: var(--border-radius);
            padding: 24px;
            box-shadow: var(--card-shadow);
            margin-bottom: 30px;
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

        /* Tooltips améliorés */
        .tooltip-container {
            position: relative;
            display: inline-block;
        }

        .tooltip {
            position: absolute;
            top: -45px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--header-bg);
            color: white;
            padding: 8px 12px;
            border-radius: var(--border-radius);
            font-size: 0.85rem;
            white-space: nowrap;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .tooltip::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            border-width: 6px;
            border-style: solid;
            border-color: var(--header-bg) transparent transparent transparent;
        }

        .tooltip-container:hover .tooltip {
            opacity: 1;
            visibility: visible;
        }

        /* Styles généraux existants - CONSERVÉS */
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

        .dashboard-container {
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 24px;
        }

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

        .welcome-image {
            text-align: center;
        }

        .featured-image {
            max-width: 100%;
            border-radius: var(--border-radius);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .image-badge {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 600;
            color: var(--primary-color);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 8px;
        }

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

        .action-buttons {
            display: flex;
            gap: 8px;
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
            min-width: 120px;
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
            background: white;
            position: relative;
            overflow: hidden;
        }

        .page-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 0;
        }

        .page-link span {
            position: relative;
            z-index: 1;
        }

        .page-link:hover {
            color: #f8fafc;
            border-color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.1);
        }
        .page-link:hover::before {
            opacity: 0.05;
        }

        .page-item.active .page-link {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            border-color: var(--primary-color);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
            transform: translateY(-2px);
        }

        .page-item.active .page-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.4);
        }

        .page-item.disabled .page-link {
            cursor: not-allowed;
            opacity: 0.5;
            background: #f8fafc;
            border-color: var(--border-color);
            color: var(--text-light);
            transform: none;
        }

        .page-item.disabled .page-link:hover {
            border-color: var(--border-color);
            color: var(--text-light);
            transform: none;
            box-shadow: none;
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
            .user-info-panel {
                width: 100%;
                margin-top: 20px;
            }
            .header-content {
                flex-direction: column;
            }
            .quick-stats {
                grid-template-columns: repeat(2, 1fr);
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
            .quick-stats {
                grid-template-columns: 1fr;
            }
            .welcome-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    @php
        $user = Auth::user();
        $isAdmin = $user->isAdmin();
        $isAgent = $user->isAgent();
        $userInitials = strtoupper(substr($user->prenom, 0, 1) . substr($user->nom, 0, 1));
    @endphp

    <div class="breadcrumb">
        <a href="{{ route('home') }}"><i class="fas fa-tachometer-alt"></i> Tableau de Bord</a> &gt;
        <strong><i class="fas fa-list"></i> Enquêtes</strong>
    </div>

    <header class="main-header">
        <div class="header-content">
            <div class="header-brand">
                <img src="{{ asset('images/logo.png') }}" alt="Logo SENUM Survey" class="header-logo">
                <div class="header-title">
                    <h1 class="main-title">
                        <i class="fas fa-chart-line"></i> Tableau de Bord des Enquêtes
                        @if($isAdmin)
                            <span class="role-badge role-badge-admin">
                                <i class="fas fa-shield-alt"></i> Administrateur
                            </span>
                        @elseif($isAgent)
                            <span class="role-badge role-badge-agent">
                                <i class="fas fa-user-tie"></i> Agent Terrain
                            </span>
                        @endif
                    </h1>
                    <p class="subtitle">
                        <i class="fas fa-project-diagram"></i> SENUM Survey - Suivi et analyse des enquêtes réseau
                    </p>
                </div>
            </div>
            <div class="user-info-panel">
                <div class="user-info-header">
                    <div class="user-avatar">
                        {{ $userInitials }}
                    </div>
                    <div class="user-details">
                        <div class="user-name">{{ $user->prenom }} {{ $user->nom }}</div>
                        <div class="user-role">
                            <i class="fas {{ $isAdmin ? 'fa-shield-alt' : 'fa-user-tie' }}"></i>
                            {{ $isAdmin ? 'Administrateur' : 'Agent Terrain' }}
                        </div>
                    </div>
                </div>
                <div class="user-meta">
                    <div class="meta-item">
                        <i class="fas fa-envelope"></i>
                        <div class="meta-text">{{ $user->email }}</div>
                    </div>
                    @if($user->telephone)
                    <div class="meta-item">
                        <i class="fas fa-phone"></i>
                        <div class="meta-text">{{ $user->telephone }}</div>
                    </div>
                    @endif
                    @if($isAgent && $user->matricule)
                    <div class="meta-item">
                        <i class="fas fa-id-card"></i>
                        <div class="meta-text">Matricule: {{ $user->matricule }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="dashboard-container dashboard-page">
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
                            <h2 class="welcome-title">
                                @if($isAdmin)
                                    <i class="fas fa-shield-alt"></i> Bienvenue Administrateur {{ $user->prenom }} !
                                @elseif($isAgent)
                                    <i class="fas fa-user-tie"></i> Bonjour {{ $user->prenom }} {{ $user->nom }} !
                                @endif
                            </h2>
                            <p class="welcome-subtitle">
                                @if($isAdmin)
                                    Gérez l'ensemble des enquêtes et supervisez les agents terrain
                                @elseif($isAgent)
                                    Suivez vos enquêtes en cours et optimisez votre collecte de données
                                @endif
                            </p>
                            <div class="welcome-stats">
                                <div class="welcome-stat">
                                    <div class="stat-value">{{ $stats['total'] ?? 0 }}</div>
                                    <div class="stat-label">
                                        @if($isAdmin)
                                            Enquêtes Total
                                        @else
                                            Mes Enquêtes
                                        @endif
                                    </div>
                                </div>
                                <div class="welcome-stat">
                                    <div class="stat-value">{{ $stats['valide'] ?? 0 }}</div>
                                    <div class="stat-label">Validées</div>
                                </div>
                                <div class="welcome-stat">
                                    <div class="stat-value">{{ $stats['en_cours'] ?? 0 }}</div>
                                    <div class="stat-label">En Cours</div>
                                </div>
                                @if($isAdmin && isset($stats['agents_count']))
                                <div class="welcome-stat">
                                    <div class="stat-value">{{ $stats['agents_count'] ?? 0 }}</div>
                                    <div class="stat-label">Agents</div>
                                </div>
                                @endif
                            </div>
                        </div>
                        <div class="welcome-image">
                            <div class="image-container">
                                <img src="{{ asset('images/survey-hero.png') }}" alt="SENUM Survey - Plateforme d'enquêtes" class="featured-image">
                                <div class="image-badge">
                                    @if($isAdmin)
                                        <i class="fas fa-chart-network"></i> Vue d'ensemble système
                                    @else
                                        <i class="fas fa-chart-line"></i> Données en temps réel
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Quick Stats Section - Nouveau -->
            <section class="fade-in">
                <div class="quick-stats">
                    <div class="quick-stat-card">
                        <div class="quick-stat-icon">
                            <i class="fas {{ $isAdmin ? 'fa-users' : 'fa-user-check' }}"></i>
                        </div>
                        <div class="quick-stat-value">
                            @if($isAdmin)
                                {{ $stats['agents_count'] ?? 0 }}
                            @else
                                {{ $stats['valide'] ?? 0 }}
                            @endif
                        </div>
                        <div class="quick-stat-label">
                            @if($isAdmin)
                                Agents Actifs
                            @else
                                Réussites
                            @endif
                        </div>
                    </div>

                    <div class="quick-stat-card">
                        <div class="quick-stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="quick-stat-value">{{ $stats['en_cours'] ?? 0 }}</div>
                        <div class="quick-stat-label">En Attente</div>
                    </div>

                    <div class="quick-stat-card">
                        <div class="quick-stat-icon">
                            <i class="fas fa-percentage"></i>
                        </div>
                        <div class="quick-stat-value">{{ $stats['completion_moyenne'] ?? 0 }}%</div>
                        <div class="quick-stat-label">Complétion</div>
                    </div>

                    <div class="quick-stat-card">
                        <div class="quick-stat-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="quick-stat-value">{{ $stats['rejete'] ?? 0 }}</div>
                        <div class="quick-stat-label">À Corriger</div>
                    </div>
                </div>
            </section>

            <!-- Activity Section - Nouveau -->
            @if($isAdmin && isset($recentActivities))
            <section class="activity-section fade-in">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="fas fa-history"></i> Activité Récente
                    </h2>
                </div>
                <ul class="activity-list">
                    @foreach($recentActivities as $activity)
                    <li class="activity-item">
                        <div class="activity-icon">
                            <i class="fas {{ $activity['icon'] ?? 'fa-bell' }}"></i>
                        </div>
                        <div class="activity-content">
                            <div class="activity-title">{{ $activity['title'] }}</div>
                            <div class="activity-description">{{ $activity['description'] }}</div>
                            <div class="activity-time">
                                <i class="far fa-clock"></i>
                                {{ $activity['time'] }}
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </section>
            @endif

            <!-- Section des KPI -->
            <section class="kpi-section fade-in">
                <div class="kpi-grid">
                    <div class="kpi-card">
                        <div class="kpi-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="kpi-value">{{ $stats['total'] ?? 0 }}</div>
                        <div class="kpi-label">
                            @if($isAdmin)
                                Enquêtes totales
                            @else
                                Mes enquêtes
                            @endif
                        </div>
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

                    @if($isAdmin)
                    <div class="kpi-card">
                        <div class="kpi-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="kpi-value">{{ $stats['etablissements_count'] ?? 0 }}</div>
                        <div class="kpi-label">Établissements</div>
                        <div class="kpi-trend">
                            <i class="fas fa-map-marker-alt"></i> Couverts
                        </div>
                    </div>
                    @endif
                </div>
            </section>

            <!-- Section des enquêtes -->
            <section class="surveys-section fade-in">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="fas fa-list"></i> 
                        @if($isAdmin)
                            Toutes les enquêtes
                        @else
                            Mes enquêtes
                        @endif
                    </h2>
                    <div class="section-actions">
                        @can('create', App\Models\Enquete::class)
                        <div class="tooltip-container">
                            <a href="{{ route('enquetes.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Nouvelle Enquête
                            </a>
                            <div class="tooltip">Créer une nouvelle enquête</div>
                        </div>
                        @endcan
                        <div class="tooltip-container">
                            <button class="btn btn-outline" onclick="toggleFilters()">
                                <i class="fas fa-filter"></i> Filtres
                            </button>
                            <div class="tooltip">Afficher/Masquer les filtres</div>
                        </div>
                    </div>
                </div>

                <!-- Filtres et recherche -->
                <form method="GET" action="{{ route('enquetes.index') }}" id="filtersForm">
                    <div class="filters-bar" id="filtersBar" style="display: none;">
                        <div class="search-box">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" class="search-input" name="search" value="{{ request('search') }}" placeholder="Rechercher une enquête...">
                        </div>

                        @if($isAdmin && $etablissements->isNotEmpty())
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
                                @if($isAdmin)
                                <th>Enquêteur</th>
                                @endif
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
                                </td>
                                <td>
                                    <div style="font-weight: 600;">{{ $enquete->etablissement->nom ?? 'N/A' }}</div>
                                    <div style="font-size: 0.85rem; color: var(--text-light);">{{ $enquete->etablissement->code ?? '' }}</div>
                                </td>
                                @if($isAdmin)
                                <td>
                                    @if($enquete->agent)
                                        {{ $enquete->agent->nom }} {{ $enquete->agent->prenom }}
                                    @else
                                        N/A
                                    @endif
                                </td>
                                @endif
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
                                        {{ $enquete->getStatutLabelAttribute() }}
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
                                        <!-- Bouton Voir - visible pour tous ceux qui ont la permission -->
                                        <div class="tooltip-container">
                                            @can('view', $enquete)
                                            <a href="{{ route('enquetes.show', $enquete) }}" class="btn btn-outline btn-sm btn-icon">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <div class="tooltip">Voir les détails</div>
                                            @endcan
                                        </div>

                                        <!-- Bouton Modifier - visible SEULEMENT pour l'agent et si enquête modifiable -->
                                        @if(Auth::user()->isAgent())
                                        <div class="tooltip-container">
                                            @if(in_array($enquete->statut, ['brouillon', 'rejete']))
                                            <a href="{{ route('enquetes.edit', $enquete) }}" class="btn btn-outline btn-sm btn-icon">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <div class="tooltip">Modifier l'enquête</div>
                                            @endif
                                        </div>
                                        @endif

                                        <!-- Bouton Exporter - selon vos règles d'export -->
                                        @can('export', $enquete)
                                        <div class="dropdown tooltip-container">
                                            <button class="btn btn-outline btn-sm btn-icon" onclick="toggleDropdown(this)">
                                                <i class="fas fa-download"></i>
                                            </button>
                                            <div class="tooltip">Exporter l'enquête</div>
                                            <div class="dropdown-menu">
                                                <a href="{{ route('enquetes.export.excel', $enquete) }}" class="dropdown-item">
                                                    <i class="fas fa-file-excel"></i> Excel
                                                </a>
                                                <a href="{{ route('enquetes.export.pdf', $enquete) }}" class="dropdown-item">
                                                    <i class="fas fa-file-pdf"></i> PDF
                                                </a>
                                            </div>
                                        </div>
                                        @endcan

                                        <!-- Boutons de validation/rejet - visible SEULEMENT pour l'admin -->
                                        @if(Auth::user()->isAdmin() && $enquete->statut === 'en_cours')
                                        <div class="tooltip-container">
                                            <form action="{{ route('enquetes.validate', $enquete) }}" method="POST" 
                                                onsubmit="return confirm('Voulez-vous vraiment valider cette enquête ?');"
                                                style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-outline btn-sm btn-icon" style="color: var(--success-color);">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <div class="tooltip">Valider l'enquête</div>
                                            </form>
                                        </div>
                                        
                                        <div class="tooltip-container">
                                            <form action="{{ route('enquetes.rejeter', $enquete) }}" method="POST" 
                                                onsubmit="return confirm('Voulez-vous vraiment rejeter cette enquête ?');"
                                                style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-outline btn-sm btn-icon" style="color: var(--danger-color);">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                                <div class="tooltip">Rejeter l'enquête</div>
                                            </form>
                                        </div>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ $isAdmin ? 7 : 6 }}" style="text-align: center; padding: 40px;">
                                    <i class="fas fa-inbox" style="font-size: 3rem; color: var(--text-light); margin-bottom: 16px;"></i>
                                    <div style="color: var(--text-light);">Aucune enquête trouvée</div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($enquetes->hasPages())
                <div class="pagination">
                    <ul class="page-list">
                        @if(!$enquetes->onFirstPage())
                        <li class="page-item page-prev">
                            <a href="{{ $enquetes->previousPageUrl() }}" class="page-link">
                                <i class="fas fa-chevron-left"></i>
                                <span>Précédent</span>
                            </a>
                        </li>
                        @endif

                        @foreach ($enquetes->getUrlRange(1, $enquetes->lastPage()) as $page => $url)
                            @if ($page == $enquetes->currentPage())
                                <li class="page-item active">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @elseif (($page >= $enquetes->currentPage() - 2 && $page <= $enquetes->currentPage() + 2) || $page == 1 || $page == $enquetes->lastPage())
                                <li class="page-item">
                                    <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                                </li>
                            @elseif ($page == $enquetes->currentPage() - 3 || $page == $enquetes->currentPage() + 3)
                                <li class="page-item">
                                    <span class="page-link">...</span>
                                </li>
                            @endif
                        @endforeach

                        @if($enquetes->hasMorePages())
                        <li class="page-item page-next">
                            <a href="{{ $enquetes->nextPageUrl() }}" class="page-link">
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

    <script>
        // Fonction pour afficher/masquer les filtres
        function toggleFilters() {
            const filtersBar = document.getElementById('filtersBar');
            if (filtersBar.style.display === 'none' || filtersBar.style.display === '') {
                filtersBar.style.display = 'flex';
            } else {
                filtersBar.style.display = 'none';
            }
        }

        // Gestion des dropdowns
        document.addEventListener('DOMContentLoaded', function() {
            // Dropdowns d'export
            const exportButtons = document.querySelectorAll('.dropdown .btn-icon');
            
            exportButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const dropdown = this.closest('.dropdown');
                    const menu = dropdown.querySelector('.dropdown-menu');
                    
                    // Fermer tous les autres menus
                    document.querySelectorAll('.dropdown-menu').forEach(otherMenu => {
                        if (otherMenu !== menu) {
                            otherMenu.style.display = 'none';
                        }
                    });
                    
                    // Basculer l'affichage du menu courant
                    menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
                });
            });
            
            // Fermer les dropdowns en cliquant ailleurs
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.dropdown')) {
                    document.querySelectorAll('.dropdown-menu').forEach(menu => {
                        menu.style.display = 'none';
                    });
                }
            });
            
            // Animation des cartes KPI
            const kpiCards = document.querySelectorAll('.kpi-card, .quick-stat-card');
            kpiCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
            
            // Gestion du formulaire de recherche avec délai
            const searchInput = document.querySelector('.search-input');
            let searchTimeout;
            
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(() => {
                        document.getElementById('filtersForm').submit();
                    }, 500);
                });
            }
        });

        // Exposer la fonction toggleFilters globalement
        window.toggleFilters = toggleFilters;
    </script>
</body>
</html>