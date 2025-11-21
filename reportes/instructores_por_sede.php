<?php
include_once '../config/conexion.php';
include_once '../includes/header.php';

$sede_seleccionada = null;
$instructores = [];

// 1. Obtener la lista de sedes para el selector
$sedes_result = mysqli_query($conexion, "SELECT sede_id, nombre_sede, direccion FROM Sede ORDER BY nombre_sede ASC");

// 2. Procesar la selección del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['sede_id'])) {
    $sede_seleccionada_id = mysqli_real_escape_string($conexion, $_POST['sede_id']);
    
    // Consulta para obtener los datos de la sede seleccionada
    $sql_sede = "SELECT nombre_sede, direccion FROM Sede WHERE sede_id = '$sede_seleccionada_id'";
    $result_sede = mysqli_query($conexion, $sql_sede);
    $sede_seleccionada = mysqli_fetch_assoc($result_sede);

    // Consulta para obtener los instructores asignados a esa sede
    $sql_instructores = "SELECT documento, nombre, apellido, email, foto_ruta
                       FROM Instructor
                       WHERE sede_id = '$sede_seleccionada_id'
                       ORDER BY apellido ASC";
                       
    $result_instructores = mysqli_query($conexion, $sql_instructores);
    while ($fila = mysqli_fetch_assoc($result_instructores)) {
        $instructores[] = $fila;
    }
}
?>

<h2>Reporte: Listado de Instructores por Sede</h2>

<form action="instructores_por_sede.php" method="POST" style="padding: 15px; background-color: #f0f0f0;">
    <label for="sede_id">Seleccionar Sede:</label>
    <select id="sede_id" name="sede_id" required onchange="this.form.submit()">
        <option value="">-- Seleccione una Sede --</option>
        <?php
        $current_selected_id = isset($_POST['sede_id']) ? $_POST['sede_id'] : '';
        while($sede = mysqli_fetch_assoc($sedes_result)) {
            $selected = ($sede['sede_id'] == $current_selected_id) ? 'selected' : '';
            echo "<option value='" . htmlspecialchars($sede['sede_id']) . "' $selected>" 
               . htmlspecialchars($sede['nombre_sede'] . ' - ' . $sede['direccion']) . "</option>";
        }
        ?>
    </select>
    <noscript><input type="submit" value="Generar Reporte"></noscript>
</form>

<?php if ($sede_seleccionada): ?>
    
    <h3 style="margin-top: 30px; color: #009345;">Sede Seleccionada: <?php echo htmlspecialchars($sede_seleccionada['nombre_sede']); ?></h3>
    
    <?php if (!empty($instructores)): ?>
        <table>
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Documento</th>
                    <th>Nombre Completo</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($instructores as $instructor): ?>
                    <tr>
                        <?php 
                        $foto = empty($instructor['foto_ruta']) ? 'default.png' : $instructor['foto_ruta'];
                        $ruta_foto = '../assets/fotos_instructores/' . htmlspecialchars($foto);
                        ?>
                        <td><img src='<?php echo $ruta_foto; ?>' alt='Foto' class='img-perfil'></td>
                        <td><?php echo htmlspecialchars($instructor['documento']); ?></td>
                        <td><?php echo htmlspecialchars($instructor['apellido'] . ' ' . $instructor['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($instructor['email']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p>Total de Instructores: <strong><?php echo count($instructores); ?></strong></p>
    <?php else: ?>
        <p style="color: #721c24; margin-top: 20px;">No hay instructores asignados a esta sede.</p>
    <?php endif; ?>

<?php elseif ($_SERVER["REQUEST_METHOD"] == "POST" && empty($sede_seleccionada)): ?>
     <p style="color: #721c24; margin-top: 20px;">Sede no encontrada o inválida.</p>
<?php endif; ?>

<?php
include_once '../includes/footer.php';
?>