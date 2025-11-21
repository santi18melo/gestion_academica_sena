<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';

$mensaje = isset($_GET['msg']) ? $_GET['msg'] : "";
?>

<h2>Gestión de Aprendices</h2>

<?php if ($mensaje): ?>
    <p style="color: green; font-weight: bold;"><?php echo htmlspecialchars($mensaje); ?></p>
<?php endif; ?>

<a href="create.php" class="btn-crear"> Crear Nuevo Aprendiz</a>

<!-- Botón para volver a la página principal -->
<a href="../../index.php" class="btn-volver" style="display:inline-block; margin-bottom:15px; padding:8px 15px; background-color:#3498db; color:white; text-decoration:none; border-radius:5px;">
     Volver al inicio
</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Documento</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Foto</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM Aprendiz ORDER BY aprendiz_id DESC";
        $resultado = mysqli_query($conexion, $sql);

        if ($resultado && mysqli_num_rows($resultado) > 0) {
            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($fila['aprendiz_id']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['documento']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['nombre']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['apellido']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['email']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['telefono']) . "</td>";
                echo "<td><img src='../../assets/fotos_aprendices/" . (empty($fila['foto_ruta']) ? 'default.png' : htmlspecialchars($fila['foto_ruta'])) . "' alt='Foto' style='width:50px; height:50px; object-fit:cover; border-radius:5px;'></td>";
                echo "<td>
                        <a href='update.php?id=" . $fila['aprendiz_id'] . "'>Editar</a> | 
                        <a href='delete.php?id=" . $fila['aprendiz_id'] . "' onclick=\"return confirm('¿Está seguro de eliminar este aprendiz? Esto afectará matrículas y juicios asociados.')\">Eliminar</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='8'>No hay aprendices registrados.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
include_once '../../includes/footer.php';
?>
