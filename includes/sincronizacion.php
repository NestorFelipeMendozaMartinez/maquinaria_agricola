<?php
// includes/sincronizacion.php
require_once '../config/sqlite_config.php';

class SincronizadorDatos {
    private $sqlite;
    private $mysql;
    private $log = [];

    public function __construct($mysql_pdo) {
        // Inicializa el manejador de SQLite
        $this->sqlite = new SQLiteManager();
        $this->mysql = $mysql_pdo;
    }

    public function sincronizarTodo() {
        try {
            // Verificar conexión a internet
            if (!$this->sqlite->verificarConexionInternet()) {
                throw new Exception("No hay conexión a internet");
            }

            $this->log[] = "✅ Conexión a internet verificada.";

            // Aquí luego iría la lógica de sincronización...
            // Ejemplo: $this->sincronizarMaquinaria();
            //          $this->sincronizarCombustible();

        } catch (Exception $e) {
            $this->log[] = "❌ Error: " . $e->getMessage();
        }
    }

    public function obtenerLog() {
        return $this->log;
    }
}
?>
