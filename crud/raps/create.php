<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';

$mensaje = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $codigo_rap = mysqli_real_escape_string($conexion, $_POST['codigo_rap']);
    $descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']);
    $competencia_id = mysqli_real_escape_string($conexion, $_POST['competencia_id']);

    $sql = "INSERT INTO RAP (codigo_rap, descripcion, competencia_id) 
            VALUES ('$codigo_rap', '$descripcion', '$competencia_id')";

    if (mysqli_query($conexion, $sql)) {
        $mensaje = "RAP creado exitosamente!";
    } else {
        $error = "Error al crear el RAP: " . mysqli_error($conexion);
    }
}
?>

<h2>Crear Nuevo Resultado de Aprendizaje (RAP)</h2>

<?php if (!empty($mensaje)): ?>
    <p style="color: green; font-weight: bold;"><?php echo $mensaje; ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p style="color: red; font-weight: bold;"><?php echo $error; ?></p>
<?php endif; ?>

<form action="create.php" method="POST">
    <label for="competencia_id">Competencia Asociada:</label><br>
    <select id="competencia_id" name="competencia_id" required>
        <option value="">Seleccione una Competencia</option>
        <?php
        // Obtener la lista de competencias para el dropdown
        $competencias_result = mysqli_query($conexion, "SELECT competencia_id, codigo_competencia FROM Competencia ORDER BY codigo_competencia ASC");
        while($competencia = mysqli_fetch_assoc($competencias_result)) {
            echo "<option value='" . htmlspecialchars($competencia['competencia_id']) . "'>" . htmlspecialchars($competencia['codigo_competencia']) . "</option>";
        }
        ?>
    </select><br><br>
    
    <label for="codigo_rap">Código RAP:</label><br>
    <input type="text" id="codigo_rap" name="codigo_rap" required><br><br>

    <label for="descripcion">Descripción del RAP:</label><br>
    <textarea id="descripcion" name="descripcion" rows="5" cols="50" required></textarea><br><br>

    <input type="submit" value="Guardar RAP">
    <a href="read.php" style="margin-left: 10px;">Volver al listado</a>
</form>

<?php
include_once '../../includes/footer.php';
?>