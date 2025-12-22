<?php
session_start();
require 'config.php';

// if(!isset($_REQUEST['submit'])) header("location: contacts.php");

$stmt = $pdo->prepare("SELECT * FROM gestion_contacts.contacts");
$stmt->execute();
$result = $stmt->FetchAll(PDO::FETCH_ASSOC);


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    

    if (!empty($firstname) && !empty($lastname) && !empty($phone) && !empty($email)) {
        $stmt = $pdo->prepare("SELECT id FROM contacts WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            // echo "email déjà utilisé.";
        } else {

            $stmt = $pdo->prepare("INSERT INTO contacts (firstname, lastname, phone, email) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$firstname, $lastname, $phone, $email])) {
                // echo "Inscription réussie.";
            } else {
                echo "Erreur lors de l'inscription.";
            }
        }
    } else {
        echo "Veuillez remplir tous les champs.";
    }
}