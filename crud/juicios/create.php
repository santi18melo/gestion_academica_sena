<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';

$mensaje = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $aprendiz_id = mysqli_real_escape_string($conexion, $_POST['aprendiz_id']);
    $rap_id = mysqli_real_escape_string($conexion, $_POST['rap_id']);
    $resultado = mysqli_real_escape_string($conexion, $_POST['resultado']);
    $fecha_registro = date("Y-m-d H:i:s");

    // Evitar duplicidad (mismo aprendiz y RAP)
    $check_sql = "SELECT juicio_id FROM JuicioEvaluacion 
                  WHERE aprendiz_id = '$aprendiz_id' AND rap_id = '$rap_id'";
    $check_result = mysqli_query($conexion, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        $error = "Ya existe un juicio registrado para este Aprendiz y este RAP.";
    } else {
        $sql = "INSERT INTO JuicioEvaluacion (aprendiz_id, rap_id, resultado, fecha_registro) 
                VALUES ('$aprendiz_id', '$rap_id', '$resultado', '$fecha_registro')";

        if (mysqli_query($conexion, $sql)) {
            $mensaje = "Juicio de Evaluación registrado exitosamente!";
        } else {
            $error = "Error al registrar el juicio: " . mysqli_error($conexion);
        }
    }
}
?>

<h2>Registrar Nuevo Juicio de Evaluación</h2>

<?php if ($mensaje): ?>
    <p style="color: green; font-weight: bold;"><?php echo $mensaje; ?></p>
<?php endif; ?>
<?php if ($error): ?>
    <p style="color: red; font-weight: bold;"><?php echo $error; ?></p>
<?php endif; ?>

<form action="create.php" method="POST">
    <label for="aprendiz_id">Aprendiz:</label><br>
    <select id="aprendiz_id" name="aprendiz_id" required>
        <option value="">Seleccione Aprendiz</option>
        <?php
        $aprendices_result = mysqli_query($conexion, "SELECT aprendiz_id, nombre, apellido, documento FROM Aprendiz ORDER BY apellido ASC");
        while($aprendiz = mysqli_fetch_assoc($aprendices_result)) {
            echo "<option value='" . htmlspecialchars($aprendiz['aprendiz_id']) . "'>" 
               . htmlspecialchars($aprendiz['apellido'] . ' ' . $aprendiz['nombre'] . ' (' . $aprendiz['documento'] . ')') . "</option>";
        }
        ?>
    </select><br><br>

    <label for="rap_id">Resultado de Aprendizaje (RAP):</label><br>
    <select id="rap_id" name="rap_id" required>
        <option value="">Seleccione RAP</option>
        <?php
        $raps_result = mysqli_query($conexion, "SELECT rap_id, codigo_rap, descripcion FROM RAP ORDER BY codigo_rap ASC");
        while($rap = mysqli_fetch_assoc($raps_result)) {
            $descripcion_corta = substr($rap['descripcion'], 0, 50) . '...';
            echo "<option value='" . htmlspecialchars($rap['rap_id']) . "'>" 
               . htmlspecialchars($rap['codigo_rap'] . ' - ' . $descripcion_corta) . "</option>";
        }
        ?>
    </select><br><br>

    <label for="resultado">Resultado:</label><br>
    <select id="resultado" name="resultado" required>
        <option value="" disabled selected>Seleccione Calificación</option>
        <option value="1">Aprobado (Cumple)</option>
        <option value="0">No Aprobado (No Cumple)</option>
    </select><br><br>

    <input type="submit" value="Guardar Juicio">
    <a href="read.php" style="margin-left: 10px;">Volver al listado</a>
</form>

<?php
include_once '../../includes/footer.php';
?>
