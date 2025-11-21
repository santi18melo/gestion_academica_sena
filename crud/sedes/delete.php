<?php
include_once '../../config/conexion.php';

$mensaje = "Error desconocido al intentar eliminar.";

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    $sql_delete = "DELETE FROM Sede WHERE sede_id = $id";

    if (mysqli_query($conexion, $sql_delete)) {
        $mensaje = "Sede eliminada exitosamente.";
    } else {
        $mensaje = "ERROR: No se pudo eliminar la sede. Asegúrese de que no haya **Instructores** asociados a esta sede (Violación de Clave Foránea).";
    }
} else {
    $mensaje = "ID de sede no proporcionado.";
}

header("Location: read.php?msg=" . urlencode($mensaje));
exit();
?>