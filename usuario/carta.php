<?php
session_start();
require '../conexion.php';

// Control de acceso: requiere inicio de sesión
if(!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit();
}

$platos = [];

// Procesamiento de la selección de platos enviada por POST
if(isset($_POST['platos']) && is_array($_POST['platos']) && !empty($_POST['platos'])) {
    $platos_ids = array_map('intval', $_POST['platos']); // Sanitizar IDs a enteros
    
    // Crear placeholders para una consulta preparada segura
    $count = count($platos_ids);
    $placeholders = implode(',', array_fill(0, $count, '?'));
    $sql = "SELECT * FROM platos WHERE id_plato IN ($placeholders)";

    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        // Preparar tipos (todos 'i' de integer)
        $types = str_repeat('i', $count);

        // Bind dinámico de los IDs
        $stmt->bind_param($types, ...$platos_ids);
        $stmt->execute();
        $resultado = $stmt->get_result();

        while ($row = $resultado->fetch_assoc()) {
            $platos[] = $row;
        }
        $stmt->close();
    } else {
        // Manejo de error de preparación (solo para debugging)
        // echo "Error al preparar la consulta: " . $conn->error;
    }
}

// Inclusión de la cabecera HTML y la navegación
require '../includes/header.php';
?>

<h2>Tu carta</h2>
<div class="row g-4"> <!-- Añadir g-4 para spacing -->
<?php if(!empty($platos)): ?>
    <?php foreach($platos as $plato): ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3"> <!-- Mejores breakpoints -->
            <div class="card h-100"> <!-- Añadir h-100 para altura consistente -->
                <img src="<?php echo htmlspecialchars($plato['imagen_url']); ?>" 
                     class="card-img-top" 
                     alt="<?php echo htmlspecialchars($plato['nombre_plato']); ?>">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($plato['nombre_plato']); ?></h5>
                    <p class="card-text">S/. <?php echo number_format($plato['precio'], 2); ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="col-12">
        <p class="alert alert-info">No seleccionaste ningún plato. <a href="menu.php">Volver al menú</a></p>
    </div>
<?php endif; ?>
</div>

<?php
// Inclusión del pie de página
require '../includes/footer.php';
?>