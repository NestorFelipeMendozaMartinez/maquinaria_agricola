<?php
class AuditoriaLogger {
    private $pdo;
    private $usuarioId;
    private $ipAddress;

    public function __construct($pdo, $usuarioId = null) {
        $this->pdo = $pdo;
        $this->usuarioId = $usuarioId ?? ($_SESSION['usuario']['id'] ?? null);
        $this->ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    }

    public function registrarAccion($accion, $tabla, $registroId, $datosAnteriores = null, $datosNuevos = null) {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO auditoria_logs 
                (usuario_id, accion, tabla_afectada, registro_id, datos_anteriores, 
                 datos_nuevos, ip_address, user_agent, fecha_accion)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            
            $stmt->execute([
                $this->usuarioId,
                $accion,
                $tabla,
                $registroId,
                $datosAnteriores ? json_encode($datosAnteriores, JSON_UNESCAPED_UNICODE) : null,
                $datosNuevos ? json_encode($datosNuevos, JSON_UNESCAPED_UNICODE) : null,
                $this->ipAddress,
                $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
            ]);
            
            return $this->pdo->lastInsertId();
        } catch (Exception $e) {
            error_log("Error en auditoría: " . $e->getMessage());
            return false;
        }
    }

    // Métodos específicos
    public function logLogin($usuarioId) {
        return $this->registrarAccion('LOGIN', 'usuarios', $usuarioId, null, [
            'login_time' => date('Y-m-d H:i:s'),
            'ip' => $this->ipAddress
        ]);
    }

    public function logLogout($usuarioId) {
        return $this->registrarAccion('LOGOUT', 'usuarios', $usuarioId, null, [
            'logout_time' => date('Y-m-d H:i:s')
        ]);
    }

    public function logCrear($tabla, $registroId, $datos) {
        return $this->registrarAccion('CREATE', $tabla, $registroId, null, $datos);
    }

    public function logEditar($tabla, $registroId, $datosAnteriores, $datosNuevos) {
        return $this->registrarAccion('UPDATE', $tabla, $registroId, $datosAnteriores, $datosNuevos);
    }

    public function logEliminar($tabla, $registroId, $datos) {
        return $this->registrarAccion('DELETE', $tabla, $registroId, $datos, null);
    }

    public function logView($tabla, $registroId = null) {
        return $this->registrarAccion('VIEW', $tabla, $registroId, null, null);
    }
}

// Función helper para uso rápido
function registrarAccion($accion, $tabla, $registroId = null, $datosAnteriores = null, $datosNuevos = null) {
    global $pdo;
    static $logger = null;
    
    if ($logger === null) {
        $logger = new AuditoriaLogger($pdo);
    }
    
    return $logger->registrarAccion($accion, $tabla, $registroId, $datosAnteriores, $datosNuevos);
}
?>