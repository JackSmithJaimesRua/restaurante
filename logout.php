<?php
session_start(); // Inicia o reanuda la sesión actual.
session_unset(); // Elimina todas las variables de la sesión actual.
session_destroy(); // Destruye completamente la sesión
header("Location: index.php"); // Redirige al usuario a la página de inicio.
exit(); // Termina la ejecución del script inmediatamente
?>