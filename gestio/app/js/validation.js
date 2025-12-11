/**
 * Validació bàsica de formularis
 */

document.addEventListener('DOMContentLoaded', () => {
    const forms = document.querySelectorAll('form');

    forms.forEach(form => {
        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
});

function validatePassword(password) {
    // Exemple min 8 caràcters
    return password.length >= 8;
}
