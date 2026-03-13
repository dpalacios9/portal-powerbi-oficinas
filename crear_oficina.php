<?php
session_start();
include("conexion.php");

if ($_SESSION['rol'] == 'admin' && isset($_POST['nueva_oficina'])) {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nueva_oficina']);
    
    $query = "INSERT INTO oficinas (nombre_oficina) VALUES ('$nombre')";
    mysqli_query($conexion, $query);
}

header("Location: index.php");
exit();
?>