<?php
require 'conexion.php';

$id = $_GET['id'] ?? null;
$mensaje = "";

if (!$id) {
    header("Location: index.php");
    exit;
}

// Obtener datos actuales
$stmt = $pdo->prepare("SELECT * FROM productos WHERE id = :id");
$stmt->execute([':id' => $id]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $categoria = trim($_POST['categoria']);
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];

    if (empty($nombre) || !is_numeric($precio)) {
        $mensaje = "Datos inválidos.";
    } else {
        try {
            $sql = "UPDATE productos SET nombre = :nombre, categoria = :categoria, precio = :precio, stock = :stock WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nombre' => $nombre,
                ':categoria' => $categoria,
                ':precio' => $precio,
                ':stock' => $stock,
                ':id' => $id
            ]);
            $mensaje = "Producto actualizado correctamente.";
            // Refrescar datos
            $producto['nombre'] = $nombre; 
            $producto['categoria'] = $categoria;
            $producto['precio'] = $precio;
            $producto['stock'] = $stock;
        } catch (PDOException $e) {
            $mensaje = "Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>Editar Producto</title>
</head>
<body>
    <h1>Editar Producto</h1>
    <?php if(!empty($mensaje)) echo "<p>$mensaje</p>"; ?>
    
    <form method="POST">
        <label>Nombre:</label><br>
        <input type="text" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required><br>
        
        <label>Categoría:</label><br>
        <input type="text" name="categoria" value="<?php echo htmlspecialchars($producto['categoria']); ?>" required><br>
        
        <label>Precio:</label><br>
        <input type="number" step="0.01" name="precio" value="<?php echo $producto['precio']; ?>" required><br>
        
        <label>Stock:</label><br>
        <input type="number" name="stock" value="<?php echo $producto['stock']; ?>" required><br><br>
        
        <button type="submit">Actualizar</button>
        <a href="index.php">Cancelar</a>
    </form>
</body>
</html>