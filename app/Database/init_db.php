<?php

$dbDir = __DIR__ . '/../../writable/database';
if (!is_dir($dbDir)) {
    mkdir($dbDir, 0775, true);
}

$dbPath = $dbDir . '/pos_store.sqlite';
$db = new SQLite3($dbPath);
$db->busyTimeout(3000);
$db->exec('PRAGMA foreign_keys = ON;');

$db->exec('
CREATE TABLE IF NOT EXISTS productos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    codigo_barra TEXT NOT NULL UNIQUE,
    nombre TEXT NOT NULL,
    precio REAL NOT NULL DEFAULT 0,
    stock INTEGER NOT NULL DEFAULT 0,
    stock_minimo INTEGER NOT NULL DEFAULT 5
);

CREATE TABLE IF NOT EXISTS ventas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    total REAL NOT NULL DEFAULT 0,
    metodo_pago TEXT NOT NULL DEFAULT "Efectivo",
    fecha TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS detalle_ventas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    venta_id INTEGER NOT NULL,
    producto_id INTEGER NOT NULL,
    cantidad INTEGER NOT NULL,
    precio_unitario REAL NOT NULL,
    FOREIGN KEY (venta_id) REFERENCES ventas(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);
');

$count = (int) $db->querySingle('SELECT COUNT(*) FROM productos');
if ($count === 0) {
    $productos = [
        ['7801001000015', 'Café Grano Seleccionado 500g', 8990, 24, 6],
        ['7801001000022', 'Aceite de Oliva Extra Virgen 500ml', 6490, 18, 5],
        ['7801001000039', 'Arroz Grado 1 Premium 1kg', 1690, 45, 10],
        ['7801001000046', 'Leche Entera Natural 1L', 1250, 32, 12],
        ['7801001000053', 'Miel Multiflora Artesanal 450g', 5490, 4, 6],
        ['7801001000060', 'Chocolate Bitter 70% Cacao 100g', 3290, 15, 5],
        ['7801001000077', 'Té Verde Orgánico 20 Bolsitas', 2490, 3, 5],
        ['7801001000084', 'Harina Integral Molino 1kg', 1490, 28, 8],
        ['7801001000091', 'Jugo Natural Naranja 1.5L', 2190, 19, 6],
        ['7801001000107', 'Galletas Avena y Pasas 250g', 1890, 2, 5],
        ['7801001000114', 'Queso Mantecoso Laminado 500g', 5890, 14, 5],
        ['7801001000121', 'Agua Mineral Sin Gas 1.6L', 1090, 40, 10]
    ];

    $stmt = $db->prepare('INSERT INTO productos (codigo_barra, nombre, precio, stock, stock_minimo) VALUES (:cb, :nom, :pre, :stk, :min)');
    foreach ($productos as $p) {
        $stmt->bindValue(':cb', $p[0], SQLITE3_TEXT);
        $stmt->bindValue(':nom', $p[1], SQLITE3_TEXT);
        $stmt->bindValue(':pre', $p[2], SQLITE3_FLOAT);
        $stmt->bindValue(':stk', $p[3], SQLITE3_INTEGER);
        $stmt->bindValue(':min', $p[4], SQLITE3_INTEGER);
        $stmt->execute();
        $stmt->reset();
    }

    // Venta inicial de demostración
    $fechaDemo = date('Y-m-d H:i:s', strtotime('-2 hours'));
    $db->exec("INSERT INTO ventas (total, metodo_pago, fecha) VALUES (15480, 'Débito', '$fechaDemo')");
    $ventaId = $db->lastInsertRowID();
    $db->exec("INSERT INTO detalle_ventas (venta_id, producto_id, cantidad, precio_unitario) VALUES ($ventaId, 1, 1, 8990)");
    $db->exec("INSERT INTO detalle_ventas (venta_id, producto_id, cantidad, precio_unitario) VALUES ($ventaId, 2, 1, 6490)");
}

echo "Base de datos SQLite3 inicializada correctamente en $dbPath\n";