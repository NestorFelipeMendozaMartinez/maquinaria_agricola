<?php
require_once __DIR__ . '/../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportadorMaquinaria {
    private $pdo;
    private $errores = [];
    private $procesados = 0;
    private $logger;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->logger = new AuditoriaLogger($pdo);
    }

    public function importarDesdeExcel($rutaArchivo, $usuarioId) {
        try {
            $spreadsheet = IOFactory::load($rutaArchivo);
            $worksheet = $spreadsheet->getActiveSheet();
            $filas = $worksheet->toArray();

            // Validar encabezados
            $encabezados = array_shift($filas);
            if (!$this->validarEncabezados($encabezados)) {
                $this->errores[] = "Formato de archivo inválido. Encabezados esperados: Tipo, Marca, Modelo, Año, Número Serie, Horas Uso, Estado";
                return $this->obtenerResultado();
            }

            foreach ($filas as $numeroFila => $fila) {
                $this->procesarFilaMaquina($fila, $numeroFila + 2, $usuarioId);
            }

            return $this->obtenerResultado();

        } catch (Exception $e) {
            $this->errores[] = 'Error al leer archivo: ' . $e->getMessage();
            return $this->obtenerResultado();
        }
    }

    private function validarEncabezados($encabezados) {
        $esperados = ['Tipo', 'Marca', 'Modelo', 'Año', 'Número Serie', 'Horas Uso', 'Estado'];
        return count(array_intersect($esperados, $encabezados)) >= 3; // Al menos los 3 primeros obligatorios
    }

    private function procesarFilaMaquina($fila, $numeroFila, $usuarioId) {
        // Validar campos obligatorios
        if (empty($fila[0]) || empty($fila[1]) || empty($fila[2])) {
            $this->errores[] = "Fila {$numeroFila}: Faltan campos obligatorios (Tipo, Marca, Modelo)";
            return;
        }

        try {
            // Verificar duplicados por número de serie
            if (!empty($fila[4])) {
                $stmt = $this->pdo->prepare("SELECT id FROM maquinaria WHERE numero_serie = ?");
                $stmt->execute([$fila[4]]);
                if ($stmt->fetch()) {
                    $this->errores[] = "Fila {$numeroFila}: Número de serie duplicado - {$fila[4]}";
                    return;
                }
            }

            $stmt = $this->pdo->prepare("
                INSERT INTO maquinaria 
                (tipo, marca, modelo, año, numero_serie, horas_uso, estado, fecha_registro)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
            ");

            $datosMaquina = [
                'tipo' => $fila[0],
                'marca' => $fila[1],
                'modelo' => $fila[2],
                'año' => $fila[3] ?? date('Y'),
                'numero_serie' => $fila[4] ?? 'SIN_SERIE_' . time() . '_' . $numeroFila,
                'horas_uso' => $fila[5] ?? 0,
                'estado' => $fila[6] ?? 'activo'
            ];

            $stmt->execute(array_values($datosMaquina));
            $maquinaId = $this->pdo->lastInsertId();

            // Registrar en auditoría
            $this->logger->logCrear('maquinaria', $maquinaId, $datosMaquina);

            $this->procesados++;

        } catch (PDOException $e) {
            $this->errores[] = "Fila {$numeroFila}: " . $e->getMessage();
        }
    }

    private function obtenerResultado() {
        return [
            'procesados' => $this->procesados,
            'errores' => $this->errores,
            'exitosos' => $this->procesados - count($this->errores)
        ];
    }
}

class ImportadorCombustible {
    private $pdo;
    private $errores = [];
    private $procesados = 0;
    private $logger;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->logger = new AuditoriaLogger($pdo);
    }

    public function importarDesdeExcel($rutaArchivo, $usuarioId) {
        try {
            $spreadsheet = IOFactory::load($rutaArchivo);
            $worksheet = $spreadsheet->getActiveSheet();
            $filas = $worksheet->toArray();

            array_shift($filas); // Remover encabezados

            foreach ($filas as $numeroFila => $fila) {
                $this->procesarFilaCombustible($fila, $numeroFila + 2, $usuarioId);
            }

            return $this->obtenerResultado();

        } catch (Exception $e) {
            $this->errores[] = 'Error al leer archivo: ' . $e->getMessage();
            return $this->obtenerResultado();
        }
    }

    private function procesarFilaCombustible($fila, $numeroFila, $usuarioId) {
        // Validar campos obligatorios
        if (empty($fila[0]) || empty($fila[1]) || empty($fila[2]) || empty($fila[3])) {
            $this->errores[] = "Fila {$numeroFila}: Faltan campos obligatorios";
            return;
        }

        try {
            // Buscar máquina por ID o número de serie
            $maquinaId = $this->obtenerMaquinaId($fila[0]);
            if (!$maquinaId) {
                $this->errores[] = "Fila {$numeroFila}: Máquina no encontrada - {$fila[0]}";
                return;
            }

            $stmt = $this->pdo->prepare("
                INSERT INTO combustible 
                (maquinaria_id, fecha, cantidad_litros, costo_por_litro, costo_total, 
                 horas_uso_inicio, horas_uso_fin, operador_id, proveedor, numero_factura)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $cantidad_litros = (float) $fila[2];
            $costo_por_litro = (float) $fila[3];
            $costo_total = $cantidad_litros * $costo_por_litro;

            $datosCombustible = [
                'maquinaria_id' => $maquinaId,
                'fecha' => $fila[1],
                'cantidad_litros' => $cantidad_litros,
                'costo_por_litro' => $costo_por_litro,
                'costo_total' => $costo_total,
                'horas_uso_inicio' => $fila[4] ?? null,
                'horas_uso_fin' => $fila[5] ?? null,
                'operador_id' => $usuarioId,
                'proveedor' => $fila[6] ?? '',
                'numero_factura' => $fila[7] ?? ''
            ];

            $stmt->execute(array_values($datosCombustible));
            $combustibleId = $this->pdo->lastInsertId();

            // Registrar en auditoría
            $this->logger->logCrear('combustible', $combustibleId, $datosCombustible);

            $this->procesados++;

        } catch (PDOException $e) {
            $this->errores[] = "Fila {$numeroFila}: " . $e->getMessage();
        }
    }

    private function obtenerMaquinaId($identificador) {
        // Buscar por ID o número de serie
        $stmt = $this->pdo->prepare("
            SELECT id FROM maquinaria 
            WHERE id = ? OR numero_serie = ? 
            LIMIT 1
        ");
        $stmt->execute([$identificador, $identificador]);
        $result = $stmt->fetch();
        return $result ? $result['id'] : null;
    }

    private function obtenerResultado() {
        return [
            'procesados' => $this->procesados,
            'errores' => $this->errores,
            'exitosos' => $this->procesados - count($this->errores)
        ];
    }
}
?>