<?php
session_start();
require_once 'db_connect.php'; //Connexion a la base de donnée

if ($_SERVER["REQUEST_METHOD"] == "POST") {//création des variables utilisateur et mot de passe
    $user = $_POST['identifiant'];
    $pass = $_POST['password'];

    $query = $db->prepare("SELECT * FROM utilisateurs WHERE username = :u");//Préparation de la demande d'accès au site 
    $query->execute(['u' => $user]);// Vérification si l'utilisateur existe dans la BDD
    $result = $query->fetch(PDO::FETCH_ASSOC);//Vérification du mdp 

    if ($result && password_verify($pass, $result['password'])) {//Entrées validés donc lancement de la session avec les paramètres et autorisations
        $_SESSION['auth'] = true;
        $_SESSION['identifiant'] = $result['username'];
        $_SESSION['role'] = $result['role'];
        $_SESSION['secteur'] = $result['secteur'];
        $_SESSION['user_id'] = $result['id'];

        
        if ($result['premiere_connexion'] == 1) {
            header("Location: change_password.php"); 
            exit();
        }
        
        if ($result['role'] === 'admin') {//Si role admin accès a la partie admin (possibilité d'acceder aux parties utilisateur)
            header("Location: index.php"); 
        } else {//Si role utilisateur accès a la partie utilisateur (possibilité d'acceder aux parties admin seulement en se reconnectant avec un compte admin)
            header("Location: saisie_absences.php"); 
        }
        exit();
    } else { $erreur = "Identifiants incorrects."; }
}
?>
<!DOCTYPE html><!--Mise en forme de l'interface de connexion-->
<html lang="fr">
<head><meta charset="UTF-8"><title>Connexion TV STJO</title><script src="tail.js"></script></head>
<body class="bg-slate-100 flex items-center justify-center h-screen">
    <form method="POST" class="bg-white p-8 rounded-xl shadow-md w-96">
        <h2 class="text-2xl font-bold mb-6 text-center text-slate-800">Accès TV STJO</h2>
        <?php if(isset($erreur)) echo "<p class='text-red-500 mb-4'>$erreur</p>"; ?>
        <input type="text" name="identifiant" placeholder="Identifiant" class="w-full border p-3 rounded mb-4" required>
        <input type="password" name="password" placeholder="Mot de passe" class="w-full border p-3 rounded mb-6" required>
        <button type="submit" class="w-full bg-blue-600 text-white p-3 rounded font-bold">Se connecter</button>
    </form>
</body>
</html>