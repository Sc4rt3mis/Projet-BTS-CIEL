<?php
session_start();
require_once 'db_connect.php';

// Sécurité : On vérifie que l'utilisateur est bien connecté
if (!isset($_SESSION['auth'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id_tv = $_POST['id'];

    // On inverse l'état de la veille : si c'est 0 ça devient 1, si c'est 1 ça devient 0
    // La requête SQL "1 - veille_manuelle" fait ce calcul automatiquement
    $stmt = $db->prepare("UPDATE tvs SET veille_manuelle = 1 - veille_manuelle WHERE id = ?");
    $stmt->execute([$id_tv]);
}

// Une fois la modification faite, on redirige vers l'index pour voir le changement
header("Location: index.php");
exit();