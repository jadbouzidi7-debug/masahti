document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('registration-form');
    const inputs = form.querySelectorAll('input[required]'); 
    const emailError = document.getElementById('email-error');
    const suivantButton = document.getElementById('suivant');


    const createValidationIcon = (isValid) => {
        const icon = document.createElement('span');
        icon.className = 'validation-icon';
        if (isValid) {
            icon.classList.add('valid-icon');
            icon.textContent = '✓';
        } else {
            icon.classList.add('invalid-icon');
            icon.textContent = '!';
        }
        return icon;
    };

   
    const validateField = (input) => {
        const parent = input.closest('.input-group');
        let isValid = input.checkValidity();
        let errorMessage = '';

        if (input.type === 'email' && !isValid) {
            errorMessage = "Veuillez entrer une adresse email valide (avec un '@').";
        }

        
        parent.querySelectorAll('.validation-icon').forEach(icon => icon.remove());
        
        
        const icon = createValidationIcon(isValid);
        parent.appendChild(icon);

        
        if (input.id === 'email') {
            emailError.textContent = isValid ? '' : errorMessage;
        }

        return isValid;
    };

    
    inputs.forEach(input => {
        input.addEventListener('input', () => {
            validateField(input);
        });
        input.addEventListener('blur', () => {
            validateField(input);
        });
    });

    
    suivantButton.addEventListener('click', () => {
        alert('Action "Suivant" cliquée ! (Vous pouvez ajouter ici la logique pour une prochaine étape)');
    });
});