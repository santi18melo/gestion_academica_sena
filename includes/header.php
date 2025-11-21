<?php
include_once __DIR__ . '/../config/conexion.php';
include_once __DIR__ . '/../config/sesion.php';
include_once __DIR__ . '/../config/conexion.php';

verificar_sesion(BASE_URL . 'login.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión Académica SENA</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/styles.css">
</head>
<body>
<header>
    <!-- tu nav -->
</header>
<main class="container">
