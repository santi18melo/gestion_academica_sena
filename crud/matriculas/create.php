<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';

$mensaje = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $aprendiz_id = mysqli_real_escape_string($conexion, $_POST['aprendiz_id']);
    $ficha_id = mysqli_real_escape_string($conexion, $_POST['ficha_id']);
    $fecha_registro = date("Y-m-d H:i:s"); // Captura la fecha y hora actual

    // Validación para evitar que el aprendiz ya esté matriculado
    // En este caso, solo permitimos que esté matriculado en una ficha a la vez.
    $check_sql = "SELECT matricula_id FROM Matricula 
                  WHERE aprendiz_id = '$aprendiz_id'";
    $check_result = mysqli_query($conexion, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        $error = "El Aprendiz seleccionado ya se encuentra matriculado en otra ficha. Debe editar su matrícula existente.";
    } else {
        $sql = "INSERT INTO Matricula (aprendiz_id, ficha_id, fecha_registro) 
                VALUES ('$aprendiz_id', '$ficha_id', '$fecha_registro')";

        if (mysqli_query($conexion, $sql)) {
            $mensaje = "Matrícula registrada exitosamente!";
        } else {
            $error = "Error al registrar la matrícula: " . mysqli_error($conexion);
        }
    }
}
?>

<h2>Registrar Nueva Matrícula</h2>

<?php if (!empty($mensaje)): ?>
    <p style="color: green; font-weight: bold;"><?php echo $mensaje; ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p style="color: red; font-weight: bold;"><?php echo $error; ?></p>
<?php endif; ?>

<form action="create.php" method="POST">
    
    <label for="aprendiz_id">Aprendiz a Matricular:</label><br>
    <select id="aprendiz_id" name="aprendiz_id" required>
        <option value="">Seleccione Aprendiz</option>
        <?php
        // Obtener la lista de aprendices
        $aprendices_result = mysqli_query($conexion, "SELECT aprendiz_id, nombre, apellido, documento FROM Aprendiz ORDER BY apellido ASC");
        while($aprendiz = mysqli_fetch_assoc($aprendices_result)) {
            echo "<option value='" . htmlspecialchars($aprendiz['aprendiz_id']) . "'>" 
               . htmlspecialchars($aprendiz['apellido'] . ' ' . $aprendiz['nombre'] . ' (' . $aprendiz['documento'] . ')') . "</option>";
        }
        ?>
    </select><br><br>
    
    <label for="ficha_id">Ficha de Formación:</label><br>
    <select id="ficha_id" name="ficha_id" required>
        <option value="">Seleccione Ficha</option>
        <?php
        // Obtener la lista de fichas
        $fichas_result = mysqli_query($conexion, "SELECT ficha_id, numero_ficha, programa_formacion FROM Ficha ORDER BY numero_ficha ASC");
        while($ficha = mysqli_fetch_assoc($fichas_result)) {
            echo "<option value='" . htmlspecialchars($ficha['ficha_id']) . "'>" 
               . htmlspecialchars($ficha['numero_ficha'] . ' - ' . $ficha['programa_formacion']) . "</option>";
        }
        ?>
    </select><br><br>

    <input type="submit" value="Guardar Matrícula">
    <a href="read.php" style="margin-left: 10px;">Volver al listado</a>
</form>

<?php
include_once '../../includes/footer.php';
?>