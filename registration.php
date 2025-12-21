<?php
if(!isset($_REQUEST['submit'])) header("location: index.php");

require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (!empty($username) && !empty($email) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            echo "username déjà utilisé.";
        } else {
           
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            if ($stmt->execute([$username, $email, $hashedPassword])) {
                echo "Inscription réussie. <a href='login.php'>Se connecter</a>";
            } else {
                echo "Erreur lors de l'inscription.";
            }
        }
    } else {
        echo "Veuillez remplir tous les champs.";
    }
}
?>