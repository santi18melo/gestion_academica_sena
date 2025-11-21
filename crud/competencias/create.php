<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';

$mensaje = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $codigo_competencia = mysqli_real_escape_string($conexion, $_POST['codigo_competencia']);
    $descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']);

    // Opcional: Validar que no exista el mismo código
    $check_sql = "SELECT competencia_id FROM Competencia WHERE codigo_competencia = '$codigo_competencia'";
    $check_result = mysqli_query($conexion, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        $error = "Ya existe una competencia con ese código.";
    } else {
        $sql = "INSERT INTO Competencia (codigo_competencia, descripcion) 
                VALUES ('$codigo_competencia', '$descripcion')";

        if (mysqli_query($conexion, $sql)) {
            $mensaje = "Competencia creada exitosamente!";
        } else {
            $error = "Error al crear la competencia: " . mysqli_error($conexion);
        }
    }
}
?>

<h2>Crear Nueva Competencia</h2>

<?php if (!empty($mensaje)): ?>
    <p style="color: green; font-weight: bold;"><?php echo $mensaje; ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p style="color: red; font-weight: bold;"><?php echo $error; ?></p>
<?php endif; ?>

<form action="create.php" method="POST">
    <label for="codigo_competencia">Código de Competencia:</label><br>
    <input type="text" id="codigo_competencia" name="codigo_competencia" required><br><br>

    <label for="descripcion">Descripción:</label><br>
    <textarea id="descripcion" name="descripcion" rows="5" cols="50" required></textarea><br><br>

    <input type="submit" value="Guardar Competencia">
    <a href="read.php" style="margin-left: 10px;">Volver al listado</a>
</form>

<?php
include_once '../../includes/footer.php';
?>
