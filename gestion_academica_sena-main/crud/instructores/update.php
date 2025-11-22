<?php
include_once '../../config/conexion.php';
include_once '../../helpers.php';
include_once '../../includes/header.php';

$mensaje = "";
$error = "";
$instructor = null; 

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // Procesar formulario POST
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        try {
            $documento = mysqli_real_escape_string($conexion, $_POST['documento']);
            $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
            $apellido = mysqli_real_escape_string($conexion, $_POST['apellido']);
            $email = mysqli_real_escape_string($conexion, $_POST['email']);
            $sede_id = mysqli_real_escape_string($conexion, $_POST['sede_id']);
            $foto_actual = $_POST['foto_actual'] ?? '';

            $foto_ruta = manejarFoto($_FILES['foto'], "../../assets/fotos_instructores/", $foto_actual);

            $sql_update = "UPDATE Instructor SET 
                           documento='$documento', 
                           nombre='$nombre', 
                           apellido='$apellido', 
                           email='$email', 
                           sede_id='$sede_id', 
                           foto_ruta='$foto_ruta'
                           WHERE instructor_id=$id";

            if (mysqli_query($conexion, $sql_update)) {
                $mensaje = "Instructor actualizado exitosamente!";
                $resultado_select = mysqli_query($conexion, "SELECT * FROM Instructor WHERE instructor_id=$id");
                $instructor = mysqli_fetch_assoc($resultado_select);
            } else {
                $error .= "Error al actualizar el instructor: " . mysqli_error($conexion);
            }
        } catch (Exception $e) {
            $error .= $e->getMessage();
        }
    }

    // Cargar datos para mostrar en formulario (si no es POST)
    if (!$instructor) {
        $resultado_select = mysqli_query($conexion, "SELECT * FROM Instructor WHERE instructor_id=$id");
        if (mysqli_num_rows($resultado_select) == 1) {
            $instructor = mysqli_fetch_assoc($resultado_select);
        } else {
            $error = "Instructor no encontrado.";
        }
    }
} else {
    $error = "ID de instructor no proporcionado.";
}
?>

<h2>Editar Instructor</h2>

<?php if ($mensaje): ?>
<p style="color: green; font-weight: bold;"><?php echo $mensaje; ?></p>
<?php endif; ?>
<?php if ($error): ?>
<p style="color: red; font-weight: bold;"><?php echo $error; ?></p>
<?php endif; ?>

<?php if ($instructor): ?>
<form action="update.php?id=<?php echo htmlspecialchars($id); ?>" method="POST" enctype="multipart/form-data">
    <label for="documento">Documento:</label><br>
    <input type="text" name="documento" value="<?php echo htmlspecialchars($instructor['documento']); ?>" required><br><br>

    <label for="nombre">Nombre:</label><br>
    <input type="text" name="nombre" value="<?php echo htmlspecialchars($instructor['nombre']); ?>" required><br><br>

    <label for="apellido">Apellido:</label><br>
    <input type="text" name="apellido" value="<?php echo htmlspecialchars($instructor['apellido']); ?>" required><br><br>

    <label for="email">Email:</label><br>
    <input type="email" name="email" value="<?php echo htmlspecialchars($instructor['email']); ?>" required><br><br>

    <label for="sede_id">Sede:</label><br>
    <select name="sede_id" required>
        <option value="">Seleccione una Sede</option>
        <?php
        $sedes_result = mysqli_query($conexion, "SELECT sede_id, nombre_sede FROM Sede");
        while($sede = mysqli_fetch_assoc($sedes_result)) {
            $selected = ($sede['sede_id'] == $instructor['sede_id']) ? 'selected' : '';
            echo "<option value='".htmlspecialchars($sede['sede_id'])."' $selected>".htmlspecialchars($sede['nombre_sede'])."</option>";
        }
        ?>
    </select><br><br>

    <p>Foto Actual:</p>
    <img src='../../assets/fotos_instructores/<?php echo empty($instructor['foto_ruta']) ? 'default.png' : htmlspecialchars($instructor['foto_ruta']); ?>' alt='Foto Actual' class='img-perfil'><br><br>

    <input type="hidden" name="foto_actual" value="<?php echo htmlspecialchars($instructor['foto_ruta']); ?>">

    <label for="foto">Cambiar Foto:</label><br>
    <input type="file" name="foto" accept="image/*"><br><br>

    <input type="submit" value="Guardar Cambios">
    <a href="read.php" style="margin-left: 10px;">Volver al listado</a>
</form>
<?php endif; ?>

<?php include_once '../../includes/footer.php'; ?>
