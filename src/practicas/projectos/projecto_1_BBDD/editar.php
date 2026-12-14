<?php
require_once('config.php');
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $titulo = $_POST['titulo'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $precio = $_POST['precio'] ?? 0;
    $foto = $_POST['foto'] ?? '';
    $categoria_id = $_POST['categoria_id'] ?? null;

    $sql = 'UPDATE anuncios SET titulo = :titulo, descripcion = :descripcion, precio = :precio, foto = :foto, categoria_id = :cat WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':titulo' => $titulo,
        ':descripcion' => $descripcion,
        ':precio' => $precio,
        ':foto' => $foto,
        ':cat' => $categoria_id !== '' ? $categoria_id : null,
        ':id' => $id
    ]);

    header('Location: index.php');
    exit;
}

$id = $_GET['editar'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM anuncios WHERE id = :id');
$stmt->execute([':id' => $id]);
$anuncio = $stmt->fetch(PDO::FETCH_ASSOC);

$categorias = $pdo->query('SELECT id, nombre FROM categorias')->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Anuncio</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="header">
        <div class="header-contenido">
            <a href="index.php" class="logo">Re<span>sell</span></a>
            <nav class="nav">
                <a href="index.php" class="btn-volver">← Volver al catálogo</a>
            </nav>
        </div>
    </header>

    <div class="contenedor-formulario">
        <h1>Editar Anuncio</h1>

        <form action="editar.php?editar=<?= $anuncio['id'] ?>" method="POST">
            <input type="hidden" name="id" value="<?= $anuncio['id'] ?>">

            <label>Título:</label>
            <input type="text" name="titulo" value="<?= $anuncio['titulo'] ?>" required>

            <label>Descripción:</label>
            <textarea name="descripcion"><?= $anuncio['descripcion'] ?></textarea>

            <label>Precio (€):</label>
            <input type="number" step="0.01" name="precio" value="<?= $anuncio['precio'] ?>" required>

            <label>URL de la Foto:</label>
            <input type="text" name="foto" value="<?= $anuncio['foto'] ?>" required>

            <label>Categoría:</label>
            <select name="categoria_id">
                <option value="">Sin categoría</option>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $anuncio['categoria_id'] == $cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn-anadir">Guardar cambios</button>
        </form>
    </div>
</body>
</html>