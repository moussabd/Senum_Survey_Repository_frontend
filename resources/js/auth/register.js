// register.js
document.addEventListener('DOMContentLoaded', function() {
    const registerForm = document.getElementById('registerForm');
    const passwordInput = document.getElementById('password');
    const passwordConfirmInput = document.getElementById('password_confirmation');
    const termsCheckbox = document.getElementById('terms');

    // Validation en temps réel du mot de passe
    if (passwordInput) {
        passwordInput.addEventListener('input', validatePassword);
        passwordConfirmInput.addEventListener('input', validatePasswordConfirmation);
    }

    // Validation du formulaire avant soumission
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            if (!validateForm()) {
                e.preventDefault();
                showFormError('Veuillez corriger les erreurs dans le formulaire.');
            }
        });
    }

    // Boutons sociaux
    const googleBtn = document.getElementById('googleRegister');
    const microsoftBtn = document.getElementById('microsoftRegister');

    if (googleBtn) {
        googleBtn.addEventListener('click', function() {
            window.location.href = '/auth/google';
        });
    }

    if (microsoftBtn) {
        microsoftBtn.addEventListener('click', function() {
            window.location.href = '/auth/microsoft';
        });
    }

    // Fonctions de validation
    function validatePassword() {
        const password = passwordInput.value;
        const errors = [];

        if (password.length < 6) {
            errors.push('Le mot de passe doit contenir au moins 6 caractères');
        }

        updatePasswordErrors(errors);
        return errors.length === 0;
    }

    function validatePasswordConfirmation() {
        const password = passwordInput.value;
        const confirmation = passwordConfirmInput.value;

        if (confirmation && password !== confirmation) {
            showFieldError('password_confirmation', 'Les mots de passe ne correspondent pas');
            return false;
        } else {
            clearFieldError('password_confirmation');
            return true;
        }
    }

    function validateForm() {
        let isValid = true;

        // Validation du nom
        const nameInput = document.getElementById('name');
        if (!nameInput.value.trim()) {
            showFieldError('name', 'Le nom est requis');
            isValid = false;
        } else {
            clearFieldError('name');
        }

        // Validation de l'email
        const emailInput = document.getElementById('email');
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailInput.value.trim()) {
            showFieldError('email', 'L\'email est requis');
            isValid = false;
        } else if (!emailRegex.test(emailInput.value)) {
            showFieldError('email', 'Veuillez entrer un email valide');
            isValid = false;
        } else {
            clearFieldError('email');
        }

        // Validation du mot de passe
        if (!validatePassword()) {
            isValid = false;
        }

        // Validation de la confirmation
        if (!validatePasswordConfirmation()) {
            isValid = false;
        }

        // Validation des conditions
        if (!termsCheckbox.checked) {
            showFieldError('terms', 'Vous devez accepter les conditions d\'utilisation');
            isValid = false;
        } else {
            clearFieldError('terms');
        }

        return isValid;
    }

    // Fonctions utilitaires
    function updatePasswordErrors(errors) {
        const errorContainer = passwordInput.closest('.form-group').querySelector('.error-message');

        if (errors.length > 0) {
            if (!errorContainer) {
                const errorDiv = document.createElement('div');
                errorDiv.className = 'error-message';
                errorDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${errors[0]}`;
                passwordInput.closest('.form-group').appendChild(errorDiv);
            } else {
                errorContainer.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${errors[0]}`;
            }
        } else if (errorContainer) {
            errorContainer.remove();
        }
    }

    function showFieldError(fieldName, message) {
        const field = document.getElementById(fieldName);
        if (!field) return;

        const formGroup = field.closest('.form-group');
        let errorContainer = formGroup.querySelector('.error-message');

        if (!errorContainer) {
            errorContainer = document.createElement('div');
            errorContainer.className = 'error-message';
            formGroup.appendChild(errorContainer);
        }

        errorContainer.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
        field.classList.add('error');
    }

    function clearFieldError(fieldName) {
        const field = document.getElementById(fieldName);
        if (!field) return;

        const formGroup = field.closest('.form-group');
        const errorContainer = formGroup.querySelector('.error-message');

        if (errorContainer) {
            errorContainer.remove();
        }

        field.classList.remove('error');
    }

    function showFormError(message) {
        let errorDiv = document.querySelector('.general-error');

        if (!errorDiv) {
            errorDiv = document.createElement('div');
            errorDiv.className = 'error-message general-error';
            registerForm.insertBefore(errorDiv, registerForm.firstChild);
        }

        errorDiv.innerHTML = `<i class="fas fa-exclamation-triangle"></i> ${message}`;

        // Scroll vers l'erreur
        errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    // Animation de focus sur les champs
    const inputs = document.querySelectorAll('.form-control');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });

        input.addEventListener('blur', function() {
            if (!this.value) {
                this.parentElement.classList.remove('focused');
            }
        });
    });
});