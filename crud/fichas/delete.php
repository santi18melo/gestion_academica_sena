<?php
include_once '../../config/conexion.php';

$mensaje = "Error desconocido al intentar eliminar.";

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    $sql_delete = "DELETE FROM Ficha WHERE ficha_id = $id";

    if (mysqli_query($conexion, $sql_delete)) {
        $mensaje = "Ficha eliminada exitosamente.";
    } else {
        $mensaje = "ERROR: No se pudo eliminar la ficha. Asegúrese de que no haya aprendices matriculados en esta ficha (violación de clave foránea).";
    }
} else {
    $mensaje = "ID de ficha no proporcionado.";
}

// Redirigir a read.php con mensaje
header("Location: read.php?msg=" . urlencode($mensaje));
exit();
?>
