<?php
// 1. Incluir el gestor de sesión (NEW)
include_once 'config/sesion.php'; 
// 2. Verificar si el usuario está logueado, sino redirige a login.php (NEW)
verificar_sesion('login.php');

include_once 'includes/header.php';
// header.php ya maneja la conexión y el inicio de la estructura.
?>

<h2>Bienvenido al Sistema de Gestión Académica SENA</h2>

<p>Este sistema proporciona una interfaz CRUD completa para administrar las entidades de la base de datos del programa de formación. Utilice el menú de navegación para acceder a la gestión de **Aprendices**, **Fichas**, **Instructores** y demás módulos académicos.</p>

<div style="display: flex; justify-content: space-around; margin-top: 40px; gap: 20px;">
    
    <div style="text-align: center; border: 1px solid #ccc; padding: 20px; border-radius: 5px; flex: 1;">
        <h3>Módulo de Personas 🧑‍🎓</h3>
        <p>Gestione la información de Aprendices e Instructores.</p>
        <a href="crud/aprendices/read.php" class="btn-crear">Ir a Aprendices</a>
        <a href="crud/instructores/read.php" class="btn-crear" style="background-color: #004d40; margin-left: 10px;">Ir a Instructores</a>
    </div>

    <div style="text-align: center; border: 1px solid #ccc; padding: 20px; border-radius: 5px; flex: 1;">
        <h3>Módulo de Formación 📝</h3>
        <p>Administre Fichas, Sedes, Competencias y RAPs.</p>
        <a href="crud/fichas/read.php" class="btn-crear">Ir a Fichas</a>
        <a href="crud/competencias/read.php" class="btn-crear" style="background-color: #004d40; margin-left: 10px;">Ir a Competencias</a>
    </div>

    <div style="text-align: center; border: 1px solid #ccc; padding: 20px; border-radius: 5px; flex: 1;">
        <h3>Módulo de Calidad y Matrícula 📊</h3>
        <p>Registre Juicios de Evaluación y asigne Matrículas.</p>
        <a href="crud/matriculas/read.php" class="btn-crear">Ir a Matrículas</a>
        <a href="crud/juicios/read.php" class="btn-crear" style="background-color: #004d40; margin-left: 10px;">Ir a Juicios</a>
    </div>
</div>

<?php
include_once 'includes/footer.php';
?>