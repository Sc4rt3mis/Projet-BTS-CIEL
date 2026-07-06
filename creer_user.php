<?php
require_once 'db_connect.php'; //Connexion a la base de donnée

// Configuration du compte Admin
$user = "admin";
$pass = "AdminStJo2026!"; 
$role = "admin";
$secteur = "all"; // L'admin a accès à tous les secteurs

// Hachage sécurisé du mot de passe (Compétence Cybersécurité)
$hash = password_hash($pass, PASSWORD_DEFAULT);

try {
    // ATTENTION : On utilise bien la table 'utilisateurs' au pluriel
    $sql = "INSERT INTO utilisateurs (username, password, role, secteur) VALUES (:u, :p, :r, :s)";
    $stmt = $db->prepare($sql);
    
    $stmt->execute([
        'u' => $user,
        'p' => $hash,
        'r' => $role,
        's' => $secteur
    ]);

    echo "✅ Succès : Le compte administrateur '$user' a été créé dans la base MySQL.";
} catch (PDOException $e) {
    echo "❌ Erreur : " . $e->getMessage();
}
?>