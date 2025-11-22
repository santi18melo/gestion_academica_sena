<?php
session_start();
include_once 'config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'];
    $pass = $_POST['pass'];

    $stmt = $conexion->prepare("SELECT password_hash FROM Usuario WHERE nombre_usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($fila = $resultado->fetch_assoc()) {
        if (password_verify($pass, $fila['password_hash'])) {
            $_SESSION['usuario'] = $usuario;
            header("Location: index.php");
            exit();
        } else {
            $error = "Usuario o contraseña incorrectos";
        }
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <!-- Fuente profesional (Instagram style) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;

            background-image: url('https://images.unsplash.com/photo-1526772662000-3f88f10405ff?auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;

            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            background: rgba(255, 255, 255, 0.92);
            padding: 40px;
            width: 360px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            backdrop-filter: blur(6px);
            text-align: center;
        }

        .titulo {
            font-size: 38px;
            font-weight: 700;
            margin-bottom: 25px;
            letter-spacing: -1px;
            color: #222;
            text-shadow: 0 2px 10px rgba(0,0,0,0.15);
        }

        input {
            width: 100%;
            padding: 14px;
            margin-bottom: 15px;
            border-radius: 12px;
            border: 1px solid #dbdbdb;
            background: #fafafa;
            font-size: 15px;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #0095f6;
            box-shadow: 0 0 0 3px rgba(0,149,246,0.25);
            background: white;
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: #0095f6;
            color: white;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.25s;
        }

        button:hover {
            background-color: #007ad1;
        }

        .error {
            color: #d9534f;
            margin-top: 12px;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <div class="card">
        <h1 class="titulo">Iniciar Sesión</h1>

        <form method="post" autocomplete="off">
            <input type="text" name="usuario" placeholder="Usuario" required>
            <input type="password" name="pass" placeholder="Contraseña" required>
            <button type="submit">Entrar</button>

            <?php 
            if(isset($error)) 
                echo "<p class='error'>$error</p>"; 
            ?>
        </form>
    </div>

</body>
</html>
