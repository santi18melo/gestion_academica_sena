<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';
?>

<h2>Gestión de Sedes</h2>

<a href="create.php" class="btn-crear"> Crear Nueva Sede</a>

<!-- Botón para volver a la página principal -->
<a href="../../index.php" class="btn-volver" style="display:inline-block; margin-bottom:15px; padding:8px 15px; background-color:#3498db; color:white; text-decoration:none; border-radius:5px;">
     Volver al inicio
</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre Sede</th>
            <th>Dirección</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM Sede ORDER BY sede_id DESC";
        $resultado = mysqli_query($conexion, $sql);

        if ($resultado && mysqli_num_rows($resultado) > 0) {
            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($fila['sede_id']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['nombre_sede']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['direccion']) . "</td>";
                echo "<td>
                        <a href='update.php?id=" . $fila['sede_id'] . "'>Editar</a> | 
                        <a href='delete.php?id=" . $fila['sede_id'] . "' onclick=\"return confirm('¿Está seguro de eliminar esta sede?')\">Eliminar</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No hay sedes registradas.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
include_once '../../includes/footer.php';
?>
