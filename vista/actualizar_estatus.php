<?php
session_start();
$server = "localhost";
$user   = "root";
$pass   = "";
$db     = "vetcare";

// Conexión
$conexion = new mysqli($server, $user, $pass, $db);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_cita = $_POST['id_cita'];
    $nuevo_estatus = $_POST['nuevo_estatus'];
    
    // Actualizar el estatus de la cita
    $sql = "UPDATE citas SET id_estatus = '$nuevo_estatus' WHERE id_cita = '$id_cita'";
    
    if ($conexion->query($sql)) {
        header("Location: misCitas.php?exito=Estatus de cita actualizado correctamente");
    } else {
        header("Location: misCitas.php?error=Error al actualizar el estatus: " . $conexion->error);
    }
} else {
    header("Location: misCitas.php");
}

$conexion->close();
?>