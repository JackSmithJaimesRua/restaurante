<?php
session_start();
require '../conexion.php'; 

// Control de acceso estricto: solo para el rol 'usuario'
if(!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'usuario') {
    header("Location: ../index.php");
    exit();
}

$breadcrumbs = [
    ['label' => '🏠 Inicio', 'url' => 'dashboard.php'],
    ['label' => '🍽️ Mis Platos']
];
require '../includes/header.php';

$id_usuario = $_SESSION['id_usuario'];
// Ajuste de ruta de placeholder para que sea relativa a la carpeta raíz o de assets
$placeholder_url = "../assets/img/placeholder.jpg"; 

// Consulta SQL.
$sql = "SELECT id_plato, nombre_plato, descripcion, id_categoria, precio, imagen_url 
        FROM platos 
        ORDER BY id_plato ASC";

if ($stmt = $conn->prepare($sql)) {
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = false;
}
?>

<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-12">
            <h1 class="display-6 display-md-5 mb-3 text-primary">🍽️ Gestión de Tus Platos</h1>
            <p class="lead text-muted">Aquí puedes crear, editar o eliminar los platos que has agregado.</p>
            <hr class="mb-4">
        </div>
    </div>

    <div class="row mb-3 g-2">
        <div class="col-12 col-md-4">
            <a href="crear_plato.php" class="btn btn-success w-100 shadow">
                ➕ Crear Nuevo Plato
            </a>
        </div>
        <div class="col-12 col-md-4">
            <a href="dashboard.php" class="btn btn-secondary w-100 shadow">
                🔙 Volver al Panel
            </a>
        </div>
        <div class="col-12 col-md-4">
            <input type="text" id="inputBusqueda" class="form-control shadow-sm" placeholder=" Buscar...">
        </div>
    </div>
    
    <?php if ($result && $result->num_rows > 0): ?>
        <form method="POST" action="crear_menu_final.php">
            <div class="table-responsive shadow-sm rounded">
            <style>
                #tablaPlatos th:nth-child(3),
                #tablaPlatos td:nth-child(3) {
                    display: none;
                }
            </style>
            <table class="table table-bordered table-striped table-hover align-middle" id="tablaPlatos">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Imagen</th>
                        <th>Seleccionar</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($plato = $result->fetch_assoc()): 
                        $imagen_a_mostrar = !empty($plato['imagen_url']) ? $plato['imagen_url'] : $placeholder_url;
                        // Determinar el nombre de la categoría
                        $categoria_texto = '';
                        if ($plato['id_categoria'] == 1) {
                            $categoria_texto = 'Sopa';
                        } elseif ($plato['id_categoria'] == 2) {
                            $categoria_texto = 'Segundo';
                        } else {
                            $categoria_texto = 'Sin categoría';
                        }
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($plato['id_plato']); ?></td>
                            <td class="text-start fw-bold"><?php echo htmlspecialchars($plato['nombre_plato']); ?></td>
                            <td><?php echo htmlspecialchars(substr($plato['descripcion'], 0, 80)); ?>...</td>
                            <td><?php echo htmlspecialchars($categoria_texto); ?></td>
                            <td class="text-success fw-bold">S/. <?php echo number_format($plato['precio'], 2); ?></td>
                            <td>
                                <img src="<?php echo htmlspecialchars($imagen_a_mostrar); ?>" 
                                     alt="<?php echo htmlspecialchars($plato['nombre_plato']); ?>" 
                                     class="img-thumbnail"
                                     style="width: 60px; height: 60px; object-fit: cover;">
                            </td>
                            <td>
                                <input class="form-check-input" 
                                        type="checkbox" 
                                        name="platos_seleccionados[]" 
                                        value="<?php echo $plato['id_plato']; ?>">
                            </td>
                            <td>
                                <a href="editar_plato.php?id=<?php echo htmlspecialchars($plato['id_plato']); ?>" class="btn btn-warning btn-sm me-1" title="Editar">
                                    Editar
                                </a>
                                <a href="eliminar_plato.php?id=<?php echo htmlspecialchars($plato['id_plato']); ?>" 
                                        class="btn btn-danger btn-sm"
                                        title="Eliminar"
                                        onclick="return confirm('¿Seguro que deseas eliminar este plato?');">
                                    Eliminar
                                    🗑 Eliminar
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            </div>
            
            <div class="mt-4 text-center">
                <button type="submit" class="btn btn-primary btn-lg shadow">
                    🍽 Crear Menú/Pedido con Platos Seleccionados
                </button>
            </div>
        </form>

    <?php else: ?>
        <div class="alert alert-info text-center mt-5 p-4 shadow-sm" role="alert">
            <h4 class="alert-heading">¡Aún no hay platos!</h4>
            <p>Parece que todavía no has agregado ningún plato. Usa el botón de arriba para comenzar a crear tu menú.</p>
            <hr>
            <a href="crear_plato.php" class="btn btn-info text-white">¡Empezar a Crear!</a>
        </div>
    <?php endif; ?>
</div>

<?php require '../includes/footer.php'; ?>