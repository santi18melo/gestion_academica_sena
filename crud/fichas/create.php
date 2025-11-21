<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';

$mensaje = "";
$error = "";

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero_ficha = mysqli_real_escape_string($conexion, $_POST['numero_ficha']);
    $programa_formacion = mysqli_real_escape_string($conexion, $_POST['programa_formacion']);

    $sql = "INSERT INTO Ficha (numero_ficha, programa_formacion) 
            VALUES ('$numero_ficha', '$programa_formacion')";

    if (mysqli_query($conexion, $sql)) {
        $mensaje = "Ficha creada exitosamente!";
    } else {
        $error = "Error al crear la ficha: " . mysqli_error($conexion);
    }
}
?>

<h2>Crear Nueva Ficha</h2>

<?php if ($mensaje): ?>
    <p style="color: green; font-weight: bold;"><?php echo $mensaje; ?></p>
<?php endif; ?>
<?php if ($error): ?>
    <p style="color: red; font-weight: bold;"><?php echo $error; ?></p>
<?php endif; ?>

<form action="create.php" method="POST">
    <label for="numero_ficha">Número de Ficha:</label><br>
    <input type="text" id="numero_ficha" name="numero_ficha" required><br><br>

    <label for="programa_formacion">Programa de Formación:</label><br>
    <input type="text" id="programa_formacion" name="programa_formacion" required><br><br>

    <input type="submit" value="Guardar Ficha">
    <a href="read.php" style="margin-left: 10px;">Volver al listado</a>
</form>

<?php
include_once '../../includes/footer.php';
?>
