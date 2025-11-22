<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';

$mensaje = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Recolección y saneamiento de datos
    $documento = mysqli_real_escape_string($conexion, $_POST['documento']);
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $apellido = mysqli_real_escape_string($conexion, $_POST['apellido']);
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    $sede_id = mysqli_real_escape_string($conexion, $_POST['sede_id']);
    $foto_ruta = "default.png"; // Valor por defecto si no hay foto

    // 2. Manejo de la subida de Archivos (Fotos)
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $nombre_archivo = basename($_FILES['foto']['name']);
        $ruta_destino = "../../assets/fotos_instructores/" . $nombre_archivo;

        // Crear carpeta si no existe
        if (!is_dir("../../assets/fotos_instructores/")) {
            mkdir("../../assets/fotos_instructores/", 0777, true);
        }

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_destino)) {
            $foto_ruta = $nombre_archivo;
        } else {
            $error .= "Error al subir la foto. ";
        }
    }

    // 3. Preparación e Inserción
    $sql = "INSERT INTO Instructor (documento, nombre, apellido, email, sede_id, foto_ruta) 
            VALUES ('$documento', '$nombre', '$apellido', '$email', '$sede_id', '$foto_ruta')";

    if (empty($error) && mysqli_query($conexion, $sql)) {
        $mensaje = "Instructor creado exitosamente!";
    } else {
        $error .= "Error al crear el instructor: " . mysqli_error($conexion);
    }
}
?>

<h2>Crear Nuevo Instructor</h2>

<?php if (!empty($mensaje)): ?>
    <p style="color: green; font-weight: bold;"><?php echo $mensaje; ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p style="color: red; font-weight: bold;"><?php echo $error; ?></p>
<?php endif; ?>

<form action="create.php" method="POST" enctype="multipart/form-data">
    <label for="documento">Documento:</label><br>
    <input type="text" id="documento" name="documento" required><br><br>

    <label for="nombre">Nombre:</label><br>
    <input type="text" id="nombre" name="nombre" required><br><br>

    <label for="apellido">Apellido:</label><br>
    <input type="text" id="apellido" name="apellido" required><br><br>

    <label for="email">Email:</label><br>
    <input type="email" id="email" name="email" required><br><br>

    <label for="sede_id">Sede:</label><br>
    <select id="sede_id" name="sede_id" required>
        <option value="">Seleccione una Sede</option>
        <?php
        // Obtener la lista de sedes para el dropdown
        $sedes_result = mysqli_query($conexion, "SELECT sede_id, nombre_sede FROM Sede");
        while($sede = mysqli_fetch_assoc($sedes_result)) {
            echo "<option value='" . htmlspecialchars($sede['sede_id']) . "'>" . htmlspecialchars($sede['nombre_sede']) . "</option>";
        }
        ?>
    </select><br><br>

    <label for="foto">Foto (opcional):</label><br>
    <input type="file" id="foto" name="foto" accept="image/*"><br><br>

    <input type="submit" value="Guardar Instructor">
    <a href="read.php" style="margin-left: 10px;">Volver al listado</a>
</form>

<?php
include_once '../../includes/footer.php';
?>
