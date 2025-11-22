<?php
include_once '../config/conexion.php';
include_once '../includes/header.php';

$aprendiz_seleccionado = null;
$juicios_aprendiz = [];

// 1. Obtener la lista de aprendices para el selector
$aprendices_result = mysqli_query($conexion, "SELECT aprendiz_id, nombre, apellido, documento FROM Aprendiz ORDER BY apellido ASC");

// 2. Procesar la selección del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['aprendiz_id'])) {
    $aprendiz_seleccionado_id = mysqli_real_escape_string($conexion, $_POST['aprendiz_id']);
    
    // Consulta para obtener los datos del aprendiz seleccionado
    $sql_aprendiz = "SELECT nombre, apellido, documento FROM Aprendiz WHERE aprendiz_id = '$aprendiz_seleccionado_id'";
    $result_aprendiz = mysqli_query($conexion, $sql_aprendiz);
    $aprendiz_seleccionado = mysqli_fetch_assoc($result_aprendiz);

    // Consulta para obtener todos los juicios registrados para este aprendiz
    $sql_juicios = "SELECT J.juicio_id, J.resultado, J.fecha_registro, R.codigo_rap, R.descripcion, C.codigo_competencia
                    FROM JuicioEvaluacion J
                    JOIN RAP R ON J.rap_id = R.rap_id
                    JOIN Competencia C ON R.competencia_id = C.competencia_id
                    WHERE J.aprendiz_id = '$aprendiz_seleccionado_id'
                    ORDER BY C.codigo_competencia, R.codigo_rap ASC";
                       
    $result_juicios = mysqli_query($conexion, $sql_juicios);
    while ($fila = mysqli_fetch_assoc($result_juicios)) {
        $juicios_aprendiz[] = $fila;
    }
}
?>

<h2>Reporte: Progreso Individual del Aprendiz</h2>

<form action="progreso_aprendiz.php" method="POST" style="padding: 15px; background-color: #f0f0f0;">
    <label for="aprendiz_id">Seleccionar Aprendiz:</label>
    <select id="aprendiz_id" name="aprendiz_id" required onchange="this.form.submit()">
        <option value="">-- Seleccione un Aprendiz --</option>
        <?php
        $current_selected_id = isset($_POST['aprendiz_id']) ? $_POST['aprendiz_id'] : '';
        while($ap = mysqli_fetch_assoc($aprendices_result)) {
            $selected = ($ap['aprendiz_id'] == $current_selected_id) ? 'selected' : '';
            echo "<option value='" . htmlspecialchars($ap['aprendiz_id']) . "' $selected>" 
               . htmlspecialchars($ap['apellido'] . ' ' . $ap['nombre'] . ' (' . $ap['documento'] . ')') . "</option>";
        }
        ?>
    </select>
    <noscript><input type="submit" value="Generar Reporte"></noscript>
</form>

<?php if ($aprendiz_seleccionado): ?>
    
    <h3 style="margin-top: 30px; color: #009345;">
        Progreso de: <?php echo htmlspecialchars($aprendiz_seleccionado['nombre'] . ' ' . $aprendiz_seleccionado['apellido'] . ' (' . $aprendiz_seleccionado['documento'] . ')'); ?>
    </h3>
    
    <?php if (!empty($juicios_aprendiz)): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Competencia</th>
                    <th>RAP Evaluado</th>
                    <th>Descripción del RAP</th>
                    <th>Resultado</th>
                    <th>Fecha de Juicio</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($juicios_aprendiz as $juicio): 
                    // Formateo de resultado
                    $resultado_juicio = ($juicio['resultado'] == 1) ? 
                                        "<span style='color: green; font-weight: bold;'>Aprobado</span>" : 
                                        "<span style='color: red; font-weight: bold;'>No Aprobado</span>";
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($juicio['juicio_id']); ?></td>
                        <td><?php echo htmlspecialchars($juicio['codigo_competencia']); ?></td>
                        <td><?php echo htmlspecialchars($juicio['codigo_rap']); ?></td>
                        <td><?php echo nl2br(htmlspecialchars(substr($juicio['descripcion'], 0, 80) . '...')); ?></td>
                        <td><?php echo $resultado_juicio; ?></td>
                        <td><?php echo htmlspecialchars($juicio['fecha_registro']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php
            // Calculo simple de porcentaje
            $total_juicios = count($juicios_aprendiz);
            $aprobados = array_filter($juicios_aprendiz, function($j) { return $j['resultado'] == 1; });
            $total_aprobados = count($aprobados);
            $porcentaje = ($total_juicios > 0) ? round(($total_aprobados / $total_juicios) * 100, 2) : 0;
        ?>
        <p style="margin-top: 15px;">
            Total de Juicios Registrados: <strong><?php echo $total_juicios; ?></strong> | 
            Juicios Aprobados: <strong><?php echo $total_aprobados; ?></strong> | 
            **Porcentaje de Progreso: <span style="font-size: 1.1em; color: <?php echo ($porcentaje < 70) ? 'red' : 'green'; ?>;"><?php echo $porcentaje; ?>%</span>**
        </p>
    <?php else: ?>
        <p style="color: #721c24; margin-top: 20px;">No hay juicios de evaluación registrados para este aprendiz.</p>
    <?php endif; ?>

<?php elseif ($_SERVER["REQUEST_METHOD"] == "POST" && empty($aprendiz_seleccionado)): ?>
     <p style="color: #721c24; margin-top: 20px;">Aprendiz no encontrado o inválido.</p>
<?php endif; ?>

<?php
include_once '../includes/footer.php';
?>