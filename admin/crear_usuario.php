<?php
session_start();
if(!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'administrador') {
    header("Location: ../index.php");
    exit();
}
require '../conexion.php';
require '../includes/header.php';

$error = '';
$exito = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $password = $_POST['password'];
    $id_rol = (int)$_POST['id_rol'];

    // 1. Validar que el correo no exista
    $sql_check = "SELECT id_usuario FROM usuarios WHERE correo = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("s", $correo);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        $error = "El correo electrónico ya está registrado.";
    } else {
        // 2. Insertar el nuevo usuario
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO usuarios (nombre, correo, password, id_rol) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        
        if ($stmt === false) {
             $error = "Error al preparar la consulta: " . $conn->error;
        } else {
             $stmt->bind_param("sssi", $nombre, $correo, $hashed_password, $id_rol);
             
             if ($stmt->execute()) {
                 $exito = "Usuario creado exitosamente.";
                 // Opcional: Redirigir después de éxito
                 // header("Location: usuarios.php?msg=success"); exit();
             } else {
                 $error = "Error al crear el usuario: " . $stmt->error;
             }
             $stmt->close();
        }
    }
    $stmt_check->close();
}
?>

<h2>Crear Usuario</h2>

<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>
<?php if ($exito): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($exito); ?></div>
<?php endif; ?>

<form method="POST">
    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control" required value="<?php echo isset($nombre) ? htmlspecialchars($nombre) : ''; ?>">
    </div>
    <div class="mb-3">
        <label>Correo</label>
        <input type="email" name="correo" class="form-control" required value="<?php echo isset($correo) ? htmlspecialchars($correo) : ''; ?>">
    </div>
    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Rol</label>
        <select name="id_rol" class="form-control" required>
            <option value="1" <?php echo (isset($id_rol) && $id_rol == 1) ? 'selected' : ''; ?>>Administrador</option>
            <option value="2" <?php echo (isset($id_rol) && $id_rol == 2) ? 'selected' : ''; ?>>Usuario</option>
        </select>
    </div>
    <button type="submit" class="btn btn-success">Crear</button>
    <a href="usuarios.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php require '../includes/footer.php'; ?>