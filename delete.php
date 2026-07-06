<?php
session_start();
require_once 'db_connect.php';//Connexion a la base de donnée
if (!isset($_SESSION['auth'])) { exit(); }

if (isset($_GET['id']) && isset($_GET['type'])) {    //Création des variables
    $id = intval($_GET['id']);
    $type = $_GET['type'];
    $table = "";
    $redirect = "";

    //cas d'utilisation, depend de ce que l'on souhaite supprimer et change les variables par apport au besoin
    if ($type === 'absence') { $table = "absences"; $redirect = "saisie_absences.php"; }
    elseif ($type === 'convocation') { $table = "convocations"; $redirect = "saisie_convocations.php"; }
    elseif ($type === 'actu') { $table = "actualites"; $redirect = "saisie_actus.php"; }
    elseif ($type === 'tv') { $table = "tvs"; $redirect = "index.php"; }
    elseif ($type === 'user') { $table = "utilisateurs"; $redirect = "saisie_utilisateur.php"; }

    if ($table !== "") {
        $db->prepare("DELETE FROM $table WHERE id = ?")->execute([$id]);
    }
    header("Location: $redirect");
    exit();
}

if (isset($_GET['id']) && isset($_GET['type'])) { //envoie le formulaire de suppression à la base de donnée
    $id = intval($_GET['id']);
    $type = $_GET['type'];
    $redirect = '';

    switch ($type) {
        case 'tv'://supprime la tv demandée
            $stmt = $db->prepare("DELETE FROM tvs WHERE id = ?");
            $stmt->execute([$id]);
            $redirect = 'index.php';
            break;

        case 'user'://supprime l'utilisateur demandé
            $stmt = $db->prepare("DELETE FROM utilisateurs WHERE id = ?");
            $stmt->execute([$id]);
            $redirect = 'saisie_utilisateur.php';
            break;

        case 'absence'://supprime l'absence demandée
            $stmt = $db->prepare("DELETE FROM absences WHERE id = ?");
            $stmt->execute([$id]);
            $redirect = 'saisie_absences.php';
            break;

        case 'actu'://supprime l'actualité demandée
            $stmt = $db->prepare("DELETE FROM actualites WHERE id = ?");
            $stmt->execute([$id]);
            $redirect = 'saisie_actus.php';
            break;

        case 'convocation'://supprime la convocation demandée
            $stmt = $db->prepare("DELETE FROM convocations WHERE id = ?");
            $stmt->execute([$id]);
            $redirect = 'saisie_convocations.php';
            break;
    }

    header("Location: " . $redirect . "?deleted=1");
    exit();
}

header("Location: index.php");
exit();
?>