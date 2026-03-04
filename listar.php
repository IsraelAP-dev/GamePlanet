<?php
require_once "conexion.php";

$sql = "SELECT * FROM videojuegos ORDER BY id DESC";
$resultado = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Videojuegos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="tabla-container">

<h2>📋 Lista de Videojuegos</h2>

<?php if ($resultado && $resultado->num_rows > 0): ?>

<table class="tabla">
    <tr>
        <th>ID</th>
        <th>Título</th>
        <th>Consola</th>
        <th>Género</th>
        <th>Precio</th>
        <th>Stock</th>
        <th>Acciones</th>
    </tr>

    <?php while ($fila = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?= intval($fila["id"]) ?></td>
            <td><?= htmlspecialchars($fila["titulo"]) ?></td>
            <td><?= htmlspecialchars($fila["consola"]) ?></td>
            <td><?= htmlspecialchars($fila["genero"]) ?></td>
            <td>$<?= number_format($fila["precio"], 2) ?></td>
            <td><?= intval($fila["stock"]) ?></td>
            <td class="acciones-td">
                <a class="accion-edit" href="editar.php?id=<?= intval($fila['id']) ?>" title="Editar"><i class="fas fa-edit"></i></a>
                <a class="accion-delete" href="borrar.php?id=<?= intval($fila['id']) ?>" title="Eliminar" onclick="return confirm('¿Eliminar el videojuego ID <?= intval($fila['id']) ?>?');"><i class="fas fa-trash"></i></a>
            </td>
        </tr>
    <?php endwhile; ?>

</table>

<?php else: ?>
<p class="mensaje">No hay videojuegos registrados.</p>
<?php endif; ?>

<a class="btn-regresar" href="index.php">⟵ Regresar</a>
</div>

</body>
</html>
