// Validation côté client pour les formulaires
document.addEventListener('DOMContentLoaded', function() {
    // Validation du formulaire de connexion
    const loginForm = document.querySelector('form[action*="action=login"]');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            let isValid = true;
            const username = document.getElementById('username');
            const password = document.getElementById('password');
            
            if (!username.value.trim()) {
                showError(username, 'Le nom d\'utilisateur est requis');
                isValid = false;
            }
            
            if (!password.value.trim()) {
                showError(password, 'Le mot de passe est requis');
                isValid = false;
            }
            
            if (!isValid) e.preventDefault();
        });
    }
    
    // Validation du formulaire de création d'utilisateur
    const userForm = document.querySelector('form[action*="admin_users"]');
    if (userForm) {
        userForm.addEventListener('submit', function(e) {
            let isValid = true;
            const username = document.getElementById('username');
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirm_password');
            
            if (!username.value.trim()) {
                showError(username, 'Le nom d\'utilisateur est requis');
                isValid = false;
            }
            
            if (!email.value.trim()) {
                showError(email, 'L\'email est requis');
                isValid = false;
            } else if (!isValidEmail(email.value)) {
                showError(email, 'Format d\'email invalide');
                isValid = false;
            }
            
            if (password && (!password.value.trim() || password.value.length < 6)) {
                showError(password, 'Le mot de passe doit contenir au moins 6 caractères');
                isValid = false;
            }
            
            if (password && confirmPassword && password.value !== confirmPassword.value) {
                showError(confirmPassword, 'Les mots de passe ne correspondent pas');
                isValid = false;
            }
            
            if (!isValid) e.preventDefault();
        });
    }
    
    // Validation du formulaire de thème
    const themeForm = document.querySelector('form[action*="admin_themes"]');
    if (themeForm) {
        themeForm.addEventListener('submit', function(e) {
            let isValid = true;
            const name = document.getElementById('name');
            
            if (!name.value.trim()) {
                showError(name, 'Le nom du thème est requis');
                isValid = false;
            }
            
            if (!isValid) e.preventDefault();
        });
    }
    
    // Validation du formulaire d'idée
    const ideaForm = document.querySelector('form[action*="submit_idea"]');
    if (ideaForm) {
        ideaForm.addEventListener('submit', function(e) {
            let isValid = true;
            const title = document.getElementById('title');
            const theme = document.getElementById('theme_id');
            const description = document.getElementById('description');
            
            if (!title.value.trim()) {
                showError(title, 'Le titre est requis');
                isValid = false;
            }
            
            if (!theme.value) {
                showError(theme, 'Veuillez sélectionner un thème');
                isValid = false;
            }
            
            if (!description.value.trim()) {
                showError(description, 'La description est requise');
                isValid = false;
            } else if (description.value.trim().length < 20) {
                showError(description, 'La description doit contenir au moins 20 caractères');
                isValid = false;
            }
            
            if (!isValid) e.preventDefault();
        });
    }
    
    // Validation du formulaire d'évaluation
    const evaluationForm = document.querySelector('form[action*="evaluate_idea"]');
    if (evaluationForm) {
        evaluationForm.addEventListener('submit', function(e) {
            let isValid = true;
            const score = document.getElementById('score');
            const comment = document.getElementById('comment');
            
            if (!score.value || score.value < 1 || score.value > 10) {
                showError(score, 'Veuillez entrer une note entre 1 et 10');
                isValid = false;
            }
            
            if (!comment.value.trim()) {
                showError(comment, 'Le commentaire est requis');
                isValid = false;
            } else if (comment.value.trim().length < 10) {
                showError(comment, 'Le commentaire doit contenir au moins 10 caractères');
                isValid = false;
            }
            
            if (!isValid) e.preventDefault();
        });
    }
    
    function showError(input, message) {
        const formGroup = input.parentElement;
        let errorDiv = formGroup.querySelector('.error-text');
        
        if (!errorDiv) {
            errorDiv = document.createElement('div');
            errorDiv.className = 'error-text';
            formGroup.appendChild(errorDiv);
        }
        
        errorDiv.textContent = message;
        errorDiv.style.color = 'red';
        errorDiv.style.fontSize = '0.875em';
        errorDiv.style.marginTop = '5px';
        input.classList.add('error');
    }
    
    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    // Supprimer les messages d'erreur lors de la saisie
    const inputs = document.querySelectorAll('input, textarea, select');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            this.classList.remove('error');
            const errorText = this.parentElement.querySelector('.error-text');
            if (errorText) errorText.remove();
        });
    });
});