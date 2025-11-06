<?php
session_start(); // Inicia la sesión PHP para manejar variables de usuario.
require 'conexion.php'; // Incluye el archivo que establece la conexión a la base de datos (BD).

// --- LÓGICA DE REDIRECCIÓN SI YA ESTÁ LOGUEADO ---
if (isset($_SESSION['id_usuario'])) {
    // Si la sesión existe, verifica el rol del usuario.
    if ($_SESSION['rol'] === 'administrador') {
        // Si es administrador, lo redirige a su dashboard y termina el script.
        header("Location: admin/dashboard.php");
        exit();
    } elseif ($_SESSION['rol'] === 'usuario') {
        // Si es usuario normal, lo redirige a su dashboard y termina el script.
        header("Location: usuario/dashboard.php"); 
        exit();
    }
}
// ----------------------------------------------------

$error = ""; // Variable que almacenará cualquier mensaje de error de login.

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $correo = trim($_POST['correo']); // Obtiene el correo, elimina espacios extra.
    $password = $_POST['password']; // Obtiene la contraseña.

    // Consulta segura: Consultas preparadas previenen Inyección SQL
    $sql = "SELECT u.id_usuario, u.nombre, u.password, r.nombre_rol 
            FROM usuarios u
            INNER JOIN roles r ON u.id_rol = r.id_rol
            WHERE u.correo = ?";
    $stmt = $conn->prepare($sql); // Prepara la consulta para evitar inyección SQL.
    $stmt->bind_param("s", $correo); // Vincula la variable $correo como un string ('s') al placeholder '?'.
    $stmt->execute(); // Ejecuta la consulta a la base de datos.
    $result = $stmt->get_result(); // Obtiene el resultado de la consulta.

    if ($row = $result->fetch_assoc()) {
        // Comprueba la contraseña:
        // password_verify() es la función estándar y segura para comparar el texto plano (input) 
        // con el hash cifrado almacenado en la BD ($row['password']).
        if (password_verify($password, $row['password'])) {
            
            // ÉXITO: INICIO DE SESIÓN
            // ------------------------
            $_SESSION['id_usuario'] = $row['id_usuario']; // Guarda el ID de usuario.
            $_SESSION['nombre'] = $row['nombre']; // Guarda el nombre de usuario.
            $_SESSION['rol'] = strtolower($row['nombre_rol']); // Guarda el rol en minúsculas.

            // Redirección POST-LOGIN
            if ($_SESSION['rol'] === 'administrador') {
                header("Location: admin/dashboard.php");
            } elseif ($_SESSION['rol'] === 'usuario') {
                header("Location: usuario/dashboard.php");
            } else {
                $error = "Rol de usuario no válido. Contacta con el administrador.";
            }
            exit();// Termina la ejecución después de redirigir.
            // ------------------------
        } else {
            // Error si la contraseña no coincide con el hash.
            $error = "Contraseña incorrecta";
        }
    } else {
        // Error si no se encuentra ningún usuario con ese correo.
        $error = "Correo o contraseña incorrectos"; // Mensaje genérico por seguridad
    }
    $stmt->close(); // Cierra el statement de la consulta preparada.
}
?>

<?php include 'includes/header.php'; ?>

<div class="container p-4 bg-white rounded shadow mt-4" style="max-width: 400px;">
    <h2 class="mb-4 text-center text-primary">Iniciar Sesión</h2>

    <?php if ($error != ""): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <div class="mb-3">
            <label for="correo" class="form-label">Correo electrónico</label>
            <input type="email" id="correo" name="correo" class="form-control" placeholder="nombre@ejemplo.com" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 mt-3">Ingresar</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>