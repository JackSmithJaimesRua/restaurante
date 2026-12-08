// =============================
// BÚSQUEDA / FILTRADO DE TABLA (SOLUCIÓN UNIVERSAL OPTIMIZADA)
// =============================
document.addEventListener('DOMContentLoaded', function() {
    const inputBusqueda = document.getElementById('inputBusqueda');
    const tablaPlatos = document.getElementById('tablaPlatos');
    
    // Si no se encuentran los IDs, salimos.
    if (!inputBusqueda || !tablaPlatos) return;

    const filas = tablaPlatos.querySelectorAll('tbody tr');
    
    // Este evento se dispara CADA VEZ que se suelta una tecla
    inputBusqueda.addEventListener('keyup', function() {
        const filtro = inputBusqueda.value.toLowerCase().trim();

        filas.forEach(function(fila) {
            
            // 1. Siempre buscamos en Nombre (índice 1).
            const celdaNombre = fila.children[1];
            let textoBusqueda = '';
            
            if (celdaNombre) {
                textoBusqueda = (celdaNombre.textContent || celdaNombre.innerText).toLowerCase();
            }

            // 2. Comprobación para tabla de Administrador (si tiene 7 o más columnas)
            if (fila.children.length >= 7) { 
                 const celdaDescripcion = fila.children[2];
                 if (celdaDescripcion) {
                    textoBusqueda += ' ' + (celdaDescripcion.textContent || celdaDescripcion.innerText).toLowerCase();
                 }
            }
            
            // FILTRADO INSTANTÁNEO: si el texto incluye el filtro
            if (textoBusqueda.includes(filtro)) { 
                fila.style.display = ""; // Muestra
            } else {
                fila.style.display = "none"; // Oculta
            }
        });
    });
});
