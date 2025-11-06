<?php
session_start();

// Control de acceso: solo administrador
if(!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'administrador') {
    header("Location: ../index.php");
    exit();
}

require '../conexion.php'; 
$breadcrumbs = [
    ['label' => '🏠 Inicio', 'url' => 'dashboard.php'],
    ['label' => '🍽️ Platos']
];
require '../includes/header.php';

// Obtener todos los platos
$sql = "SELECT id_plato, nombre_plato, descripcion, id_categoria, precio, imagen_url FROM platos ORDER BY id_plato ASC";
$result = $conn->query($sql);

// Imagen por defecto si no hay
$placeholder_url = "/assets/img/placeholder.jpg"; 
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-3">🍽️ Gestión de Platos (Administrador)</h2>
            <p class="text-muted">Aquí puedes crear, editar o eliminar platos, y seleccionar para menú/pedido.</p>
            <hr class="mb-4">
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-12 col-md-6 mb-2 mb-md-0">
            <a href="nuevo_plato.php" class="btn btn-success w-100 w-md-auto">
                ➕ Crear Nuevo Plato
            </a>
        </div>
        <div class="col-12 col-md-6">
            <input type="text" id="inputBusqueda" class="form-control" placeholder="🔍 Buscar plato...">
        </div>
    </div>

    <form method="POST" action="../usuario/crear_menu_final.php">
        <?php if ($result->num_rows > 0): ?>
            <div class="table-responsive">
                <style>
                    #tablaPlatos th:nth-child(3),
                    #tablaPlatos td:nth-child(3) {
                        display: none;
                    }
                </style>
                <table class="table table-bordered table-striped align-middle text-center" id="tablaPlatos">
                    <thead class="table-dark">
                        <th>Id_plato</th>
                        <th>Nombre_plato</th>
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
                            <td><?php echo htmlspecialchars($plato['nombre_plato']); ?></td>
                            <td><?php echo htmlspecialchars(substr($plato['descripcion'], 0, 80)); ?>...</td>
                            <td><?php echo htmlspecialchars($categoria_texto); ?></td>
                            <td>S/. <?php echo number_format($plato['precio'], 2); ?></td>
                            <td>
                                <img src="<?php echo htmlspecialchars($imagen_a_mostrar); ?>" 
                                        alt="<?php echo htmlspecialchars($plato['nombre_plato']); ?>" 
                                        style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                            </td>
                            <td>
                                <input class="form-check-input" 
                                        type="checkbox" 
                                        name="platos_seleccionados[]" 
                                        value="<?php echo $plato['id_plato']; ?>">
                            </td>
                            <td>
                                <a href="editar_plato.php?id=<?php echo $plato['id_plato']; ?>" 
                                    class="btn btn-warning btn-sm me-1">✏️ Editar</a>
                                <a href="eliminar_plato.php?id=<?php echo $plato['id_plato']; ?>" 
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('¿Seguro que deseas eliminar este plato?');">🗑 Eliminar</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="alert alert-warning text-center">⚠️ No hay platos registrados.</div>
        <?php endif; ?>

        <div class="mt-4 text-center">
            <button type="submit" class="btn btn-primary btn-lg me-3">
                🍽 Crear Menú/Pedido con Platos Seleccionados
            </button>
            <a href="../logout.php" class="btn btn-danger btn-lg">Cerrar Sesión</a>
        </div>
    </form>
</div>

<?php require '../includes/footer.php'; ?>