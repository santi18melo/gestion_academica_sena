<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';

$mensaje = "";
$error = "";
$matricula = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        // Solo se actualiza la ficha_id y la fecha de modificación
        $ficha_id = mysqli_real_escape_string($conexion, $_POST['ficha_id']);
        $fecha_modificacion = date("Y-m-d H:i:s"); 

        $sql_update = "UPDATE Matricula SET 
                       ficha_id = '$ficha_id', 
                       fecha_registro = '$fecha_modificacion'
                       WHERE matricula_id = $id";

        if (mysqli_query($conexion, $sql_update)) {
            $mensaje = "Matrícula actualizada (Ficha cambiada) exitosamente!";
            // Recargar datos
            $sql_select = "SELECT M.*, A.nombre, A.apellido, A.documento 
                           FROM Matricula M
                           JOIN Aprendiz A ON M.aprendiz_id = A.aprendiz_id
                           WHERE M.matricula_id = $id";
            $resultado_select = mysqli_query($conexion, $sql_select);
            $matricula = mysqli_fetch_assoc($resultado_select);
        } else {
            $error = "Error al actualizar la matrícula: " . mysqli_error($conexion);
        }
    }

    if ($_SERVER["REQUEST_METHOD"] != "POST" || $error) {
        // Cargar datos de la Matrícula y Aprendiz
        $sql_select = "SELECT M.*, A.nombre, A.apellido, A.documento 
                       FROM Matricula M
                       JOIN Aprendiz A ON M.aprendiz_id = A.aprendiz_id
                       WHERE M.matricula_id = $id";
                       
        $resultado_select = mysqli_query($conexion, $sql_select);
        
        if (mysqli_num_rows($resultado_select) == 1) {
            $matricula = mysqli_fetch_assoc($resultado_select);
        } else {
            $error = "Matrícula no encontrada.";
        }
    }
} else {
    $error = "ID de matrícula no proporcionado.";
}
?>

<h2>Editar Matrícula (Cambio de Ficha)</h2>

<?php if (!empty($mensaje)): ?>
    <p style="color: green; font-weight: bold;"><?php echo $mensaje; ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p style="color: red; font-weight: bold;"><?php echo $error; ?></p>
<?php endif; ?>

<?php if ($matricula): ?>
    <form action="update.php?id=<?php echo htmlspecialchars($id); ?>" method="POST">
        
        <p><strong>Aprendiz Matriculado:</strong> <?php echo htmlspecialchars($matricula['nombre'] . ' ' . $matricula['apellido'] . ' (' . $matricula['documento'] . ')'); ?></p>
        <p><strong>Fecha Original de Registro:</strong> <?php echo htmlspecialchars($matricula['fecha_registro']); ?></p>
        <hr>
        
        <label for="ficha_id">Cambiar a Nueva Ficha:</label><br>
        <select id="ficha_id" name="ficha_id" required>
            <option value="">Seleccione Ficha</option>
            <?php
            // Obtener la lista de fichas
            $fichas_result = mysqli_query($conexion, "SELECT ficha_id, numero_ficha, programa_formacion FROM Ficha ORDER BY numero_ficha ASC");
            while($ficha = mysqli_fetch_assoc($fichas_result)) {
                // Selecciona la ficha actual
                $selected = ($ficha['ficha_id'] == $matricula['ficha_id']) ? 'selected' : '';
                echo "<option value='" . htmlspecialchars($ficha['ficha_id']) . "' $selected>" 
                   . htmlspecialchars($ficha['numero_ficha'] . ' - ' . $ficha['programa_formacion']) . "</option>";
            }
            ?>
        </select><br><br>

        <input type="submit" value="Guardar Cambio de Ficha">
        <a href="read.php" style="margin-left: 10px;">Volver al listado</a>
    </form>
<?php endif; ?>

<?php
include_once '../../includes/footer.php';
?>