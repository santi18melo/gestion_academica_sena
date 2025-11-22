<?php
// Solo necesita la conexión para la redirección inmediata
include_once '../../config/conexion.php';

$mensaje = "Error desconocido al intentar eliminar.";

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // 1. Obtener la ruta de la foto antes de eliminar
    $sql_select = "SELECT foto_ruta FROM Instructor WHERE instructor_id = $id";
    $resultado_select = mysqli_query($conexion, $sql_select);
    $instructor = mysqli_fetch_assoc($resultado_select);

    // 2. Consulta SQL de ELIMINACIÓN
    $sql_delete = "DELETE FROM Instructor WHERE instructor_id = $id";

    if (mysqli_query($conexion, $sql_delete)) {
        $mensaje = "Instructor eliminado exitosamente.";
        
        // 3. Eliminar la imagen del servidor si existe
        if ($instructor && !empty($instructor['foto_ruta']) && $instructor['foto_ruta'] != 'default.png') {
            $ruta_archivo = "../../assets/fotos_instructores/" . $instructor['foto_ruta'];
            if (file_exists($ruta_archivo)) {
                unlink($ruta_archivo);
            }
        }
    } else {
        // En caso de error (e.g., violación de clave foránea)
        $mensaje = "ERROR: No se pudo eliminar el instructor. Puede estar asociado a alguna actividad (Violación de Clave Foránea).";
    }
} else {
    $mensaje = "ID de instructor no proporcionado.";
}

// Redireccionar al listado de instructores
header("Location: read.php?msg=" . urlencode($mensaje));
exit();
?>