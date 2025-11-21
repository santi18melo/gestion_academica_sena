<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';

$mensaje = "";
$error = "";

// 1. Obtener el ID del aprendiz a editar
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // 2. Procesar el formulario POST (ACTUALIZAR DATOS)
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $documento = mysqli_real_escape_string($conexion, $_POST['documento']);
        $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
        $apellido = mysqli_real_escape_string($conexion, $_POST['apellido']);
        $email = mysqli_real_escape_string($conexion, $_POST['email']);
        $ficha_id = mysqli_real_escape_string($conexion, $_POST['ficha_id']);
        $foto_actual = mysqli_real_escape_string($conexion, $_POST['foto_actual']); // Foto previa

        $foto_ruta = $foto_actual; // Por defecto, mantengo la foto actual
        
        // Manejo de la subida de nueva foto
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $nombre_archivo = basename($_FILES['foto']['name']);
            $ruta_destino = "../../assets/fotos_aprendices/" . $nombre_archivo;
            
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_destino)) {
                $foto_ruta = $nombre_archivo; // Nueva foto
            } else {
                $error .= "Error al subir la nueva foto. ";
            }
        }

        // Consulta SQL de ACTUALIZACIÓN
        $sql_update = "UPDATE Aprendiz SET 
                       documento = '$documento', 
                       nombre = '$nombre', 
                       apellido = '$apellido', 
                       email = '$email', 
                       ficha_id = '$ficha_id', 
                       foto_ruta = '$foto_ruta' 
                       WHERE aprendiz_id = $id";

        if (empty($error) && mysqli_query($conexion, $sql_update)) {
            $mensaje = "Aprendiz actualizado exitosamente!";
            // Recargar datos después de la actualización exitosa
            $sql_select = "SELECT * FROM Aprendiz WHERE aprendiz_id = $id";
            $resultado_select = mysqli_query($conexion, $sql_select);
            $aprendiz = mysqli_fetch_assoc($resultado_select);
        } else {
            $error .= "Error al actualizar el aprendiz: " . mysqli_error($conexion);
        }
    }

    // 3. Cargar datos del Aprendiz para mostrar en el formulario (LECTURA INICIAL)
    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        $sql_select = "SELECT * FROM Aprendiz WHERE aprendiz_id = $id";
        $resultado_select = mysqli_query($conexion, $sql_select);
        
        if (mysqli_num_rows($resultado_select) == 1) {
            $aprendiz = mysqli_fetch_assoc($resultado_select);
        } else {
            $error = "Aprendiz no encontrado.";
            $aprendiz = null;
        }
    }
} else {
    $error = "ID de aprendiz no proporcionado.";
    $aprendiz = null;
}
?>

<h2>Editar Aprendiz</h2>

<?php if (!empty($mensaje)): ?>
    <p style="color: green; font-weight: bold;"><?php echo $mensaje; ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p style="color: red; font-weight: bold;"><?php echo $error; ?></p>
<?php endif; ?>

<?php if ($aprendiz): ?>
    <form action="update.php?id=<?php echo htmlspecialchars($id); ?>" method="POST" enctype="multipart/form-data">
        
        <label for="documento">Documento:</label><br>
        <input type="text" id="documento" name="documento" value="<?php echo htmlspecialchars($aprendiz['documento']); ?>" required><br><br>

        <label for="nombre">Nombre:</label><br>
        <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($aprendiz['nombre']); ?>" required><br><br>

        <label for="apellido">Apellido:</label><br>
        <input type="text" id="apellido" name="apellido" value="<?php echo htmlspecialchars($aprendiz['apellido']); ?>" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($aprendiz['email']); ?>" required><br><br>

        <label for="ficha_id">Ficha:</label><br>
        <select id="ficha_id" name="ficha_id" required>
            <option value="">Seleccione una Ficha</option>
            <?php
            // Obtener la lista de fichas para el dropdown
            $fichas_result = mysqli_query($conexion, "SELECT ficha_id, numero_ficha FROM Ficha");
            while($ficha = mysqli_fetch_assoc($fichas_result)) {
                // Selecciona la ficha actual del aprendiz
                $selected = ($ficha['ficha_id'] == $aprendiz['ficha_id']) ? 'selected' : '';
                echo "<option value='" . htmlspecialchars($ficha['ficha_id']) . "' $selected>" . htmlspecialchars($ficha['numero_ficha']) . "</option>";
            }
            ?>
        </select><br><br>

        <p>Foto Actual:</p>
        <img src='../../assets/fotos_aprendices/<?php echo empty($aprendiz['foto_ruta']) ? 'default.png' : htmlspecialchars($aprendiz['foto_ruta']); ?>' alt='Foto Actual' class='img-perfil'><br><br>
        
        <input type="hidden" name="foto_actual" value="<?php echo htmlspecialchars($aprendiz['foto_ruta']); ?>">

        <label for="foto">Cambiar Foto:</label><br>
        <input type="file" id="foto" name="foto" accept="image/*"><br><br>

        <input type="submit" value="Guardar Cambios">
        <a href="read.php" style="margin-left: 10px;">Volver al listado</a>
    </form>
<?php endif; ?>

<?php
include_once '../../includes/footer.php';
?>