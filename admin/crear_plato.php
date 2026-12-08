<?php
session_start();
// Control de acceso: solo para el rol 'admin'
if(!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'administrador') {
    header("Location: ../index.php");
    exit();
}

require '../conexion.php'; 
require '../includes/header.php';

// Obtener todos los platos disponibles
$sql = "SELECT id_plato, nombre_plato, descripcion, id_categoria, precio, imagen_url FROM platos ORDER BY id_plato ASC";
$result = $conn->query($sql);

// Imagen genérica si no hay foto
$placeholder_url = "/assets/img/placeholder.jpg"; 
?>

<div class="container mt-4">
    <h2 class="mb-3 text-center">🍽️ Gestión de Platos</h2>
    <p class="text-center">Aquí puedes crear, editar o eliminar platos del menú.</p>
    <hr>

    <!-- 🔹 Botón para crear un nuevo plato -->
    <div class="mb-3 text-center">
        <a href="crear_plato.php" class="btn btn-success">
            ➕ Crear Nuevo Plato
        </a>
    </div>

    <?php if ($result->num_rows > 0): ?>
        <style>
            .table th:nth-child(3),
            .table td:nth-child(3) {
                display: none;
            }
        </style>
        <table class="table table-bordered table-striped align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Categoría</th>
                    <th>Imagen</th>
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
                        <td>S/. <?php echo number_format($plato['precio'], 2); ?></td>
                        <td><?php echo htmlspecialchars($categoria_texto); ?></td>
                        <td>
                            <img src="<?php echo htmlspecialchars($imagen_a_mostrar); ?>" 
                                 alt="<?php echo htmlspecialchars($plato['nombre_plato']); ?>" 
                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                        </td>
                        <td>
                            <a href="editar_plato.php?id=<?php echo $plato['id_plato']; ?>" 
                               class="btn btn-warning btn-sm me-1">
                                ✏️ Editar
                            </a>
                            <a href="eliminar_plato.php?id=<?php echo $plato['id_plato']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('¿Seguro que deseas eliminar este plato?');">
                                🗑 Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning text-center">⚠️ No hay platos registrados en el sistema.</div>
    <?php endif; ?>

    <div class="mt-4 text-center">
        <a href="../logout.php" class="btn btn-danger btn-lg">Cerrar Sesión</a>
    </div>
</div>

<?php require '../includes/footer.php'; ?>

