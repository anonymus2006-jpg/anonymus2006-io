<?php
// test_db.php - Verifica la conexión a SQL Server usando PDO y muestra tablas básicas
header('Content-Type: text/plain; charset=utf-8');

$serverName = "bernardino\\MSSQLSERVER01"; // Cambia si hace falta
$database = 'PolleriaDB';

try {
    // Para autenticación SQL Server usa: new PDO("sqlsrv:Server=$serverName;Database=$database", $user, $pass);
    $db = new PDO("sqlsrv:Server=$serverName;Database=$database;Integrated Security=SSPI");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Conexión exitosa a `{$database}` en servidor {$serverName}\n\n";

    // Consultar algunas filas de inventario
    $stmt = $db->query("SELECT TOP 10 id, nombre, cantidad FROM inventario");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (!$rows) {
        echo "No se encontraron filas en la tabla inventario.\n";
    } else {
        echo "Inventario (hasta 10 filas):\n";
        foreach ($rows as $r) {
            echo "- [{$r['id']}] {$r['nombre']} -> cantidad={$r['cantidad']}\n";
        }
    }
} catch (Exception $e) {
    http_response_code(500);
    echo "Error conectando a la base de datos: " . $e->getMessage() . "\n";
    echo "Revisa que el driver sqlsrv esté instalado y que el proceso web tenga permisos de Windows o usa auth SQL.\n";
}

?>