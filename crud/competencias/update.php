<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';

$mensaje = "";
$error = "";
$competencia = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $codigo_competencia = mysqli_real_escape_string($conexion, $_POST['codigo_competencia']);
        $descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']);

        $sql_update = "UPDATE Competencia SET 
                       codigo_competencia = '$codigo_competencia', 
                       descripcion = '$descripcion' 
                       WHERE competencia_id = $id";

        if (mysqli_query($conexion, $sql_update)) {
            $mensaje = "Competencia actualizada exitosamente!";
            // Recargar datos
            $sql_select = "SELECT * FROM Competencia WHERE competencia_id = $id";
            $resultado_select = mysqli_query($conexion, $sql_select);
            $competencia = mysqli_fetch_assoc($resultado_select);
        } else {
            $error = "Error al actualizar la competencia: " . mysqli_error($conexion);
        }
    }

    if ($_SERVER["REQUEST_METHOD"] != "POST" || $error) {
        $sql_select = "SELECT * FROM Competencia WHERE competencia_id = $id";
        $resultado_select = mysqli_query($conexion, $sql_select);
        
        if (mysqli_num_rows($resultado_select) == 1) {
            $competencia = mysqli_fetch_assoc($resultado_select);
        } else {
            $error = "Competencia no encontrada.";
        }
    }
} else {
    $error = "ID de competencia no proporcionado.";
}
?>

<h2>Editar Competencia</h2>

<?php if (!empty($mensaje)): ?>
    <p style="color: green; font-weight: bold;"><?php echo $mensaje; ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p style="color: red; font-weight: bold;"><?php echo $error; ?></p>
<?php endif; ?>

<?php if ($competencia): ?>
    <form action="update.php?id=<?php echo htmlspecialchars($id); ?>" method="POST">
        
        <label for="codigo_competencia">Código de Competencia:</label><br>
        <input type="text" id="codigo_competencia" name="codigo_competencia" value="<?php echo htmlspecialchars($competencia['codigo_competencia']); ?>" required><br><br>

        <label for="descripcion">Descripción:</label><br>
        <textarea id="descripcion" name="descripcion" rows="5" cols="50" required><?php echo htmlspecialchars($competencia['descripcion']); ?></textarea><br><br>

        <input type="submit" value="Guardar Cambios">
        <a href="read.php" style="margin-left: 10px;">Volver al listado</a>
    </form>
<?php endif; ?>

<?php
include_once '../../includes/footer.php';
?>