<?php
session_start();
if(!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'administrador') {
    header("Location: ../index.php");
    exit();
}
require '../conexion.php';

$error = '';
$exito = '';

// Obtener el ID del usuario a editar
$id_usuario_editar = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_usuario_editar <= 0) {
    header("Location: usuarios.php");
    exit();
}

// Obtener datos actuales del usuario
$sql_get = "SELECT nombre, correo, id_rol FROM usuarios WHERE id_usuario = ?";
$stmt_get = $conn->prepare($sql_get);
$stmt_get->bind_param("i", $id_usuario_editar);
$stmt_get->execute();
$result = $stmt_get->get_result();

if ($result->num_rows == 0) {
    header("Location: usuarios.php");
    exit();
}

$usuario = $result->fetch_assoc();
$stmt_get->close();

// Procesar el formulario
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $password = trim($_POST['password']);
    $id_rol = (int)$_POST['id_rol'];

    // Validar que el correo no exista en otro usuario
    $sql_check = "SELECT id_usuario FROM usuarios WHERE correo = ? AND id_usuario != ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("si", $correo, $id_usuario_editar);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        $error = "El correo electrónico ya está registrado por otro usuario.";
    } else {
        // Actualizar usuario
        if (!empty($password)) {
            // Con nueva contraseña
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios SET nombre = ?, correo = ?, password = ?, id_rol = ? WHERE id_usuario = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssii", $nombre, $correo, $hashed_password, $id_rol, $id_usuario_editar);
        } else {
            // Sin cambiar contraseña
            $sql = "UPDATE usuarios SET nombre = ?, correo = ?, id_rol = ? WHERE id_usuario = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssii", $nombre, $correo, $id_rol, $id_usuario_editar);
        }
        
        if ($stmt === false) {
            $error = "Error al preparar la consulta: " . $conn->error;
        } else {
            if ($stmt->execute()) {
                $exito = "Usuario actualizado exitosamente.";
                $usuario['nombre'] = $nombre;
                $usuario['correo'] = $correo;
                $usuario['id_rol'] = $id_rol;
            } else {
                $error = "Error al actualizar el usuario: " . $stmt->error;
            }
            $stmt->close();
        }
    }
    $stmt_check->close();
}

$breadcrumbs = [
    ['label' => ' Inicio', 'url' => 'dashboard.php'],
    ['label' => ' Usuarios', 'url' => 'usuarios.php'],
    ['label' => ' Editar Usuario']
];
require '../includes/header.php';
?>

<div class="row mb-3">
    <div class="col-12">
        <h2>✏️ Editar Usuario</h2>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>
<?php if ($exito): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($exito); ?></div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-bold">Nombre</label>
                <input type="text" name="nombre" class="form-control" required value="<?php echo htmlspecialchars($usuario['nombre']); ?>">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Correo</label>
                <input type="email" name="correo" class="form-control" required value="<?php echo htmlspecialchars($usuario['correo']); ?>">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Nueva Contraseña</label>
                <input type="password" name="password" class="form-control" placeholder="Dejar vacío para no cambiar">
                <small class="form-text text-muted">Solo ingresa una contraseña si deseas cambiarla.</small>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Rol</label>
                <select name="id_rol" class="form-control" required>
                    <option value="1" <?php echo ($usuario['id_rol'] == 1) ? 'selected' : ''; ?>>Administrador</option>
                    <option value="2" <?php echo ($usuario['id_rol'] == 2) ? 'selected' : ''; ?>>Usuario</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">💾 Guardar Cambios</button>
            <a href="usuarios.php" class="btn btn-secondary">🔙 Cancelar</a>
        </form>
    </div>
</div>

<?php require '../includes/footer.php'; ?>