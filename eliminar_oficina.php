<?php
session_start();
include("conexion.php");

// Seguridad: Solo admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') { 
    header("Location: index.php"); 
    exit(); 
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // 1. Obtener el nombre de la oficina antes de intentar borrar
    $query_nombre = "SELECT nombre_oficina FROM oficinas WHERE id = $id";
    $res_nombre = mysqli_query($conexion, $query_nombre);
    $reg_nombre = mysqli_fetch_array($res_nombre);
    $nombre_ofi = $reg_nombre['nombre_oficina'];

    // 2. Intentar borrar
    try {
        $query_del = "DELETE FROM oficinas WHERE id = $id";
        if (mysqli_query($conexion, $query_del)) {
            header("Location: index.php?status=ofi_borrada");
        }
    } catch (mysqli_sql_exception $e) {
        // Si falla por la llave foránea (error 1451)
        header("Location: index.php?status=error_relacion&ofi=" . urlencode($nombre_ofi));
    }
} else {
    header("Location: index.php");
}
exit();
?>