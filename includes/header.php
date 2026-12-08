<?php
if(!isset($_SESSION)) session_start();

// inicia la sesión del usuario como admin y usuario.
// Define la ruta base dependiendo del directorio actual.
//carga la estructura principal del HTML, define el idioma, el título de la página
// y agrega los estilos de Bootstrap.

$base_path = '';
if (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/usuario/') !== false) {
    $base_path = '../';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Restaurante | <?php echo isset($_SESSION['rol']) ? ucfirst($_SESSION['rol']) : 'Login'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="<?php echo $base_path; ?>assets/css/estilos.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-3">
    <div class="container">
        <a class="navbar-brand" href="<?php echo $base_path; ?>index.php">Mi Restaurante</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php if(isset($_SESSION['rol'])): // Usuario Logueado ?>
                    <li class="nav-item">
                        <span class="nav-link text-white-50">Hola, <?php echo htmlspecialchars($_SESSION['nombre']); ?></span>
                    </li>

                    <?php if($_SESSION['rol'] == 'administrador'): ?>
                        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="usuarios.php">Usuarios</a></li>
                        <li class="nav-item"><a class="nav-link" href="platos.php">Platos</a></li>
                    
                    <?php elseif($_SESSION['rol'] == 'usuario'): ?>
                        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="platos.php">Gestionar Platos</a></li>
                        <li class="nav-item"><a class="nav-link" href="menu.php">Menú Público</a></li>
                    <?php endif; ?>
                    
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_path; ?>logout.php">Cerrar sesión</a></li>

                <?php else: // Visitante / No Logueado ?>
                    <li class="nav-item"><a class="nav-link" href="usuario/menu.php">Menú</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php">Iniciar sesión</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<div class="container">
<?php
/**
 * Renderiza breadcrumbs si están definidos
 * Uso en páginas: $breadcrumbs = [['label' => 'Inicio', 'url' => 'dashboard.php'], ['label' => 'Actual']];
 */
if (isset($breadcrumbs) && is_array($breadcrumbs) && !empty($breadcrumbs)): ?>
<nav aria-label="breadcrumb" class="mt-3 mb-3">
    <ol class="breadcrumb bg-light p-2 p-md-3 rounded shadow-sm">
        <?php foreach ($breadcrumbs as $index => $crumb): ?>
            <?php if ($index === count($breadcrumbs) - 1): ?>
                <li class="breadcrumb-item active" aria-current="page">
                    <small class="d-inline d-md-none"><?php echo htmlspecialchars(strlen($crumb['label']) > 20 ? substr($crumb['label'], 0, 20) . '...' : $crumb['label']); ?></small>
                    <span class="d-none d-md-inline"><?php echo htmlspecialchars($crumb['label']); ?></span>
                </li>
            <?php else: ?>
                <li class="breadcrumb-item">
                    <a href="<?php echo htmlspecialchars($crumb['url']); ?>" class="text-decoration-none">
                        <small class="d-inline d-md-none"><?php echo htmlspecialchars(strlen($crumb['label']) > 15 ? substr($crumb['label'], 0, 15) . '...' : $crumb['label']); ?></small>
                        <span class="d-none d-md-inline"><?php echo htmlspecialchars($crumb['label']); ?></span>
                    </a>
                </li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ol>
</nav>
<?php endif; ?>