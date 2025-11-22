<?php
include_once '../config/conexion.php';
include_once '../includes/header.php';

$ficha_seleccionada = null;
$aprendices = [];

// 1. Obtener la lista de fichas para el selector
$fichas_result = mysqli_query($conexion, "SELECT ficha_id, numero_ficha, programa_formacion FROM Ficha ORDER BY numero_ficha ASC");

// 2. Procesar la selección del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ficha_id'])) {
    $ficha_seleccionada_id = mysqli_real_escape_string($conexion, $_POST['ficha_id']);
    
    // Consulta para obtener los datos de la ficha seleccionada
    $sql_ficha = "SELECT numero_ficha, programa_formacion FROM Ficha WHERE ficha_id = '$ficha_seleccionada_id'";
    $result_ficha = mysqli_query($conexion, $sql_ficha);
    $ficha_seleccionada = mysqli_fetch_assoc($result_ficha);

    // Consulta para obtener los aprendices matriculados en esa ficha
    $sql_aprendices = "SELECT A.documento, A.nombre, A.apellido, A.email, M.fecha_registro
                       FROM Aprendiz A
                       JOIN Matricula M ON A.aprendiz_id = M.aprendiz_id
                       WHERE M.ficha_id = '$ficha_seleccionada_id'
                       ORDER BY A.apellido ASC";
                       
    $result_aprendices = mysqli_query($conexion, $sql_aprendices);
    while ($fila = mysqli_fetch_assoc($result_aprendices)) {
        $aprendices[] = $fila;
    }
}
?>

<h2>Reporte: Aprendices Matriculados por Ficha</h2>

<form action="aprendices_por_ficha.php" method="POST" style="padding: 15px; background-color: #f0f0f0;">
    <label for="ficha_id">Seleccionar Ficha:</label>
    <select id="ficha_id" name="ficha_id" required onchange="this.form.submit()">
        <option value="">-- Seleccione una Ficha --</option>
        <?php
        $current_selected_id = isset($_POST['ficha_id']) ? $_POST['ficha_id'] : '';
        while($ficha = mysqli_fetch_assoc($fichas_result)) {
            $selected = ($ficha['ficha_id'] == $current_selected_id) ? 'selected' : '';
            echo "<option value='" . htmlspecialchars($ficha['ficha_id']) . "' $selected>" 
               . htmlspecialchars($ficha['numero_ficha'] . ' - ' . $ficha['programa_formacion']) . "</option>";
        }
        ?>
    </select>
    <noscript><input type="submit" value="Generar Reporte"></noscript>
</form>

<?php if ($ficha_seleccionada): ?>
    
    <h3 style="margin-top: 30px; color: #009345;">Ficha Seleccionada: <?php echo htmlspecialchars($ficha_seleccionada['numero_ficha'] . ' - ' . $ficha_seleccionada['programa_formacion']); ?></h3>
    
    <?php if (!empty($aprendices)): ?>
        <table>
            <thead>
                <tr>
                    <th>Documento</th>
                    <th>Nombre Completo</th>
                    <th>Email</th>
                    <th>Fecha de Matrícula</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($aprendices as $aprendiz): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($aprendiz['documento']); ?></td>
                        <td><?php echo htmlspecialchars($aprendiz['apellido'] . ' ' . $aprendiz['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($aprendiz['email']); ?></td>
                        <td><?php echo htmlspecialchars($aprendiz['fecha_registro']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p>Total de Aprendices: <strong><?php echo count($aprendices); ?></strong></p>
    <?php else: ?>
        <p style="color: #721c24; margin-top: 20px;">No hay aprendices matriculados en esta ficha.</p>
    <?php endif; ?>

<?php elseif ($_SERVER["REQUEST_METHOD"] == "POST" && empty($ficha_seleccionada)): ?>
     <p style="color: #721c24; margin-top: 20px;">Ficha no encontrada o inválida.</p>
<?php endif; ?>

<?php
include_once '../includes/footer.php';
?>