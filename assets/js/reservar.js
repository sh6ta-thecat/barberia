/**
 * assets/js/reservar.js
 * Carga dinámica de horarios disponibles según barbero + servicios + fecha.
 */
document.addEventListener('DOMContentLoaded', () => {
    const API = window.BARBERIA?.apiSlots;
    if (!API) {
        console.error('Falta window.BARBERIA.apiSlots');
        return;
    }

    const selBarbero   = document.getElementById('sel-barbero');
    const selServicios = document.getElementById('sel-servicios');
    const inpFecha     = document.getElementById('inp-fecha');
    const selHora      = document.getElementById('sel-hora');
    const msgSlots     = document.getElementById('msg-slots');
    const form         = document.getElementById('form-reserva');

    if (!selBarbero || !selServicios || !inpFecha || !selHora) return;

    function duracionSeleccionada() {
        let total = 0;
        for (const opt of selServicios.selectedOptions) {
            const m = opt.textContent.match(/\((\d+)\s*min\)/);
            if (m) total += parseInt(m[1], 10);
        }
        return total || 30; // fallback
    }

    function setOpciones(slots, seleccionado = null) {
        selHora.innerHTML = '';
        if (!slots.length) {
            const opt = document.createElement('option');
            opt.value = '';
            opt.textContent = '— Sin horarios disponibles —';
            selHora.appendChild(opt);
            return;
        }
        slots.forEach(h => {
            const opt = document.createElement('option');
            opt.value = h;
            opt.textContent = h;
            if (seleccionado && seleccionado === h) opt.selected = true;
            selHora.appendChild(opt);
        });
    }

    async function cargarSlots() {
        const idBarbero = selBarbero.value;
        const fecha     = inpFecha.value;
        const duracion  = duracionSeleccionada();

        if (!idBarbero || !fecha) {
            setOpciones([]);
            if (msgSlots) msgSlots.textContent = 'Selecciona barbero y fecha para ver horarios.';
            return;
        }

        const previa = selHora.value;
        const url = `${API}?id_barbero=${encodeURIComponent(idBarbero)}&fecha=${encodeURIComponent(fecha)}&duracion=${duracion}`;

        if (msgSlots) msgSlots.textContent = 'Cargando horarios...';

        try {
            const r = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (!r.ok) throw new Error('HTTP ' + r.status);
            const data = await r.json();

            if (data.error) {
                if (msgSlots) msgSlots.textContent = data.error;
                setOpciones([]);
                return;
            }
            setOpciones(data.slots || [], previa);
            if (msgSlots) {
                msgSlots.textContent = (data.slots || []).length
                    ? `${data.slots.length} horario(s) disponible(s) · duración ${duracion} min`
                    : 'No hay horarios disponibles con esa selección.';
            }
        } catch (e) {
            console.error(e);
            if (msgSlots) msgSlots.textContent = 'Error al cargar horarios.';
            setOpciones([]);
        }
    }

    selBarbero.addEventListener('change', cargarSlots);
    inpFecha.addEventListener('change', cargarSlots);
    selServicios.addEventListener('change', cargarSlots);

    if (form) {
        form.addEventListener('submit', (e) => {
            if (!selBarbero.value || !selHora.value || selServicios.selectedOptions.length === 0) {
                e.preventDefault();
                alert('Selecciona barbero, al menos un servicio y una hora.');
            }
        });
    }

    // Carga inicial si ya hay valores (p. ej. al reenviar el form con error)
    if (selBarbero.value && inpFecha.value) cargarSlots();
});