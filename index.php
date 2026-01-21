<?php
require 'conexion.php';

// Lógica de Búsqueda
$busqueda = "";
$sql = "SELECT * FROM productos";

if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
    $busqueda = trim($_GET['buscar']);
    $sql .= " WHERE nombre LIKE :busqueda"; // Búsqueda por campo nombre 
}

$stmt = $pdo->prepare($sql);

if (!empty($busqueda)) {
    $stmt->execute([':busqueda' => "%$busqueda%"]);
} else {
    $stmt->execute();
}

$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario</title>
</head>
<body>
    <h1>Lista de Productos</h1>
    
    <form method="GET" action="">
        <input type="text" name="buscar" placeholder="Buscar por nombre..." value="<?php echo htmlspecialchars($busqueda); ?>">
        <button type="submit">Buscar</button>
        <a href="index.php"><button type="button">Limpiar</button></a>
    </form>
    <br>
    <a href="crear.php">Agregar Nuevo Producto </a>
    <br><br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $pro): ?>
            <tr>
                <td><?php echo $pro['id']; ?></td>
                <td><?php echo htmlspecialchars($pro['nombre']); ?></td>
                <td><?php echo htmlspecialchars($pro['categoria']); ?></td>
                <td>$<?php echo $pro['precio']; ?></td>
                <td><?php echo $pro['stock']; ?></td>
                <td>
                    <a href="editar.php?id=<?php echo $pro['id']; ?>">Editar</a> | 
                    <a href="eliminar.php?id=<?php echo $pro['id']; ?>" onclick="return confirm('¿Seguro de eliminar?');">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>