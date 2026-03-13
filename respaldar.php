<?php
session_start();
// Solo el administrador puede ejecutar respaldos
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') { 
    header("Location: index.php"); 
    exit(); 
}

include("conexion.php");

// 1. Configuración de carpetas
$carpeta_backup = "backups";
if (!file_exists($carpeta_backup)) {
    mkdir($carpeta_backup, 0777, true);
}

// 2. Configuración de base de datos
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "portal_reportes";

// 3. Nombre del archivo
$fecha = date("Y-m-d_H-i-s");
$nombre_sql = $carpeta_backup . "/db_backup_" . $fecha . ".sql";
// Ruta absoluta para evitar confusiones en Mac
$ruta_absoluta = __DIR__ . "/" . $nombre_sql;

// 4. Comando para MAC (XAMPP usa esta ruta para mysqldump)
$comando = "/Applications/XAMPP/xamppfiles/bin/mysqldump --user=$db_user --password=$db_pass $db_name > $ruta_absoluta 2>&1";

// Ejecutar comando
exec($comando, $salida, $resultado);

if ($resultado === 0) {
    // Crear log de texto
    $nombre_log = $carpeta_backup . "/arquitectura_" . $fecha . ".txt";
    $contenido_log = "Respaldo realizado con éxito en Mac el: " . date("Y-m-d H:i:s");
    file_put_contents($nombre_log, $contenido_log);

    header("Location: index.php?status=backup_ok");
} else {
    echo "Error al generar el respaldo.<br>";
    echo "Código de error: " . $resultado . "<br>";
    echo "Detalle: " . implode("\n", $salida);
}
?>