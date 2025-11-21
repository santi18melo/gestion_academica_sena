<?php
include_once 'config/conexion.php'; 
include_once 'config/sesion.php'; 

// Si el usuario ya está logueado, redirigir a index.php
if (isset($_SESSION['logueado']) && $_SESSION['logueado'] === TRUE) {
    header("Location: index.php");
    exit();
}

$error_mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_usuario = mysqli_real_escape_string($conexion, $_POST['nombre_usuario']);
    $password_ingresada = $_POST['password'];

    // Buscar el usuario
    $sql = "SELECT usuario_id, password_hash, rol FROM Usuario WHERE nombre_usuario = '$nombre_usuario'";
    $resultado = mysqli_query($conexion, $sql);

    if ($fila = mysqli_fetch_assoc($resultado)) {
        // Verificar la contraseña usando password_verify() (seguridad recomendada)
        if (password_verify($password_ingresada, $fila['password_hash'])) {
            
            // Credenciales correctas: Iniciar sesión
            $_SESSION['logueado'] = TRUE;
            $_SESSION['usuario_id'] = $fila['usuario_id'];
            $_SESSION['nombre_usuario'] = $nombre_usuario;
            $_SESSION['rol'] = $fila['rol'];

            // Redirigir a la página principal
            header("Location: index.php");
            exit();
        } else {
            $error_mensaje = "Credenciales incorrectas.";
        }
    } else {
        $error_mensaje = "Credenciales incorrectas.";
    }
}

// Cerrar conexión después de usarla
mysqli_close($conexion);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Gestión Académica SENA</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        /* Estilos específicos para centrar el login */
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #e0e0e0;
        }
        .login-box {
            width: 350px;
            padding: 30px;
            background: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            text-align: center;
        }
        .login-box h2 {
            margin-bottom: 25px;
            color: #004d40;
        }
        .login-box form input[type="submit"] {
            width: 100%;
        }
    </style>
</head>
<body>

    <div class="login-box">
        <h2>Iniciar Sesión</h2>

        <?php if (!empty($error_mensaje)): ?>
            <p class="msg-error"><?php echo $error_mensaje; ?></p>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <label for="nombre_usuario">Usuario:</label>
            <input type="text" id="nombre_usuario" name="nombre_usuario" required autofocus><br>

            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required><br>

            <input type="submit" value="Acceder al Sistema">
        </form>
    </div>

</body>
</html>