<?php
session_start();
if(!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'administrador') {
    header("Location: ../index.php");
    exit();
}
$breadcrumbs = [
    ['label' => '🏠 Inicio']
];
require '../includes/header.php';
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
        <h1 class="display-5 display-md-4 mb-3">Panel de Administrador</h1>
        <p class="lead">Bienvenido, <strong><?php echo htmlspecialchars($_SESSION['nombre']); ?></strong>.</p>
        <hr class="mb-4">
    </div>
</div>

<div class="row g-3 g-md-4">
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center">
                <h5 class="card-title">🍽️ Platos</h5>
                <p class="card-text text-muted">Gestiona el menú de platos</p>
                <a href="platos.php" class="btn btn-success w-100">Gestionar Platos</a>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center">
                <h5 class="card-title">👥 Usuarios</h5>
                <p class="card-text text-muted">Administra usuarios del sistema</p>
                <a href="usuarios.php" class="btn btn-primary w-100">Gestionar Usuarios</a>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center">
                <h5 class="card-title">📊 Estadísticas</h5>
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