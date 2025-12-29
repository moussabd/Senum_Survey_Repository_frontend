// Fonction pour afficher/masquer les filtres
function toggleFilters() {
    const filtersBar = document.getElementById('filtersBar');
    if (filtersBar.style.display === 'none' || filtersBar.style.display === '') {
        filtersBar.style.display = 'flex';
    } else {
        filtersBar.style.display = 'none';
    }
}

// Gestion des dropdowns d'export
function initExportDropdowns() {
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
}

// Fermer les dropdowns en cliquant ailleurs
function initClickOutsideDropdowns() {
    document.addEventListener('click', function(e) {
        // Vérifier si le clic est à l'extérieur d'un dropdown
        if (!e.target.closest('.dropdown')) {
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                menu.style.display = 'none';
            });
        }
    });
}

// Initialiser les animations
function initAnimations() {
    // Ajouter la classe fade-in aux éléments avec délai
    const fadeElements = document.querySelectorAll('.fade-in');

    fadeElements.forEach((element, index) => {
        // Délai progressif pour l'animation
        element.style.animationDelay = `${index * 0.1}s`;
    });
}

// Initialiser la recherche
function initSearch() {
    const searchInput = document.querySelector('.search-input');
    if (searchInput) {
        // Optionnel: ajouter un délai pour éviter trop de requêtes
        let searchTimeout;

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                // Soumettre le formulaire après 500ms d'inactivité
                document.getElementById('filtersForm').submit();
            }, 500);
        });
    }
}

// Initialiser les tooltips
function initTooltips() {
    const tooltipElements = document.querySelectorAll('[title]');

    tooltipElements.forEach(element => {
        // Vous pouvez ajouter ici une logique pour des tooltips custom
        // Par exemple avec Tippy.js ou Popper.js
    });
}

// Exporter les fonctions pour une utilisation globale
window.Dashboard = {
    toggleFilters,
    initExportDropdowns,
    initClickOutsideDropdowns,
    initAnimations,
    initSearch,
    initTooltips
};

// Initialisation au chargement du document
document.addEventListener('DOMContentLoaded', function() {
    Dashboard.initExportDropdowns();
    Dashboard.initClickOutsideDropdowns();
    Dashboard.initAnimations();
    Dashboard.initSearch();
    Dashboard.initTooltips();

    // Exposer la fonction toggleFilters globalement
    window.toggleFilters = Dashboard.toggleFilters;
});