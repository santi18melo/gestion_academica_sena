<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';
?>

<h2>Gestión de Competencias</h2>



<a href="create.php" class="btn-crear"> Crear Nueva Competencia</a>

<!-- Botón para volver a la página principal -->
<a href="../../index.php" class="btn-volver" style="display:inline-block; margin-bottom:15px; padding:8px 15px; background-color:#3498db; color:white; text-decoration:none; border-radius:5px;">
     Volver al inicio
</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Código</th>
            <th>Nombre</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Consulta actualizada: la columna 'nombre' en vez de 'descripcion'
        $sql = "SELECT competencia_id, codigo_competencia, nombre FROM Competencia ORDER BY competencia_id DESC";
        $resultado = mysqli_query($conexion, $sql);

        if ($resultado && mysqli_num_rows($resultado) > 0) {
            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($fila['competencia_id'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($fila['codigo_competencia'] ?? '') . "</td>";
                echo "<td>" . nl2br(htmlspecialchars($fila['nombre'] ?? '')) . "</td>";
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
