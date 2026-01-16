<?php
require 'connexion.php';

if (isset($_POST['change_status'])) {
    $newStatus = $_POST['change_status'];
    $id = $_POST['id'];

    $stmt = $pdo->prepare("UPDATE taches SET statut = :statut WHERE id = :id");
    $stmt->bindParam(':statut', $newStatus);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    header('Location: index.php');  // Redirige vers la page principale après l'action
}
?>
