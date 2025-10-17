document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('formInscription');
    const inputs = form.querySelectorAll('input[required]');
    
    function showError(input, message) {
        let errorDiv = input.parentNode.querySelector('.error');
        if (!errorDiv) {
            errorDiv = document.createElement('div');
            errorDiv.className = 'error';
            input.parentNode.appendChild(errorDiv);
        }
        errorDiv.textContent = message;
        errorDiv.style.color = 'red';
        input.style.borderColor = 'red';
    }
    
    function hideError(input) {
        const errorDiv = input.parentNode.querySelector('.error');
        if (errorDiv) errorDiv.remove();
        input.style.borderColor = '#ddd';
    }
    
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value.trim() === '') {
                showError(this, 'Ce champ est obligatoire.');
            } else {
                hideError(this);
                if (this.id === 'password' && this.value.length < 8) {
                    showError(this, 'Le mot de passe doit faire au moins 8 caractères.');
                }
                if (this.id === 'confirm_password') {
                    const password = document.getElementById('password').value;
                    if (this.value !== password) {
                        showError(this, 'Les mots de passe ne correspondent pas.');
                    }
                }
            }
        });
    });
    
    form.addEventListener('submit', function(event) {
        let isValid = true;
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm_password').value;
        
        if (password.length < 8) {
            showError(document.getElementById('password'), 'Le mot de passe doit faire au moins 8 caractères.');
            isValid = false;
        }
        
        if (password !== confirmPassword) {
            showError(document.getElementById('confirm_password'), 'Les mots de passe ne correspondent pas.');
            isValid = false;
        }
        
        if (!isValid) {
            event.preventDefault();
            alert('Veuillez corriger les erreurs avant de soumettre.');
        }
    });
});