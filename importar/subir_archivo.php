<?php
session_start();
require_once '../config/conexion.php';

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'administrador') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Importar Datos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h3 class="mb-0"><i class="fas fa-file-import"></i> Importar Datos desde Excel/CSV</h3>
            </div>
            <div class="card-body">
                <!-- Pestañas -->
                <ul class="nav nav-tabs mb-4" id="importTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="maquinaria-tab" data-bs-toggle="tab" 
                                data-bs-target="#maquinaria" type="button" role="tab">
                            <i class="fas fa-tractor"></i> Maquinaria
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="combustible-tab" data-bs-toggle="tab" 
                                data-bs-target="#combustible" type="button" role="tab">
                            <i class="fas fa-gas-pump"></i> Combustible
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="importTabsContent">
                    <!-- Pestaña Maquinaria -->
                    <div class="tab-pane fade show active" id="maquinaria" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6">
                                <form id="formImportarMaquinaria" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label for="archivoMaquinaria" class="form-label">Seleccionar Archivo</label>
                                        <input type="file" class="form-control" id="archivoMaquinaria" 
                                               name="archivo" accept=".xlsx,.xls,.csv" required>
                                        <div class="form-text">
                                            Formatos: Excel (.xlsx, .xls) y CSV (.csv)
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" 
                                                   id="validarDuplicados" name="validar_duplicados" checked>
                                            <label class="form-check-label" for="validarDuplicados">
                                                Validar números de serie duplicados
                                            </label>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-upload"></i> Importar Maquinaria
                                    </button>
                                </form>

                                <!-- Barra de progreso -->
                                <div id="progresoMaquinaria" class="mt-3" style="display: none;">
                                    <div class="progress">
                                        <div class="progress-bar progress-bar-striped progress-bar-animated" 
                                             role="progressbar" style="width: 0%"></div>
                                    </div>
                                    <small class="text-muted">Procesando archivo...</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-header">
                                        <h6 class="mb-0"><i class="fas fa-info-circle"></i> Formato Requerido</h6>
                                    </div>
                                    <div class="card-body">
                                        <p class="small">El archivo debe contener estas columnas (en orden):</p>
                                        <table class="table table-sm table-bordered">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>Columna</th>
                                                    <th>Obligatorio</th>
                                                    <th>Ejemplo</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr><td>Tipo</td><td>✅</td><td>Tractor</td></tr>
                                                <tr><td>Marca</td><td>✅</td><td>John Deere</td></tr>
                                                <tr><td>Modelo</td><td>✅</td><td>5075E</td></tr>
                                                <tr><td>Año</td><td>❌</td><td>2023</td></tr>
                                                <tr><td>Número Serie</td><td>❌</td><td>JD123456</td></tr>
                                                <tr><td>Horas Uso</td><td>❌</td><td>150</td></tr>
                                                <tr><td>Estado</td><td>❌</td><td>activo</td></tr>
                                            </tbody>
                                        </table>
                                        <a href="../templates/plantilla_maquinaria.xlsx" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-download"></i> Descargar Plantilla
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Resultados -->
                        <div id="resultadosMaquinaria" class="mt-3"></div>
                    </div>

                    <!-- Pestaña Combustible -->
                    <div class="tab-pane fade" id="combustible" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6">
                                <form id="formImportarCombustible" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label for="archivoCombustible" class="form-label">Seleccionar Archivo</label>
                                        <input type="file" class="form-control" id="archivoCombustible" 
                                               name="archivo" accept=".xlsx,.xls,.csv" required>
                                    </div>

                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-upload"></i> Importar Combustible
                                    </button>
                                </form>

                                <!-- Barra de progreso -->
                                <div id="progresoCombustible" class="mt-3" style="display: none;">
                                    <div class="progress">
                                        <div class="progress-bar progress-bar-striped progress-bar-animated" 
                                             role="progressbar" style="width: 0%"></div>
                                    </div>
                                    <small class="text-muted">Procesando archivo...</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-header">
                                        <h6 class="mb-0"><i class="fas fa-info-circle"></i> Formato Requerido</h6>
                                    </div>
                                    <div class="card-body">
                                        <p class="small">El archivo debe contener estas columnas:</p>
                                        <table class="table table-sm table-bordered">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>Columna</th>
                                                    <th>Obligatorio</th>
                                                    <th>Ejemplo</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr><td>ID Máquina/Serie</td><td>✅</td><td>1 o JD123456</td></tr>
                                                <tr><td>Fecha</td><td>✅</td><td>2024-01-15</td></tr>
                                                <tr><td>Litros</td><td>✅</td><td>50.00</td></tr>
                                                <tr><td>Costo/Litro</td><td>✅</td><td>3.50</td></tr>
                                                <tr><td>Horas Inicio</td><td>❌</td><td>100.00</td></tr>
                                                <tr><td>Horas Fin</td><td>❌</td><td>108.50</td></tr>
                                                <tr><td>Proveedor</td><td>❌</td><td>Estación Central</td></tr>
                                                <tr><td>N° Factura</td><td>❌</td><td>FAC-001</td></tr>
                                            </tbody>
                                        </table>
                                        <a href="../templates/plantilla_combustible.xlsx" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-download"></i> Descargar Plantilla
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Resultados -->
                        <div id="resultadosCombustible" class="mt-3"></div>
                    </div>
                </div>

                <div class="mt-4">
                    <a href="../dashboard_admin.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver al Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/importador.js"></script>
</body>
</html>