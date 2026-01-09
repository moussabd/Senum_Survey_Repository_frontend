<?php

return [
    'default' => [
        'agent' => [
            'enquetes.view',
            'enquetes.create',
            'enquetes.edit',
            'enquetes.export.own',
        ],
        'admin' => [
            '*',
        ],
    ],
    
    'available' => [
        // Gestion des enquêtes
        'enquetes.view',
        'enquetes.create',
        'enquetes.edit',
        'enquetes.delete',
        'enquetes.validate',
        'enquetes.export.all',
        'enquetes.export.own',
        
        // Gestion des utilisateurs
        'users.view',
        'users.create',
        'users.edit',
        'users.delete',
        'users.invite',
        'users.export',
        
        // Gestion des établissements
        'etablissements.view',
        'etablissements.create',
        'etablissements.edit',
        'etablissements.delete',
        
        // Rapports et statistiques
        'reports.view',
        'statistics.view',
        'dashboard.view',
        
        // Paramètres système
        'settings.view',
        'settings.edit',
    ],
];