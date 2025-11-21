<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';

$mensaje = "";
$error = "";

// 1. Procesar formulario POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $documento = mysqli_real_escape_string($conexion, $_POST['documento']);
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $apellido = mysqli_real_escape_string($conexion, $_POST['apellido']);
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    $ficha_id = mysqli_real_escape_string($conexion, $_POST['ficha_id']);

    $foto_ruta = null;

    // Manejo de la subida de foto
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
            $error .= "Error al subir la foto. ";
        }
    }

    // Insertar en tabla Aprendiz
    $sql_insert = "INSERT INTO Aprendiz (documento, nombre, apellido, email, foto_ruta) 
                   VALUES ('$documento', '$nombre', '$apellido', '$email', " . ($foto_ruta ? "'$foto_ruta'" : "NULL") . ")";
    
    if (empty($error) && mysqli_query($conexion, $sql_insert)) {
        $aprendiz_id = mysqli_insert_id($conexion);

        // Insertar en Matricula
        $sql_matricula = "INSERT INTO Matricula (aprendiz_id, ficha_id, fecha_registro) 
                          VALUES ($aprendiz_id, '$ficha_id', CURDATE())";
        mysqli_query($conexion, $sql_matricula);

        $mensaje = "Aprendiz creado exitosamente!";
    } else {
        $error .= "Error al crear el aprendiz: " . mysqli_error($conexion);
    }
}
?>

<h2>Crear Nuevo Aprendiz</h2>

<?php if ($mensaje): ?>
<p style="color: green; font-weight: bold;"><?php echo $mensaje; ?></p>
<?php endif; ?>
<?php if ($error): ?>
<p style="color: red; font-weight: bold;"><?php echo $error; ?></p>
<?php endif; ?>

<form action="create.php" method="POST" enctype="multipart/form-data">
    <label for="documento">Documento:</label><br>
    <input type="text" name="documento" required><br><br>

    <label for="nombre">Nombre:</label><br>
    <input type="text" name="nombre" required><br><br>

    <label for="apellido">Apellido:</label><br>
    <input type="text" name="apellido" required><br><br>

    <label for="email">Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label for="ficha_id">Ficha:</label><br>
    <select name="ficha_id" required>
        <option value="">Seleccione una Ficha</option>
        <?php
        $fichas_result = mysqli_query($conexion, "SELECT ficha_id, numero_ficha FROM Ficha");
        while ($f = mysqli_fetch_assoc($fichas_result)) {
            echo "<option value='".htmlspecialchars($f['ficha_id'])."'>".htmlspecialchars($f['numero_ficha'])."</option>";
        }
        ?>
    </select><br><br>

    <label for="foto">Foto (opcional):</label><br>
    <input type="file" name="foto" accept="image/*"><br><br>

    <input type="submit" value="Crear Aprendiz">
    <a href="read.php" style="margin-left: 10px;">Volver al listado</a>
</form>

<?php include_once '../../includes/footer.php'; ?>
