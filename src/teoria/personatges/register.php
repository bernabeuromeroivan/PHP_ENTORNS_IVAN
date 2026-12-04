<?php
require_once 'config.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nom = $_POST['nom'] ?? '';
    $email = $_POST['email'] ?? '';
    $contrasenya = $_POST['passwd'] ?? '';

    if($nom === '' || $email === '' || $contrasenya === ''){
        echo "Tots els camps són obligatoris";
    }else{
        $pdo = db();
        $sql = 'INSERT INTO usuaris (nom, email, contrasenya) VALUES (:nom, :email, :contrasenya)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'nom' => $nom,
            'email' => $email,
            'contrasenya' => password_hash($contrasenya, PASSWORD_DEFAULT)
        ]);
        echo "Usuari registrat correctament";
    }
}

?>

<h1>REGISTER</h1>
<form action="" method="POST">
    <input type="text" name="nom" required>
    <input type="email" name="email" required>
    <input type="password" name="passwd" required minlength="8">
    <button type="submit">REGISTER</button>
</form>

<a href="login.php">JA TINC UN COMPTE CREAT</a>