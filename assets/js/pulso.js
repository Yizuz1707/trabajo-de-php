// Interacciones de la Revista PULSO

document.addEventListener('DOMContentLoaded', () => {
    const navToggle = document.querySelector('.nav-toggle');
    const navLinks = document.querySelector('.nav-links');

    if (navToggle && navLinks) {
        const closeNav = () => {
            navToggle.setAttribute('aria-expanded', 'false');
            navLinks.classList.remove('is-open');
        };

        navToggle.addEventListener('click', () => {
            const isExpanded = navToggle.getAttribute('aria-expanded') === 'true';
            navToggle.setAttribute('aria-expanded', String(!isExpanded));
            navLinks.classList.toggle('is-open', !isExpanded);
        });

        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', closeNav);
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') closeNav();
        });
    }

    // 1. Selector de Frecuencias (Tabs: Rabia, Memoria, Esperanza)
    const frequencyData = {
        '01': {
            quote: 'El ruido aparece cuando la conversación dejó a demasiadas personas fuera.',
            sub: 'DERECHO A LA CIUDAD, VIOLENCIA Y ESPACIOS PARA EXISTIR.',
            colorAccent: 'MUEVE?'
        },
        '02': {
            quote: 'Cantar lo que no se olvida es la única forma de no volver a perderlo.',
            sub: 'ARCHIVOS VIVOS, TRADICIÓN Y RESISTENCIA COMUNITARIA.',
            colorAccent: 'RECUERDA?'
        },
        '03': {
            quote: 'La pista de baile sigue siendo el territorio libre que nadie pudo privatizar.',
            sub: 'FUTUROS POSIBLES, AUTOGESTIÓN Y NUEVAS COMUNIDADES.',
            colorAccent: 'CONECTA?'
        }
    };

    const tabs = document.querySelectorAll('.freq-tab');
    const quoteText = document.querySelector('.freq-quote-text');
    const quoteFoot = document.querySelector('.freq-quote-foot');
    const headlineAccent = document.querySelector('.freq-headline .accent-lime');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');

            const id = tab.getAttribute('data-id');
            const data = frequencyData[id];

            if (data && quoteText && quoteFoot) {
                quoteText.style.opacity = '0';
                setTimeout(() => {
                    quoteText.textContent = data.quote;
                    quoteFoot.textContent = data.sub;
                    if (headlineAccent) headlineAccent.textContent = data.colorAccent;
                    quoteText.style.opacity = '1';
                }, 200);
            }
        });
    });

    // 2. Suscripción al Boletín (Newsletter)
    const newsletterForm = document.getElementById('newsletterForm');
    if (newsletterForm) {
        const feedback = document.getElementById('nlFeedback');
        const submitBtn = newsletterForm.querySelector('.nl-submit-btn');

        const mostrarFeedback = (mensaje, esError) => {
            if (!feedback) return;
            feedback.textContent = mensaje;
            feedback.hidden = false;
            feedback.classList.toggle('is-error', esError);
            feedback.classList.toggle('is-success', !esError);
            feedback.setAttribute('role', esError ? 'alert' : 'status');
        };

        newsletterForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const emailInput = document.getElementById('nlEmail');
            const termsInput = document.getElementById('nlTerms');
            const csrfInput = document.getElementById('nlCsrfToken');
            const email = emailInput ? emailInput.value.trim() : '';
            const csrfToken = csrfInput ? csrfInput.value : '';

            if (!email) {
                mostrarFeedback('Por favor ingresa un correo electrónico válido.', true);
                return;
            }

            if (termsInput && !termsInput.checked) {
                mostrarFeedback('Debes aceptar el aviso de privacidad para suscribirte.', true);
                return;
            }

            if (submitBtn) submitBtn.disabled = true;

            try {
                const response = await fetch('controllers/newsletter.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        email,
                        csrf_token: csrfToken,
                        acepta_terminos: termsInput && termsInput.checked ? '1' : '0'
                    })
                });
                const result = await response.json();

                if (response.ok && result.success) {
                    mostrarFeedback(result.message || '¡Gracias por entrar en frecuencia! Te has suscrito exitosamente.', false);
                    newsletterForm.reset();
                } else {
                    mostrarFeedback(result.message || 'Hubo un inconveniente al procesar tu suscripción.', true);
                }
            } catch (err) {
                console.error('No se pudo confirmar la suscripción al boletín.', err);
                mostrarFeedback('No se pudo confirmar la suscripción. Revisa tu conexión e inténtalo de nuevo.', true);
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    }
});
