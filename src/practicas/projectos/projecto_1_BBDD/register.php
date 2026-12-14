<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $apellidos = $_POST['apellidos'] ?? '';
    $email = $_POST['email'] ?? '';
    $contrasenya = $_POST['passwd'] ?? '';

    if ($nom === '' || $apellidos === '' || $email === '' || $contrasenya === '') {
        echo "Tots els camps són obligatoris";
    } else {
        $pdo = db();
        $sql = 'INSERT INTO usuarios (nombre, apellidos, correo, contrasenya) VALUES (:nom, :apellidos, :email, :contrasenya)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':apellidos' => $apellidos,
            ':email' => $email,
            ':contrasenya' => password_hash($contrasenya, PASSWORD_DEFAULT)
        ]);
        echo "Usuari registrat correctament";
    }
}
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTER - Resell</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <header class="header">
        <div class="header-contenido">
            <a href="index.php" class="logo">Re<span>sell</span></a>
            <nav class="nav">
                <a href="index.php" class="btn-volver">← Tornar al catàleg</a>
            </nav>
        </div>
    </header>

    <div class="contenedor-formulario contenedor-auth">
        <h1>REGISTER</h1>
        
        <form action="" method="POST">
            <label for="nom">Nom:</label>
            <input type="text" id="nom" name="nom" placeholder="El teu nom" required>

            <label for="apellidos">Cognoms:</label>
            <input type="text" id="apellidos" name="apellidos" placeholder="Els teus cognoms" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="exemple@correu.com" required>

            <label for="passwd">Contrasenya:</label>
            <input type="password" id="passwd" name="passwd" placeholder="Mínim 8 caràcters" required minlength="8">

            <button type="submit" class="btn-anadir">REGISTER</button>
        </form>

        <div class="auth-pie">
            <a href="login.php" class="enlace-auth">JA TINC UN COMPTE CREAT</a>
        </div>
    </div>

</body>
</html>