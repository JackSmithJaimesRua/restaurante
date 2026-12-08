<?php
session_start(); // Inicia la sesión para acceder a las variables de usuario.

// Control de acceso: si el usuario no ha iniciado sesión, redirige al login.
if(!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit();
}

require '../conexion.php'; // Incluye el archivo de conexión a la base de datos.

// Verifica que la solicitud sea por el método POST (envío del formulario).
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // --- SEGURIDAD: Protección IDOR (Insecure Direct Object Reference) ---
    // Obtenemos el ID del usuario actualmente logueado para asegurar que solo edite sus propios platos.
    $id_usuario_actual = $_SESSION['id_usuario'];
    
    // --- SANITIZACIÓN Y OBTENCIÓN DE DATOS DEL FORMULARIO ---
    $id = intval($_POST['id_plato']); // ID del plato a editar (sanitizado a entero).
    $nombre = trim($_POST['nombre_plato']); // Nombre del plato (limpiamos espacios).
    $id_categoria = intval($_POST['id_categoria']); // Categoría del plato (1=Sopas, 2=Segundos).
    $descripcion = trim($_POST['descripcion']); // Descripción.
    $precio = floatval($_POST['precio']); // Precio (sanitizado a flotante/decimal).
    $imagen_url = trim($_POST['imagen_url']); // URL de la imagen.

    // --- CONSULTA PREPARADA PARA ACTUALIZACIÓN ---
    $sql = "UPDATE platos 
            SET nombre_plato = ?, id_categoria = ?, descripcion = ?, precio = ?, imagen_url = ? 
            WHERE id_plato = ? AND id_usuario = ?"; // CRÍTICO: Cláusula WHERE doble para IDOR.

    $stmt = $conn->prepare($sql); // Prepara la sentencia SQL.

    // Vincula los parámetros a la consulta preparada.
    // Tipos: s (nombre), i (id_categoria), s (descripcion), d (precio), s (imagen_url), i (id_plato), i (id_usuario_actual)
    $stmt->bind_param("sisdsii", $nombre, $id_categoria, $descripcion, $precio, $imagen_url, $id, $id_usuario_actual);

    // --- EJECUCIÓN ---
    if ($stmt->execute()) {
        // Redirecciona al listado con un mensaje de éxito.
        header("Location: platos.php?msg=plato_editado"); 
        exit(); // Finaliza el script después de la redirección.
    } else {
        // En caso de error de ejecución de la BD, redirige con un mensaje de error genérico.
        header("Location: platos.php?msg=error_edicion");
        exit();
    }
} else {
    // Si se intenta acceder directamente al archivo sin POST, se redirige al listado.
    header("Location: platos.php");
    exit();
}
// El script debe terminar aquí, sin contenido adicional.
?>