<?php
session_start();
require '../conexion.php';

if(!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit();
}

$platos = [];
// Variable para la imagen placeholder (ajustada para el nivel del directorio)
$placeholder_url = "../assets/img/placeholder.jpg"; 

if(isset($_POST['platos_seleccionados']) && is_array($_POST['platos_seleccionados']) && !empty($_POST['platos_seleccionados'])) {
    // Nota: El array POST parece llamarse 'platos_seleccionados' en tu archivo platos.php, 
    // pero aquí lo usabas como 'platos'. Lo ajusto a 'platos_seleccionados' para consistencia.
    $platos_ids = array_map('intval', $_POST['platos_seleccionados']); // Sanitizar IDs

    // Crear placeholders para consulta preparada
    $placeholders = implode(',', array_fill(0, count($platos_ids), '?'));
    // Se recomienda seleccionar solo las columnas necesarias, no '*'
    $sql = "SELECT id_plato, nombre_plato, precio, imagen_url, descripcion FROM platos WHERE id_plato IN ($placeholders)";

    $stmt = $conn->prepare($sql);
    if ($stmt) {
        // Preparar tipos (todos enteros)
        $types = str_repeat('i', count($platos_ids));

        // Bind dinámico con call_user_func_array
        $stmt->bind_param($types, ...$platos_ids);
        $stmt->execute();
        $resultado = $stmt->get_result();

        while ($row = $resultado->fetch_assoc()) {
            $platos[] = $row;
        }
        $stmt->close();
    }
}

// Se incluye el header antes del HTML
require '../includes/header.php';
?>

<div class="container mt-5 mb-5">
    <header class="text-center mb-5">
        <h1 class="display-4 text-success">🍽️ Menú / Carta Final</h1>
        <p class="lead text-muted">Estos son los platos que has seleccionado.</p>
        <hr>
    </header>

    <?php if(!empty($platos)): ?>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
            <?php foreach($platos as $plato): 
                // Fallback de imagen para la carta
                $imagen_a_mostrar = !empty($plato['imagen_url']) ? $plato['imagen_url'] : $placeholder_url;
            ?>
                <div class="col"> 
                    <div class="card h-100 shadow-sm border-0"> 
                        <img src="<?php echo htmlspecialchars($imagen_a_mostrar); ?>" 
                             class="card-img-top" 
                             alt="<?php echo htmlspecialchars($plato['nombre_plato']); ?>"
                             style="height: 200px; object-fit: cover;"> <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-primary fw-bold"><?php echo htmlspecialchars($plato['nombre_plato']); ?></h5>
                            <?php if (isset($plato['descripcion'])): ?>
                                <p class="card-text text-muted small mb-3"><?php echo htmlspecialchars($plato['descripcion']); ?></p>
                            <?php endif; ?>

                            <p class="mt-auto fs-4 text-success fw-bolder">
                                S/. <?php echo number_format($plato['precio'], 2); ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <?php else: ?>
        <div class="alert alert-warning text-center p-4 mt-5 shadow-sm">
            <h4 class="alert-heading">¡No hay platos seleccionados!</h4>
            <p>Por favor, vuelve al gestor de platos para seleccionar los ítems que deseas en tu menú final.</p>
            <hr>
            <a href="platos.php" class="btn btn-warning">
                <i class="bi bi-arrow-left-circle"></i> Volver a Platos
            </a>
        </div>
    <?php endif; ?>
    
    <div class="text-center mt-5">
        <a href="dashboard.php" class="btn btn-outline-secondary btn-lg">
            Volver al Panel Principal
        </a>
    </div>
</div>

<?php
require '../includes/footer.php';
?>