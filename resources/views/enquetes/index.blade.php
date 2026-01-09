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

        .visualization-section {
            background: white;
            border-radius: var(--border-radius);
            padding: 32px;
            box-shadow: var(--card-shadow);
            margin-bottom: 40px;
            border: 1px solid var(--border-color);
            position: relative;
            overflow: hidden;
        }

        .visualization-section::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--accent-color), var(--primary-color));
            z-index: 1;
        }

        .visualization-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            position: relative;
            padding-bottom: 16px;
            border-bottom: 2px solid var(--border-color);
        }

         .visualization-header::after {
            content: "";
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 80px;
            height: 2px;
            background: linear-gradient(90deg, var(--primary-color), transparent);
        }

        .visualization-title {
            color: var(--header-bg);
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
            font-family: 'Inter', sans-serif;
        }

        .visualization-title i {
            color: var(--primary-color);
            font-size: 1.3em;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .visualization-controls {
            display: flex;
            gap: 16px;
            align-items: center;
        }

        .chart-period-select {
            padding: 10px 20px;
            border: 2px solid var(--border-color);
            border-radius: var(--border-radius);
            font-size: 0.9rem;
            background-color: white;
            transition: var(--transition);
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            color: var(--text-color);
            min-width: 180px;
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23475569' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px;
            padding-right: 48px;
        }

        .chart-period-select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .chart-period-select:hover {
            border-color: var(--primary-light);
        }

        .chart-container-main {
            position: relative;
            width: 100%;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-radius: var(--border-radius);
            padding: 30px;
            border: 1px solid var(--border-color);
            height: 420px;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.02);
        }

        .chart-canvas-wrapper {
            position: relative;
            width: 100%;
            height: 100%;
            background: white;
            border-radius: calc(var(--border-radius) - 8px);
            padding: 20px;
            border: 1px solid rgba(226, 232, 240, 0.5);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .chart-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 30px;
            padding: 24px;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-radius: var(--border-radius);
            border: 1px solid var(--border-color);
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(226, 232, 240, 0.5);
            transition: var(--transition);
        }

        .legend-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border-color: var(--primary-light);
        }

        .legend-color {
            width: 16px;
            height: 16px;
            border-radius: 4px;
            flex-shrink: 0;
            border: 2px solid white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .legend-text {
            font-size: 0.9rem;
            color: var(--text-color);
            font-weight: 500;
            font-family: 'Inter', sans-serif;
        }

        .legend-value {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-left: 4px;
        }

        .stats-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 24px;
            margin-top: 40px;
        }

        .stat-item {
            text-align: center;
            padding: 28px 20px;
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            border-top: 4px solid var(--primary-color);
            transition: var(--transition);
            position: relative;
           
        }

        .stat-item::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.05), transparent);
            opacity: 0;
            transition: var(--transition);
        }

        .stat-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--card-shadow-hover);
        }

        .stat-item:hover::before {
            opacity: 1;
        }

        .stat-label {
            font-size: 0.9rem;
            color: var(--text-light);
            margin-bottom: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-family: 'Inter', sans-serif;
        }

        .stat-value {
            font-size: 2.4rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 8px;
            font-family: 'Inter', sans-serif;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .stat-description {
            font-size: 0.85rem;
            color: var(--text-light);
            font-weight: 500;
        }

        /* Bouton d'export */
        .chart-export-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: white;
            border: 2px solid var(--border-color);
            border-radius: var(--border-radius);
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            color: var(--text-color);
            cursor: pointer;
            transition: var(--transition);
            font-size: 0.9rem;
        }

        .chart-export-btn:hover {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
        }

        .chart-export-btn i {
            font-size: 0.9em;
        }

        /* Responsive pour les graphiques */
        @media (max-width: 768px) {
            .visualization-section {
                padding: 24px;
            }
            
            .visualization-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }
            
            .visualization-controls {
                width: 100%;
                justify-content: space-between;
            }
            
            .chart-container-main {
                height: 350px;
                padding: 20px;
            }
            
            .chart-canvas-wrapper {
                padding: 15px;
            }
            
            .chart-legend {
                gap: 12px;
                padding: 20px;
            }
            
            .legend-item {
                padding: 8px 12px;
            }
            
            .stats-summary {
                grid-template-columns: repeat(2, 1fr);
                gap: 16px;
            }
            
            .stat-value {
                font-size: 2rem;
            }
        }

        @media (max-width: 480px) {
            .visualization-section {
                padding: 20px;
            }
            
            .chart-container-main {
                height: 300px;
                padding: 15px;
            }
            
            .chart-canvas-wrapper {
                padding: 10px;
            }
            
            .stats-summary {
                grid-template-columns: 1fr;
            }
            
            .chart-period-select {
                min-width: 100%;
            }
            
            .visualization-controls {
                flex-direction: column;
                align-items: stretch;
            }
        }

        /* Styles pour le panneau utilisateur */
        .user-info-panel {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            padding: 20px;
            border-radius: var(--border-radius);
            border: 1px solid rgba(255, 255, 255, 0.2);
            min-width: 250px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        /* Dropdown dans le header */
        .header-content {
            position: relative;
        }

        .header-content .user-dropdown {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1000;
        }

        .header-content .dropdown-toggle {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            font-size: 1rem;
            cursor: pointer;
            padding: 8px;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            backdrop-filter: blur(10px);
        }

        .header-content .dropdown-toggle:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.3);
            transform: translateY(-50%) scale(1.05);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .header-content .user-dropdown .dropdown-menu {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1), 0 2px 10px rgba(0, 0, 0, 0.05);
            min-width: 240px;
            z-index: 1000;
            display: none;
            opacity: 0;
            transform: translateY(-10px);
            transition: opacity 0.2s ease, transform 0.2s ease;
            border: 1px solid var(--border-color);
        }

        .header-content .user-dropdown .dropdown-menu.show {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }

        .header-content .user-dropdown .dropdown-menu::before {
            content: "";
            position: absolute;
            top: -6px;
            right: 16px;
            width: 12px;
            height: 12px;
            background: white;
            transform: rotate(45deg);
            border-top: 1px solid var(--border-color);
            border-left: 1px solid var(--border-color);
            z-index: 1;
        }

        /* Styles communs pour le dropdown */
        .user-dropdown .dropdown-header {
            padding: 16px;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-dropdown .dropdown-header .user-avatar-sm {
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
            border: 2px solid white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .user-dropdown .dropdown-header .user-info {
            flex: 1;
            min-width: 0;
        }

        .user-dropdown .dropdown-header .user-name {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--text-color);
            margin-bottom: 2px;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .user-dropdown .dropdown-header .user-email {
            font-size: 0.8rem;
            color: var(--text-light);
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .user-dropdown .dropdown-divider {
            height: 1px;
            background: var(--border-color);
            margin: 4px 0;
        }

        .user-dropdown .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: var(--text-color);
            text-decoration: none;
            transition: var(--transition);
            position: relative;
        }

        .user-dropdown .dropdown-item::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.05), transparent);
            opacity: 0;
            transition: opacity 0.2s ease;
            z-index: 0;
        }

        .user-dropdown .dropdown-item:hover::before {
            opacity: 1;
        }

        .user-dropdown .dropdown-item:hover {
            color: var(--primary-color);
            background: #f8fafc;
        }

        .user-dropdown .dropdown-item i {
            width: 18px;
            text-align: center;
            font-size: 0.95rem;
            color: var(--text-light);
            z-index: 1;
        }

        .user-dropdown .dropdown-item:hover i {
            color: var(--primary-color);
        }

        .user-dropdown .dropdown-item span {
            flex: 1;
            font-size: 0.9rem;
            font-weight: 500;
            z-index: 1;
        }

        .user-dropdown .dropdown-item.admin-only {
            position: relative;
        }

        .user-dropdown .dropdown-item.admin-only::after {
            content: "ADMIN";
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: linear-gradient(135deg, var(--danger-color), #dc2626);
            color: white;
            font-size: 0.6rem;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 10px;
            letter-spacing: 0.5px;
        }

        .user-dropdown .dropdown-item.logout {
            color: var(--danger-color);
            border-top: 1px solid var(--border-color);
            margin-top: 4px;
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
        }

        .user-dropdown .dropdown-item.logout:hover {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #dc2626;
        }

        .user-dropdown .dropdown-item.logout i {
            color: var(--danger-color);
        }

        .user-dropdown .dropdown-item.logout:hover i {
            color: #dc2626;
        }

        /* Animation pour les éléments du dropdown */
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .user-dropdown .dropdown-item {
            animation: slideInRight 0.3s ease forwards;
            opacity: 0;
        }

        .user-dropdown .dropdown-item:nth-child(1) { animation-delay: 0.05s; }
        .user-dropdown .dropdown-item:nth-child(2) { animation-delay: 0.1s; }
        .user-dropdown .dropdown-item:nth-child(3) { animation-delay: 0.15s; }
        .user-dropdown .dropdown-item:nth-child(4) { animation-delay: 0.2s; }
        .user-dropdown .dropdown-item:nth-child(5) { animation-delay: 0.25s; }
        .user-dropdown .dropdown-item.logout { animation-delay: 0.3s; }

        /* Version responsive */
        @media (max-width: 768px) {
            .header-content .user-dropdown {
                position: static;
                transform: none;
                margin-left: auto;
            }
            
            .header-content .dropdown-toggle {
                position: static;
                transform: none;
            }
            
            .header-content .user-dropdown .dropdown-menu {
                position: fixed;
                top: auto;
                right: 16px;
                left: 16px;
                bottom: 16px;
                min-width: auto;
                max-height: 70vh;
                /* overflow-y: auto; */
            }
            
            .header-content .user-dropdown .dropdown-menu::before {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .header-content .user-dropdown .dropdown-menu {
                right: 8px;
                left: 8px;
                bottom: 8px;
            }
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
            /* overflow: visible; */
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
            /* overflow: hidden; */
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
            /* overflow: hidden; */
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
            position: relative;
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

        $statsByUser = $stats['by_user'] ?? [];
        $monthlyStats = $stats['monthly'] ?? [];
        $completionStats = $stats['completion'] ?? [];
        $topUsers = $stats['top_users'] ?? [];
         $validationRate = $stats['total'] > 0 ? round(($stats['valide'] / $stats['total']) * 100) : 0;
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
            
            <!-- Dropdown déplacé en dehors du user-info-panel -->
            <div class="user-dropdown">
                <button class="dropdown-toggle" onclick="toggleUserDropdown(this)">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
                <div class="dropdown-menu">
                    <div class="dropdown-header">
                        <div class="user-avatar-sm">
                            {{ $userInitials }}
                        </div>
                        <div class="user-info">
                            <div class="user-name">{{ $user->prenom }} {{ $user->nom }}</div>
                            <div class="user-email">{{ $user->email }}</div>
                        </div>
                    </div>
                    
                    <div class="dropdown-divider"></div>
                    
                    <a href="{{ route('admin.users.show', $user) }}" class="dropdown-item">
                        <i class="fas fa-user-circle"></i>
                        <span>Mon profil</span>
                    </a>
                    
                    @if($isAdmin)
                    <a href="{{ route('admin.users.index') }}" class="dropdown-item admin-only">
                        <i class="fas fa-users-cog"></i>
                        <span>Gérer les utilisateurs</span>
                    </a>
                    
                    <a href="{{ route('admin.users.create') }}" class="dropdown-item admin-only">
                        <i class="fas fa-user-plus"></i>
                        <span>Créer un utilisateur</span>
                    </a>
                    @endif
                    
                    <a href="{{ route('logout') }}" class="dropdown-item logout"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Déconnexion</span>
                    </a>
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

    <!-- Formulaire de déconnexion caché -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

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

           <!-- NOUVELLE SECTION: Visualisation Statistique simplifiée -->
            @if($isAdmin)
            <section class="visualization-section fade-in">
                <div class="visualization-header">
                    <h2 class="visualization-title">
                        <i class="fas fa-chart-network"></i> Statistiques des Enquêtes
                    </h2>
                    <div class="visualization-controls">
                        <select class="chart-period-select" id="chartType">
                            <option value="status">Par Statut</option>
                            <option value="monthly">Évolution Mensuelle</option>
                            <option value="agents">Par Agent</option>
                        </select>
                        <button class="chart-export-btn" onclick="exportChart()">
                            <i class="fas fa-download"></i> Exporter
                        </button>
                    </div>
                </div>

                <!-- Conteneur principal du graphique -->
                <div class="chart-container-main">
                    <div class="chart-canvas-wrapper">
                        <canvas id="mainChart"></canvas>
                    </div>
                </div>

                <!-- Légende améliorée -->
                <div class="chart-legend" id="chartLegend">
                    <!-- La légende sera générée dynamiquement -->
                </div>

                <!-- Résumé statistique amélioré -->
                <div class="stats-summary">
                    <div class="stat-item">
                        <div class="stat-label">Enquêtes Total</div>
                        <div class="stat-value">{{ $stats['total'] }}</div>
                        <div class="stat-description">Toutes catégories</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-label">Taux de Validation</div>
                        <div class="stat-value">{{ $validationRate }}%</div>
                        <div class="stat-description">Enquêtes validées</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-label">En Attente</div>
                        <div class="stat-value">{{ $stats['en_cours'] }}</div>
                        <div class="stat-description">En cours de traitement</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-label">À Corriger</div>
                        <div class="stat-value">{{ $stats['rejete'] }}</div>
                        <div class="stat-description">Rejetées / À modifier</div>
                    </div>
                </div>
            </section>
            @endif
            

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

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        const chartData = {
            status: {
                labels: {!! json_encode($chartData['status']['labels']) !!},
                data: {!! json_encode($chartData['status']['data']) !!},
                colors: [
                    'rgba(16, 185, 129, 0.9)',
                    'rgba(59, 130, 246, 0.9)',
                    'rgba(245, 158, 11, 0.9)',
                    'rgba(239, 68, 68, 0.9)'
                ],
                borderColors: [
                    'rgba(16, 185, 129, 1)',
                    'rgba(59, 130, 246, 1)',
                    'rgba(245, 158, 11, 1)',
                    'rgba(239, 68, 68, 1)'
                ]
            },

            monthly: {
                labels: {!! json_encode($chartData['monthly']['labels']) !!},
                data: {!! json_encode($chartData['monthly']['data']) !!},
                colors: 'rgba(37, 99, 235, 0.8)',
                borderColors: 'rgba(37, 99, 235, 1)'
            },

            agents: {
                labels: {!! json_encode($chartData['agents']['labels']) !!},
                data: {!! json_encode($chartData['agents']['data']) !!},
                colors: [
                    'rgba(139, 92, 246, 0.9)',    // Violet
                'rgba(6, 182, 212, 0.9)',     // Cyan
                'rgba(16, 185, 129, 0.9)',    // Vert
                'rgba(245, 158, 11, 0.9)',    // Orange
                'rgba(239, 68, 68, 0.9)',     // Rouge
                'rgba(168, 85, 247, 0.9)',    // Violet clair
                'rgba(14, 165, 233, 0.9)',    // Bleu clair
                'rgba(34, 197, 94, 0.9)',     // Vert clair
                'rgba(249, 115, 22, 0.9)',    // Orange clair
                'rgba(244, 63, 94, 0.9)'
                ]
            }
        };


        let mainChart = null;

        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.color = 'var(--chart-text)';
        Chart.defaults.borderColor = 'var(--chart-grid)';


        function initChart(type= "status") {
            const ctx = document.getElementById('mainChart').getContext('2d');

            if(mainChart) {
                mainChart.destroy()
            }

            const data = chartData[type];

            const options = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(30, 41, 59, 0.95)',
                        titleColor: 'white',
                        bodyColor: 'white',
                        borderColor: 'var(--primary-color)',
                        borderWidth: 1,
                        cornerRadius: 8,
                        padding: 12,
                        displayColors: true,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += context.parsed.y || context.raw;
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color:'rgba(226, 232, 240, 0.5)',
                            drawBorder: false
                        },
                        ticks: {
                            color: 'var(--chart-text)',
                            font: {
                                size: 12,
                                weight: 500
                            },
                            padding: 10,
                            stepSize: 1
                        },
                        title: {
                            display: true,
                            text: getYAxisLabel(type),
                            color: 'var(--text-color)',
                            font: {
                                size: 13,
                                weight: 600
                            },
                            padding: { top: 10, bottom: 20 }
                        }
                    },
                    x: {
                         grid: {
                            display: false
                        },
                        ticks: {
                            color: 'var(--chart-text)',
                            font: {
                                size: 12,
                                weight: 500
                            },
                            padding: 10
                        },
                        title: {
                            display: true,
                            text: getXAxisLabel(type),
                            color: 'var(--text-color)',
                            font: {
                                size: 13,
                                weight: 600
                            },
                            padding: { top: 20, bottom: 10 }
                        }
                    }
                },
                animation: {
                    duration: 1000,
                    easing: 'easeOutQuart'
                },
                elements: {
                    bar: {
                        borderRadius: 6,
                        borderSkipped: false,
                    }
                }
            }

           let config = {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: getChartLabel(type),
                        data: data.data,
                        backgroundColor: Array.isArray(data.colors) ? data.colors : data.colors,
                        borderColor: Array.isArray(data.borderColors) ? data.borderColors : data.borderColors,
                        borderWidth: 2,
                        hoverBackgroundColor: Array.isArray(data.colors) 
                            ? data.colors.map(color => color.replace('0.9', '1'))
                            : data.colors.replace('0.9', '1'),
                        hoverBorderWidth: 3
                    }]
                },
                options: options
            };
             
                if (type === 'monthly') {
                            config.type = 'line';
                            config.data.datasets[0].fill = true;
                            config.data.datasets[0].tension = 0.4;
                            config.data.datasets[0].borderWidth = 3;
                            config.data.datasets[0].pointBackgroundColor = 'white';
                            config.data.datasets[0].pointBorderColor = data.borderColors;
                            config.data.datasets[0].pointBorderWidth = 2;
                            config.data.datasets[0].pointRadius = 4;
                            config.data.datasets[0].pointHoverRadius = 6;
                            config.data.datasets[0].backgroundColor = 'rgba(37, 99, 235, 0.1)';

                            const gradient = ctx.createLinearGradient(0,0,0,400);
                            gradient.addColorStop(0, 'rgba(37, 99, 235, 0.3)');
                            gradient.addColorStop(1, 'rgba(37, 99, 235, 0.05)');
                            config.data.datasets[0].backgroundColor = gradient;
                                        
                }

            mainChart = new Chart(ctx, config);
            updateLegend(type, data);
        }

        function getChartLabel(type) {
             const labels = {
                'status': 'Nombre d\'enquêtes',
                'monthly': 'Enquêtes créées',
                'agents': 'Enquêtes par agent'
            };
            return labels[type] || 'Données';
        }
       

        function getYAxisLabel(type) {
            return type === 'monthly' ? 'Nombre d\'enquêtes' : 'Nombre';
        }

        function getXAxisLabel(type) {
            const labels = {
                'status': 'Statut de l\'enquête',
                'monthly': 'Mois',
                'agents': 'Agents'
            }

            return labels[type] || 'Catégories';
        }


        function updateLegend(type, data) {
                const legendContainer = document.getElementById('chartLegend');
                legendContainer.innerHTML = '';
                
               data.labels.forEach((label, index)  => {
                    const legendItem = document.createElement('div');
                    legendItem.className = 'legend-item';
                    
                    const colorBox = document.createElement('div');
                    colorBox.className = 'legend-color';
                    colorBox.style.backgroundColor = Array.isArray(data.colors) ? data.colors[index] : data.colors;
                    colorBox.style.borderColor = Array.isArray(data.colors) ? data.colors[index].replace('0.9', '1') : data.colors.replace('0.9', '1');

                    const textContainer = document.createElement('div');
                    textContainer.style.display = 'flex';
                    textContainer.style.alignItems = 'baseline';
                    textContainer.style.gap = '6px';

                     const labelText = document.createElement('span');
                labelText.className = 'legend-text';
                labelText.textContent = label;

                const valueText = document.createElement('span');
                valueText.className = 'legend-value';
                valueText.textContent = data.data[index];

                textContainer.appendChild(labelText);
                textContainer.appendChild(valueText);

                 legendItem.appendChild(colorBox);
                legendItem.appendChild(textContainer);
                legendContainer.appendChild(legendItem);

                // Animation d'entrée
                legendItem.style.opacity = '0';
                legendItem.style.transform = 'translateY(10px)';
                setTimeout(() => {
                    legendItem.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                    legendItem.style.opacity = '1';
                    legendItem.style.transform = 'translateY(0)';
                }, index * 100);

               })
        }

        // Initialisation des graphiques
        document.addEventListener('DOMContentLoaded', function() {
            initChart('status');

            document.getElementById('chartType').addEventListener('change', function() {
                const chartWrapper = document.querySelector('.chart-canvas-wrapper');
                chartWrapper.style.opacity = '0.5';
                chartWrapper.style.transform = 'scale(0.98)';

                setTimeout(() => {
                    initChart(this.value);
                    chartWrapper.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                    chartWrapper.style.opacity = '1';
                    chartWrapper.style.transform = 'scale(1)';
                }, 150);
            });

            document.addEventListener('mouseover', function(e) {
                 if (e.target.closest('.legend-item')) {
                    const legendItem = e.target.closest('.legend-item');
                    const index = Array.from(legendItem.parentNode.children).indexOf(legendItem);
                    
                    if (mainChart && index >= 0) {
                        // Highlight la barre correspondante
                        mainChart.setActiveElements([{ datasetIndex: 0, index: index }]);
                        mainChart.update();
                    }
                }
            })
        });

        function exportChart() {
            const link = document.createElement('a');
            link.download = `statistiques-senum-${new Date().toISOString().split('T')[0]}.png`;
            link.href = document.getElementById('mainChart').toDataURL('image/png');
            link.click();

            const btn = document.querySelector('.chart-export-btn');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Exporté!';
            btn.style.background = 'var(--success-color)';
            btn.style.borderColor = 'var(--success-color)';
            btn.style.color = 'white';

            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.style.background = '';
                btn.style.borderColor = '';
                btn.style.color = '';
            }, 2000);
        }

        // Fonction pour gérer l'affichage du dropdown utilisateur
        function toggleUserDropdown(element) {
            event.stopPropagation();
            const dropdown = element.closest('.user-dropdown');
            const menu = dropdown.querySelector('.dropdown-menu');
            
            // Fermer tous les autres dropdowns
            document.querySelectorAll('.dropdown-menu').forEach(otherMenu => {
                if (otherMenu !== menu) {
                    otherMenu.classList.remove('show');
                }
            });
            
            // Basculer l'affichage du menu courant
            menu.classList.toggle('show');
        }

        // Fermer les dropdowns en cliquant ailleurs
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.user-dropdown')) {
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    menu.classList.remove('show');
                });
            }
        });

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

        window.toggleFilters = toggleFilters;
    </script>
</body>
</html>