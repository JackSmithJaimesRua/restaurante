<?php
session_start();
require '../conexion.php';

// Control de acceso: solo requiere inicio de sesión
if(!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit();
}

$platos_seleccionados = [];
$plato_extra = null; // Plato extra (sopa u otro)
$total_costo = 0.0;
$max_platos = 4; // Límite máximo de platos principales
$max_total = 5; // Total incluyendo plato extra

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['platos_seleccionados'])) {
    $ids = $_POST['platos_seleccionados'];
    
    if (is_array($ids) && !empty($ids)) {
        // Limitar la selección a $max_total y sanitizar
        $platos_ids = array_map('intval', array_slice($ids, 0, $max_total)); 
        
        $count = count($platos_ids);
        $placeholders = implode(',', array_fill(0, $count, '?'));
        $types = str_repeat('i', $count);
        
        $sql = "SELECT id_categoria, nombre_plato, descripcion, precio, imagen_url FROM platos WHERE id_plato IN ($placeholders)";
        $stmt = $conn->prepare($sql);
        
        if ($stmt) {
            // Se usa el operador ... para desempaquetar el array $platos_ids
            $stmt->bind_param($types, ...$platos_ids);
            $stmt->execute();
            $result = $stmt->get_result();

            $todos_platos = [];
            while ($row = $result->fetch_assoc()) {
                $todos_platos[] = $row;
                $total_costo += $row['precio'];
            }
            
            // Separar sopas y segundos
            $sopas = [];
            $segundos = [];
            foreach ($todos_platos as $plato) {
                if ($plato['id_categoria'] == 1) {
                    $sopas[] = $plato;
                } else {
                    $segundos[] = $plato;
                }
            }
            
            // Los primeros 4 son segundos (imagen grande)
            $platos_seleccionados = array_slice($segundos, 0, $max_platos);
            
            // El 5to plato es una sopa (imagen pequeña)
            $plato_extra = !empty($sopas) ? $sopas[0] : null;
            
            $stmt->close();
        }
    }
}

$breadcrumbs = [
    ['label' => ' Inicio', 'url' => 'dashboard.php'],
    ['label' => ' Mis Platos', 'url' => 'platos.php'],
    ['label' => ' Generar Menú']
];
require '../includes/header.php';
?>

<div class="container-fluid mt-3 mt-md-4 mb-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10 col-xl-9">
            <div id="menu-to-download" class="shadow-lg" 
                 style="background: linear-gradient(135deg, #ffd6e8 0%, #e8b4f5 50%, #ffd6e8 100%); border-radius: 15px; overflow: hidden;">
                
                <!-- Header del Menú -->
                <div class="d-flex align-items-center justify-content-end px-4 py-3" style="background: linear-gradient(90deg, rgba(255,255,255,0.3) 0%, rgba(255,255,255,0.1) 100%);">
                    <div class="bg-dark rounded-circle d-flex align-items-center justify-content-center me-3" 
                         style="width: 70px; height: 70px;">
                        <span style="font-size: 2.5rem;">🍽️</span>
                    </div>
                    <div class="text-end">
                        <h1 class="mb-0 fw-bold" style="font-size: clamp(1.8rem, 5vw, 2.8rem); color: #2d3748; letter-spacing: 1px;">
                            MENÚS HELLY
                        </h1>
                        <p class="mb-0 fw-bold" style="font-size: clamp(0.9rem, 2vw, 1.1rem); color: #555; letter-spacing: 1px;">
                            COMO EN CASA
                        </p>
                    </div>
                </div>

                <!-- Contenido del Menú -->
                <div class="p-3 p-md-4">

                    <?php if (empty($platos_seleccionados)): ?>
                        <div class="alert alert-warning text-center">
                            No se seleccionó ningún plato. <a href="platos.php" class="alert-link">Volver a Seleccionar</a>
                        </div>
                    <?php else: ?>
                        <!-- Lista de Platos -->
                        <div class="row g-3">
                            <?php foreach ($platos_seleccionados as $index => $plato): ?>
                                <div class="col-12">
                                    <div class="d-flex align-items-stretch" style="gap: 15px; min-height: 200px;">
                                        <!-- Contenedor de Imagen -->
                                        <div style="flex: 0 0 auto; background: rgba(255,255,255,0.9); border-radius: 12px; padding: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.15);">
                                            <img src="<?php echo htmlspecialchars($plato['imagen_url']); ?>" 
                                                 class="rounded" 
                                                 alt="<?php echo htmlspecialchars($plato['nombre_plato']); ?>" 
                                                 style="width: 280px; height: 200px; object-fit: cover; display: block;">
                                        </div>
                                        
                                        <!-- Contenedor de Info (Nombre + Precio) -->
                                        <div class="d-flex flex-column justify-content-center flex-grow-1" style="background: rgba(255,255,255,0.85); border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <!-- Nombre del Plato -->
                                                <div class="flex-grow-1 pe-3">
                                                    <h3 class="fw-bold mb-0 text-uppercase" style="font-size: clamp(1.3rem, 3.5vw, 1.9rem); color: #000; line-height: 1.3; letter-spacing: 0.5px;">
                                                        <?php echo htmlspecialchars($plato['nombre_plato']); ?>
                                                    </h3>
                                                </div>
                                                
                                                <!-- Precio -->
                                                <div class="text-end" style="flex: 0 0 auto;">
                                                    <h2 class="fw-bold mb-0" style="font-size: clamp(1.6rem, 5vw, 2.5rem); color: #000;">
                                                        S/.<?php echo number_format($plato['precio'], 2); ?>
                                                    </h2>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Plato Extra con Imagen Pequeña -->
                        <?php if ($plato_extra): ?>
                            <div class="mt-4">
                                <div class="d-flex align-items-center justify-content-center" style="background: rgba(255,255,255,0.85); border-radius: 12px; padding: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); gap: 20px;">
                                    <!-- Nombre del Plato Extra -->
                                    <div class="flex-grow-1">
                                        <h4 class="fw-bold mb-0 text-uppercase" style="font-size: clamp(1.1rem, 3vw, 1.5rem); color: #000; line-height: 1.3;">
                                            <?php echo htmlspecialchars($plato_extra['nombre_plato']); ?>
                                        </h4>
                                    </div>
                                    
                                    <!-- Imagen Pequeña -->
                                    <div style="flex: 0 0 auto; background: rgba(255,255,255,0.95); border-radius: 10px; padding: 6px; box-shadow: 0 2px 6px rgba(0,0,0,0.12);">
                                        <img src="<?php echo htmlspecialchars($plato_extra['imagen_url']); ?>" 
                                             class="rounded" 
                                             alt="<?php echo htmlspecialchars($plato_extra['nombre_plato']); ?>" 
                                             style="width: 140px; height: 100px; object-fit: cover; display: block;">
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Sección de Extras -->
                        <div class="mt-4 p-3" style="background: rgba(255,255,255,0.8); border-radius: 10px;">
                            <div class="row align-items-center">
                                <div class="col-12 col-md-4 mb-2 mb-md-0">
                                    <div class="d-flex align-items-center gap-3">
                                        <div>
                                            <h4 class="mb-1 fw-bold text-uppercase" style="color: #000; font-size: clamp(1.1rem, 3vw, 1.4rem);">
                                                BEBIDAS
                                            </h4>
                                            <p class="mb-0" style="font-size: clamp(0.9rem, 2.5vw, 1.1rem); color: #333;">
                                                Agua helada<br>
                                                Gaseosa helada
                                            </p>
                                        </div>
                                        <div style="flex: 0 0 auto;">
                                            <img src="https://reysolperu.com/wp-content/uploads/2024/03/gaseosas.jpg" 
                                                 alt="Bebidas" 
                                                 class="rounded" 
                                                 style="width: 80px; height: 80px; object-fit: cover; box-shadow: 0 2px 6px rgba(0,0,0,0.15);">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-8 text-md-end">
                                    <h4 class="mb-0 fw-bold text-uppercase" style="color: #000; font-size: clamp(1.1rem, 3vw, 1.4rem);">
                                        TAPER + S/.1,00
                                    </h4>
                                </div>
                            </div>
                        </div>

                        <!-- Teléfonos -->
                        <div class="mt-3 p-3 text-center" style="background: rgba(255,255,255,0.9); border-radius: 10px;">
                            <h3 class="mb-0 fw-bold" style="font-size: clamp(1.2rem, 4vw, 1.8rem); color: #000;">
                                980 481 833 - 980 979 462
                            </h3>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-3 mt-md-4 pb-5 text-center">
    <div class="d-grid d-md-block gap-2">
        <button id="download-menu" class="btn btn-primary btn-lg shadow mb-2 mb-md-0 me-md-3">
            Descargar Menú PNG
        </button>
        <a href="platos.php" class="btn btn-secondary btn-lg shadow">Volver a Platos</a>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const downloadBtn = document.getElementById('download-menu');
    const menuContainer = document.getElementById('menu-to-download');

    if (downloadBtn && menuContainer) {
        downloadBtn.addEventListener('click', async function() {
            downloadBtn.disabled = true;
            downloadBtn.textContent = 'Generando imagen...';

            try {
                // 🔹 Esperar a que todas las imágenes se carguen antes de tomar la captura
                const images = menuContainer.querySelectorAll('img');
                const promises = [];

                images.forEach(img => {
                    if (!img.complete) {
                        promises.push(new Promise(resolve => {
                            img.onload = resolve;
                            img.onerror = resolve;
                        }));
                    }
                });

                await Promise.all(promises);
                
                // Esperar un poco más para asegurar que todo esté renderizado
                await new Promise(resolve => setTimeout(resolve, 500));

                // 🔹 Generar la imagen del menú
                const canvas = await html2canvas(menuContainer, {
                    scale: 2,                    // Calidad alta pero no excesiva
                    useCORS: true,              // Permitir imágenes externas
                    allowTaint: true,           // Permitir imágenes con taint
                    backgroundColor: "#ffffff", // Fondo blanco
                    logging: false,             // Desactivar logs
                    imageTimeout: 15000,        // Timeout de 15 segundos para imágenes
                    removeContainer: true       // Limpiar contenedor temporal
                });

                // 🔹 Crear enlace de descarga
                const imageURL = canvas.toDataURL("image/png");
                const link = document.createElement('a');
                link.href = imageURL;
                link.download = 'menu_restaurante_' + Date.now() + '.png';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);

            } catch (err) {
                console.error('Error al generar la imagen:', err);
                alert('Error al descargar el menú. Verifica que las imágenes existan o tengan permisos CORS.');
            } finally {
                downloadBtn.disabled = false;
                downloadBtn.textContent = 'Descargar Menú como PNG 📸';
            }
        });
    }
});
</script>

<?php require '../includes/footer.php'; ?>