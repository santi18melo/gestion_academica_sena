<?php
include_once '../../config/conexion.php';

$mensaje = "Error desconocido al intentar eliminar.";

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    $sql_delete = "DELETE FROM JuicioEvaluacion WHERE juicio_id = $id";

    if (mysqli_query($conexion, $sql_delete)) {
        $mensaje = "Juicio de Evaluación eliminado exitosamente.";
    } else {
        $mensaje = "ERROR: No se pudo eliminar el juicio: " . mysqli_error($conexion);
    }
} else {
    $mensaje = "ID de juicio no proporcionado.";
}

header("Location: read.php?msg=" . urlencode($mensaje));
exit();
?>
