<?php
require_once "conexion.php";

$mensaje = "";
$old = ['titulo'=>'','consola'=>'','genero'=>'','precio'=>'','stock'=>''];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titulo = trim($_POST["titulo"] ?? '');
    $consola = trim($_POST["consola"] ?? '');
    $genero = trim($_POST["genero"] ?? '');
    $precio = floatval($_POST["precio"] ?? 0);
    $stock = intval($_POST["stock"] ?? 0);

    $old = ['titulo'=>$titulo,'consola'=>$consola,'genero'=>$genero,'precio'=>$precio,'stock'=>$stock];

    if ($titulo === '' || $consola === '' || $genero === '') {
        $mensaje = "❗ Completa todos los campos obligatorios.";
    } else {
        $sql = "INSERT INTO videojuegos (titulo, consola, genero, precio, stock) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssdi", $titulo, $consola, $genero, $precio, $stock);

        if ($stmt->execute()) {
            $mensaje = "✔ Videojuego registrado correctamente.";
            $old = ['titulo'=>'','consola'=>'','genero'=>'','precio'=>'','stock'=>''];
        } else {
            $mensaje = "❌ Error al registrar: " . htmlspecialchars($conn->error);
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Videojuego</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">

<h2>➕ Registrar Videojuego</h2>

<?php if ($mensaje): ?>
    <p class="mensaje"><?= htmlspecialchars($mensaje) ?></p>
<?php endif; ?>

<form method="POST" novalidate>

    <label>Título:</label>
    <input type="text" name="titulo" required value="<?= htmlspecialchars($old['titulo']) ?>">

    <label>Consola:</label>
    <select name="consola" required>
        <option value="">Seleccione una consola</option>
        <?php
        $consolas = ["PlayStation","Xbox","Nintendo Switch","PC"];
        foreach ($consolas as $c) {
            $sel = ($old['consola'] === $c) ? 'selected' : '';
            echo "<option value=\"" . htmlspecialchars($c) . "\" $sel>" . htmlspecialchars($c) . "</option>";
        }
        ?>
    </select>

    <label>Género:</label>
    <select name="genero" required>
        <option value="">Seleccione un género</option>
        <?php
        $generos = ["Acción","Aventura","Deportes","Shooter","RPG","Carreras"];
        foreach ($generos as $g) {
            $sel = ($old['genero'] === $g) ? 'selected' : '';
            echo "<option value=\"" . htmlspecialchars($g) . "\" $sel>" . htmlspecialchars($g) . "</option>";
        }
        ?>
    </select>

    <label>Precio:</label>
    <input type="number" name="precio" step="0.01" required value="<?= htmlspecialchars($old['precio']) ?>">

    <label>Stock:</label>
    <input type="number" name="stock" required value="<?= htmlspecialchars($old['stock']) ?>">

    <button type="submit" class="btn">Registrar</button>

</form>

<a class="btn-regresar" href="index.php">⟵ Regresar</a>

</div>

</body>
</html>
