<?php include_once "conexion.php"; 

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM videojuegos WHERE id = ?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $res = $stmt->get_result();
    $videojuego = $res->num_rows > 0 ? $res->fetch_assoc() : null;
    $stmt->close();
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    // Comprobar existencia
    $check = $conn->prepare("SELECT id FROM videojuegos WHERE id = ?");
    $check->bind_param("i",$id);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        $stmt = $conn->prepare("DELETE FROM videojuegos WHERE id = ?");
        $stmt->bind_param("i",$id);
        if ($stmt->execute()) {
            $mensaje = "✔ Videojuego con ID $id eliminado correctamente.";
        } else {
            $mensaje = "❌ Error al eliminar: " . htmlspecialchars($conn->error);
        }
        $stmt->close();
    } else {
        $mensaje = "⚠️ No existe un videojuego con ID $id.";
    }
    $check->close();
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Eliminar Videojuego</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">
<h1>🗑️ Eliminar Videojuego</h1>

<?php if (!empty($mensaje)): ?>
    <p class="mensaje"><?= htmlspecialchars($mensaje) ?></p>
    <a class="btn-regresar" href="listar.php">⟵ Volver al listado</a>
<?php elseif (!empty($videojuego)): ?>
    <div class="resultado-card">
        <h3>¿Eliminar este videojuego?</h3>
        <p><strong>ID:</strong> <?= intval($videojuego['id']) ?></p>
        <p><strong>Título:</strong> <?= htmlspecialchars($videojuego['titulo']) ?></p>
        <p><strong>Consola:</strong> <?= htmlspecialchars($videojuego['consola']) ?></p>
        <p><strong>Género:</strong> <?= htmlspecialchars($videojuego['genero']) ?></p>

        <form method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar el videojuego ID <?= intval($videojuego['id']) ?>?');">
            <input type="hidden" name="id" value="<?= intval($videojuego['id']) ?>">
            <button type="submit" class="btn btn-danger">Eliminar definitivamente</button>
        </form>

        <a class="btn-regresar" href="listar.php">⟵ Cancelar</a>
    </div>
<?php else: ?>
    <p class="mensaje">⚠️ No se indicó un ID válido.</p>
    <a class="btn-regresar" href="listar.php">⟵ Volver al listado</a>
<?php endif; ?>

</div>

</body>
</html>
