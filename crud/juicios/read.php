<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';
?>

<h2>Gestión de Juicios de Evaluación</h2>

<a href="create.php" class="btn-crear">➕ Registrar Nuevo Juicio</a>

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
        // Consulta SQL con múltiples JOINs
        $sql = "SELECT J.*, A.nombre AS nombre_aprendiz, A.apellido AS apellido_aprendiz, 
                       A.documento, R.codigo_rap
                FROM JuicioEvaluacion J
                JOIN Aprendiz A ON J.aprendiz_id = A.aprendiz_id
                JOIN RAP R ON J.rap_id = R.rap_id
                ORDER BY J.fecha_registro DESC";
        $resultado = mysqli_query($conexion, $sql);

        if (mysqli_num_rows($resultado) > 0) {
            while ($fila = mysqli_fetch_assoc($resultado)) {
                
                // Formateo del resultado para ser más legible
                $resultado_juicio = ($fila['resultado'] == 1) ? 
                                    "<span style='color: green; font-weight: bold;'>Aprobado</span>" : 
                                    "<span style='color: red; font-weight: bold;'>No Aprobado</span>";
                
                echo "<tr>";
                echo "<td>" . htmlspecialchars($fila['juicio_id']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['nombre_aprendiz'] . ' ' . $fila['apellido_aprendiz']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['documento']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['codigo_rap']) . "</td>";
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