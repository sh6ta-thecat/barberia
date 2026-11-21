/**
 * assets/js/admin.js
 * Utilidades para el panel de administración:
 *  - Confirmaciones de borrado
 *  - Filtros de tabla en vivo
 *  - Carga dinámica de barberos en formularios de agenda
 */
document.addEventListener('DOMContentLoaded', () => {

    // Confirmar acciones destructivas
    document.querySelectorAll('form[data-confirm]').forEach(form => {
        form.addEventListener('submit', (e) => {
            const msg = form.getAttribute('data-confirm') || '¿Confirmas esta acción?';
            if (!confirm(msg)) e.preventDefault();
        });
    });

    // Filtro en vivo (input con data-filter="#tabla")
    document.querySelectorAll('input[data-filter]').forEach(inp => {
        const table = document.querySelector(inp.getAttribute('data-filter'));
        if (!table) return;
        inp.addEventListener('input', () => {
            const q = inp.value.trim().toLowerCase();
            table.querySelectorAll('tbody tr').forEach(tr => {
                tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        });
    });

    // Si hay una caja con clase .flash-auto, ocultarla tras 3s
    document.querySelectorAll('.alert-success, .alert-error').forEach(el => {
        setTimeout(() => { el.style.transition = 'opacity .4s'; el.style.opacity = '0'; }, 3000);
        setTimeout(() => el.remove(), 3500);
    });
});