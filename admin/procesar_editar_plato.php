<?php
session_start();
if(!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'administrador') {
    header("Location: ../index.php");
    exit();
}

require '../conexion.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = intval($_POST['id_plato']);
    $nombre = trim($_POST['nombre_plato']);
    $id_categoria = intval($_POST['id_categoria']);
    $descripcion = trim($_POST['descripcion']);
    $precio = floatval($_POST['precio']);
    $imagen = trim($_POST['imagen_url']);

    $sql = "UPDATE platos SET nombre_plato=?, id_categoria=?, descripcion=?, precio=?, imagen_url=? WHERE id_plato=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sisdsi", $nombre, $id_categoria, $descripcion, $precio, $imagen, $id);

    if ($stmt->execute()) {
        header("Location: platos.php?msg=edit_ok");
        exit();
    } else {
        echo "Error al actualizar: " . $conn->error;
    }
}
?>

