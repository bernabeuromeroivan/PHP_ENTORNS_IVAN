<?php
$config = require __DIR__ . '/config.local.php';

try {
    $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['dbname']};charset=utf8mb4";
    $pdo = new PDO($dsn, $config['user'], $config['password'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Error de connexió a la base de dades: ' . $e->getMessage());
}

$sql = "
    SELECT 
        r.id_ruta,
        r.titulo,
        r.imagen,
        z.nombre AS zona,
        p.nombre AS producto_principal
    FROM RUTES r
    JOIN ZONES z ON r.id_zona = z.id_zona
    LEFT JOIN RUTA_PUNTOS rp ON r.id_ruta = rp.id_ruta
    LEFT JOIN PRODUCTO_DESTACADO p ON rp.id_punto = p.id_punto
    WHERE r.estado = 'publicada'
    ORDER BY r.titulo ASC
";

$stmt = $pdo->query($sql);
$rutes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catàleg de Rutes Gastronòmiques</title>
    <style>
        body {
            font-family: system-ui, -apple-system, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            margin: 0;
            padding: 2rem;
        }
        h1 {
            text-align: center;
            margin-bottom: 2rem;
        }
        .missatge-buit {
            text-align: center;
            font-size: 1.1rem;
            background: #fff;
            padding: 2rem;
            border-radius: 8px;
            max-width: 500px;
            margin: 0 auto;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }
        .cataleg-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        .ruta-card {
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
        }
        .ruta-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            background-color: #e0e0e0;
        }
        .ruta-info {
            padding: 1.2rem;
        }
        .ruta-info h2 {
            margin: 0 0 0.75rem 0;
            font-size: 1.25rem;
        }
        .ruta-info p {
            margin: 0.35rem 0;
            font-size: 0.95rem;
        }
    </style>
</head>
<body>

    <h1>Catàleg de Rutes Gastronòmiques</h1>

    <?php if (empty($rutes)): ?>
        <div class="missatge-buit">
            <p>Actualment no hi ha rutes disponibles.</p>
        </div>
    <?php else: ?>
        <div class="cataleg-grid">
            <?php foreach ($rutes as $ruta): ?>
                <article class="ruta-card">
                    <?php
                        $imatge = !empty($ruta['imagen']) ? 'img/' . $ruta['imagen'] : 'https://via.placeholder.com/400x200?text=Sense+Imatge';
                    ?>
                    <img src="<?= $imatge ?>" alt="<?= $ruta['titulo'] ?>">
                    <div class="ruta-info">
                        <h2><?= $ruta['titulo'] ?></h2>
                        <p><strong>Zona:</strong> <?= $ruta['zona'] ?></p>
                        <p><strong>Producte principal:</strong> <?= $ruta['producto_principal'] ?? 'No especificat' ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</body>
</html>