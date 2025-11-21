<?php
include_once 'config/sesion.php';

// Verifica si el usuario está logueado
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

include_once 'includes/header.php';
?>

<section class="hero">
    <div class="container">
        <h1>Bienvenido al Sistema de Gestión Académica SENA</h1>
        <p>Administra todas las entidades de tu programa de formación de manera sencilla y profesional.</p>
    </div>
</section>

<section class="modules container">
    <div class="module-card">
        <h2>Módulo de Personas</h2>
        <p>Gestione la información de Aprendices e Instructores.</p>
        <div class="buttons">
            <a href="crud/aprendices/read.php" class="btn btn-primary">Ir a Aprendices</a>
            <a href="crud/instructores/read.php" class="btn btn-secondary">Ir a Instructores</a>
        </div>
    </div>

    <div class="module-card">
        <h2>Módulo de Formación</h2>
        <p>Administre Fichas, Sedes, Competencias y RAPs.</p>
        <div class="buttons">
            <a href="crud/fichas/read.php" class="btn btn-primary">Ir a Fichas</a>
            <a href="crud/competencias/read.php" class="btn btn-secondary">Ir a Competencias</a>
        </div>
    </div>

    <div class="module-card">
        <h2>Módulo de Calidad y Matrícula</h2>
        <p>Registre Juicios de Evaluación y asigne Matrículas.</p>
        <div class="buttons">
            <a href="crud/matriculas/read.php" class="btn btn-primary">Ir a Matrículas</a>
            <a href="crud/juicios/read.php" class="btn btn-secondary">Ir a Juicios</a>
        </div>
    </div>
</section>

<style>
/* Contenedor principal */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 40px 20px;
}

/* Hero */
.hero {
    text-align: center;
    background: #f8f9fa;
    padding: 60px 20px;
    border-radius: 12px;
    margin-bottom: 40px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

.hero h1 {
    font-size: 2.5rem;
    margin-bottom: 20px;
    color: #2c3e50;
}

.hero p {
    font-size: 1.2rem;
    color: #555;
}

/* Modules */
.modules {
    display: flex;
    gap: 30px;
    flex-wrap: wrap;
    justify-content: center;
}

.module-card {
    flex: 1 1 300px;
    background: #fff;
    border-radius: 12px;
    padding: 30px 20px;
    text-align: center;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.module-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}

.module-card h2 {
    font-size: 1.5rem;
    margin-bottom: 15px;
    color: #34495e;
}

.module-card p {
    font-size: 1rem;
    color: #666;
    margin-bottom: 25px;
}

/* Botones */
.buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn {
    padding: 10px 20px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 600;
    transition: background 0.3s ease;
}

.btn-primary {
    background-color: #27ae60;
    color: #fff;
}

.btn-primary:hover {
    background-color: #219150;
}

.btn-secondary {
    background-color: #004d40;
    color: #fff;
}

.btn-secondary:hover {
    background-color: #00332e;
}

/* Responsivo */
@media(max-width: 768px) {
    .modules {
        flex-direction: column;
        gap: 20px;
    }
}
</style>

<?php
include_once 'includes/footer.php';
?>
