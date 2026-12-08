<?php
session_start();
if(!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'administrador') {
    header("Location: ../index.php");
    exit();
}

require '../conexion.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $sql = "DELETE FROM platos WHERE id_plato = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: platos.php?msg=plato_eliminado");
        exit();
    } else {
        echo "Error al eliminar el plato: " . $conn->error;
    }
} else {
    echo "ID no especificado.";
}
?>
