<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';
?>

<h2>Gestión de Competencias</h2>

<a href="create.php" class="btn-crear">➕ Crear Nueva Competencia</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Código de Competencia</th>
            <th>Descripción</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM Competencia ORDER BY competencia_id DESC";
        $resultado = mysqli_query($conexion, $sql);

        if (mysqli_num_rows($resultado) > 0) {
            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($fila['competencia_id']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['codigo_competencia']) . "</td>";
                // Usamos nl2br para mostrar saltos de línea en el texto largo
                echo "<td>" . nl2br(htmlspecialchars($fila['descripcion'])) . "</td>"; 
                echo "<td>
                        <a href='update.php?id=" . $fila['competencia_id'] . "'>Editar</a> | 
                        <a href='delete.php?id=" . $fila['competencia_id'] . "' onclick=\"return confirm('¿Está seguro de eliminar esta competencia? Se eliminarán los RAPs asociados.')\">Eliminar</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No hay competencias registradas.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
include_once '../../includes/footer.php';
?>