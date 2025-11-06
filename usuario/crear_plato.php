<?php
// Inicia o reanuda la sesión de usuario existente
session_start();

// Incluye el archivo de conexión a la base de datos (se espera que defina $conn)
require '../conexion.php';

// --- 1. Control de Acceso (Autenticación y Autorización) ---

// Define los roles permitidos para usar este formulario.
// Si no hay sesión O si el rol del usuario no está en la lista permitida, se niega el acceso.
if (!isset($_SESSION['id_usuario']) || !in_array($_SESSION['rol'], ['usuario','administrador','admin'])) {
    header("Location: ../index.php");
    exit(); // Detiene la ejecución.
}

// Inicializa una variable para almacenar mensajes de estado (éxito o error)
$mensaje = "";

// --- 2. Lógica de Procesamiento del Formulario (Si se envió por POST) ---

// Comprueba si la solicitud HTTP fue enviada por el método POST (es decir, el usuario hizo clic en "Guardar Plato")
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. OBTENER ID DE USUARIO DE LA SESIÓN (ESENCIAL para vincular el plato al restaurante/usuario)
    $id_usuario = $_SESSION['id_usuario'];
    
    // Recolección y Sanitización/Limpieza de Datos del Formulario
    // trim(): Elimina espacios en blanco al inicio y final.
    // ?? '': Operador de fusión de nulos (Null Coalescing Operator). Si la variable POST no existe, usa una cadena vacía.
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $id_categoria = intval($_POST['id_categoria'] ?? 2); // Por defecto: Segundo
    // floatval(): Convierte el precio a un número de punto flotante para asegurar el tipo de dato.
    $precio = floatval($_POST['precio'] ?? 0);
    $imagen_url = trim($_POST['imagen_url'] ?? '');
    if ($imagen_url !== '') {
        if (!preg_match('#^https?://#i', $imagen_url) && substr($imagen_url, 0, 1) !== '/') {
            $imagen_url = '/' . ltrim($imagen_url, '/');
        }
    }

    // Validación Básica de Datos
    // Verifica que el nombre no esté vacío y que el precio sea mayor que cero.
    if ($nombre !== "" && $precio > 0) {

        // 2. CORRECCIÓN SQL: Sentencia Preparada para Inserción
        // Se listan todas las columnas a insertar, incluyendo 'id_usuario' e 'id_categoria'.
        // Se usan marcadores de posición '?' para cada valor, lo que previene inyección SQL.
        $sql = "INSERT INTO platos (nombre_plato, descripcion, id_categoria, precio, imagen_url, id_usuario) VALUES (?, ?, ?, ?, ?, ?)";
        // Prepara la sentencia SQL
        $stmt = $conn->prepare($sql);
        
        if ($stmt) {
           // 3. CORRECCIÓN BIND: Enlaza los parámetros a los marcadores de posición
            // "ssidsi" define los tipos de datos en orden:
            // s = string (nombre_plato)
            // s = string (descripcion)
            // i = integer (id_categoria)
            // d = double/float (precio)
            // s = string (imagen_url)
            // i = integer (id_usuario)
            $stmt->bind_param("ssidsi", $nombre, $descripcion, $id_categoria, $precio, $imagen_url, $id_usuario);
            
            // Ejecuta la sentencia preparada
            if ($stmt->execute()) {
                // Si la inserción es exitosa:
                // Redirige al usuario a la lista de platos con un mensaje de éxito.
                header("Location: platos.php?msg=creado");
                exit(); // Detiene el script.
            } else {
                // Si la ejecución falla (ej. error en la base de datos)
                $mensaje = "<div class='alert alert-danger'>❌ Error al crear el plato: " . htmlspecialchars($stmt->error) . "</div>";
            }
            // Cierra la sentencia para liberar recursos
            $stmt->close();
        } else {
            // Si la preparación de la consulta falla (ej. error de sintaxis en $sql)
            $mensaje = "<div class='alert alert-danger'>❌ Error en la consulta: " . htmlspecialchars($conn->error) . "</div>";
        }
    } else {
        // Mensaje de error si faltan datos obligatorios
        $mensaje = "<div class='alert alert-warning'>⚠️ Ingresa todos los datos obligatorios (nombre y precio).</div>";
    }
}

$breadcrumbs = [
    ['label' => '🏠 Inicio', 'url' => 'dashboard.php'],
    ['label' => '🍽️ Mis Platos', 'url' => 'platos.php'],
    ['label' => '➕ Crear Plato']
];
require '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="bg-white rounded shadow-lg p-4 p-md-5">
            <header class="text-center mb-4">
                <h1 class="display-6 text-success fw-bold">➕ Crear Nuevo Plato</h1>
                <hr>
            </header>
            
            <?php echo $mensaje; ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label for="nombre" class="form-label fw-bold">Nombre del Plato</label>
                    <input type="text" id="nombre" name="nombre" class="form-control form-control-lg" required>
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label fw-bold">Descripción</label>
                    <textarea id="descripcion" name="descripcion" class="form-control" rows="3"></textarea>
                </div>

                <div class="mb-3">
                    <label for="id_categoria" class="form-label fw-bold">Categoría</label>
                    <select id="id_categoria" name="id_categoria" class="form-control" required>
                        <option value="">-- Seleccionar Categoría --</option>
                        <option value="1">🍲 Sopa</option>
                        <option value="2" selected>🍗 Segundo</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="precio" class="form-label fw-bold">Precio (S/.)</label>
                    <input type="number" step="0.01" id="precio" name="precio" class="form-control" required>
                </div>

                <div class="mb-4">
                    <label for="imagen_url" class="form-label fw-bold">URL de la Imagen</label>
                    <input type="text" id="imagen_url" name="imagen_url" class="form-control">
                    <div class="form-text text-muted">Ejemplo: /assets/img/mi_plato.jpg</div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success btn-lg shadow">💾 Guardar Plato</button>
                    <a href="platos.php" class="btn btn-secondary btn-lg">🔙 Volver a la Lista</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require '../includes/footer.php'; ?>