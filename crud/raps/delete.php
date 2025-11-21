<?php
include_once '../../config/conexion.php';

$mensaje = "Error desconocido al intentar eliminar.";

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    $sql_delete = "DELETE FROM RAP WHERE rap_id = $id";

    if (mysqli_query($conexion, $sql_delete)) {
        $mensaje = "RAP eliminado exitosamente.";
    } else {
        $mensaje = "ERROR: No se pudo eliminar el RAP. Asegúrese de que no haya **Juicios de Evaluación** asociados a este RAP (Violación de Clave Foránea).";
    }
} else {
    $mensaje = "ID de RAP no proporcionado.";
}

header("Location: read.php?msg=" . urlencode($mensaje));
exit();
?>