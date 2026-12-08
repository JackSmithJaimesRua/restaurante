<?php
session_start();
// Solo para el rol 'admin'
if(!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'administrador') {
    header("Location: ../index.php");
    exit();
}

require '../conexion.php';
require '../includes/header.php';

// Verificar si se pasó un ID de plato
if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger text-center mt-5'>No se especificó un ID de plato.</div>";
    exit();
}

$id_plato = intval($_GET['id']);

// Obtener el plato
$sql = "SELECT * FROM platos WHERE id_plato = $id_plato";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "<div class='alert alert-warning text-center mt-5'>No se encontró el plato solicitado.</div>";
    exit();
}

$plato = $result->fetch_assoc();
?>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <form action="procesar_editar_plato.php" method="POST" enctype="multipart/form-data" class="card shadow-sm">
                <div class="card-body">
                    <input type="hidden" name="id_plato" value="<?php echo $plato['id_plato']; ?>">

                    <div class="mb-3">
                        <label for="nombre_plato" class="form-label">Nombre del Plato</label>
                        <input type="text" class="form-control" id="nombre_plato" name="nombre_plato"
                               value="<?php echo htmlspecialchars($plato['nombre_plato']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="id_categoria" class="form-label">Categoría</label>
                        <select class="form-select" id="id_categoria" name="id_categoria" required>
                            <option value="">-- Selecciona una categoría --</option>
                            <option value="1" <?php echo ($plato['id_categoria'] == 1) ? 'selected' : ''; ?>>Sopas</option>
                            <option value="2" <?php echo ($plato['id_categoria'] == 2) ? 'selected' : ''; ?>>Segundos</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="4" required><?php echo htmlspecialchars($plato['descripcion']); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio (S/.)</label>
                        <input type="number" step="0.01" class="form-control" id="precio" name="precio"
                               value="<?php echo htmlspecialchars($plato['precio']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="imagen_url" class="form-label">URL de la Imagen</label>
                        <input type="text" class="form-control" id="imagen_url" name="imagen_url"
                               value="<?php echo htmlspecialchars($plato['imagen_url']); ?>">
                        <div class="mt-2">
                            <strong>Vista previa:</strong><br>
                            <img src="<?php echo htmlspecialchars($plato['imagen_url']); ?>"
                                 alt="Imagen del plato"
                                 style="width:150px; height:150px; object-fit:cover; border-radius:8px;">
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary me-2">💾 Guardar Cambios</button>
                        <a href="platos.php" class="btn btn-secondary">🔙 Volver</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
