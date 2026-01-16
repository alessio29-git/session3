<?php
require 'connexion.php';

// Récupérer les paramètres GET
$statut = isset($_GET['statut']) ? $_GET['statut'] : null;
$priorite = isset($_GET['priorite']) ? $_GET['priorite'] : null;

// Construire la requête SQL
$query = "SELECT * FROM taches WHERE 1";
if ($statut) {
    $query .= " AND statut = :statut";
}
if ($priorite) {
    $query .= " AND priorite = :priorite";
}

$stmt = $pdo->prepare($query);

if ($statut) {
    $stmt->bindParam(':statut', $statut);
}
if ($priorite) {
    $stmt->bindParam(':priorite', $priorite);
}

