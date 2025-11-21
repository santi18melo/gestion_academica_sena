<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';

$mensaje = "";
$error = "";
$juicio = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        // Solo se actualiza el resultado y la fecha de modificación
        $resultado = mysqli_real_escape_string($conexion, $_POST['resultado']);
        $fecha_modificacion = date("Y-m-d H:i:s"); 

        $sql_update = "UPDATE JuicioEvaluacion SET 
                       resultado = '$resultado', 
                       fecha_registro = '$fecha_modificacion'
                       WHERE juicio_id = $id";

        if (mysqli_query($conexion, $sql_update)) {
            $mensaje = "Juicio de Evaluación actualizado exitosamente!";
            // Recargar datos
            $sql_select = "SELECT * FROM JuicioEvaluacion WHERE juicio_id = $id";
            $resultado_select = mysqli_query($conexion, $sql_select);
            $juicio = mysqli_fetch_assoc($resultado_select);
        } else {
            $error = "Error al actualizar el juicio: " . mysqli_error($conexion);
        }
    }

    if ($_SERVER["REQUEST_METHOD"] != "POST" || $error) {
        // Cargar datos del Juicio, Aprendiz y RAP para precargar
        $sql_select = "SELECT J.*, A.nombre, A.apellido, A.documento, R.codigo_rap, R.descripcion 
                       FROM JuicioEvaluacion J
                       JOIN Aprendiz A ON J.aprendiz_id = A.aprendiz_id
                       JOIN RAP R ON J.rap_id = R.rap_id
                       WHERE J.juicio_id = $id";
                       
        $resultado_select = mysqli_query($conexion, $sql_select);
        
        if (mysqli_num_rows($resultado_select) == 1) {
            $juicio = mysqli_fetch_assoc($resultado_select);
        } else {
            $error = "Juicio no encontrado.";
        }
    }
} else {
    $error = "ID de juicio no proporcionado.";
}
?>

<h2>Editar Juicio de Evaluación</h2>

<?php if (!empty($mensaje)): ?>
    <p style="color: green; font-weight: bold;"><?php echo $mensaje; ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p style="color: red; font-weight: bold;"><?php echo $error; ?></p>
<?php endif; ?>

<?php if ($juicio): ?>
    <form action="update.php?id=<?php echo htmlspecialchars($id); ?>" method="POST">
        
        <p><strong>Aprendiz:</strong> <?php echo htmlspecialchars($juicio['nombre'] . ' ' . $juicio['apellido'] . ' (' . $juicio['documento'] . ')'); ?></p>
        <p><strong>RAP Evaluado:</strong> <?php echo htmlspecialchars($juicio['codigo_rap']); ?></p>
        <p><strong>Descripción:</strong> <?php echo nl2br(htmlspecialchars($juicio['descripcion'])); ?></p>
        <hr>
        
        <label for="resultado">Modificar Resultado:</label><br>
        <select id="resultado" name="resultado" required>
            <option value="1" <?php echo ($juicio['resultado'] == 1) ? 'selected' : ''; ?>>Aprobado (Cumple)</option>
            <option value="0" <?php echo ($juicio['resultado'] == 0) ? 'selected' : ''; ?>>No Aprobado (No Cumple)</option>
        </select><br><br>

        <input type="submit" value="Guardar Cambios">
        <a href="read.php" style="margin-left: 10px;">Volver al listado</a>
    </form>
<?php endif; ?>

<?php
include_once '../../includes/footer.php';
?>