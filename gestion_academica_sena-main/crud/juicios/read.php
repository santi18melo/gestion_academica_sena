<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';

$mensaje = isset($_GET['msg']) ? $_GET['msg'] : "";
?>

<h2>Gestión de Juicios de Evaluación</h2>

<?php if ($mensaje): ?>
    <p style="color: green; font-weight: bold;"><?php echo htmlspecialchars($mensaje); ?></p>
<?php endif; ?>

<a href="create.php" class="btn-crear"> Registrar Nuevo Juicio</a>

<!-- Botón para volver a la página principal -->
<a href="../../index.php" class="btn-volver" style="display:inline-block; margin-bottom:15px; padding:8px 15px; background-color:#3498db; color:white; text-decoration:none; border-radius:5px;">
     Volver al inicio
</a>

<table>
    <thead>
        <tr>
            <th>ID Juicio</th>
            <th>Aprendiz</th>
            <th>Documento</th>
            <th>RAP Evaluado</th>
            <th>Resultado</th>
            <th>Fecha Registro</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Cambiado a LEFT JOIN para mostrar todos los juicios
        $sql = "SELECT J.*, 
                       A.nombre AS nombre_aprendiz, 
                       A.apellido AS apellido_aprendiz, 
                       A.documento, 
                       R.codigo_rap
                FROM JuicioEvaluacion J
                LEFT JOIN Aprendiz A ON J.aprendiz_id = A.aprendiz_id
                LEFT JOIN RAP R ON J.rap_id = R.rap_id
                ORDER BY J.fecha_registro DESC";
        $resultado = mysqli_query($conexion, $sql);

        if ($resultado && mysqli_num_rows($resultado) > 0) {
            while ($fila = mysqli_fetch_assoc($resultado)) {
                $resultado_juicio = ($fila['resultado'] == 1) ? 
                                    "<span style='color: green; font-weight: bold;'>Aprobado</span>" : 
                                    "<span style='color: red; font-weight: bold;'>No Aprobado</span>";
                
                echo "<tr>";
                echo "<td>" . htmlspecialchars($fila['juicio_id']) . "</td>";
                echo "<td>" . htmlspecialchars(($fila['nombre_aprendiz'] ?? 'Desconocido') . ' ' . ($fila['apellido_aprendiz'] ?? '')) . "</td>";
                echo "<td>" . htmlspecialchars($fila['documento'] ?? 'N/A') . "</td>";
                echo "<td>" . htmlspecialchars($fila['codigo_rap'] ?? 'N/A') . "</td>";
                echo "<td>" . $resultado_juicio . "</td>";
                echo "<td>" . htmlspecialchars($fila['fecha_registro']) . "</td>";
                echo "<td>
                        <a href='update.php?id=" . $fila['juicio_id'] . "'>Editar</a> | 
                        <a href='delete.php?id=" . $fila['juicio_id'] . "' onclick=\"return confirm('¿Está seguro de eliminar este juicio?')\">Eliminar</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No hay juicios de evaluación registrados.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
include_once '../../includes/footer.php';
?>
