<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';

$mensaje = "";
$error = "";

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $numero_ficha = mysqli_real_escape_string($conexion, $_POST['numero_ficha']);
    $programa_formacion = mysqli_real_escape_string($conexion, $_POST['programa_formacion']);
    $sede_id = intval($_POST['sede_id']);

    // Verificar si el número de ficha ya existe
    $check = "SELECT 1 FROM Ficha WHERE numero_ficha = '$numero_ficha' LIMIT 1";
    $resultado = mysqli_query($conexion, $check);

    if (mysqli_num_rows($resultado) > 0) {
        $error = "El número de ficha ya existe. Por favor ingresa uno diferente.";
    } else {

        // Insertar ficha con sede
        $sql = "INSERT INTO Ficha (numero_ficha, programa_formacion, sede_id) 
                VALUES ('$numero_ficha', '$programa_formacion', $sede_id)";

        if (mysqli_query($conexion, $sql)) {
            $mensaje = "Ficha creada exitosamente!";
        } else {
            $error = "Error al crear la ficha: " . mysqli_error($conexion);
        }
    }
}

// CONSULTAR LISTADO DE SEDES PARA EL SELECT
$sedes_sql = "SELECT sede_id, nombre_sede FROM Sede ORDER BY nombre_sede ASC";
$sedes_resultado = mysqli_query($conexion, $sedes_sql);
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

    <label for="sede_id">Sede:</label><br>
    <select name="sede_id" id="sede_id" required>
        <option value="">Seleccione una sede</option>

        <?php while ($s = mysqli_fetch_assoc($sedes_resultado)): ?>
            <option value="<?php echo $s['sede_id']; ?>">
                <?php echo htmlspecialchars($s['nombre_sede']); ?>
            </option>
        <?php endwhile; ?>

    </select>
    <br><br>

    <input type="submit" value="Guardar Ficha">

    <a href="read.php" style="margin-left: 10px;">Volver al listado</a>
</form>

<?php
include_once '../../includes/footer.php';
?>
