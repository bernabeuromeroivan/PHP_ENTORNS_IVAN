<?php
// 1. Conexión a la base de datos (Ajusta esto según tu archivo de conexión, ej. require 'conexion.php';)
$host = 'localhost';
$db   = 'tu_base_de_datos';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

$error = '';
$id = $_GET['id'] ?? $_POST['id'] ?? null;

// Si no hay ID en la URL ni en el formulario, redirigir al inicio
if (!$id || !is_numeric($id)) {
    header("Location: index.php");
    exit;
}

// 2. Procesar el formulario cuando se envía (Método POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo      = trim($_POST['titulo'] ?? '');
    $precio      = $_POST['precio'] ?? '';
    $categoria   = trim($_POST['categoria'] ?? '');
    $imagen      = trim($_POST['imagen'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');

    // Validación básica
    if (empty($titulo) || empty($precio) || empty($categoria) || empty($descripcion)) {
        $error = "Por favor, completa todos los campos obligatorios.";
    } elseif (!is_numeric($precio) || $precio < 0) {
        $error = "El precio debe ser un número válido.";
    } else {
        // Actualizar en la base de datos
        $sql = "UPDATE anuncios 
                SET titulo = :titulo, 
                    precio = :precio, 
                    categoria = :categoria, 
                    imagen = :imagen, 
                    descripcion = :descripcion 
                WHERE id = :id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titulo'      => $titulo,
            ':precio'      => $precio,
            ':categoria'   => $categoria,
            ':imagen'      => $imagen,
            ':descripcion' => $descripcion,
            ':id'          => $id
        ]);

        // Redirigir al inicio o a la vista de detalles tras guardar
        header("Location: index.php");
        exit;
    }
}

// 3. Obtener los datos actuales del anuncio para rellenar el formulario
$stmt = $pdo->prepare("SELECT * FROM anuncios WHERE id = :id");
$stmt->execute([':id' => $id]);
$anuncio = $stmt->fetch(PDO::FETCH_ASSOC);

// Si el anuncio no existe en la base de datos
if (!$anuncio) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Anuncio</title>
    <!-- Asegúrate de que la ruta a tu archivo CSS sea correcta -->
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <!-- HEADER (Igual que el resto de tu web) -->
    <header class="header">
        <div class="header-contenido">
            <a href="index.php" class="logo">Mi<span>Tienda</span></a>
            <nav class="nav">
                <a href="index.php" class="btn-volver">← Volver al catálogo</a>
            </nav>
        </div>
    </header>

    <!-- CONTENEDOR DEL FORMULARIO -->
    <main class="contenedor-form">
        <div class="tarjeta-form">
            <h1>Editar anuncio</h1>
            <p class="subtitulo">Modifica los datos de tu producto y guarda los cambios.</p>

            <!-- Mostrar alerta si hay algún error de validación -->
            <?php if (!empty($error)): ?>
                <div class="alerta-error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="editar.php?id=<?= htmlspecialchars($anuncio['id']) ?>" method="POST">
                <!-- Campo oculto para mantener el ID -->
                <input type="hidden" name="id" value="<?= htmlspecialchars($anuncio['id']) ?>">

                <div class="campo">
                    <label for="titulo">Título del producto *</label>
                    <input type="text" id="titulo" name="titulo" required 
                           value="<?= htmlspecialchars($_POST['titulo'] ?? $anuncio['titulo']) ?>">
                </div>

                <div class="campo">
                    <label for="precio">Precio (€) *</label>
                    <input type="number" id="precio" name="precio" step="0.01" min="0" required 
                           value="<?= htmlspecialchars($_POST['precio'] ?? $anuncio['precio']) ?>">
                </div>

                <div class="campo">
                    <label for="categoria">Categoría *</label>
                    <select id="categoria" name="categoria" required>
                        <?php 
                        $catActual = $_POST['categoria'] ?? $anuncio['categoria']; 
                        $categorias = ['Electrónica', 'Ropa', 'Hogar', 'Deportes', 'Otros'];
                        foreach ($categorias as $cat): 
                        ?>
                            <option value="<?= $cat ?>" <?= ($catActual === $cat) ? 'selected' : '' ?>>
                                <?= $cat ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo">
                    <label for="imagen">URL de la imagen</label>
                    <input type="url" id="imagen" name="imagen" placeholder="https://ejemplo.com/foto.jpg"
                           value="<?= $_POST['imagen'] ?? $anuncio['imagen'] ?>">
                </div>

                <div class="campo">
                    <label for="descripcion">Descripción *</label>
                    <textarea id="descripcion" name="descripcion" required><?= $_POST['descripcion'] ?? $anuncio['descripcion'] ?></textarea>
                </div>

                <button type="submit" class="btn-submit">Guardar cambios</button>
            </form>
        </div>
    </main>

</body>
</html>