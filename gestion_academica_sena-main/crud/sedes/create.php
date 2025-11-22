<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';

$mensaje = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_sede = mysqli_real_escape_string($conexion, $_POST['nombre_sede']);
    $direccion = mysqli_real_escape_string($conexion, $_POST['direccion']);

    $sql = "INSERT INTO Sede (nombre_sede, direccion) 
            VALUES ('$nombre_sede', '$direccion')";

    if (mysqli_query($conexion, $sql)) {
        $mensaje = "Sede creada exitosamente!";
    } else {
        $error = "Error al crear la sede: " . mysqli_error($conexion);
    }
}
?>

<h2>Crear Nueva Sede</h2>

<?php if (!empty($mensaje)): ?>
    <p style="color: green; font-weight: bold;"><?php echo $mensaje; ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p style="color: red; font-weight: bold;"><?php echo $error; ?></p>
<?php endif; ?>

<form action="create.php" method="POST">
    <label for="nombre_sede">Nombre de Sede:</label><br>
    <input type="text" id="nombre_sede" name="nombre_sede" required><br><br>

    <label for="direccion">Dirección:</label><br>
    <input type="text" id="direccion" name="direccion" required><br><br>

    <input type="submit" value="Guardar Sede">
    <a href="read.php" style="margin-left: 10px;">Volver al listado</a>
</form>

<?php
include_once '../../includes/footer.php';
?>