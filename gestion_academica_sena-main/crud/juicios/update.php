<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';

$mensaje = "";
$error = "";
$juicio = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    // Si se envió el formulario
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $resultado = isset($_POST['resultado']) ? intval($_POST['resultado']) : 0;

        // Usar prepared statement para mayor seguridad
        $stmt_update = $conexion->prepare("UPDATE JuicioEvaluacion SET resultado = ? WHERE juicio_id = ?");
        $stmt_update->bind_param("ii", $resultado, $id);

        if ($stmt_update->execute()) {
            $mensaje = "Juicio de Evaluación actualizado exitosamente!";
        } else {
            $error = "Error al actualizar el juicio: " . $stmt_update->error;
        }
        $stmt_update->close();
    }

    // Cargar datos del juicio con JOIN
    $stmt_select = $conexion->prepare("SELECT J.*, 
                                              A.nombre, A.apellido, A.documento, 
                                              R.codigo_rap, R.descripcion 
                                       FROM JuicioEvaluacion J
                                       JOIN Aprendiz A ON J.aprendiz_id = A.aprendiz_id
                                       JOIN RAP R ON J.rap_id = R.rap_id
                                       WHERE J.juicio_id = ?");
    $stmt_select->bind_param("i", $id);
    $stmt_select->execute();
    $resultado_select = $stmt_select->get_result();

    if ($resultado_select && $resultado_select->num_rows === 1) {
        $juicio = $resultado_select->fetch_assoc();
    } else {
        $error = "Juicio no encontrado.";
    }

    $stmt_select->close();
} else {
    $error = "ID de juicio no proporcionado o inválido.";
}
?>

<h2>Editar Juicio de Evaluación</h2>

<!-- Botón para volver al inicio -->
<a href="../../index.php" class="btn-volver" style="display:inline-block; margin-bottom:15px; padding:8px 15px; background-color:#3498db; color:white; text-decoration:none; border-radius:5px;">
     Volver al inicio
</a>

<?php if ($mensaje): ?>
    <p style="color: green; font-weight: bold;"><?php echo htmlspecialchars($mensaje); ?></p>
<?php endif; ?>
<?php if ($error): ?>
    <p style="color: red; font-weight: bold;"><?php echo htmlspecialchars($error); ?></p>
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

