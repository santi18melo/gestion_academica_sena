<?php
// Solo necesita la conexión, no el header/footer para la redirección
include_once '../../config/conexion.php';

// Variable de mensaje para la redirección
$mensaje = "Error desconocido al intentar eliminar.";

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // 1. Antes de eliminar, obtener la ruta de la foto (opcional)
    $sql_select = "SELECT foto_ruta FROM Aprendiz WHERE aprendiz_id = $id";
    $resultado_select = mysqli_query($conexion, $sql_select);
    $aprendiz = mysqli_fetch_assoc($resultado_select);

    // 2. Consulta SQL de ELIMINACIÓN
    $sql_delete = "DELETE FROM Aprendiz WHERE aprendiz_id = $id";

    if (mysqli_query($conexion, $sql_delete)) {
        $mensaje = "Aprendiz eliminado exitosamente.";
        
        // 3. Eliminar la imagen del servidor si existe
        if ($aprendiz && !empty($aprendiz['foto_ruta']) && $aprendiz['foto_ruta'] != 'default.png') {
            $ruta_archivo = "../../assets/fotos_aprendices/" . $aprendiz['foto_ruta'];
            if (file_exists($ruta_archivo)) {
                unlink($ruta_archivo);
            }
        }
    } else {
        // En caso de error (e.g., violación de clave foránea)
        $mensaje = "ERROR: No se pudo eliminar el aprendiz. Posiblemente esté asociado a una Matrícula o un Juicio (Violación de Clave Foránea).";
    }
} else {
    $mensaje = "ID de aprendiz no proporcionado.";
}

// Redireccionar al listado de aprendices (parte del CRUD que debe ser básico)
header("Location: read.php?msg=" . urlencode($mensaje));
exit();
?>