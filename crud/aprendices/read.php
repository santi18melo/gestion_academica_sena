<?php
include_once '../../config/conexion.php'; // Incluye la conexión
include_once '../../includes/header.php';  // Incluye el header y menú
?>

<h2>Gestión de Aprendices</h2>

<a href="create.php" class="btn-crear">➕ Crear Nuevo Aprendiz</a>

<table>
    <thead>
        <tr>
            <th>Foto</th>
            <th>ID</th>
            <th>Documento</th>
            <th>Nombre Completo</th>
            <th>Email</th>
            <th>Ficha</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Consulta SQL con JOIN para obtener el nombre de la Ficha
        $sql = "SELECT A.*, F.numero_ficha
                FROM Aprendiz A
                JOIN Ficha F ON A.ficha_id = F.ficha_id
                ORDER BY A.aprendiz_id DESC";
        $resultado = mysqli_query($conexion, $sql);

        // Verifica si hay resultados
        if (mysqli_num_rows($resultado) > 0) {
            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                // Muestra la imagen. Si no tiene foto, muestra un placeholder.
                $foto = empty($fila['foto_ruta']) ? 'default.png' : $fila['foto_ruta'];
                echo "<td><img src='../../assets/fotos_aprendices/" . htmlspecialchars($foto) . "' alt='Foto' class='img-perfil'></td>";
                echo "<td>" . htmlspecialchars($fila['aprendiz_id']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['documento']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['nombre'] . ' ' . $fila['apellido']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['email']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['numero_ficha']) . "</td>";
                echo "<td>
                        <a href='update.php?id=" . $fila['aprendiz_id'] . "'>Editar</a> | 
                        <a href='delete.php?id=" . $fila['aprendiz_id'] . "' onclick=\"return confirm('¿Está seguro de eliminar este aprendiz?')\">Eliminar</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No hay aprendices registrados.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
include_once '../../includes/footer.php';
?>