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
    $telefono = mysqli_real_escape_string($conexion, $_POST['telefono']);
    $ficha_id = mysqli_real_escape_string($conexion, $_POST['ficha_id']);

    $foto_ruta = null;

    // ✔ Validar documento repetido
    $sql_check_doc = "SELECT documento FROM Aprendiz WHERE documento = '$documento'";
    $res_doc = mysqli_query($conexion, $sql_check_doc);
    if (mysqli_num_rows($res_doc) > 0) {
        $error .= "❌ El documento ya está registrado.<br>";
    }

    // ✔ Validar email repetido
    $sql_check_email = "SELECT email FROM Aprendiz WHERE email = '$email'";
    $res_email = mysqli_query($conexion, $sql_check_email);
    if (mysqli_num_rows($res_email) > 0) {
        $error .= "❌ El email ya está registrado.<br>";
    }

    // ✔ Validar teléfono repetido
    if (!empty($telefono)) {
        $sql_check_tel = "SELECT telefono FROM Aprendiz WHERE telefono = '$telefono'";
        $res_tel = mysqli_query($conexion, $sql_check_tel);
        if (mysqli_num_rows($res_tel) > 0) {
            $error .= "❌ El teléfono ya está registrado.<br>";
        }
    }

    // Manejo de la subida de foto
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $nombre_archivo = basename($_FILES['foto']['name']);
        $ruta_destino = "../../assets/fotos_aprendices/" . $nombre_archivo;

        if (!is_dir("../../assets/fotos_aprendices/")) {
            mkdir("../../assets/fotos_aprendices/", 0777, true);
        }

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_destino)) {
            $foto_ruta = $nombre_archivo;
        } else {
            $error .= "❌ Error al subir la foto.<br>";
        }
    }

    // ✔ Si no hay errores → guardar aprendiz
    if (empty($error)) {

        $sql_insert = "INSERT INTO Aprendiz (documento, nombre, apellido, email, telefono, foto_ruta) 
                       VALUES ('$documento', '$nombre', '$apellido', '$email', '$telefono', " . 
                       ($foto_ruta ? "'$foto_ruta'" : "NULL") . ")";

        if (mysqli_query($conexion, $sql_insert)) {
            $aprendiz_id = mysqli_insert_id($conexion);

            // Insertar en Matricula
            $sql_matricula = "INSERT INTO Matricula (aprendiz_id, ficha_id, fecha_registro) 
                              VALUES ($aprendiz_id, '$ficha_id', CURDATE())";
            mysqli_query($conexion, $sql_matricula);

            $mensaje = "✅ Aprendiz creado exitosamente!";
        } else {
            $error .= "❌ Error al crear el aprendiz: " . mysqli_error($conexion);
        }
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

    <label for="telefono">Teléfono:</label><br>
    <input type="text" name="telefono"><br><br>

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
