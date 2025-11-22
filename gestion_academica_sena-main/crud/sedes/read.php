<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';
?>

<h2>Gestión de Sedes</h2>

<a href="create.php" class="btn-crear">Crear Nueva Sede</a>

<!-- Botón volver -->
<a href="../../index.php" style="margin-left:10px; text-decoration:none; padding:8px 15px; background:#2980b9; color:white; border-radius:6px;">
    Volver al inicio
</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre de Sede</th>
            <th>Dirección</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM Sede ORDER BY sede_id DESC";
        $resultado = mysqli_query($conexion, $sql);

        if (mysqli_num_rows($resultado) > 0) {
            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($fila['sede_id']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['nombre_sede']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['direccion']) . "</td>";
                echo "<td>
                        <a href='update.php?id=" . $fila['sede_id'] . "'>Editar</a> | 
                        <a href='delete.php?id=" . $fila['sede_id'] . "' onclick=\"return confirm('¿Está seguro de eliminar esta sede? Esto puede afectar a las fichas y aprendices?')\">Eliminar</a>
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
