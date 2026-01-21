<?php
require 'conexion.php';

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Limpiar datos (Sanitización)
    $nombre = trim($_POST['nombre']);
    $categoria = trim($_POST['categoria']);
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];

    // 2. Validar datos del lado del servidor [cite: 12, 13]
    if (empty($nombre) || empty($categoria) || !is_numeric($precio) || !is_numeric($stock)) {
        $mensaje = "Por favor, complete todos los campos correctamente.";
    } else {
        try {
            // 3. Consulta Preparada 
            $sql = "INSERT INTO productos (nombre, categoria, precio, stock) VALUES (:nombre, :categoria, :precio, :stock)";
            $stmt = $pdo->prepare($sql);
            
            // Ejecución
            $stmt->execute([
                ':nombre' => $nombre,
                ':categoria' => $categoria,
                ':precio' => $precio,
                ':stock' => $stock
            ]);
            
            $mensaje = "¡Producto registrado exitosamente!";
        } catch (PDOException $e) {
            $mensaje = "Error al registrar: " . $e->getMessage(); // [cite: 16]
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Producto</title>
</head>
<body>
    <h1>Nuevo Producto</h1>
    <?php if(!empty($mensaje)) echo "<p style='color:blue'>$mensaje</p>"; ?>
    
    <form method="POST" action="">
        <label>Nombre:</label><br>
        <input type="text" name="nombre" required><br>
        
        <label>Categoría:</label><br>
        <input type="text" name="categoria" required><br>
        
        <label>Precio:</label><br>
        <input type="number" step="0.01" name="precio" required><br>
        
        <label>Stock:</label><br>
        <input type="number" name="stock" required><br><br>
        
        <button type="submit">Guardar</button>
        <a href="index.php">Volver al inicio</a>
    </form>
</body>
</html>