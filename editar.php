<?php include_once "conexion.php"; ?>

<?php
$mensaje = "";
$videojuego = null;

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM videojuegos WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) {
        $videojuego = $res->fetch_assoc();
    }
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);

    // Verificar si existe
    $check = $conn->prepare("SELECT * FROM videojuegos WHERE id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        $videojuego_db = $res->fetch_assoc();

        $titulo  = !empty($_POST['titulo'])  ? trim($_POST['titulo'])  : $videojuego_db['titulo'];
        $consola = !empty($_POST['consola']) ? trim($_POST['consola']) : $videojuego_db['consola'];
        $genero  = !empty($_POST['genero'])  ? trim($_POST['genero'])  : $videojuego_db['genero'];
        $precio  = $_POST['precio'] !== '' ? floatval($_POST['precio']) : $videojuego_db['precio'];
        $stock   = $_POST['stock'] !== ''  ? intval($_POST['stock'])    : $videojuego_db['stock'];

        $sql = "UPDATE videojuegos SET titulo=?, consola=?, genero=?, precio=?, stock=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssddi", $titulo, $consola, $genero, $precio, $stock, $id);

        if ($stmt->execute()) {
            $mensaje = "✔ Videojuego actualizado correctamente.";
            // reload data
            $videojuego = ['id'=>$id,'titulo'=>$titulo,'consola'=>$consola,'genero'=>$genero,'precio'=>$precio,'stock'=>$stock];
        } else {
            $mensaje = "❌ Error al actualizar: " . htmlspecialchars($conn->error);
        }
        $stmt->close();
    } else {
        $mensaje = "⚠️ No existe un videojuego con ese ID.";
    }
}
?>

<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Editar Videojuego</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">
<h1>✏️ Editar Videojuego</h1>

<?php if ($mensaje): ?>
    <p class="mensaje"><?= htmlspecialchars($mensaje) ?></p>
<?php endif; ?>

<form method="POST">
    <input type="hidden" name="id" value="<?= isset($videojuego['id']) ? intval($videojuego['id']) : '' ?>">

    <label>ID (no editable)</label>
    <input type="text" disabled value="<?= isset($videojuego['id']) ? intval($videojuego['id']) : '' ?>">

    <label>Título:</label>
    <input type="text" name="titulo" value="<?= isset($videojuego['titulo']) ? htmlspecialchars($videojuego['titulo']) : '' ?>">

    <label>Consola:</label>
    <select name="consola">
        <?php
        $consolas = ["PlayStation","Xbox","Nintendo Switch","PC"];
        foreach ($consolas as $c) {
            $sel = (isset($videojuego['consola']) && $videojuego['consola'] === $c) ? 'selected' : '';
            echo "<option value=\"" . htmlspecialchars($c) . "\" $sel>" . htmlspecialchars($c) . "</option>";
        }
        ?>
    </select>

    <label>Género:</label>
    <select name="genero">
        <?php
        $generos = ["Acción","Aventura","Deportes","Shooter","RPG","Carreras"];
        foreach ($generos as $g) {
            $sel = (isset($videojuego['genero']) && $videojuego['genero'] === $g) ? 'selected' : '';
            echo "<option value=\"" . htmlspecialchars($g) . "\" $sel>" . htmlspecialchars($g) . "</option>";
        }
        ?>
    </select>

    <label>Precio:</label>
    <input type="number" step="0.01" name="precio" value="<?= isset($videojuego['precio']) ? htmlspecialchars($videojuego['precio']) : '' ?>">

    <label>Stock:</label>
    <input type="number" name="stock" value="<?= isset($videojuego['stock']) ? intval($videojuego['stock']) : '' ?>">

    <button type="submit" class="btn">Actualizar</button>
</form>

<a class="btn-regresar" href="index.php">⟵ Regresar al Menú</a>
</div>

</body>
</html>
