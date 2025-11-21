<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';
?>

<h2>Gestión de Resultados de Aprendizaje (RAPs)</h2>

<a href="create.php" class="btn-crear">➕ Crear Nuevo RAP</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Código RAP</th>
            <th>Descripción</th>
            <th>Competencia Asociada</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Consulta SQL con JOIN para obtener el código de la Competencia
        $sql = "SELECT R.*, C.codigo_competencia
                FROM RAP R
                JOIN Competencia C ON R.competencia_id = C.competencia_id
                ORDER BY R.rap_id DESC";
        $resultado = mysqli_query($conexion, $sql);

        if (mysqli_num_rows($resultado) > 0) {
            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($fila['rap_id']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['codigo_rap']) . "</td>";
                echo "<td>" . nl2br(htmlspecialchars($fila['descripcion'])) . "</td>";
                echo "<td>" . htmlspecialchars($fila['codigo_competencia']) . "</td>";
                echo "<td>
                        <a href='update.php?id=" . $fila['rap_id'] . "'>Editar</a> | 
                        <a href='delete.php?id=" . $fila['rap_id'] . "' onclick=\"return confirm('¿Está seguro de eliminar este RAP? Se eliminarán los juicios asociados.')\">Eliminar</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No hay RAPs registrados.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
include_once '../../includes/footer.php';
?>