<?php
require_once "conexion.php";

$datos = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = intval($_POST["id"] ?? 0);

    $stmt = $conn->prepare("SELECT * FROM videojuegos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $datos = $resultado->fetch_assoc();
    } else {
        $datos = "NO";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Buscar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">

<h2>🔍 Buscar Videojuego</h2>

<form method="POST">
    <label>ID:</label>
    <input type="number" name="id" required class="input-corto" min="1">
    <button type="submit" class="btn">Buscar</button>
</form>

<?php if ($datos === "NO"): ?>
    <p class="mensaje">⚠️ No se encontró el videojuego.</p>
<?php elseif (is_array($datos)): ?>
    <div class="resultado-card">
        <h3>Resultado</h3>
        <p><strong>Título:</strong> <?= htmlspecialchars($datos["titulo"]) ?></p>
        <p><strong>Consola:</strong> <?= htmlspecialchars($datos["consola"]) ?></p>
        <p><strong>Género:</strong> <?= htmlspecialchars($datos["genero"]) ?></p>
        <p><strong>Precio:</strong> $<?= number_format($datos["precio"], 2) ?></p>
        <p><strong>Stock:</strong> <?= intval($datos["stock"]) ?></p>

        <div class="acciones-row">
            <a class="btn-accion" href="editar.php?id=<?= intval($datos['id']) ?>">✏️ Editar</a>
            <a class="btn-accion btn-danger" href="borrar.php?id=<?= intval($datos['id']) ?>">🗑️ Eliminar</a>
        </div>
    </div>
<?php endif; ?>

<a class="btn-regresar" href="index.php">⟵ Regresar</a>

</div>

</body>
</html>
