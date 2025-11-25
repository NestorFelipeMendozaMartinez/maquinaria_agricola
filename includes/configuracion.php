<?php
class ConfiguracionSistema {
    private $pdo;
    private $cache = [];

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function obtener($categoria, $clave, $valorPorDefecto = null) {
        $claveCompleta = "{$categoria}.{$clave}";
        
        if (isset($this->cache[$claveCompleta])) {
            return $this->cache[$claveCompleta];
        }

        $stmt = $this->pdo->prepare("
            SELECT valor, tipo_dato, valor_por_defecto 
            FROM configuraciones 
            WHERE categoria = ? AND clave = ?
        ");
        $stmt->execute([$categoria, $clave]);
        $config = $stmt->fetch();

        if (!$config) {
            $this->cache[$claveCompleta] = $valorPorDefecto;
            return $valorPorDefecto;
        }

        $valor = $config['valor'] ?? $config['valor_por_defecto'];
        
        // Convertir según tipo
        switch ($config['tipo_dato']) {
            case 'integer':
                $valor = (int) $valor;
                break;
            case 'float':
                $valor = (float) $valor;
                break;
            case 'boolean':
                $valor = filter_var($valor, FILTER_VALIDATE_BOOLEAN);
                break;
            case 'json':
                $valor = json_decode($valor, true);
                break;
        }

        $this->cache[$claveCompleta] = $valor;
        return $valor;
    }

    public function establecer($categoria, $clave, $valor, $usuarioId = null) {
        // Determinar tipo y convertir
        if (is_array($valor) || is_object($valor)) {
            $valorString = json_encode($valor, JSON_UNESCAPED_UNICODE);
            $tipoDato = 'json';
        } elseif (is_bool($valor)) {
            $valorString = $valor ? 'true' : 'false';
            $tipoDato = 'boolean';
        } elseif (is_int($valor)) {
            $valorString = (string) $valor;
            $tipoDato = 'integer';
        } elseif (is_float($valor)) {
            $valorString = (string) $valor;
            $tipoDato = 'float';
        } else {
            $valorString = (string) $valor;
            $tipoDato = 'string';
        }

        $stmt = $this->pdo->prepare("
            INSERT INTO configuraciones (categoria, clave, valor, tipo_dato, modificado_por)
            VALUES (?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE 
            valor = VALUES(valor),
            tipo_dato = VALUES(tipo_dato),
            modificado_por = VALUES(modificado_por),
            fecha_modificacion = CURRENT_TIMESTAMP
        ");

        $resultado = $stmt->execute([$categoria, $clave, $valorString, $tipoDato, $usuarioId]);
        
        // Limpiar cache
        $claveCompleta = "{$categoria}.{$clave}";
        unset($this->cache[$claveCompleta]);

        return $resultado;
    }

    public function obtenerTodasPorCategoria($categoria) {
        $stmt = $this->pdo->prepare("
            SELECT clave, valor, tipo_dato, descripcion, valor_por_defecto
            FROM configuraciones 
            WHERE categoria = ?
            ORDER BY clave
        ");
        $stmt->execute([$categoria]);
        
        $configuraciones = [];
        while ($row = $stmt->fetch()) {
            $valor = $row['valor'] ?? $row['valor_por_defecto'];
            
            switch ($row['tipo_dato']) {
                case 'integer':
                    $valor = (int) $valor;
                    break;
                case 'float':
                    $valor = (float) $valor;
                    break;
                case 'boolean':
                    $valor = filter_var($valor, FILTER_VALIDATE_BOOLEAN);
                    break;
                case 'json':
                    $valor = json_decode($valor, true);
                    break;
            }
            
            $configuraciones[$row['clave']] = [
                'valor' => $valor,
                'descripcion' => $row['descripcion'],
                'tipo_dato' => $row['tipo_dato'],
                'valor_por_defecto' => $row['valor_por_defecto']
            ];
        }
        
        return $configuraciones;
    }

    public function obtenerCategorias() {
        $stmt = $this->pdo->query("
            SELECT DISTINCT categoria 
            FROM configuraciones 
            ORDER BY categoria
        ");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}

// Función helper global
function config($categoria, $clave, $valorPorDefecto = null) {
    global $pdo;
    static $configuracion = null;
    
    if ($configuracion === null) {
        $configuracion = new ConfiguracionSistema($pdo);
    }
    
    return $configuracion->obtener($categoria, $clave, $valorPorDefecto);
}
?>