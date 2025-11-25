// assets/js/sw-notifications.js

function mostrarNotificacion(mensaje, tipo = 'info') {
    let icono = '/assets/icons/icon-192.png';
    let titulo = '🚜 Sistema de Maquinaria';

    switch (tipo) {
        case 'warning':
            icono = '/assets/icons/icon-warning.png';
            break;
        case 'error':
            icono = '/assets/icons/icon-error.png';
            break;
        case 'success':
            icono = '/assets/icons/icon-success.png';
            break;
    }

    // Notificación del navegador
    new Notification(titulo, {
        body: mensaje,
        icon: icono,
        vibrate: [100, 50, 100]
    });
}
