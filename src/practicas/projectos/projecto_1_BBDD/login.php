<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $contrasenya = $_POST['contrasenya'] ?? '';

    if ($email === "" || $contrasenya === "") {
        echo "Tots els camps són obligatoris";
    } else {
        $pdo = db();
        $sql = 'SELECT id, nombre, correo, contrasenya, rol FROM usuarios WHERE correo = :email';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':email' => $email]);
        $usuari = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuari && password_verify($contrasenya, $usuari['contrasenya'])) {
            $_SESSION['usuari_id'] = $usuari['id'];
            $_SESSION['usuari_nom'] = $usuari['nombre'];
            $_SESSION['usuari_email'] = $usuari['correo'];
            $_SESSION['usuari_rol'] = $usuari['rol'];
            header('Location: index.php');
            exit();
        } else {
            echo "Email o contrasenya incorrectes";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN - Resell</title>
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
        <h1>INICI DE SESSIÓ DAW</h1>
        
        <form action="" method="POST">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="exemple@correu.com" required>
            
            <label for="contrasenya">Contrasenya:</label>
            <input type="password" id="contrasenya" name="contrasenya" placeholder="••••••••" required>
            
            <button type="submit" class="btn-anadir">LOGIN</button>
        </form>

        <div class="auth-pie">
            <a href="register.php" class="enlace-auth">NO TINC COMPTE CREAT</a>
        </div>
    </div>

</body>
</html>