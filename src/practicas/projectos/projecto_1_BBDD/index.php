<?php
require_once('config.php');
$pdo = db();

if (isset($_GET['eliminar'])) {
    $stmt = $pdo->prepare('DELETE FROM anuncios WHERE id = :id');
    $stmt->execute(['id' => $_GET['eliminar']]);
    header('Location: index.php');
    exit;
}

$categorias = $pdo->query('SELECT id, nombre FROM categorias')->fetchAll();

$categoriaSeleccionada = $_GET['categoria'] ?? '';

if ($categoriaSeleccionada !== '') {
    $stmt = $pdo->prepare('SELECT * FROM anuncios WHERE categoria_id = :cat');
    $stmt->execute(['cat' => $categoriaSeleccionada]);
    $anuncios = $stmt->fetchAll();
} else {
    $anuncios = $pdo->query('SELECT * FROM anuncios ORDER BY id')->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Tienda - Resell</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <header class="header">
        <div class="header-contenido">
            <a href="index.php" class="logo">Re<span>sell</span></a>
            
            <nav class="nav">
                <select class="filtro-select" onchange="window.location.href = this.value ? 'index.php?categoria=' + this.value : 'index.php';">
                    <option value="">Todas las categorías</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $categoriaSeleccionada == $cat['id'] ? 'selected' : ''; ?>>
                            <?php echo $cat['nombre']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <a href="publicar.php" class="btn-anadir">Publicar anuncio</a>
            </nav>
        </div>
    </header>

    <h1>Anuncios disponibles</h1>

    <div class="catalogo">
        <?php if (count($anuncios) > 0): ?>
            <?php foreach ($anuncios as $item): ?>
                <div class="tarjeta">
                    <img src="<?php echo $item['foto']; ?>" alt="Foto">
                    <h2><?php echo $item['titulo']; ?></h2>
                    
                    <div class="tarjeta-pie">
                        <p class="precio"><?php echo $item['precio']; ?> €</p>
                        <div class="botones">
                            <a href="index.php?eliminar=<?php echo $item['id']; ?>" 
                            class="btn-eliminar" 
                            onclick="return confirm('¿Seguro que quieres eliminar este anuncio?');">
                            Eliminar
                            </a>
                            <a href="detalles.php?detalles=<?php echo $item['id'] ?>" 
                                class="btn-detalles">
                                Detalles
                            </a>
                            <a href="editar.php?editar=<?php echo $item['id'] ?>" 
                                class="btn-editar">
                                Editar
                            </a>                      
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No hay anuncios en esta categoría.</p>
        <?php endif; ?>
    </div>

</body>
</html>