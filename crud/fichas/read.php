<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';

$mensaje = isset($_GET['msg']) ? $_GET['msg'] : "";
?>

<h2>Gestión de Fichas</h2>

<?php if ($mensaje): ?>
    <p style="color: green; font-weight: bold;"><?php echo htmlspecialchars($mensaje); ?></p>
<?php endif; ?>

<a href="create.php" class="btn-crear"> Crear Nueva Ficha</a>

<!-- Botón para volver a la página principal -->
<a href="../../index.php" class="btn-volver" style="display:inline-block; margin-bottom:15px; padding:8px 15px; background-color:#3498db; color:white; text-decoration:none; border-radius:5px;">
     Volver al inicio
</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Número de Ficha</th>
            <th>Programa de Formación</th>
            <th>Sede</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT F.*, S.nombre_sede 
                FROM Ficha F
                LEFT JOIN Sede S ON F.sede_id = S.sede_id
                ORDER BY F.ficha_id DESC";
        $resultado = mysqli_query($conexion, $sql);

        if ($resultado && mysqli_num_rows($resultado) > 0) {
            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($fila['ficha_id']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['numero_ficha']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['programa_formacion']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['nombre_sede'] ?? 'Sin Sede') . "</td>";
                echo "<td>
                        <a href='update.php?id=" . $fila['ficha_id'] . "'>Editar</a> | 
                        <a href='delete.php?id=" . $fila['ficha_id'] . "' onclick=\"return confirm('¿Está seguro de eliminar esta ficha? Esto puede afectar a los aprendices.')\">Eliminar</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No hay fichas registradas.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
include_once '../../includes/footer.php';
?>
