<?php
// Inicia o reanuda la sesión de usuario existente
session_start();

// --- 1. Control de Acceso (Autenticación y Autorización) ---

// Verifica si NO existe una sesión ('id_usuario') O si el rol NO es estrictamente 'usuario'.
// Esta es una medida de seguridad crucial para proteger la página de acceso no autorizado.
if(!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'usuario') {
    // Si la verificación falla, redirige al usuario a la página de inicio.
    header("Location: ../index.php");
    exit(); // Detiene la ejecución del script después de la redirección.
}

// Incluimos el encabezado (que típicamente contiene la conexión a la BD, la cabecera HTML,
// y la inclusión de archivos CSS/Bootstrap necesarios).
$breadcrumbs = [
    ['label' => ' Inicio']
];
require '../includes/header.php';
// NOTA: Se asume que '../includes/header.php' también incluye el archivo '../conexion.php' si es necesario.
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Mi Restaurante</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- ... contenido del navbar ... -->
        </div>
    </div>
</nav>

<div class="row">
    <div class="col-12">
        <h1 class="display-5 display-md-4 mb-3">Panel de Usuario</h1>
        <p class="lead">Bienvenido al panel de gestión, <strong><?php echo htmlspecialchars($_SESSION['nombre']); ?></strong>.</p>
        <hr class="mb-4">
    </div>
</div>

<div class="row g-3 g-md-4">
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center">
                <h5 class="card-title"> Mis Platos</h5>
                <p class="card-text text-muted">Crea y gestiona tus platos</p>
                <a href="platos.php" class="btn btn-success w-100">Gestionar Platos</a>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center">
                <h5 class="card-title"> Menú Público</h5>
                <p class="card-text text-muted">Ver menú de platos</p>
                <a href="menu.php" class="btn btn-primary w-100">Ver Menú</a>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center">
                <h5 class="card-title"> Mi Perfil</h5>
                <p class="card-text text-muted">Próximamente</p>
                <button class="btn btn-secondary w-100" disabled>Próximamente</button>
            </div>
        </div>
    </div>
</div>

<div class="mt-4 mt-md-5 text-center">
    <a href="../logout.php" class="btn btn-danger btn-lg">Cerrar Sesión</a>
</div>

<?php require '../includes/footer.php'; ?>