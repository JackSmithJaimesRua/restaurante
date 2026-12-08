<?php
echo "Hash para admin: " . password_hash('54321', PASSWORD_DEFAULT) . "\n"; // Genera un hash para la contraseña '54321'
echo "Hash para usuario: " . password_hash('12345', PASSWORD_DEFAULT) . "\n"; // Genera un hash para la contraseña '12345'
?>
