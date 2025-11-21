<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function verificar_sesion($redirect) {
    $pagina_actual = basename($_SERVER['PHP_SELF']);

    $publicas = ['index.php', 'login.php'];

    if (in_array($pagina_actual, $publicas)) {
        return;
    }

    if (!isset($_SESSION['usuario'])) {
        header("Location: $redirect");
        exit();
    }
}
?>
