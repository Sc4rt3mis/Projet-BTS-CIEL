<?php
session_start();
require_once 'db_connect.php';//Connexion a la base de donnée
if (!isset($_SESSION['auth'])) { header("Location: login.php"); exit(); }//verification que ce soit un utilisateur

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $db->prepare("INSERT INTO convocations (nom_eleve, classe, lieu, horaire, secteur) VALUES (?, ?, ?, ?, ?)");//préparation de la requete de creation d'une convocation
    $stmt->execute([$_POST['nom_eleve'], $_POST['classe'], $_POST['lieu'], $_POST['horaire'], $_SESSION['secteur']]);//envoi de la requete de creation d'une convocation
    header("Location: saisie_convocations.php?success=1");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Saisie Convocations - STJO</title>
    <script src="tail.js"></script><!-- facilite l'affichage et allège la creations de fichiers -->
</head>
<body class="bg-slate-100 pb-10"><!-- Affiche la bande haute et le "lien" vers les autres pages ainsi que la deconnexion et la vue de l'ecran-->
    <div class="bg-slate-900 text-white p-4 shadow-md flex justify-between items-center mb-10">
        <div class="flex items-center gap-6">
            <h1 class="text-xl font-bold text-blue-400">TV STJO</h1>
            <span class="text-sm opacity-75 border-l border-slate-700 pl-6">Connecté : <strong><?= htmlspecialchars($_SESSION['identifiant']) ?></strong></span>
        </div>
        <nav class="flex items-center gap-6 text-sm font-semibold">
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="index.php" class="text-gray-400 hover:text-white transition">Tableau de bord</a>
                <a href="saisie_utilisateur.php" class="text-gray-400 hover:text-white transition">Utilisateurs</a>
            <?php endif; ?>
            <a href="saisie_absences.php" class="text-gray-400 hover:text-white transition">Absences</a>
            <a href="saisie_convocations.php" class="text-white border-b-2 border-blue-400 pb-1">Convocations</a>
            <a href="saisie_actus.php" class="text-gray-400 hover:text-white transition">Actualités</a>
            <a href="affichage_tv.php" target="_blank" class="bg-blue-600 px-4 py-2 rounded-lg">📺 Voir la TV</a>
            <a href="logout.php" class="bg-red-500 px-4 py-2 rounded-lg">Déconnexion</a>
        </nav>
    </div>
    
    <div class="max-w-2xl mx-auto bg-white shadow-xl rounded-3xl p-8"><!-- Affiche le carré et les parties a remplir pour ajouter une convocation-->
        <h2 class="text-2xl font-black text-gray-800 mb-6 border-b pb-4">Convoquer un élève</h2>
        <?php if(isset($_GET['success'])) echo "<p class='text-green-600 font-bold mb-4'>✅ Convocation enregistrée !</p>"; ?>
        <form method="POST" class="space-y-4">
            <input type="text" name="nom_eleve" placeholder="Nom de l'élève" class="w-full border p-4 rounded-2xl bg-gray-50" required>
            <div class="grid grid-cols-2 gap-4">
                <input type="text" name="classe" placeholder="Classe" class="w-full border p-4 rounded-2xl bg-gray-50" required>
                <input type="text" name="lieu" placeholder="Lieu (ex: Bureau CPE)" class="w-full border p-4 rounded-2xl bg-gray-50" required>
            </div>
            <input type="text" name="horaire" placeholder="Horaire (ex: Récréation 10h)" class="w-full border p-4 rounded-2xl bg-gray-50" required>
            <button type="submit" class="w-full bg-blue-600 text-white p-4 rounded-2xl font-black">ENREGISTRER</button>
        </form>
    </div>

    <div class="max-w-4xl mx-auto bg-white shadow-xl rounded-2xl overflow-hidden mt-10 p-8 border border-gray-200"><!-- Affiche les convocations enregistrés -->
        <h2 class="text-xl font-bold text-gray-800 mb-4 uppercase tracking-tight text-slate-500">Appels en cours</h2>
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 border-b">
                <tr><th class="p-4 font-bold text-gray-400 uppercase">Élève</th><th class="p-4 font-bold text-gray-400 uppercase">Classe</th><th class="p-4 font-bold text-gray-400 uppercase">Lieu / Heure</th><th class="p-4 font-bold text-gray-400 uppercase text-center">Action</th></tr>
            </thead>
            <tbody>
                <?php 
                $convs = $db->query("SELECT * FROM convocations ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);//Récupération des données des convocations dans la BDD afin de les afficher
                foreach($convs as $c): ?>
                <tr class="border-b">
                    <td class="p-4 font-bold"><?= htmlspecialchars($c['nom_eleve']) ?></td>
                    <td class="p-4"><?= htmlspecialchars($c['classe']) ?></td>
                    <td class="p-4"><?= htmlspecialchars($c['lieu']) ?> (<?= htmlspecialchars($c['horaire']) ?>)</td>
                    <td class="p-4 text-center">
                        <a href="delete.php?type=convocation&id=<?= $c['id'] ?>" onclick="return confirm('Supprimer ?')" class="bg-red-50 text-red-500 px-4 py-2 rounded-lg text-xs font-bold hover:bg-red-500 hover:text-white transition">Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>