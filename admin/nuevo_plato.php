<?php
session_start();
if(!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'administrador') {
    header("Location: ../index.php");
    exit();
}
require '../conexion.php';
$breadcrumbs = [
    ['label' => '🏠 Inicio', 'url' => 'dashboard.php'],
    ['label' => '🍽️ Platos', 'url' => 'platos.php'],
    ['label' => '➕ Nuevo Plato']
];
require '../includes/header.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre_plato']);
    $descripcion = trim($_POST['descripcion']);
    $id_categoria = intval($_POST['id_categoria'] ?? 2); // Por defecto: Segundo
    $precio = floatval($_POST['precio']);
    $imagen = trim($_POST['imagen_url']);
    if ($imagen !== '') {
        if (!preg_match('#^https?://#i', $imagen) && substr($imagen, 0, 1) !== '/') {
            $imagen = '/' . ltrim($imagen, '/');
        }
    }

    $sql = "INSERT INTO platos (nombre_plato, descripcion, id_categoria, precio, imagen_url) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssids", $nombre, $descripcion, $id_categoria, $precio, $imagen);

    if ($stmt->execute()) {
        $mensaje = "<div class='alert alert-success'>Plato creado correctamente.</div>";
    } else {
        $mensaje = "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <h2 class="mb-4">➕ Crear Nuevo Plato</h2>
        <?php echo $mensaje; ?>
        <form method="POST" class="needs-validation" novalidate>
        <div class="mb-3">
            <label>Nombre del Plato</label>
            <input type="text" name="nombre_plato" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Descripción</label>
            <textarea name="descripcion" class="form-control" rows="4" required></textarea>
        </div>
        <div class="mb-3">
            <label>Categoría</label>
            <select name="id_categoria" class="form-control" required>
                <option value="">-- Seleccionar Categoría --</option>
                <option value="1">🍲 Sopa</option>
                <option value="2" selected>🍗 Segundo</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Precio (S/.)</label>
            <input type="number" step="0.01" name="precio" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>URL de Imagen</label>
            <input type="text" name="imagen_url" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Crear Plato</button>
        <a href="platos.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php require '../includes/footer.php'; ?>
