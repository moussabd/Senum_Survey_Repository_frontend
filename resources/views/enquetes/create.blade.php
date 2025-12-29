<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Création d'Enquête - SENUM Survey</title>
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
            max-width: 1200px;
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
            max-width: 1200px;
            margin: 40px auto;
            background-color: white;
            padding: 40px;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--card-shadow);
            animation: fadeIn 0.6s ease-in-out;
            transition: var(--transition);
            position: relative;
        }

        .survey-container:hover {
            box-shadow: var(--card-shadow-hover);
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

        /* Sections */
        .section-container {
            margin-top: 40px;
            position: relative;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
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

        .subsection-title {
            color: var(--header-light);
            margin-top: 28px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border-color);
            font-size: 1.3rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .subsubsection-title {
            color: var(--text-color);
            margin-top: 20px;
            margin-bottom: 16px;
            padding-left: 16px;
            border-left: 4px solid var(--accent-color);
            font-size: 1.1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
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

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }

        /* Styles améliorés pour les éléments de formulaire */
        .form-group {
            margin-bottom: 24px;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--secondary-color);
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1rem;
        }

        .form-label i {
            color: var(--primary-color);
            width: 20px;
        }

        .form-control {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid var(--border-color);
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
            background-color: white;
            font-family: inherit;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
            transform: translateY(-2px);
        }

        /* STYLES AMÉLIORÉS POUR LES DROPDOWNS */
        .select-wrapper {
            position: relative;
            width: 100%;
        }

        .select-wrapper::after {
            content: "\f078";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            position: absolute;
            top: 50%;
            right: 16px;
            transform: translateY(-50%);
            color: var(--text-light);
            font-size: 0.8rem;
            pointer-events: none;
            transition: var(--transition);
            z-index: 2;
        }

        .form-select {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid var(--border-color);
            border-radius: var(--border-radius);
            font-size: 1rem;
            background-color: white;
            transition: var(--transition);
            font-family: inherit;
            appearance: none;
            cursor: pointer;
            background-image: none;
            padding-right: 48px;
            position: relative;
            z-index: 1;
        }

        .form-select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
            transform: translateY(-2px);
        }

        .form-select:hover {
            border-color: #cbd5e1;
            background-color: #f8fafc;
        }

        .select-wrapper:focus-within::after {
            color: var(--primary-color);
            transform: translateY(-50%) rotate(180deg);
        }

        /* Style pour les selects multiples améliorés */
        .form-select-multiple {
            min-height: 120px;
            resize: vertical;
            padding: 12px 16px;
            padding-right: 48px;
        }

        .form-select-multiple option {
            padding: 8px 12px;
            border-bottom: 1px solid var(--border-color);
            transition: var(--transition);
        }

        .form-select-multiple option:hover {
            background: linear-gradient(135deg, var(--primary-light), var(--primary-color));
            color: white;
        }

        .form-select-multiple option:checked {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
        }

        /* Styles pour les groupes de boutons radio */
        .radio-group-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 12px;
            margin-top: 8px;
        }

        .radio-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            background: #f8fafc;
            border: 2px solid var(--border-color);
            border-radius: var(--border-radius);
            transition: var(--transition);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .radio-item::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--primary-color);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .radio-item:hover {
            background: #f1f5f9;
            border-color: var(--primary-light);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        }

        .radio-item input[type="radio"] {
            width: 20px;
            height: 20px;
            accent-color: var(--primary-color);
            margin: 0;
        }

        .radio-item label {
            font-weight: 500;
            color: var(--text-color);
            cursor: pointer;
            flex: 1;
        }

        .radio-item input:checked+label {
            color: var(--primary-color);
            font-weight: 600;
        }

        .radio-item input:checked~.radio-checkmark {
            opacity: 1;
            transform: scale(1);
        }

        .radio-checkmark {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 20px;
            height: 20px;
            background: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transform: scale(0);
            transition: var(--transition);
        }

        .radio-checkmark i {
            color: white;
            font-size: 0.8rem;
        }

        /* Styles pour les champs de fichier */
        .file-upload-container {
            position: relative;
            border: 2px dashed var(--border-color);
            border-radius: var(--border-radius);
            padding: 24px;
            text-align: center;
            transition: var(--transition);
            background: #f8fafc;
        }

        .file-upload-container:hover {
            border-color: var(--primary-color);
            background: #f0f9ff;
        }

        .file-upload-container.has-file {
            border-color: var(--success-color);
            background: #f0fdf4;
        }

        .file-upload-icon {
            font-size: 2rem;
            color: var(--text-light);
            margin-bottom: 12px;
            transition: var(--transition);
        }

        .file-upload-container:hover .file-upload-icon {
            color: var(--primary-color);
        }

        .file-upload-text {
            margin-bottom: 16px;
            color: var(--text-color);
        }

        .file-input {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            background: white;
            cursor: pointer;
        }

        .file-name {
            margin-top: 12px;
            font-size: 0.9rem;
            color: var(--success-color);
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

        /* Section de téléchargement d'images */
        .image-upload-section {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .image-upload-item {
            border: 2px dashed var(--border-color);
            border-radius: var(--border-radius);
            padding: 20px;
            text-align: center;
            transition: var(--transition);
            background: #f8fafc;
            cursor: pointer;
        }

        .image-upload-item:hover {
            border-color: var(--primary-color);
            background: #f0f9ff;
        }

        .image-upload-icon {
            font-size: 2rem;
            color: var(--text-light);
            margin-bottom: 12px;
        }

        .image-upload-text {
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 8px;
        }

        .image-upload-desc {
            font-size: 0.8rem;
            color: var(--text-light);
        }

        /* Styles pour l'image intégrée */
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

        /* Section actions */
        .section-actions {
            display: flex;
            gap: 12px;
            margin-top: 24px;
            justify-content: flex-end;
        }

        /* Section nav */
        .section-nav {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
        }

        /* Table responsive */
        .table-responsive {
            overflow-x: auto;
        }

        /* Amélioration des tableaux */
        .info-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-bottom: 24px;
            font-size: 0.95rem;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .info-table th,
        .info-table td {
            border: none;
            padding: 16px 20px;
            text-align: left;
            vertical-align: top;
        }

        .info-table th {
            background: linear-gradient(135deg, var(--header-bg) 0%, var(--header-light) 100%);
            color: white;
            font-weight: 600;
            text-align: left;
            position: relative;
            font-size: 0.9rem;
        }

        .info-table th:after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: var(--accent-color);
        }

        .info-table tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .info-table tr {
            transition: var(--transition);
        }

        .info-table tr:hover {
            background-color: #f1f5f9;
            transform: translateY(-1px);
        }

        /* Séparateurs améliorés */
        .section-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--border-color), transparent);
            margin: 40px 0;
            width: 100%;
        }

        /* Indicateur de champ requis */
        .required-field::after {
            content: " *";
            color: var(--danger-color);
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
            .survey-container {
                padding: 24px;
                margin: 20px;
            }
            .main-title {
                font-size: 1.6rem;
            }
            .section-title {
                font-size: 1.3rem;
            }
            .info-grid {
                grid-template-columns: 1fr;
            }
            .radio-group-container {
                grid-template-columns: 1fr;
            }
            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
            }
            .section-progress {
                width: 100%;
                justify-content: space-between;
            }
        }

        @media (max-width: 480px) {
            .survey-container {
                padding: 20px;
            }
            .main-title {
                font-size: 1.4rem;
            }
            .section-title {
                font-size: 1.2rem;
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

        /* Styles pour la sélection d'établissement */
        .establishment-select-container {
            margin-bottom: 30px;
        }

        .establishment-card {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border-radius: var(--border-radius);
            padding: 30px;
            border: 2px solid var(--primary-light);
            box-shadow: var(--card-shadow);
        }

        .establishment-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .establishment-header i {
            color: var(--primary-color);
            font-size: 1.8rem;
        }

        .establishment-header h3 {
            color: var(--header-bg);
            font-size: 1.4rem;
            margin: 0;
        }

        .creation-mode-badge {
            background: rgba(6, 182, 212, 0.2);
            color: var(--accent-color);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <!-- Barre de navigation -->
    <div class="breadcrumb">
        <a href="{{ route('home') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a> &gt;
        <a href="{{ route('enquetes.index') }}"><i class="fas fa-list"></i> Enquêtes</a> &gt;
        <strong><i class="fas fa-plus-circle"></i> Nouvelle Enquête</strong>
    </div>

    <!-- En-tête principal avec logo -->
    <header class="main-header">
        <div class="header-content">
            <div class="header-title">
                <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 12px;">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo SENUM Survey" class="header-logo">
                    <div>
                        <h1 class="main-title">
                            <i class="fas fa-file-alt"></i> NOUVELLE ENQUÊTE
                            <span class="creation-mode-badge">
                                <i class="fas fa-edit"></i> Mode création
                            </span>
                        </h1>
                        <p class="subtitle">
                            <i class="fas fa-project-diagram"></i> SENUM Survey - Système d'Information Géographique pour l'Infrastructure Fibre
                        </p>
                    </div>
                </div>
            </div>
            <div class="survey-info">
                <div class="survey-meta">
                    <div class="survey-meta-item">
                        <span class="meta-label"><i class="far fa-calendar"></i> Date:</span>
                        <span class="meta-value">{{ now()->format('d/m/Y') }}</span>
                    </div>
                    <div class="survey-meta-item">
                        <span class="meta-label"><i class="fas fa-user-check"></i> Agent:</span>
                        <span class="meta-value">{{ $agent->nom }} {{ $agent->prenom }}</span>
                    </div>
                    <div class="survey-meta-item">
                        <span class="meta-label"><i class="fas fa-hashtag"></i> Statut:</span>
                        <span class="meta-value" style="color: #f59e0b;">Brouillon</span>
                    </div>
                </div>
                <div class="enumerator-info">
                    <i class="fas fa-info-circle"></i>
                    Remplissez tous les champs requis (*) pour créer une nouvelle enquête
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

        <!-- Sélection de l'établissement -->
        <!-- Sélection de l'établissement -->
        <div class="establishment-select-container">
            <div class="establishment-card">
                <div class="establishment-header">
                    <i class="fas fa-building"></i>
                    <h3>Informations de base</h3>
                </div>
                <div class="info-grid">
                    <div class="form-group">
                        <label class="form-label required-field">
                            <i class="fas fa-building"></i> Établissement
                        </label>
                        <div class="select-wrapper">
                            <select class="form-select" name="etablissement_id" id="etablissement_id" required>
                                <option value="">Sélectionnez un établissement</option>
                                @foreach($etablissements as $etablissement)
                                    <option value="{{ $etablissement->id }}" {{ old('etablissement_id') == $etablissement->id ? 'selected' : '' }}>
                                        {{ $etablissement->nom }} - {{ $etablissement->ville }}
                                        @if($etablissement->code)
                                            (Code: {{ $etablissement->code }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('etablissement_id')
                            <div style="color: var(--danger-color); margin-top: 5px; font-size: 0.9rem;">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-user-tie"></i> Agent enquêteur
                        </label>
                        <div style="padding: 14px 16px; background: #f0f9ff; border-radius: var(--border-radius); border-left: 4px solid var(--accent-color);">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <i class="fas fa-user-check" style="color: var(--accent-color);"></i>
                                <div>
                                    <strong>{{ $agent->nom }} {{ $agent->prenom }}</strong>
                                    @if($agent->matricule)
                                        <div style="color: var(--text-light); font-size: 0.9rem; margin-top: 5px;">
                                            Matricule: {{ $agent->matricule }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="agent_id" value="{{ $agent->id }}">
                    </div>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('enquetes.store') }}" enctype="multipart/form-data" id="enquete-form">
            @csrf

            <!-- Section 1. Informations Générales -->
            <div class="section-container">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="fas fa-info-circle"></i> 1. Informations Générales
                    </h2>
                </div>

                <div class="info-card">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <div>
                            <strong>Information importante</strong>
                            <p>Tous les champs marqués d'un astérisque (*) sont obligatoires.</p>
                        </div>
                    </div>

                    <div class="info-grid">
                        <div class="form-group">
                            <label class="form-label required-field">
                                <i class="fas fa-user-tie"></i> Nom du directeur
                            </label>
                            <input type="text" class="form-control" name="nom_directeur" 
                                   value="{{ old('nom_directeur') }}" required>
                            @error('nom_directeur')
                                <div style="color: var(--danger-color); margin-top: 5px; font-size: 0.9rem;">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label required-field">
                                <i class="fas fa-phone"></i> Téléphone du directeur
                            </label>
                            <input type="tel" class="form-control" name="telephone_directeur" 
                                   value="{{ old('telephone_directeur') }}" required>
                            @error('telephone_directeur')
                                <div style="color: var(--danger-color); margin-top: 5px; font-size: 0.9rem;">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-envelope"></i> Email
                            </label>
                            <input type="email" class="form-control" name="email" 
                                   value="{{ old('email') }}">
                            @error('email')
                                <div style="color: var(--danger-color); margin-top: 5px; font-size: 0.9rem;">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label required-field">
                                <i class="fas fa-user-check"></i> L'interlocuteur est-il le directeur?
                            </label>
                            <div class="radio-group-container">
                                <div class="radio-item">
                                    <input type="radio" id="director-yes" name="interlocuteur_directeur" value="1" 
                                           {{ old('interlocuteur_directeur') == '1' ? 'checked' : '' }}>
                                    <label for="director-yes">Oui</label>
                                    <div class="radio-checkmark">
                                        <i class="fas fa-check"></i>
                                    </div>
                                </div>
                                <div class="radio-item">
                                    <input type="radio" id="director-no" name="interlocuteur_directeur" value="0"
                                           {{ old('interlocuteur_directeur') == '0' ? 'checked' : '' }}>
                                    <label for="director-no">Non</label>
                                    <div class="radio-checkmark">
                                        <i class="fas fa-check"></i>
                                    </div>
                                </div>
                            </div>
                            @error('interlocuteur_directeur')
                                <div style="color: var(--danger-color); margin-top: 5px; font-size: 0.9rem;">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <h3 class="subsection-title">
                        <i class="fas fa-map-marked-alt"></i> Coordonnées GPS
                    </h3>

                    <div class="info-grid">
                        <div class="form-group">
                            <label class="form-label required-field">
                                <i class="fas fa-globe-africa"></i> Latitude
                            </label>
                            <input type="text" class="form-control" name="latitude" 
                                   value="{{ old('latitude') }}" 
                                   required>
                            @error('latitude')
                                <div style="color: var(--danger-color); margin-top: 5px; font-size: 0.9rem;">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label required-field">
                                <i class="fas fa-globe-africa"></i> Longitude
                            </label>
                            <input type="text" class="form-control" name="longitude" 
                                   value="{{ old('longitude') }}" 
                                   required>
                            @error('longitude')
                                <div style="color: var(--danger-color); margin-top: 5px; font-size: 0.9rem;">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-external-link-alt"></i> Lien Google Maps (optionnel)
                            </label>
                            <input type="url" class="form-control" name="lien_google_maps" 
                                   value="{{ old('lien_google_maps') }}" 
                                   placeholder="https://maps.google.com/...">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-binoculars"></i> Observations générales
                        </label>
                        <textarea class="form-control" name="observations" rows="4">{{ old('observations') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="section-divider"></div>

            <!-- Section 2. Connectivité -->
            <div class="section-container">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="fas fa-wifi"></i> 2. Connectivité
                    </h2>
                </div>

                <div class="info-card">
                    <div class="info-grid">
                        <div class="form-group">
                            <label class="form-label required-field">
                                <i class="fas fa-user-cog"></i> Responsable du site
                            </label>
                            <input type="text" class="form-control" name="responsable_site" 
                                   value="{{ old('responsable_site') }}" 
                                   required>
                        </div>

                        <div class="form-group">
                            <label class="form-label required-field">
                                <i class="fas fa-user-tie"></i> Correspondant technique
                            </label>
                            <input type="text" class="form-control" name="correspondant_technique" 
                                   value="{{ old('correspondant_technique') }}" 
                                   required>
                        </div>

                        <div class="form-group">
                            <label class="form-label required-field">
                                <i class="fas fa-network-wired"></i> Connexion Internet disponible
                            </label>
                            <div class="radio-group-container">
                                <div class="radio-item">
                                    <input type="radio" id="internet-yes" name="connexion_internet" value="1"
                                           {{ old('connexion_internet') == '1' ? 'checked' : '' }}>
                                    <label for="internet-yes">Oui</label>
                                    <div class="radio-checkmark">
                                        <i class="fas fa-check"></i>
                                    </div>
                                </div>
                                <div class="radio-item">
                                    <input type="radio" id="internet-no" name="connexion_internet" value="0"
                                           {{ old('connexion_internet') == '0' ? 'checked' : '' }}>
                                    <label for="internet-no">Non</label>
                                    <div class="radio-checkmark">
                                        <i class="fas fa-check"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-binoculars"></i> Observations sur la connectivité
                        </label>
                        <textarea class="form-control" name="observations_connectivite" rows="4">{{ old('observations_connectivite') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="section-divider"></div>

            <!-- Section 3. Caractéristiques du Bâtiment -->
            <div class="section-container">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="fas fa-building"></i> 3. Caractéristiques du Bâtiment
                    </h2>
                </div>

                <div class="info-card">
                    <div class="info-grid">
                        <div class="form-group">
                            <label class="form-label required-field">
                                <i class="fas fa-layer-group"></i> Nombre d'étages
                            </label>
                            <input type="number" class="form-control" name="nombre_etages" 
                                   value="{{ old('nombre_etages') }}" 
                                   min="1" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label required-field">
                                <i class="fas fa-door-open"></i> Nombre de pièces par étage
                            </label>
                            <input type="number" class="form-control" name="nombre_pieces_par_etage" 
                                   value="{{ old('nombre_pieces_par_etage') }}" 
                                   min="1" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label required-field">
                                <i class="fas fa-cube"></i> Type de structure
                            </label>
                            <div class="select-wrapper">
                                <select class="form-select" name="type_structure" required>
                                    <option value="">Sélectionnez un type</option>
                                    <option value="beton" {{ old('type_structure') == 'beton' ? 'selected' : '' }}>Béton</option>
                                    <option value="metallique" {{ old('type_structure') == 'metallique' ? 'selected' : '' }}>Métallique</option>
                                    <option value="mixte" {{ old('type_structure') == 'mixte' ? 'selected' : '' }}>Mixte</option>
                                    <option value="bois" {{ old('type_structure') == 'bois' ? 'selected' : '' }}>Bois</option>
                                    <option value="autre" {{ old('type_structure') == 'autre' ? 'selected' : '' }}>Autre</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label required-field">
                                <i class="fas fa-vector-square"></i> Présence de faux plafonds
                            </label>
                            <div class="radio-group-container">
                                <div class="radio-item">
                                    <input type="radio" id="false-ceiling-yes" name="faux_plafonds" value="1"
                                           {{ old('faux_plafonds') == '1' ? 'checked' : '' }}>
                                    <label for="false-ceiling-yes">Oui</label>
                                    <div class="radio-checkmark">
                                        <i class="fas fa-check"></i>
                                    </div>
                                </div>
                                <div class="radio-item">
                                    <input type="radio" id="false-ceiling-no" name="faux_plafonds" value="0"
                                           {{ old('faux_plafonds') == '0' ? 'checked' : '' }}>
                                    <label for="false-ceiling-no">Non</label>
                                    <div class="radio-checkmark">
                                        <i class="fas fa-check"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label required-field">
                                <i class="fas fa-ruler-combined"></i> Surface totale (m²)
                            </label>
                            <input type="number" class="form-control" name="surface_totale" 
                                   value="{{ old('surface_totale') }}" 
                                   min="1" step="0.01" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label required-field">
                                <i class="fas fa-tools"></i> Gaines techniques disponibles
                            </label>
                            <div class="radio-group-container">
                                <div class="radio-item">
                                    <input type="radio" id="technical-ducts-yes" name="gaines_techniques" value="1"
                                           {{ old('gaines_techniques') == '1' ? 'checked' : '' }}>
                                    <label for="technical-ducts-yes">Oui</label>
                                    <div class="radio-checkmark">
                                        <i class="fas fa-check"></i>
                                    </div>
                                </div>
                                <div class="radio-item">
                                    <input type="radio" id="technical-ducts-no" name="gaines_techniques" value="0"
                                           {{ old('gaines_techniques') == '0' ? 'checked' : '' }}>
                                    <label for="technical-ducts-no">Non</label>
                                    <div class="radio-checkmark">
                                        <i class="fas fa-check"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-binoculars"></i> Observations sur les caractéristiques du bâtiment
                        </label>
                        <textarea class="form-control" name="observations_batiment" rows="4">{{ old('observations_batiment') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="section-divider"></div>

            <!-- Section 4. Infrastructure Réseau Existante -->
            <div class="section-container">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="fas fa-network-wired"></i> 4. Infrastructure Réseau Existante
                    </h2>
                </div>

                <div class="info-card">
                    <h3 class="subsection-title">
                        <i class="fas fa-wifi"></i> 4.1. Réseau Wi-Fi
                    </h3>

                    <div class="info-grid">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-broadcast-tower"></i> Nombre de points d'accès actuels
                            </label>
                            <input type="number" class="form-control" name="nombre_points_acces" 
                                   value="{{ old('nombre_points_acces') }}" 
                                   min="0">
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-tag"></i> Marque / Modèle des AP
                            </label>
                            <input type="text" class="form-control" name="marque_modele_ap" 
                                   value="{{ old('marque_modele_ap') }}" 
                                   placeholder="Marque et modèle des points d'accès">
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-list"></i> Nombre de SSID
                            </label>
                            <input type="number" class="form-control" name="nombre_ssid" 
                                   value="{{ old('nombre_ssid') }}" 
                                   min="0">
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-shield-alt"></i> Type de sécurité
                            </label>
                            <div class="select-wrapper">
                                <select class="form-select" name="type_securite">
                                    <option value="">Sélectionnez un type</option>
                                    <option value="wpa2" {{ old('type_securite') == 'wpa2' ? 'selected' : '' }}>WPA2</option>
                                    <option value="wpa3" {{ old('type_securite') == 'wpa3' ? 'selected' : '' }}>WPA3</option>
                                    <option value="wep" {{ old('type_securite') == 'wep' ? 'selected' : '' }}>WEP</option>
                                    <option value="aucune" {{ old('type_securite') == 'aucune' ? 'selected' : '' }}>Aucune</option>
                                    <option value="autre" {{ old('type_securite') == 'autre' ? 'selected' : '' }}>Autre</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <h3 class="subsection-title">
                        <i class="fas fa-ethernet"></i> 4.2. Câblage existant
                    </h3>

                    <div class="info-grid">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-cable"></i> Type de câble
                            </label>
                            <div class="select-wrapper">
                                <select class="form-select" name="type_cable">
                                    <option value="">Sélectionnez un type</option>
                                    <option value="cat5e" {{ old('type_cable') == 'cat5e' ? 'selected' : '' }}>Cat5e</option>
                                    <option value="cat6" {{ old('type_cable') == 'cat6' ? 'selected' : '' }}>Cat6</option>
                                    <option value="cat6a" {{ old('type_cable') == 'cat6a' ? 'selected' : '' }}>Cat6a</option>
                                    <option value="fibre" {{ old('type_cable') == 'fibre' ? 'selected' : '' }}>Fibre</option>
                                    <option value="autre" {{ old('type_cable') == 'autre' ? 'selected' : '' }}>Autre</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-hashtag"></i> Nombre de câbles requis
                            </label>
                            <input type="number" class="form-control" name="nombre_cables_requis" 
                                   value="{{ old('nombre_cables_requis') }}" 
                                   min="0">
                        </div>
                    </div>

                    <h3 class="subsection-title">
                        <i class="fas fa-server"></i> 4.3. Équipements et Liaison WAN
                    </h3>

                    <div class="info-grid">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-rack"></i> Baies informatiques présentes
                            </label>
                            <div class="radio-group-container">
                                <div class="radio-item">
                                    <input type="radio" id="racks-yes" name="baies_informatiques_presentes" value="1"
                                           {{ old('baies_informatiques_presentes') == '1' ? 'checked' : '' }}>
                                    <label for="racks-yes">Oui</label>
                                    <div class="radio-checkmark">
                                        <i class="fas fa-check"></i>
                                    </div>
                                </div>
                                <div class="radio-item">
                                    <input type="radio" id="racks-no" name="baies_informatiques_presentes" value="0"
                                           {{ old('baies_informatiques_presentes') == '0' ? 'checked' : '' }}>
                                    <label for="racks-no">Non</label>
                                    <div class="radio-checkmark">
                                        <i class="fas fa-check"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-sort-amount-up"></i> Quantité de baies
                            </label>
                            <input type="number" class="form-control" name="quantite_baies" 
                                   value="{{ old('quantite_baies') }}" 
                                   min="0">
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-globe"></i> Internet disponible
                            </label>
                            <div class="radio-group-container">
                                <div class="radio-item">
                                    <input type="radio" id="internet-available-yes" name="internet_disponible" value="1"
                                           {{ old('internet_disponible') == '1' ? 'checked' : '' }}>
                                    <label for="internet-available-yes">Oui</label>
                                    <div class="radio-checkmark">
                                        <i class="fas fa-check"></i>
                                    </div>
                                </div>
                                <div class="radio-item">
                                    <input type="radio" id="internet-available-no" name="internet_disponible" value="0"
                                           {{ old('internet_disponible') == '0' ? 'checked' : '' }}>
                                    <label for="internet-available-no">Non</label>
                                    <div class="radio-checkmark">
                                        <i class="fas fa-check"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-tachometer-alt"></i> Débit Download (Mbps)
                            </label>
                            <input type="number" class="form-control" name="debit_download" 
                                   value="{{ old('debit_download') }}" 
                                   min="0" step="0.1" placeholder="0.0">
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-divider"></div>

            <!-- Section 5. Objectifs de Connectivité -->
            <div class="section-container">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="fas fa-bullseye"></i> 5. Objectifs de Connectivité
                    </h2>
                </div>

                <div class="info-card">
                    <div class="info-grid">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-plug"></i> Nombre de prises RJ45 nécessaires
                            </label>
                            <input type="number" class="form-control" name="nombre_prises_rj45_necessaires" 
                                   value="{{ old('nombre_prises_rj45_necessaires') }}" 
                                   min="0">
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-wifi"></i> Nombre total de points d'accès requis
                            </label>
                            <input type="number" class="form-control" name="nombre_points_acces_requis" 
                                   value="{{ old('nombre_points_acces_requis') }}" 
                                   min="0">
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-map-marker-alt"></i> Pop le plus proche
                            </label>
                            <input type="text" class="form-control" name="pop_plus_proche" 
                                   value="{{ old('pop_plus_proche') }}" 
                                   placeholder="Nom du Point de Présence le plus proche">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-binoculars"></i> Observations sur les objectifs de connectivité
                        </label>
                        <textarea class="form-control" name="observations_objectifs_connectivite" rows="4">{{ old('observations_objectifs_connectivite') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="section-divider"></div>

            <!-- Section 6. Inventaire des Équipements -->
            <div class="section-container">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="fas fa-clipboard-check"></i> 6. Inventaire des Équipements
                    </h2>
                </div>

                <div class="info-card">
                    <h3 class="subsection-title">
                        <i class="fas fa-server"></i> 6.1. Équipements Réseau Actifs
                    </h3>

                    <div class="table-responsive">
                        <table class="info-table" id="equipements-actifs-table">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Localisation</th>
                                    <th>Type</th>
                                    <th>Marque</th>
                                    <th>Modèle</th>
                                    <th>Obsolescence</th>
                                    <th>PoE</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" class="form-control" name="equipements_actifs[0][nom]" placeholder="Nom de l'équipement">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" name="equipements_actifs[0][localisation]" placeholder="Localisation">
                                    </td>
                                    <td>
                                        <div class="select-wrapper">
                                            <select class="form-select" name="equipements_actifs[0][type]">
                                                <option value="">Type</option>
                                                <option value="switch">Switch</option>
                                                <option value="routeur">Routeur</option>
                                                <option value="firewall">Firewall</option>
                                                <option value="ap">Point d'accès</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" name="equipements_actifs[0][marque]" placeholder="Marque">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" name="equipements_actifs[0][modele]" placeholder="Modèle">
                                    </td>
                                    <td>
                                        <div class="select-wrapper">
                                            <select class="form-select" name="equipements_actifs[0][obsolescence]">
                                                <option value="">Obsolescence</option>
                                                <option value="faible">Faible</option>
                                                <option value="moyenne">Moyenne</option>
                                                <option value="elevee">Élevée</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="select-wrapper">
                                            <select class="form-select" name="equipements_actifs[0][poe]">
                                                <option value="">PoE</option>
                                                <option value="oui">Oui</option>
                                                <option value="non">Non</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-outline remove-equipement" style="padding: 8px 12px;" disabled>
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <button type="button" class="btn btn-outline" id="add-equipement-actif" style="margin-top: 10px;">
                            <i class="fas fa-plus"></i> Ajouter un équipement
                        </button>
                    </div>

                    <h3 class="subsection-title">
                        <i class="fas fa-plug"></i> 6.2. Équipements Passifs
                    </h3>

                    <div class="table-responsive">
                        <table class="info-table" id="equipements-passifs-table">
                            <thead>
                                <tr>
                                    <th>Type d'équipement</th>
                                    <th>Localisation</th>
                                    <th>Nombre d'U</th>
                                    <th>Type de panneau</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="select-wrapper">
                                            <select class="form-select" name="equipements_passifs[0][type]">
                                                <option value="">Type d'équipement</option>
                                                <option value="baie">Baie</option>
                                                <option value="panneau">Panneau de brassage</option>
                                                <option value="armoire">Armoire</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" name="equipements_passifs[0][localisation]" placeholder="Localisation">
                                    </td>
                                    <td>
                                        <input type="number" class="form-control" name="equipements_passifs[0][nombre_u]" placeholder="Nombre d'U" min="0">
                                    </td>
                                    <td>
                                        <div class="select-wrapper">
                                            <select class="form-select" name="equipements_passifs[0][type_panneau]">
                                                <option value="">Type de panneau</option>
                                                <option value="rj45">RJ45</option>
                                                <option value="fibre">Fibre</option>
                                                <option value="coaxial">Coaxial</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-outline remove-equipement-passif" style="padding: 8px 12px;" disabled>
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <button type="button" class="btn btn-outline" id="add-equipement-passif" style="margin-top: 10px;">
                            <i class="fas fa-plus"></i> Ajouter un équipement
                        </button>
                    </div>

                     <h3 class="subsection-title">
                        <i class="fas fa-plug"></i> 6.3. Équipements Energie
                    </h3>

                    <div class="table-responsive">
    <table class="info-table" id="equipements-energie-table">
        <thead>
            <tr>
                <th>Nom de l'équipement</th>
                <th>Localisation</th>
                <th>Source secteur</th>
                <th>Onduleur</th>
                <th>Groupe électrogène</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <div class="select-wrapper">
                        <select class="form-select" name="equipements_energie[0][nom]">
                            <option value="">Nom de l'équipement</option>
                            <option value="Onduleur principal">Onduleur principal</option>
                            <option value="Groupe électrogène">Groupe électrogène</option>
                            <option value="PDU">PDU (Power Distribution Unit)</option>
                            <option value="Batterie">Batterie</option>
                            <option value="Rectificateur">Rectificateur</option>
                            <option value="Alimentation secourue">Alimentation secourue</option>
                            <option value="Autre">Autre</option>
                        </select>
                    </div>
                </td>
                <td>
                    <div class="select-wrapper">
                        <select class="form-select" name="equipements_energie[0][localisation]">
                            <option value="">Localisation</option>
                            <option value="Local technique">Local technique</option>
                            <option value="Salle serveur">Salle serveur</option>
                            <option value="Extérieur">Extérieur</option>
                            <option value="Baie électrique">Baie électrique</option>
                            <option value="Salle informatique">Salle informatique</option>
                            <option value="Zone de stockage">Zone de stockage</option>
                        </select>
                    </div>
                </td>
                <td>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" 
                               name="equipements_energie[0][source_secteur]" 
                               value="1"
                               id="source_secteur_0">
                        <label class="form-check-label" for="source_secteur_0">
                            Source secteur
                        </label>
                    </div>
                </td>
                <td>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" 
                               name="equipements_energie[0][onduleur]" 
                               value="1"
                               id="onduleur_0">
                        <label class="form-check-label" for="onduleur_0">
                            Onduleur
                        </label>
                    </div>
                </td>
                <td>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" 
                               name="equipements_energie[0][groupe_electrogene]" 
                               value="1"
                               id="groupe_electrogene_0">
                        <label class="form-check-label" for="groupe_electrogene_0">
                            Groupe électrogène
                        </label>
                    </div>
                </td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm remove-equipement-energie" disabled>
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        </tbody>
    </table>
    <button type="button" class="btn btn-primary btn-sm" id="add-equipement-energie">
        <i class="fas fa-plus"></i> Ajouter un équipement 
    </button>
</div>
                </div>
            </div>

            <div class="section-divider"></div>

            <!-- Section 7. Gestion des Images -->
            <div class="section-container">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="fas fa-images"></i> 7. Gestion des Images
                    </h2>
                </div>

                <div class="info-card">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <div>
                            <strong>Informations sur l'upload</strong>
                            <p>Formats acceptés : .jpg, .jpeg, .png | Taille maximale : 50 Mo / image</p>
                        </div>
                    </div>

                    <div class="image-upload-section">
                        <div class="image-upload-item" id="building-photos">
                            <i class="fas fa-building image-upload-icon"></i>
                            <div class="image-upload-text">Photos du bâtiment</div>
                            <div class="image-upload-desc">Cliquez pour ajouter des photos</div>
                            <input type="file" class="file-input" name="photos_batiment[]" accept=".jpg,.jpeg,.png" multiple style="display: none;">
                        </div>

                        <div class="image-upload-item" id="network-racks">
                            <i class="fas fa-server image-upload-icon"></i>
                            <div class="image-upload-text">Baies réseau</div>
                            <div class="image-upload-desc">Cliquez pour ajouter des photos</div>
                            <input type="file" class="file-input" name="photos_baies[]" accept=".jpg,.jpeg,.png" multiple style="display: none;">
                        </div>

                        <div class="image-upload-item" id="installed-equipment">
                            <i class="fas fa-network-wired image-upload-icon"></i>
                            <div class="image-upload-text">Équipements installés</div>
                            <div class="image-upload-desc">Cliquez pour ajouter des photos</div>
                            <input type="file" class="file-input" name="photos_equipements[]" accept=".jpg,.jpeg,.png" multiple style="display: none;">
                        </div>

                        <div class="image-upload-item" id="wifi-coverage">
                            <i class="fas fa-wifi image-upload-icon"></i>
                            <div class="image-upload-text">Zones de couverture Wi-Fi</div>
                            <div class="image-upload-desc">Cliquez pour ajouter des photos</div>
                            <input type="file" class="file-input" name="photos_couverture[]" accept=".jpg,.jpeg,.png" multiple style="display: none;">
                        </div>

                        <div class="image-upload-item" id="other-relevant">
                            <i class="fas fa-camera image-upload-icon"></i>
                            <div class="image-upload-text">Autres éléments pertinents</div>
                            <div class="image-upload-desc">Cliquez pour ajouter des photos</div>
                            <input type="file" class="file-input" name="photos_autres[]" accept=".jpg,.jpeg,.png" multiple style="display: none;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Boutons de soumission -->
            <div class="section-nav">
                <a href="{{ route('enquetes.index') }}" class="btn btn-outline">
                    <i class="fas fa-times"></i> Annuler
                </a>
                <div style="display: flex; gap: 16px;">
                    <button type="button" class="btn btn-outline" id="save-draft">
                        <i class="fas fa-save"></i> Sauvegarder brouillon
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check-circle"></i> Créer l'enquête
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Animation et interactions
        document.addEventListener('DOMContentLoaded', function() {
            // Gestion des uploads d'images
            const imageUploadItems = document.querySelectorAll('.image-upload-item');
            imageUploadItems.forEach(item => {
                const fileInput = item.querySelector('input[type="file"]');
                const desc = item.querySelector('.image-upload-desc');

                item.addEventListener('click', function() {
                    fileInput.click();
                });

                fileInput.addEventListener('change', function() {
                    if (this.files.length > 0) {
                        item.classList.add('has-file');
                        if (desc) {
                            if (this.multiple) {
                                desc.textContent = `${this.files.length} fichier(s) sélectionné(s)`;
                            } else {
                                desc.textContent = this.files[0].name;
                            }
                        }
                    } else {
                        item.classList.remove('has-file');
                        if (desc) desc.textContent = 'Cliquez pour ajouter des photos';
                    }
                });
            });

            // Gestion des boutons radio
            const radioItems = document.querySelectorAll('.radio-item');
            radioItems.forEach(item => {
                const radio = item.querySelector('input[type="radio"]');
                const checkmark = item.querySelector('.radio-checkmark');

                radio.addEventListener('change', function() {
                    // Retirer toutes les sélections dans le même groupe
                    const groupName = this.name;
                    document.querySelectorAll(`input[name="${groupName}"]`).forEach(input => {
                        const parentItem = input.closest('.radio-item');
                        if (parentItem) {
                            parentItem.style.borderColor = 'var(--border-color)';
                            const parentCheckmark = parentItem.querySelector('.radio-checkmark');
                            if (parentCheckmark) {
                                parentCheckmark.style.opacity = '0';
                                parentCheckmark.style.transform = 'scale(0)';
                            }
                        }
                    });

                    // Appliquer la sélection
                    if (this.checked && checkmark) {
                        item.style.borderColor = 'var(--primary-color)';
                        checkmark.style.opacity = '1';
                        checkmark.style.transform = 'scale(1)';
                    }
                });

                // Appliquer le style initial pour les éléments déjà sélectionnés
                if (radio.checked && checkmark) {
                    item.style.borderColor = 'var(--primary-color)';
                    checkmark.style.opacity = '1';
                    checkmark.style.transform = 'scale(1)';
                }
            });

            // Validation des formulaires
            const form = document.getElementById('enquete-form');
            form.addEventListener('submit', function(e) {
                const requiredFields = this.querySelectorAll('[required]');
                let valid = true;

                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        valid = false;
                        field.style.borderColor = 'var(--danger-color)';
                        if (!field.nextElementSibling || !field.nextElementSibling.classList.contains('validation-message')) {
                            const errorDiv = document.createElement('div');
                            errorDiv.className = 'validation-message validation-error';
                            errorDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> Ce champ est obligatoire';
                            field.parentNode.insertBefore(errorDiv, field.nextSibling);
                        }
                    } else {
                        field.style.borderColor = '';
                        const errorMsg = field.nextElementSibling;
                        if (errorMsg && errorMsg.classList.contains('validation-message')) {
                            errorMsg.remove();
                        }
                    }
                });

                if (!valid) {
                    e.preventDefault();
                    alert('Veuillez remplir tous les champs obligatoires.');
                }
            });

            // Gestion de la sauvegarde en brouillon
            document.getElementById('save-draft').addEventListener('click', function() {
                const form = document.getElementById('enquete-form');
                const draftInput = document.createElement('input');
                draftInput.type = 'hidden';
                draftInput.name = 'is_draft';
                draftInput.value = '1';
                form.appendChild(draftInput);
                form.submit();
            });
        });

        // Gestion des tables d'inventaire dynamiques
        $(document).ready(function() {
            // Équipements actifs
            $('#add-equipement-actif').on('click', function() {
                const table = $('#equipements-actifs-table tbody');
                const newIndex = table.find('tr').length;
                
                const newRow = `
                    <tr>
                        <td>
                            <input type="text" class="form-control" name="equipements_actifs[${newIndex}][nom]" placeholder="Nom de l'équipement">
                        </td>
                        <td>
                            <input type="text" class="form-control" name="equipements_actifs[${newIndex}][localisation]" placeholder="Localisation">
                        </td>
                        <td>
                            <div class="select-wrapper">
                                <select class="form-select" name="equipements_actifs[${newIndex}][type]">
                                    <option value="">Type</option>
                                    <option value="switch">Switch</option>
                                    <option value="routeur">Routeur</option>
                                    <option value="firewall">Firewall</option>
                                    <option value="ap">Point d'accès</option>
                                </select>
                            </div>
                        </td>
                        <td>
                            <input type="text" class="form-control" name="equipements_actifs[${newIndex}][marque]" placeholder="Marque">
                        </td>
                        <td>
                            <input type="text" class="form-control" name="equipements_actifs[${newIndex}][modele]" placeholder="Modèle">
                        </td>
                        <td>
                            <div class="select-wrapper">
                                <select class="form-select" name="equipements_actifs[${newIndex}][obsolescence]">
                                    <option value="">Obsolescence</option>
                                    <option value="faible">Faible</option>
                                    <option value="moyenne">Moyenne</option>
                                    <option value="elevee">Élevée</option>
                                </select>
                            </div>
                        </td>
                        <td>
                            <div class="select-wrapper">
                                <select class="form-select" name="equipements_actifs[${newIndex}][poe]">
                                    <option value="">PoE</option>
                                    <option value="oui">Oui</option>
                                    <option value="non">Non</option>
                                </select>
                            </div>
                        </td>
                        <td>
                            <button type="button" class="btn btn-outline remove-equipement" style="padding: 8px 12px;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
                
                table.append(newRow);
            });

            // Équipements passifs
            $('#add-equipement-passif').on('click', function() {
                const table = $('#equipements-passifs-table tbody');
                const newIndex = table.find('tr').length;
                
                const newRow = `
                    <tr>
                        <td>
                            <div class="select-wrapper">
                                <select class="form-select" name="equipements_passifs[${newIndex}][type]">
                                    <option value="">Type d'équipement</option>
                                    <option value="baie">Baie</option>
                                    <option value="panneau">Panneau de brassage</option>
                                    <option value="armoire">Armoire</option>
                                </select>
                            </div>
                        </td>
                        <td>
                            <input type="text" class="form-control" name="equipements_passifs[${newIndex}][localisation]" placeholder="Localisation">
                        </td>
                        <td>
                            <input type="number" class="form-control" name="equipements_passifs[${newIndex}][nombre_u]" placeholder="Nombre d'U" min="0">
                        </td>
                        <td>
                            <div class="select-wrapper">
                                <select class="form-select" name="equipements_passifs[${newIndex}][type_panneau]">
                                    <option value="">Type de panneau</option>
                                    <option value="rj45">RJ45</option>
                                    <option value="fibre">Fibre</option>
                                    <option value="coaxial">Coaxial</option>
                                </select>
                            </div>
                        </td>
                        <td>
                            <button type="button" class="btn btn-outline remove-equipement-passif" style="padding: 8px 12px;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
                
                table.append(newRow);
            });

            // Suppression des lignes
            $(document).on('click', '.remove-equipement, .remove-equipement-passif', function() {
                const row = $(this).closest('tr');
                if (row.siblings('tr').length > 0) {
                    row.remove();
                }
            });

            // Gestion du téléchargement multiple
            $('#enquete-form').on('submit', function(e) {
                // Vérifier la taille des fichiers
                let totalSize = 0;
                $('input[type="file"]').each(function() {
                    if (this.files.length > 0) {
                        for (let i = 0; i < this.files.length; i++) {
                            totalSize += this.files[i].size;
                            if (this.files[i].size > 50 * 1024 * 1024) { // 50MB
                                alert(`Le fichier ${this.files[i].name} dépasse la taille maximale de 50 Mo.`);
                                e.preventDefault();
                                return;
                            }
                        }
                    }
                });

                if (totalSize > 200 * 1024 * 1024) { // 200MB total
                    alert('La taille totale des fichiers dépasse 200 Mo. Veuillez réduire la taille des images.');
                    e.preventDefault();
                    return;
                }
            });
        });
    </script>
</body>
</html>