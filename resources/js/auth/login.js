document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const googleLoginBtn = document.getElementById('googleLogin');
    const microsoftLoginBtn = document.getElementById('microsoftLogin');
    const forgotPasswordLink = document.querySelector('.forgot-password');
    const registerLink = document.querySelector('.register-link');

    // Animation des éléments au chargement
    const formElements = document.querySelectorAll('.form-group, .form-options, .btn, .separator, .social-login, .other-options');
    formElements.forEach((element, index) => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(20px)';

        setTimeout(() => {
            element.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }, 100 * index);
    });

    // Validation côté client
    loginForm.addEventListener('submit', function(e) {
        let isValid = true;

        // Validation de l'email
        if (!emailInput.value.trim()) {
            showFieldError(emailInput, 'Veuillez saisir votre email');
            isValid = false;
        } else if (!isValidEmail(emailInput.value)) {
            showFieldError(emailInput, 'Format d\'email invalide');
            isValid = false;
        } else {
            clearFieldError(emailInput);
        }

        // Validation du mot de passe
        if (!passwordInput.value.trim()) {
            showFieldError(passwordInput, 'Veuillez saisir votre mot de passe');
            isValid = false;
        } else {
            clearFieldError(passwordInput);
        }

        if (!isValid) {
            e.preventDefault();
            // Secouer le formulaire pour indiquer l'erreur
            loginForm.style.animation = 'shake 0.5s';
            setTimeout(() => {
                loginForm.style.animation = '';
            }, 500);
        } else {
            // Ajouter un indicateur de chargement
            const submitBtn = loginForm.querySelector('.btn');
            const originalText = submitBtn.innerHTML;

            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Connexion en cours...';
            submitBtn.disabled = true;

            // Réactiver le bouton après 5 secondes au cas où la requête échouerait silencieusement
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 5000);
        }
    });

    // Fonction pour valider l'email
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    // Fonctions pour gérer les erreurs de champ
    function showFieldError(input, message) {
        input.style.borderColor = 'var(--danger-color)';

        // Supprimer l'ancien message d'erreur s'il existe
        const existingError = input.parentElement.parentElement.querySelector('.field-error');
        if (existingError) {
            existingError.remove();
        }

        // Ajouter le nouveau message d'erreur
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message field-error';
        errorDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;

        input.parentElement.parentElement.appendChild(errorDiv);
    }

    function clearFieldError(input) {
        input.style.borderColor = 'var(--border-color)';

        const errorDiv = input.parentElement.parentElement.querySelector('.field-error');
        if (errorDiv) {
            errorDiv.remove();
        }
    }

    // Effets de focus sur les champs
    const formInputs = document.querySelectorAll('.form-control');
    formInputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'translateY(-2px)';
        });

        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'translateY(0)';
        });
    });

    // Gestion des boutons de connexion sociale
    googleLoginBtn.addEventListener('click', function() {
        showSocialLoginMessage('Google');
    });

    microsoftLoginBtn.addEventListener('click', function() {
        showSocialLoginMessage('Microsoft');
    });

    function showSocialLoginMessage(service) {
        // Animation du bouton
        const btn = event.target.closest('.social-btn');
        const originalHtml = btn.innerHTML;

        btn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Connexion...`;
        btn.disabled = true;

        setTimeout(() => {
            btn.innerHTML = originalHtml;
            btn.disabled = false;

            // Message temporaire
            const messageDiv = document.createElement('div');
            messageDiv.className = 'success-message';
            messageDiv.innerHTML = `<i class="fas fa-info-circle"></i> Connexion avec ${service} - Cette fonctionnalité sera implémentée prochainement`;
            messageDiv.style.marginTop = '15px';

            // Supprimer l'ancien message s'il existe
            const existingMessage = document.querySelector('.social-login + .success-message');
            if (existingMessage) {
                existingMessage.remove();
            }

            document.querySelector('.social-login').after(messageDiv);

            // Supprimer le message après 5 secondes
            setTimeout(() => {
                messageDiv.remove();
            }, 5000);
        }, 1500);
    }

    // Lien "Mot de passe oublié"
    forgotPasswordLink.addEventListener('click', function(e) {
        e.preventDefault();
        showTemporaryMessage('Fonctionnalité de réinitialisation de mot de passe - Cette fonctionnalité sera implémentée prochainement', 'info');
    });

    // Lien "Créer un compte"
    registerLink.addEventListener('click', function(e) {
        // Laisser le lien fonctionner normalement
        // Cette fonction peut être utilisée pour d'autres actions si nécessaire
    });

    // Fonction utilitaire pour afficher des messages temporaires
    function showTemporaryMessage(message, type = 'info') {
        const messageDiv = document.createElement('div');
        messageDiv.className = type === 'info' ? 'success-message' : 'error-message';
        messageDiv.innerHTML = `<i class="fas fa-${type === 'info' ? 'info-circle' : 'exclamation-triangle'}"></i> ${message}`;
        messageDiv.style.marginTop = '15px';
        messageDiv.style.marginBottom = '15px';

        // Ajouter au début du formulaire
        loginForm.prepend(messageDiv);

        // Supprimer le message après 5 secondes
        setTimeout(() => {
            messageDiv.remove();
        }, 5000);
    }

    // Auto-remplissage pour le développement
    if (window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1') {
        emailInput.value = 'demo@senum.sn';
        passwordInput.value = 'password';
    }
});