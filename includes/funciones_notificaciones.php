<?php
// includes/funciones_notificaciones.php

function enviarNotificacionPush($mensaje, $tipo = 'info') {
    echo "
    <script>
        if ('Notification' in window) {
            if (Notification.permission === 'granted') {
                mostrarNotificacion('$mensaje', '$tipo');
            } else if (Notification.permission !== 'denied') {
                Notification.requestPermission().then(permission => {
                    if (permission === 'granted') {
                        mostrarNotificacion('$mensaje', '$tipo');
                    }
                });
            }
        }
    </script>
    ";
}
