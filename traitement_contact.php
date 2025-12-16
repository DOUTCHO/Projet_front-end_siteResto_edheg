<?php
require_once "config/database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom     = trim($_POST["nom"]);
    $prenom  = trim($_POST["prenom"]);
    $tel     = trim($_POST["tel"]);
    $email   = trim($_POST["email"]);
    $message = trim($_POST["message"]);

    if (
        !empty($nom) &&
        !empty($prenom) &&
        !empty($tel) &&
        !empty($email) &&
        !empty($message)
    ) {

        $sql = "INSERT INTO contact (nom, prenom, tel, email, message)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $prenom, $tel, $email, $message]);

        header("Location: contact.php?success=1");
        exit;
    }

    header("Location: contact.php?error=1");
    exit;
}
