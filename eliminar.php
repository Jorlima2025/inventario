<?php
require 'conexion.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM productos WHERE id = :id");
        $stmt->execute([':id' => $id]);
    } catch (PDOException $e) {
        echo "Error al eliminar: " . $e->getMessage();
        exit;
    }
}

header("Location: index.php"); // Redireccionar al inicio tras borrar
exit;
?>