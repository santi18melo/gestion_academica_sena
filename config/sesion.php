<?php
// Inicia la sesión en todas las páginas donde se incluya este archivo
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Función para verificar si el usuario ha iniciado sesión.
 * Si no ha iniciado, lo redirige a la página de login.
 * @param string $redirect_path Ruta de redirección al login (ej: ../login.php o ../../login.php)
 */
function verificar_sesion($redirect_path = '../login.php') {
    // Si la sesión no tiene el id de usuario o la bandera de login
    if (!isset($_SESSION['usuario_id']) || $_SESSION['logueado'] !== TRUE) {
        // Redirige al login.
        header("Location: " . $redirect_path);
        exit();
    }
}
?>