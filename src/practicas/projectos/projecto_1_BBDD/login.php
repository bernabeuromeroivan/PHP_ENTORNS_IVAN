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
    <title>LOGIN</title>
    <link rel="stylesheet" href="estils.css">
</head>
<body>
    <h1>INICI DE SESSIÓ DAW</h1>
    <form action="" method="POST">
        Email: <input type="email" name="email" required>
        Contrasenya: <input type="password" name="contrasenya" required>
        <button type="submit">LOGIN</button>
    </form>
    <a href="register.php">NO TINC COMPTE CREAT</a>
</body>
</html>