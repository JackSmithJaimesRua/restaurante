<?php
session_start();
if(!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'administrador') {
    header("Location: ../index.php");
    exit();
}
require '../conexion.php';

$mensaje = '';

// --- Lógica de ELIMINACIÓN (Usando POST para seguridad CSRF y preparado) ---
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'eliminar') {
    $id_usuario = (int)$_POST['id_usuario'];
    
    // ⚠️ CRÍTICO: No permitir que el administrador se elimine a sí mismo
    if ($id_usuario == $_SESSION['id_usuario']) {
        $mensaje = "<div class='alert alert-danger'>Error: No puedes eliminar tu propia cuenta mientras está activa.</div>";
    } else {
        // Consulta preparada para eliminar
        $sql_delete = "DELETE FROM usuarios WHERE id_usuario = ?";
        $stmt_delete = $conn->prepare($sql_delete);
        
        if ($stmt_delete) {
            $stmt_delete->bind_param("i", $id_usuario);
            if ($stmt_delete->execute()) {
                $mensaje = "<div class='alert alert-success'>Usuario eliminado exitosamente.</div>";
            } else {
                $mensaje = "<div class='alert alert-danger'>Error al eliminar el usuario: " . $stmt_delete->error . "</div>";
            }
            $stmt_delete->close();
        } else {
            $mensaje = "<div class='alert alert-danger'>Error al preparar la eliminación.</div>";
        }
    }
}
// -------------------------------------------------------------------------

// Obtener usuarios (siempre después de la posible eliminación)
// También se ordena para facilitar la visualización.
$sql = "SELECT u.id_usuario, u.nombre, u.correo, r.nombre_rol 
        FROM usuarios u 
        INNER JOIN roles r ON u.id_rol = r.id_rol
        ORDER BY u.id_usuario DESC";
$result = $conn->query($sql);

$breadcrumbs = [
    ['label' => ' Inicio', 'url' => 'dashboard.php'],
    ['label' => ' Usuarios']
];
require '../includes/header.php';
?>

<div class="row mb-3">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <?php foreach($breadcrumbs as $breadcrumb): ?>
                <li class="breadcrumb-item <?php if($breadcrumb === end($breadcrumbs)) echo 'active'; ?>">
                    <?php if(isset($breadcrumb['url'])): ?>
                        <a href="<?php echo $breadcrumb['url']; ?>"><?php echo $breadcrumb['label']; ?></a>
                    <?php else: ?>
                        <?php echo $breadcrumb['label']; ?>
                    <?php endif; ?>
                </li>
                <?php endforeach; ?>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-3">
    <div class="col-12">
        <h2>Gestión de Usuarios</h2>
    </div>
</div>

<div class="row mb-3">
    <div class="col-12 col-md-6">
        <a href="crear_usuario.php" class="btn btn-success w-100 w-md-auto">Crear Usuario</a>
    </div>
</div>

<?php echo $mensaje; ?>

<div class="table-responsive">
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Rol</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['id_usuario']); ?></td>
            <td><?php echo htmlspecialchars($row['nombre']); ?></td>
            <td><?php echo htmlspecialchars($row['correo']); ?></td>
            <td><?php echo htmlspecialchars($row['nombre_rol']); ?></td>
            <td>
                <a href="editar_usuario.php?id=<?php echo $row['id_usuario']; ?>" class="btn btn-primary btn-sm">Editar</a>
                
                <?php if ($row['id_usuario'] != $_SESSION['id_usuario']): ?>
                    <form method="POST" style="display:inline-block;" onsubmit="return confirm('¿Está seguro de que desea eliminar al usuario <?php echo htmlspecialchars($row['nombre']); ?>?');">
                        <input type="hidden" name="action" value="eliminar">
                        <input type="hidden" name="id_usuario" value="<?php echo $row['id_usuario']; ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                <?php else: ?>
                    <button class="btn btn-secondary btn-sm" disabled>Eliminar (Tú)</button>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php require '../includes/footer.php'; ?>