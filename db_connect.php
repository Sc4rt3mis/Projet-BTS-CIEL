<?php
$host = "localhost";
$user = "root";
$pass = "RootProjet2026!";
$dbname = "stjodb";

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $db->exec("CREATE TABLE IF NOT EXISTS utilisateurs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE,
        password VARCHAR(255),
        role VARCHAR(20),
        secteur VARCHAR(50),
        premiere_connexion INT DEFAULT 1
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS absences (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nomprof VARCHAR(50),
        classe VARCHAR(20),
        matiere VARCHAR(50),
        horaire VARCHAR(50),
        secteur VARCHAR(50)
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS convocations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom_eleve VARCHAR(100),
        classe VARCHAR(20),
        lieu VARCHAR(100),
        horaire VARCHAR(50),
        secteur VARCHAR(50)
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS actualites (
        id INT AUTO_INCREMENT PRIMARY KEY,
        titre VARCHAR(100),
        contenu text,
        image VARCHAR(255),
        date_publication datetime
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS tvs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(50),
        ip VARCHAR(20),
        secteur VARCHAR(50),
        etat INT DEFAULT 0,
        derniere_connexion DATETIME,
        veille_manuelle INT DEFAULT 0,
        h_allumage TIME DEFAULT '07:30:00',
        h_extinction TIME DEFAULT '18:00:00'
    )");

} catch (PDOException $e) { die("Erreur : " . $e->getMessage()); }
?>