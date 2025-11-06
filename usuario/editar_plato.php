
<?php
// FUNCIÓN: Muestra el formulario para editar un plato existente

// Inicia o reanuda la sesión de usuario
session_start();

// --- 1. Control de Acceso (Autorización) ---

// Verifica si la sesión no tiene un 'id_usuario' o si el 'rol' no es 'usuario'.
// Si no está autenticado o no tiene el rol correcto, lo redirige a la página principal.
if(!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'usuario') {
    header("Location: ../index.php");
    exit(); // Detiene la ejecución del script después de la redirección.
}

// Incluye el archivo de conexión a la base de datos (define $conn)
require '../conexion.php';

// --- 2. Validación de Entrada (ID del Plato) ---

// Verifica si el ID del plato ('id') fue pasado en la URL (método GET).
if (!isset($_GET['id'])) {
    // Si no se especifica el ID, muestra un mensaje de error y detiene el script.
    echo "<div class='alert alert-danger text-center mt-5'>No se especificó un ID de plato.</div>";
    exit();
}

// Convierte el ID recibido a un entero (integer) para sanitizarlo.
// Esto es una defensa básica contra la inyección SQL y asegura que el dato es numérico.
$id_plato = intval($_GET['id']);

// --- 3. Obtención de Datos del Plato (IDOR CORREGIDO) ---

// Obtener el plato SOLO si pertenece al usuario actual (previene IDOR)
$sql = "SELECT * FROM platos WHERE id_plato = ? AND id_usuario = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param('ii', $id_plato, $_SESSION['id_usuario']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 0) {
        echo "<div class='alert alert-warning text-center mt-5'>No se encontró el plato solicitado o no tienes permisos para editarlo.</div>";
        exit();
    }
    $plato = $result->fetch_assoc();
    $stmt->close();
} else {
    echo "<div class='alert alert-danger text-center mt-5'>Error al preparar la consulta.</div>";
    exit();
}

$breadcrumbs = [
    ['label' => ' Inicio', 'url' => 'dashboard.php'],
    ['label' => ' Mis Platos', 'url' => 'platos.php'],
    ['label' => ' Editar Plato']
];
require '../includes/header.php';

?>

<div class="container mt-5 mb-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <?php foreach ($breadcrumbs as $breadcrumb) { ?>
                <li class="breadcrumb-item <?php if ($breadcrumb['label'] == ' Editar Plato') echo 'active'; ?>">
                    <?php if (isset($breadcrumb['url'])) { ?>
                        <a href="<?php echo $breadcrumb['url']; ?>"><?php echo $breadcrumb['label']; ?></a>
                    <?php } else { ?>
                        <?php echo $breadcrumb['label']; ?>
                    <?php } ?>
                </li>
            <?php } ?>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <header class="mb-4">
                <h1 class="display-6 text-warning"> Editar Plato</h1>
                <p class="lead text-muted">Actualiza la información de: <strong><?php echo htmlspecialchars($plato['nombre_plato']); ?></strong></p>
                <hr>
            </header>

            <div class="bg-white rounded shadow-lg p-4 p-md-5">
                <form action="procesar_editar_plato.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id_plato" value="<?php echo htmlspecialchars($plato['id_plato']); ?>">
                    
                    <div class="mb-3">
                        <label for="nombre_plato" class="form-label fw-bold">Nombre del Plato</label>
                        <input type="text" class="form-control form-control-lg" id="nombre_plato" name="nombre_plato" 
                               value="<?php echo htmlspecialchars($plato['nombre_plato']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="id_categoria" class="form-label fw-bold">Categoría</label>
                        <select class="form-select" id="id_categoria" name="id_categoria" required>
                            <option value="">-- Selecciona una categoría --</option>
                            <option value="1" <?php echo ($plato['id_categoria'] == 1) ? 'selected' : ''; ?>>Sopas</option>
                            <option value="2" <?php echo ($plato['id_categoria'] == 2) ? 'selected' : ''; ?>>Segundos</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="descripcion" class="form-label fw-bold">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="4" required><?php echo htmlspecialchars($plato['descripcion']); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="precio" class="form-label fw-bold">Precio (S/.)</label>
                        <input type="number" step="0.01" class="form-control form-control-lg" id="precio" name="precio" 
                               value="<?php echo htmlspecialchars($plato['precio']); ?>" required>
                    </div>

                    <div class="mb-4">
                        <label for="imagen_url" class="form-label fw-bold">URL de la Imagen</label>
                        <input type="text" class="form-control" id="imagen_url" name="imagen_url" 
                               value="<?php echo htmlspecialchars($plato['imagen_url']); ?>">
                        
                        <p class="mt-3 mb-2 text-muted small"><strong>Vista previa de la imagen actual:</strong></p>
                        <img src="<?php echo htmlspecialchars($plato['imagen_url']); ?>" 
                             alt="Imagen del plato" 
                             class="img-thumbnail"
                             style="width:150px; height:150px; object-fit:cover; border-radius:8px;">
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-5">
                        <a href="platos.php" class="btn btn-secondary btn-lg">🔙 Cancelar y Volver</a>
                        <button type="submit" class="btn btn-warning btn-lg me-md-2">💾 Guardar Cambios</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require '../includes/footer.php'; ?>