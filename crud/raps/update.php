<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';

$mensaje = "";
$error = "";
$rap = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $codigo_rap = mysqli_real_escape_string($conexion, $_POST['codigo_rap']);
        $descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']);
        $competencia_id = mysqli_real_escape_string($conexion, $_POST['competencia_id']);

        $sql_update = "UPDATE RAP SET 
                       codigo_rap = '$codigo_rap', 
                       descripcion = '$descripcion',
                       competencia_id = '$competencia_id'
                       WHERE rap_id = $id";

        if (mysqli_query($conexion, $sql_update)) {
            $mensaje = "RAP actualizado exitosamente!";
            // Recargar datos
            $sql_select = "SELECT * FROM RAP WHERE rap_id = $id";
            $resultado_select = mysqli_query($conexion, $sql_select);
            $rap = mysqli_fetch_assoc($resultado_select);
        } else {
            $error = "Error al actualizar el RAP: " . mysqli_error($conexion);
        }
    }

    if ($_SERVER["REQUEST_METHOD"] != "POST" || $error) {
        $sql_select = "SELECT * FROM RAP WHERE rap_id = $id";
        $resultado_select = mysqli_query($conexion, $sql_select);
        
        if (mysqli_num_rows($resultado_select) == 1) {
            $rap = mysqli_fetch_assoc($resultado_select);
        } else {
            $error = "RAP no encontrado.";
        }
    }
} else {
    $error = "ID de RAP no proporcionado.";
}
?>

<h2>Editar Resultado de Aprendizaje (RAP)</h2>

<?php if (!empty($mensaje)): ?>
    <p style="color: green; font-weight: bold;"><?php echo $mensaje; ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p style="color: red; font-weight: bold;"><?php echo $error; ?></p>
<?php endif; ?>

<?php if ($rap): ?>
    <form action="update.php?id=<?php echo htmlspecialchars($id); ?>" method="POST">
        
        <label for="competencia_id">Competencia Asociada:</label><br>
        <select id="competencia_id" name="competencia_id" required>
            <option value="">Seleccione una Competencia</option>
            <?php
            // Obtener la lista de competencias
            $competencias_result = mysqli_query($conexion, "SELECT competencia_id, codigo_competencia FROM Competencia ORDER BY codigo_competencia ASC");
            while($competencia = mysqli_fetch_assoc($competencias_result)) {
                // Selecciona la competencia actual del RAP
                $selected = ($competencia['competencia_id'] == $rap['competencia_id']) ? 'selected' : '';
                echo "<option value='" . htmlspecialchars($competencia['competencia_id']) . "' $selected>" . htmlspecialchars($competencia['codigo_competencia']) . "</option>";
            }
            ?>
        </select><br><br>
        
        <label for="codigo_rap">Código RAP:</label><br>
        <input type="text" id="codigo_rap" name="codigo_rap" value="<?php echo htmlspecialchars($rap['codigo_rap']); ?>" required><br><br>

        <label for="descripcion">Descripción del RAP:</label><br>
        <textarea id="descripcion" name="descripcion" rows="5" cols="50" required><?php echo htmlspecialchars($rap['descripcion']); ?></textarea><br><br>


        <input type="submit" value="Guardar Cambios">
        <a href="read.php" style="margin-left: 10px;">Volver al listado</a>
    </form>
<?php endif; ?>

<?php
include_once '../../includes/footer.php';
?>