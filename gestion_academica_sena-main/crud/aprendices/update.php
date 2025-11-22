<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';

$mensaje = "";
$error = "";

// 1️⃣ Obtener el ID del aprendiz
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    // 2️⃣ Procesar formulario POST
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $documento = mysqli_real_escape_string($conexion, $_POST['documento']);
        $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
        $apellido = mysqli_real_escape_string($conexion, $_POST['apellido']);
        $email = mysqli_real_escape_string($conexion, $_POST['email']);
        $ficha_id = mysqli_real_escape_string($conexion, $_POST['ficha_id']);
        $foto_actual = isset($_POST['foto_actual']) ? mysqli_real_escape_string($conexion, $_POST['foto_actual']) : '';

        $foto_ruta = $foto_actual;

        // Subida de nueva foto
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $nombre_archivo = basename($_FILES['foto']['name']);
            $ruta_destino = "../../assets/fotos_aprendices/" . $nombre_archivo;

            // Crear carpeta si no existe
            if (!is_dir("../../assets/fotos_aprendices/")) {
                mkdir("../../assets/fotos_aprendices/", 0777, true);
            }

            if (move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_destino)) {
                $foto_ruta = $nombre_archivo;
            } else {
                $error .= "Error al subir la nueva foto. ";
            }
        }

        // Actualizar datos en Aprendiz
        $sql_update = "UPDATE Aprendiz SET 
                       documento = '$documento', 
                       nombre = '$nombre', 
                       apellido = '$apellido', 
                       email = '$email', 
                       foto_ruta = '$foto_ruta'
                       WHERE aprendiz_id = $id";

        if (empty($error) && mysqli_query($conexion, $sql_update)) {
            // Actualizar ficha en Matricula
            $sql_matricula = "UPDATE Matricula SET ficha_id = '$ficha_id' WHERE aprendiz_id = $id";
            mysqli_query($conexion, $sql_matricula);

            $mensaje = "Aprendiz actualizado exitosamente!";
        } else {
            $error .= "Error al actualizar el aprendiz: " . mysqli_error($conexion);
        }
    }

    // 3️⃣ Cargar datos del aprendiz y ficha
    $sql_select = "
        SELECT a.*, m.ficha_id 
        FROM Aprendiz a
        LEFT JOIN Matricula m ON a.aprendiz_id = m.aprendiz_id
        WHERE a.aprendiz_id = $id
    ";
    $resultado_select = mysqli_query($conexion, $sql_select);

    if ($resultado_select && mysqli_num_rows($resultado_select) == 1) {
        $aprendiz = mysqli_fetch_assoc($resultado_select);
    } else {
        $error = "Aprendiz no encontrado.";
        $aprendiz = null;
    }

} else {
    $error = "ID de aprendiz no proporcionado.";
    $aprendiz = null;
}
?>

<h2>Editar Aprendiz</h2>

<?php if ($mensaje): ?>
<p style="color: green; font-weight: bold;"><?php echo $mensaje; ?></p>
<?php endif; ?>

<?php if ($error): ?>
<p style="color: red; font-weight: bold;"><?php echo $error; ?></p>
<?php endif; ?>

<?php if ($aprendiz): ?>
<form action="update.php?id=<?php echo htmlspecialchars($id); ?>" method="POST" enctype="multipart/form-data">

    <label for="documento">Documento:</label><br>
    <input type="text" name="documento" value="<?php echo htmlspecialchars($aprendiz['documento']); ?>" required><br><br>

    <label for="nombre">Nombre:</label><br>
    <input type="text" name="nombre" value="<?php echo htmlspecialchars($aprendiz['nombre']); ?>" required><br><br>

    <label for="apellido">Apellido:</label><br>
    <input type="text" name="apellido" value="<?php echo htmlspecialchars($aprendiz['apellido']); ?>" required><br><br>

    <label for="email">Email:</label><br>
    <input type="email" name="email" value="<?php echo htmlspecialchars($aprendiz['email']); ?>" required><br><br>

    <label for="ficha_id">Ficha:</label><br>
    <select name="ficha_id" required>
        <option value="">Seleccione una Ficha</option>
        <?php
        $fichas_result = mysqli_query($conexion, "SELECT ficha_id, numero_ficha FROM Ficha ORDER BY numero_ficha ASC");
        while ($f = mysqli_fetch_assoc($fichas_result)) {
            $selected = ($f['ficha_id'] == $aprendiz['ficha_id']) ? 'selected' : '';
            echo "<option value='".htmlspecialchars($f['ficha_id'])."' $selected>".htmlspecialchars($f['numero_ficha'])."</option>";
        }
        ?>
    </select><br><br>

    <p>Foto Actual:</p>
    <img src='../../assets/fotos_aprendices/<?php echo isset($aprendiz['foto_ruta']) && $aprendiz['foto_ruta'] ? htmlspecialchars($aprendiz['foto_ruta']) : "default.png"; ?>' 
         alt='Foto Actual' style='width:100px; height:100px; object-fit:cover; border-radius:5px;'><br><br>

    <input type="hidden" name="foto_actual" value="<?php echo isset($aprendiz['foto_ruta']) ? htmlspecialchars($aprendiz['foto_ruta']) : ""; ?>">

    <label for="foto">Cambiar Foto:</label><br>
    <input type="file" name="foto" accept="image/*"><br><br>

    <input type="submit" value="Guardar Cambios">
    <a href="read.php" style="margin-left: 10px;">Volver al listado</a>
</form>
<?php endif; ?>

<?php include_once '../../includes/footer.php'; ?>
