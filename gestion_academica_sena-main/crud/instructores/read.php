<?php
include_once '../../config/conexion.php';
include_once '../../includes/header.php';
?>

<h2>Gestión de Instructores</h2>

<a href="create.php" class="btn-crear"> Crear Nuevo Instructor</a>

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
            <th>Sede</th>
            <th>Foto</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT I.*, S.nombre_sede 
                FROM Instructor I
                LEFT JOIN Sede S ON I.sede_id = S.sede_id
                ORDER BY I.instructor_id DESC";

        $resultado = mysqli_query($conexion, $sql);

        if ($resultado && mysqli_num_rows($resultado) > 0) {
            while ($fila = mysqli_fetch_assoc($resultado)) {

                // Asignación de foto por defecto si no hay
                $foto = (!empty($fila['foto_ruta'])) 
                        ? htmlspecialchars($fila['foto_ruta']) 
                        : 'default.png';

                echo "<tr>";
                echo "<td>" . htmlspecialchars($fila['instructor_id']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['documento']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['nombre']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['apellido']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['email']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['nombre_sede']) . "</td>";
                echo "<td>
                        <img src='../../assets/fotos_instructores/$foto' 
                             alt='Foto' 
                             style='width:50px; height:50px; object-fit:cover; border-radius:5px;'>
                      </td>";
                echo "<td>
                        <a href='update.php?id=" . $fila['instructor_id'] . "'>Editar</a> | 
                        <a href='delete.php?id=" . $fila['instructor_id'] . "' onclick=\"return confirm('¿Está seguro de eliminar este instructor?')\">Eliminar</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='8'>No hay instructores registrados.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
include_once '../../includes/footer.php';
?>
