<?php
// Incluye el archivo de conexión a la base de datos (se espera que defina $conn)
require '../conexion.php';

// --- Verificación y Sanitación de Entrada ---

// Comprueba si se ha recibido un parámetro 'id' en la URL a través del método GET

if (isset($_GET['id'])) {
    // Convierte el valor del 'id' a un entero. Esto es una medida de seguridad
    // esencial para asegurar que el ID es un número y prevenir ataques de inyección SQL
    $id = intval($_GET['id']);

    // --- Preparación de la Sentencia SQL ---
    
    // Define la consulta SQL para eliminar una fila de la tabla 'platos'
    // donde la columna 'id_plato' coincida con el valor.
    // El signo de interrogación '?' es un marcador de posición para la sentencia preparada.
    $sql = "DELETE FROM platos WHERE id_plato = ?";
    
    // Prepara la sentencia SQL para su ejecución. Esto mejora la seguridad
    // y la eficiencia al separar la estructura de la consulta de los datos.
    $stmt = $conn->prepare($sql);

    // Enlaza el valor de la variable $id al marcador de posición '?' en la consulta.
    // El primer argumento ("i") especifica el tipo de dato: 'i' para entero (integer).
    // El segundo argumento es la variable que contiene el valor a enlazar.
    $stmt->bind_param("i", $id);

    // --- Ejecución y Redirección/Manejo de Errores ---
    
    // Si la ejecución fue exitosa:
    // Redirige al usuario a la página 'usuario_menu.php'
    // y añade un mensaje en la URL 'msg=plato_eliminado' para confirmación o manejo en esa página.
    if ($stmt->execute()) {
        header("Location: usuario_menu.php?msg=plato_eliminado");
        // Termina la ejecución del script para asegurar que la redirección se realiza inmediatamente
        // y no se procesa código HTML o PHP adicional.
        exit();
    } else {
        // Si hubo un error durante la ejecución de la consulta (ej. fallo de la DB):
        // Muestra un mensaje de error detallado, incluyendo el error específico de la conexión.
        echo "Error al eliminar el plato: " . $conn->error;
    }
} else {
    // Si no se proporcionó el parámetro 'id' en la URL:
    // Muestra un mensaje indicando que el ID necesario no fue especificado.
    echo "ID no especificado.";
}
?>
