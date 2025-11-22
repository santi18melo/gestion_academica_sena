<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';

$mensaje = "";
$error = "";
$sede = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $nombre_sede = mysqli_real_escape_string($conexion, $_POST['nombre_sede']);
        $direccion = mysqli_real_escape_string($conexion, $_POST['direccion']);

        $sql_update = "UPDATE Sede SET 
                       nombre_sede = '$nombre_sede', 
                       direccion = '$direccion' 
                       WHERE sede_id = $id";

        if (mysqli_query($conexion, $sql_update)) {
            $mensaje = "Sede actualizada exitosamente!";
            // Recargar datos
            $sql_select = "SELECT * FROM Sede WHERE sede_id = $id";
            $resultado_select = mysqli_query($conexion, $sql_select);
            $sede = mysqli_fetch_assoc($resultado_select);
        } else {
            $error = "Error al actualizar la sede: " . mysqli_error($conexion);
        }
    }

    if ($_SERVER["REQUEST_METHOD"] != "POST" || $error) {
        $sql_select = "SELECT * FROM Sede WHERE sede_id = $id";
        $resultado_select = mysqli_query($conexion, $sql_select);
        
        if (mysqli_num_rows($resultado_select) == 1) {
            $sede = mysqli_fetch_assoc($resultado_select);
        } else {
            $error = "Sede no encontrada.";
        }
    }
} else {
    $error = "ID de sede no proporcionado.";
}
?>

<h2>Editar Sede</h2>

<?php if (!empty($mensaje)): ?>
    <p style="color: green; font-weight: bold;"><?php echo $mensaje; ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p style="color: red; font-weight: bold;"><?php echo $error; ?></p>
<?php endif; ?>

<?php if ($sede): ?>
    <form action="update.php?id=<?php echo htmlspecialchars($id); ?>" method="POST">
        
        <label for="nombre_sede">Nombre de Sede:</label><br>
        <input type="text" id="nombre_sede" name="nombre_sede" value="<?php echo htmlspecialchars($sede['nombre_sede']); ?>" required><br><br>

        <label for="direccion">Dirección:</label><br>
        <input type="text" id="direccion" name="direccion" value="<?php echo htmlspecialchars($sede['direccion']); ?>" required><br><br>

        <input type="submit" value="Guardar Cambios">
        <a href="read.php" style="margin-left: 10px;">Volver al listado</a>
    </form>
<?php endif; ?>

<?php
include_once '../../includes/footer.php';
?>