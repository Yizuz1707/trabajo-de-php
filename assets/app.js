document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    if (!(button instanceof HTMLButtonElement)) {
        return;
    }

    const field = document.getElementById(button.getAttribute('aria-controls') || '');
    if (!(field instanceof HTMLInputElement)) {
        return;
    }

    button.addEventListener('click', () => {
        const showPassword = field.type === 'password';
        field.type = showPassword ? 'text' : 'password';
        button.textContent = showPassword ? 'Ocultar' : 'Ver';
        button.setAttribute('aria-label', showPassword ? 'Ocultar contraseña' : 'Mostrar contraseña');
        button.setAttribute('aria-pressed', String(showPassword));
    });
});

document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        const message = form.getAttribute('data-confirm');
        if (message && !window.confirm(message)) {
            event.preventDefault();
        }
    });
});
