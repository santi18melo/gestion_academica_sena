<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';

$mensaje = "";
$error = "";
$instructor = null; 

// 1. Obtener el ID del instructor a editar
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // 2. Procesar el formulario POST (ACTUALIZAR DATOS)
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $documento = mysqli_real_escape_string($conexion, $_POST['documento']);
        $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
        $apellido = mysqli_real_escape_string($conexion, $_POST['apellido']);
        $email = mysqli_real_escape_string($conexion, $_POST['email']);
        $sede_id = mysqli_real_escape_string($conexion, $_POST['sede_id']);
        $foto_actual = mysqli_real_escape_string($conexion, $_POST['foto_actual']); 

        $foto_ruta = $foto_actual; // Mantener la foto anterior por defecto
        
        // Manejo de la subida de nueva foto
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $nombre_archivo = basename($_FILES['foto']['name']);
            $ruta_destino = "../../assets/fotos_instructores/" . $nombre_archivo;
            
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_destino)) {
                $foto_ruta = $nombre_archivo; // Asignar la nueva foto
            } else {
                $error .= "Error al subir la nueva foto. ";
            }
        }

        // Consulta SQL de ACTUALIZACIÓN
        $sql_update = "UPDATE Instructor SET 
                       documento = '$documento', 
                       nombre = '$nombre', 
                       apellido = '$apellido', 
                       email = '$email', 
                       sede_id = '$sede_id', 
                       foto_ruta = '$foto_ruta' 
                       WHERE instructor_id = $id";

        if (empty($error) && mysqli_query($conexion, $sql_update)) {
            $mensaje = "Instructor actualizado exitosamente!";
            // Recargar datos
            $sql_select = "SELECT * FROM Instructor WHERE instructor_id = $id";
            $resultado_select = mysqli_query($conexion, $sql_select);
            $instructor = mysqli_fetch_assoc($resultado_select);
        } else {
            $error .= "Error al actualizar el instructor: " . mysqli_error($conexion);
        }
    }

    // 3. Cargar datos del Instructor para mostrar en el formulario (LECTURA INICIAL)
    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        $sql_select = "SELECT * FROM Instructor WHERE instructor_id = $id";
        $resultado_select = mysqli_query($conexion, $sql_select);
        
        if (mysqli_num_rows($resultado_select) == 1) {
            $instructor = mysqli_fetch_assoc($resultado_select);
        } else {
            $error = "Instructor no encontrado.";
            $instructor = null;
        }
    }
} else {
    $error = "ID de instructor no proporcionado.";
    $instructor = null;
}
?>

<h2>Editar Instructor</h2>

<?php if (!empty($mensaje)): ?>
    <p style="color: green; font-weight: bold;"><?php echo $mensaje; ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p style="color: red; font-weight: bold;"><?php echo $error; ?></p>
<?php endif; ?>

<?php if ($instructor): ?>
    <form action="update.php?id=<?php echo htmlspecialchars($id); ?>" method="POST" enctype="multipart/form-data">
        
        <label for="documento">Documento:</label><br>
        <input type="text" id="documento" name="documento" value="<?php echo htmlspecialchars($instructor['documento']); ?>" required><br><br>

        <label for="nombre">Nombre:</label><br>
        <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($instructor['nombre']); ?>" required><br><br>

        <label for="apellido">Apellido:</label><br>
        <input type="text" id="apellido" name="apellido" value="<?php echo htmlspecialchars($instructor['apellido']); ?>" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($instructor['email']); ?>" required><br><br>

        <label for="sede_id">Sede:</label><br>
        <select id="sede_id" name="sede_id" required>
            <option value="">Seleccione una Sede</option>
            <?php
            // Obtener la lista de sedes para el dropdown
            $sedes_result = mysqli_query($conexion, "SELECT sede_id, nombre_sede FROM Sede");
            while($sede = mysqli_fetch_assoc($sedes_result)) {
                // Selecciona la sede actual
                $selected = ($sede['sede_id'] == $instructor['sede_id']) ? 'selected' : '';
                echo "<option value='" . htmlspecialchars($sede['sede_id']) . "' $selected>" . htmlspecialchars($sede['nombre_sede']) . "</option>";
            }
            ?>
        </select><br><br>

        <p>Foto Actual:</p>
        <img src='../../assets/fotos_instructores/<?php echo empty($instructor['foto_ruta']) ? 'default.png' : htmlspecialchars($instructor['foto_ruta']); ?>' alt='Foto Actual' class='img-perfil'><br><br>
        
        <input type="hidden" name="foto_actual" value="<?php echo htmlspecialchars($instructor['foto_ruta']); ?>">

        <label for="foto">Cambiar Foto:</label><br>
        <input type="file" id="foto" name="foto" accept="image/*"><br><br>

        <input type="submit" value="Guardar Cambios">
        <a href="read.php" style="margin-left: 10px;">Volver al listado</a>
    </form>
<?php endif; ?>

<?php
include_once '../../includes/footer.php';
?>