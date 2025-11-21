<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';
?>

<h2>Gestión de Matrículas (Asignación de Aprendices a Fichas)</h2>

<a href="create.php" class="btn-crear">➕ Registrar Nueva Matrícula</a>

<table>
    <thead>
        <tr>
            <th>ID Matrícula</th>
            <th>Aprendiz</th>
            <th>Documento</th>
            <th>Ficha Asignada</th>
            <th>Fecha Registro</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Consulta SQL con múltiples JOINs: Aprendiz y Ficha
        $sql = "SELECT M.*, A.nombre AS nombre_aprendiz, A.apellido AS apellido_aprendiz, 
                       A.documento, F.numero_ficha
                FROM Matricula M
                JOIN Aprendiz A ON M.aprendiz_id = A.aprendiz_id
                JOIN Ficha F ON M.ficha_id = F.ficha_id
                ORDER BY M.fecha_registro DESC";
        $resultado = mysqli_query($conexion, $sql);

        if (mysqli_num_rows($resultado) > 0) {
            while ($fila = mysqli_fetch_assoc($resultado)) {
                
                echo "<tr>";
                echo "<td>" . htmlspecialchars($fila['matricula_id']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['nombre_aprendiz'] . ' ' . $fila['apellido_aprendiz']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['documento']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['numero_ficha']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['fecha_registro']) . "</td>";
                echo "<td>
                        <a href='update.php?id=" . $fila['matricula_id'] . "'>Editar</a> | 
                        <a href='delete.php?id=" . $fila['matricula_id'] . "' onclick=\"return confirm('¿Está seguro de eliminar esta matrícula?')\">Eliminar</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No hay matrículas registradas.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
include_once '../../includes/footer.php';
?>