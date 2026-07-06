<?php
session_start();
require_once 'db_connect.php';

// On s'assure que la personne est bien passée par le login
if (!isset($_SESSION['auth'])) {
    header("Location: login.php");
    exit();
}

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    // Vérification que les deux mots de passe correspondent
    if ($new_pass === $confirm_pass) {
        if (strlen($new_pass) >= 8) { // Petite sécurité sur la longueur
            // On hache le nouveau mot de passe
            $hash = password_hash($new_pass, PASSWORD_DEFAULT);
            
            // On met à jour la BDD et on passe premiere_connexion à 0
            $stmt = $db->prepare("UPDATE utilisateurs SET password = ?, premiere_connexion = 0 WHERE id = ?");
            $stmt->execute([$hash, $_SESSION['user_id']]);

            // Redirection selon le rôle après le changement
            if ($_SESSION['role'] === 'admin') {
                header("Location: index.php");
            } else {
                header("Location: saisie_absences.php");
            }
            exit();
        } else {
            $erreur = "Le mot de passe doit faire au moins 8 caractères.";
        }
    } else {
        $erreur = "Les mots de passe ne correspondent pas.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau mot de passe</title>
    <script src="tail.js"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center h-screen">
    <form method="POST" class="bg-white p-8 rounded-2xl shadow-xl w-96 border border-slate-200">
        <h2 class="text-2xl font-black mb-2 text-center text-slate-800">Première connexion</h2>
        <p class="text-sm text-center text-slate-500 mb-6">Veuillez personnaliser votre mot de passe pour des raisons de sécurité.</p>
        
        <?php if($erreur) echo "<p class='text-red-500 mb-4 font-bold text-center text-sm'>$erreur</p>"; ?>
        
        <div class="mb-4">
            <label class="block text-xs font-black text-gray-400 uppercase mb-1">Nouveau mot de passe</label>
            <input type="password" name="new_password" class="w-full border p-3 rounded-xl bg-gray-50 outline-blue-500" required>
        </div>

        <div class="mb-6">
            <label class="block text-xs font-black text-gray-400 uppercase mb-1">Confirmer le mot de passe</label>
            <input type="password" name="confirm_password" class="w-full border p-3 rounded-xl bg-gray-50 outline-blue-500" required>
        </div>

        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white p-4 rounded-xl font-black shadow-lg transition">Valider</button>
    </form>
</body>
</html>