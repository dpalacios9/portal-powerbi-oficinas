<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recibimos los 3 campos del formulario
    $oficina     = mysqli_real_escape_string($conexion, $_POST['oficina']);
    $descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']);
    $link        = mysqli_real_escape_string($conexion, $_POST['link']);

    // Insertamos incluyendo la nueva columna de descripción
    $query = "INSERT INTO links_powerbi (nombre_oficina, descripcion, url_link) 
              VALUES ('$oficina', '$descripcion', '$link')";
    
    if (mysqli_query($conexion, $query)) {
        header("Location: index.php?status=success");
        exit();
    } else {
        echo "Error al guardar: " . mysqli_error($conexion);
    }
} else {
    header("Location: index.php");
}
?>