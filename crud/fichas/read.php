<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';
?>

<h2>Gestión de Fichas</h2>

<a href="create.php" class="btn-crear">➕ Crear Nueva Ficha</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Número de Ficha</th>
            <th>Programa de Formación</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM Ficha ORDER BY ficha_id DESC";
        $resultado = mysqli_query($conexion, $sql);

        if (mysqli_num_rows($resultado) > 0) {
            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($fila['ficha_id']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['numero_ficha']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['programa_formacion']) . "</td>";
                echo "<td>
                        <a href='update.php?id=" . $fila['ficha_id'] . "'>Editar</a> | 
                        <a href='delete.php?id=" . $fila['ficha_id'] . "' onclick=\"return confirm('¿Está seguro de eliminar esta ficha? Esto puede afectar a los aprendices.')\">Eliminar</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No hay fichas registradas.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
include_once '../../includes/footer.php';
?>