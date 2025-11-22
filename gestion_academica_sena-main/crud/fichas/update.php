<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';

$mensaje = "";
$error = "";
$ficha = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $numero_ficha = mysqli_real_escape_string($conexion, $_POST['numero_ficha']);
        $programa_formacion = mysqli_real_escape_string($conexion, $_POST['programa_formacion']);
        $sede_id = mysqli_real_escape_string($conexion, $_POST['sede_id']);

        $sql_update = "UPDATE Ficha SET 
                       numero_ficha = '$numero_ficha', 
                       programa_formacion = '$programa_formacion',
                       sede_id = '$sede_id'
                       WHERE ficha_id = $id";

        if (mysqli_query($conexion, $sql_update)) {
            $mensaje = "Ficha actualizada exitosamente!";

            // Recargar datos
            $sql_select = "SELECT * FROM Ficha WHERE ficha_id = $id";
            $resultado_select = mysqli_query($conexion, $sql_select);
            $ficha = mysqli_fetch_assoc($resultado_select);
        } else {
            $error = "Error al actualizar la ficha: " . mysqli_error($conexion);
        }
    }

    if ($_SERVER["REQUEST_METHOD"] != "POST" || $error) {
        $sql_select = "SELECT * FROM Ficha WHERE ficha_id = $id";
        $resultado_select = mysqli_query($conexion, $sql_select);

        if (mysqli_num_rows($resultado_select) == 1) {
            $ficha = mysqli_fetch_assoc($resultado_select);
        } else {
            $error = "Ficha no encontrada.";
        }
    }
} else {
    $error = "ID de ficha no proporcionado.";
}
?>

<h2>Editar Ficha</h2>

<?php if ($mensaje): ?>
    <p style="color: green; font-weight: bold;"><?php echo $mensaje; ?></p>
<?php endif; ?>
<?php if ($error): ?>
    <p style="color: red; font-weight: bold;"><?php echo $error; ?></p>
<?php endif; ?>

<?php if ($ficha): ?>
<form action="update.php?id=<?php echo htmlspecialchars($id); ?>" method="POST">
    <label for="numero_ficha">Número de Ficha:</label><br>
    <input type="text" id="numero_ficha" name="numero_ficha" value="<?php echo htmlspecialchars($ficha['numero_ficha']); ?>" required><br><br>

    <label for="programa_formacion">Programa de Formación:</label><br>
    <input type="text" id="programa_formacion" name="programa_formacion" value="<?php echo htmlspecialchars($ficha['programa_formacion']); ?>" required><br><br>

    <!-- SEDE -->
    <label for="sede_id">Sede:</label><br>
    <select name="sede_id" id="sede_id" required>
        <option value="">Seleccione una sede</option>

        <?php
        $sql_sedes = "SELECT sede_id, nombre_sede FROM Sede ORDER BY nombre_sede ASC";
        $resultado_sedes = mysqli_query($conexion, $sql_sedes);

        while ($s = mysqli_fetch_assoc($resultado_sedes)) {
            $selected = ($ficha['sede_id'] == $s['sede_id']) ? "selected" : "";
            echo "<option value='{$s['sede_id']}' $selected>" . htmlspecialchars($s['nombre_sede']) . "</option>";
        }
        ?>
    </select><br><br>

    <input type="submit" value="Guardar Cambios">
    <a href="read.php" style="margin-left: 10px;">Volver al listado</a>
</form>
<?php endif; ?>

<?php
include_once '../../includes/footer.php';
?>
