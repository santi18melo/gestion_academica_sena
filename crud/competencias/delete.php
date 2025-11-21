<?php
include_once '../../config/conexion.php';

$mensaje = "Error desconocido al intentar eliminar.";

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    $sql_delete = "DELETE FROM Competencia WHERE competencia_id = $id";

    if (mysqli_query($conexion, $sql_delete)) {
        $mensaje = "Competencia eliminada exitosamente.";
    } else {
        $mensaje = "ERROR: No se pudo eliminar la competencia. Asegúrese de que no haya **RAPs** asociados a esta competencia (Violación de Clave Foránea).";
    }
} else {
    $mensaje = "ID de competencia no proporcionado.";
}

header("Location: read.php?msg=" . urlencode($mensaje));
exit();
?>