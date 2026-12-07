/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Gestor de Sesión del Alumno en Cliente (Sincronizado con BD y Código de Clase)
 * ====================================================================
 */

const FaunaSession = {
    KEYS: {
        NOMBRE: 'fp_alumno_nombre',
        CLASE: 'fp_alumno_clase',
        PUNTOS: 'fp_alumno_puntos',
        HISTORIAL: 'fp_alumno_historial',
        VISTOS: 'fp_animales_vistos'
    },

    getNombre: function () {
        return sessionStorage.getItem(this.KEYS.NOMBRE) || '';
    },

    getCodigoClase: function () {
        return sessionStorage.getItem(this.KEYS.CLASE) || '';
    },

    setNombre: function (nombre, codigoClase) {
        const limpio = String(nombre || '').trim().substring(0, 120);
        if (!limpio) return false;
        sessionStorage.setItem(this.KEYS.NOMBRE, limpio);
        if (codigoClase) {
            sessionStorage.setItem(this.KEYS.CLASE, String(codigoClase).trim());
        }
        if (sessionStorage.getItem(this.KEYS.PUNTOS) === null) {
            sessionStorage.setItem(this.KEYS.PUNTOS, '0');
        }
        if (sessionStorage.getItem(this.KEYS.HISTORIAL) === null) {
            sessionStorage.setItem(this.KEYS.HISTORIAL, JSON.stringify([]));
        }
        this.actualizarBarraSuperior();
        return true;
    },

    sincronizarDesdeServidor: function (datos) {
        if (!datos || !datos.nombre_completo) return;
        sessionStorage.setItem(this.KEYS.NOMBRE, datos.nombre_completo);
        sessionStorage.setItem(this.KEYS.CLASE, datos.codigo_clase || '');
        sessionStorage.setItem(this.KEYS.PUNTOS, String(datos.puntos_totales || 0));
        if (Array.isArray(datos.animales_vistos_ids)) {
            sessionStorage.setItem(this.KEYS.VISTOS, JSON.stringify(datos.animales_vistos_ids));
        }
        this.actualizarBarraSuperior();
    },

    tieneSesionActiva: function () {
        return this.getNombre().length > 0;
    },

    getPuntos: function () {
        const p = parseInt(sessionStorage.getItem(this.KEYS.PUNTOS) || '0', 10);
        return isNaN(p) ? 0 : p;
    },

    setPuntos: function (total) {
        const val = Math.max(0, parseInt(total || 0, 10));
        sessionStorage.setItem(this.KEYS.PUNTOS, String(val));
        this.actualizarBarraSuperior();
        return val;
    },

    sumarPuntos: function (puntosNuevos) {
        const actual = this.getPuntos();
        const nuevoTotal = actual + Math.max(0, parseInt(puntosNuevos || 0, 10));
        sessionStorage.setItem(this.KEYS.PUNTOS, String(nuevoTotal));
        this.actualizarBarraSuperior();
        return nuevoTotal;
    },

    registrarResultadoPartida: function (resultado) {
        const historial = this.getHistorial();
        const porc = resultado.porcentaje || 0;
        const calif10 = (porc / 10).toFixed(1);
        const esEvalFinal = (resultado.modalidadClave === 'desafio_final' && resultado.nivel === 'experto');

        historial.unshift({
            fecha: new Date().toLocaleTimeString('es-MX', { hour: '2-digit', minute: '2-digit' }),
            modalidad: resultado.modalidad || 'Desafío',
            modalidadClave: resultado.modalidadClave || '',
            nivel: resultado.nivel || 'explorador',
            modo: resultado.modo || 10,
            puntos: resultado.puntos || 0,
            aciertosPrimerIntento: resultado.aciertosPrimerIntento || 0,
            reintentos: resultado.reintentos || 0,
            totalReactivos: resultado.totalReactivos || 0,
            porcentaje: porc,
            calificacionBase10: calif10,
            esEvaluacionFinal: esEvalFinal,
            aprobado: esEvalFinal ? (porc >= 80) : null,
            estrellas: resultado.estrellas || 1
        });
        sessionStorage.setItem(this.KEYS.HISTORIAL, JSON.stringify(historial));
    },

    getHistorial: function () {
        try {
            const raw = sessionStorage.getItem(this.KEYS.HISTORIAL);
            return raw ? JSON.parse(raw) : [];
        } catch (e) {
            return [];
        }
    },

    registrarAnimalVisto: function (animalId) {
        try {
            const vistos = this.getAnimalesVistos();
            const idInt = parseInt(animalId, 10);
            if (idInt > 0 && !vistos.includes(idInt)) {
                vistos.push(idInt);
                sessionStorage.setItem(this.KEYS.VISTOS, JSON.stringify(vistos));
            }
        } catch (e) {}
    },

    getAnimalesVistos: function () {
        try {
            const raw = sessionStorage.getItem(this.KEYS.VISTOS);
            return raw ? JSON.parse(raw) : [];
        } catch (e) {
            return [];
        }
    },

    terminarAventura: function (baseUrl) {
        sessionStorage.removeItem(this.KEYS.NOMBRE);
        sessionStorage.removeItem(this.KEYS.CLASE);
        sessionStorage.removeItem(this.KEYS.PUNTOS);
        sessionStorage.removeItem(this.KEYS.HISTORIAL);
        sessionStorage.removeItem(this.KEYS.VISTOS);
        window.location.href = (baseUrl || '') + '/alumno/salir';
    },

    actualizarBarraSuperior: function () {
        const nombre = this.getNombre();
        const codigo = this.getCodigoClase();
        const puntos = this.getPuntos();

        const elNombre = document.getElementById('navAlumnoNombre');
        const elCodigo = document.getElementById('navAlumnoCodigoClase');
        const elPuntos = document.getElementById('navAlumnoPuntos');
        const bloqueEstado = document.getElementById('navBloqueExplorador');
        const btnTerminar = document.getElementById('navBtnTerminar');

        if (elNombre) {
            elNombre.textContent = nombre ? nombre : 'Explorador(a)';
        }
        if (elCodigo) {
            if (codigo) {
                elCodigo.textContent = codigo;
                elCodigo.style.display = 'inline-block';
            } else {
                elCodigo.style.display = 'none';
            }
        }
        if (elPuntos) {
            elPuntos.textContent = puntos;
        }
        if (bloqueEstado) {
            bloqueEstado.style.display = 'inline-flex';
        }
        if (btnTerminar) {
            btnTerminar.style.display = nombre ? 'inline-block' : 'none';
        }
    }
};

document.addEventListener('DOMContentLoaded', function () {
    FaunaSession.actualizarBarraSuperior();
});
