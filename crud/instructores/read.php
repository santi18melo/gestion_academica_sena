<?php
include_once '../../config/conexion.php'; // Incluye la conexión
include_once '../../includes/header.php';  // Incluye el header y menú
?>

<h2>Gestión de Instructores</h2>

<a href="create.php" class="btn-crear">➕ Crear Nuevo Instructor</a>

<table>
    <thead>
        <tr>
            <th>Foto</th>
            <th>ID</th>
            <th>Documento</th>
            <th>Nombre Completo</th>
            <th>Email</th>
            <th>Sede</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Consulta SQL con JOIN para obtener el nombre de la Sede
        $sql = "SELECT I.*, S.nombre_sede
                FROM Instructor I
                JOIN Sede S ON I.sede_id = S.sede_id
                ORDER BY I.instructor_id DESC";
        $resultado = mysqli_query($conexion, $sql);

        if (mysqli_num_rows($resultado) > 0) {
            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                // Muestra la imagen. Asegúrate de que la carpeta 'fotos_instructores' exista en 'assets'.
                $foto = empty($fila['foto_ruta']) ? 'default.png' : $fila['foto_ruta'];
                echo "<td><img src='../../assets/fotos_instructores/" . htmlspecialchars($foto) . "' alt='Foto' class='img-perfil'></td>";
                echo "<td>" . htmlspecialchars($fila['instructor_id']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['documento']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['nombre'] . ' ' . $fila['apellido']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['email']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['nombre_sede']) . "</td>";
                echo "<td>
                        <a href='update.php?id=" . $fila['instructor_id'] . "'>Editar</a> | 
                        <a href='delete.php?id=" . $fila['instructor_id'] . "' onclick=\"return confirm('¿Está seguro de eliminar este instructor?')\">Eliminar</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No hay instructores registrados.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
include_once '../../includes/footer.php';
?>