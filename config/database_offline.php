<?php
try {
    // Base de datos local (archivo .sqlite)
    $sqlite = new PDO("sqlite:" . __DIR__ . "/offline_data.sqlite");

    // Activar modo de errores
    $sqlite->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Crear tablas si no existen
    $sqlite->exec("
        CREATE TABLE IF NOT EXISTS maquinaria_offline (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            tipo TEXT,
            marca TEXT,
            modelo TEXT,
            año INTEGER,
            numero_serie TEXT,
            horas_uso INTEGER,
            estado TEXT,
            sincronizado INTEGER DEFAULT 0
        );

        CREATE TABLE IF NOT EXISTS combustible_offline (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            maquinaria_id INTEGER,
            fecha TEXT,
            cantidad_litros REAL,
            precio_por_litro REAL,
            operador TEXT,
            sincronizado INTEGER DEFAULT 0
        );
    ");

    echo "✅ Base de datos SQLite local lista";
} catch (PDOException $e) {
    echo "❌ Error con SQLite: " . $e->getMessage();
}
?>
