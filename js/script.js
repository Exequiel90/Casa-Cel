// js/scripts.js - Funciones generales (opcional)
// Este archivo puede contener funciones compartidas entre todos los módulos

// Función helper para detectar la ruta base
function getBasePath() {
    const path = window.location.pathname;
    const segments = path.split('/');
    // Buscar 'casa_cel' en los segmentos
    const index = segments.indexOf('casa_cel');
    if (index !== -1) {
        return window.location.origin + '/' + segments.slice(1, index + 1).join('/');
    }
    return window.location.origin;
}

// Configuración global
window.APP_CONFIG = {
    BASE_PATH: getBasePath()
};

// Función para mostrar loading en botones
function toggleButtonLoading(button, loading = true) {
    if (loading) {
        button.dataset.originalText = button.innerHTML;
        button.disabled = true;
        button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Procesando...';
    } else {
        button.disabled = false;
        button.innerHTML = button.dataset.originalText || button.innerHTML;
    }
}

// Función para confirmar eliminación
function confirmarEliminacion(mensaje = '¿Está seguro que desea eliminar este registro?') {
    return confirm(mensaje);
}

// Auto-cerrar alertas después de 5 segundos
document.addEventListener('DOMContentLoaded', function () {
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});

// Prevenir doble submit en formularios
document.addEventListener('DOMContentLoaded', function () {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function (e) {
            const submitButton = this.querySelector('button[type="submit"]');
            if (submitButton && !submitButton.disabled) {
                toggleButtonLoading(submitButton, true);
            }
        });
    });
});