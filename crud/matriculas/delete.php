<?php
include_once '../../config/conexion.php';

$mensaje = "Error desconocido al intentar eliminar.";

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    $sql_delete = "DELETE FROM Matricula WHERE matricula_id = $id";

    if (mysqli_query($conexion, $sql_delete)) {
        $mensaje = "Matrícula eliminada exitosamente.";
    } else {
        $mensaje = "ERROR: No se pudo eliminar la matrícula: " . mysqli_error($conexion);
    }
} else {
    $mensaje = "ID de matrícula no proporcionado.";
}

header("Location: read.php?msg=" . urlencode($mensaje));
exit();
?>
