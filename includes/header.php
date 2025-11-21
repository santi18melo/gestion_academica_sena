<?php

// Incluimos la conexión aquí para que esté disponible en todas las páginas que incluyan el header
if (!isset($conexion)) {
    // __DIR__ se asegura de que la ruta sea relativa al archivo actual
    include_once __DIR__ . '/../config/conexion.php'; 
}
verificar_sesion('../../login.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión Académica SENA</title>
    <link rel="stylesheet" href="../../assets/style.css">
</head>
<body>

    <header>
        <div class="logo">
            <a href="../../index.php">
                <img src="../../assets/logo_sena.png" alt="Logo SENA" style="height: 50px;">
                <h1>G.A. SENA</h1>
            </a>
        </div>
        <nav>
        <ul>
                <li><a href="../../index.php">Inicio</a></li>
                <li class="dropdown">
                    <a href="#">Gestión Académica ▼</a>
                    </li>
                <li><a href="../../logout.php" style="background-color: #c0392b;">Cerrar Sesión</a></li> 

                <li><a href="../../index.php">Inicio</a></li>
                <li class="dropdown">
                    <a href="#">CRUD (Personas) ▼</a>
                    <div class="dropdown-content">
                        <a href="../../crud/aprendices/read.php">Aprendices</a>
                        <a href="../../crud/instructores/read.php">Instructores</a>
                    </div>
                </li>
                <li class="dropdown">
                    <a href="#">CRUD (Formación) ▼</a>
                    <div class="dropdown-content">
                        <a href="../../crud/fichas/read.php">Fichas</a>
                        <a href="../../crud/sedes/read.php">Sedes</a>
                        <a href="../../crud/competencias/read.php">Competencias</a>
                        <a href="../../crud/raps/read.php">RAPs</a>
                    </div>
                </li>
                <li class="dropdown">
                    <a href="#">Gestión Académica ▼</a>
                    <div class="dropdown-content">
                        <a href="../../crud/matriculas/read.php">Matrículas</a>
                        <a href="../../crud/juicios/read.php">Juicios de Evaluación</a>
                        <a href="../../reportes/aprendices_por_ficha.php">Reporte Aprendices por Ficha</a> 
                        <a href="../../reportes/progreso_aprendiz.php">Reporte Progreso de Aprendiz</a> 
                        <a href="../../reportes/instructores_por_sede.php">Reporte Instructores por Sede</a> 
                    </div>
                </li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <?php 
        if (isset($_GET['msg']) && !empty($_GET['msg'])) {
            $mensaje = htmlspecialchars(urldecode($_GET['msg']));
            $is_error = strpos($mensaje, 'ERROR:') !== false;
            $class = $is_error ? 'msg-error' : 'msg-success';
            echo "<p class='{$class}'>{$mensaje}</p>";
        }
        ?>
        ```

### b) Footer

**Ruta:** `gestion_academica_sena/includes/footer.php`

```php
    </main>
    <footer>
        <p>&copy; <?php echo date("Y"); ?> SENA - Centro Industrial y de Desarrollo Empresarial. Proyecto de Plan de Mejoramiento.</p>
    </footer>
</body>
</html>
<?php
// Cerrar la conexión de MySQLi al finalizar la página
mysqli_close($conexion);
?>