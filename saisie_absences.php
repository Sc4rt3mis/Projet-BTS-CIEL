<?php
session_start();
require_once 'db_connect.php'; //Connexion a la base de donnée

if (!isset($_SESSION['auth'])) { header("Location: login.php");exit();}//verification que ce soit un utilisateur

$status = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    try {
        $stmt = $db->prepare("INSERT INTO absences (nomprof, matiere, classe, horaire, secteur) VALUES (?, ?, ?, ?, ?)");//préparation de la requete de creation d'une absence
        $stmt->execute([
            $_POST['nomprof'], $_POST['matiere'], $_POST['classe'], $_POST['horaire'], $_SESSION['secteur']//envoi de la requete de creation d'une absence
        ]);
        $status = "<p class='text-green-600 font-bold mb-4'>✅ Absence enregistrée avec succès !</p>"; //message de reussite de la requete
    } catch (Exception $e) { $status = "<p class='text-red-600 mb-4'>❌ Erreur : " . $e->getMessage() . "</p>"; } //message d'erreur d'envoi de la requete
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Saisie Absences - STJO</title>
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
            <a href="saisie_absences.php" class="text-white border-b-2 border-blue-400 pb-1">Absences</a>
            <a href="saisie_convocations.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'saisie_convocations.php') ? 'text-white border-b-2 border-blue-400' : 'text-gray-400 hover:text-white' ?> pb-1">Convocations</a>
            <a href="saisie_actus.php" class="text-gray-400 hover:text-white transition">Actualités</a>
            <a href="affichage_tv.php" target="_blank" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg transition">📺 Voir la TV</a>
            <a href="logout.php" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg transition">Déconnexion</a>
        </nav>
    </div>

    <div class="max-w-2xl mx-auto bg-white shadow-xl rounded-2xl overflow-hidden p-8"><!-- Affiche le carré et les parties a remplir pour ajouter une absence-->
        <h2 class="text-2xl font-extrabold text-gray-800 mb-6 border-b pb-4">Ajouter une absence</h2>
        <?= $status ?>
        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-black text-gray-400 uppercase mb-1">Nom du Professeur</label>
                <input type="text" name="nomprof" placeholder="Ex: M. Martin" class="w-full border p-3 rounded-xl bg-gray-50 outline-blue-500" required>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-black text-gray-400 uppercase mb-1">Matière</label>
                    <input type="text" name="matiere" placeholder="Ex: Mathématiques" class="w-full border p-3 rounded-xl bg-gray-50 outline-blue-500" required>
                </div>
                <div>
                    <label class="block text-xs font-black text-gray-400 uppercase mb-1">Classe</label>
                    <input type="text" name="classe" placeholder="Ex: Tle SI" class="w-full border p-3 rounded-xl bg-gray-50 outline-blue-500" required>
                </div>
            </div>
            <div>
                <label class="block text-xs font-black text-gray-400 uppercase mb-1">Horaire</label>
                <input type="text" name="horaire" placeholder="Ex: 8h-10h" class="w-full border p-3 rounded-xl bg-gray-50 outline-blue-500" required>
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white p-4 rounded-xl font-black shadow-lg shadow-blue-200 transition transform hover:scale-[1.02]">
                ENREGISTRER
            </button>
        </form>
    </div>

    <div class="max-w-4xl mx-auto bg-white shadow-xl rounded-2xl overflow-hidden mt-10 p-8 border border-gray-200"><!-- Affiche les absences enregistrés -->
        <h2 class="text-xl font-bold text-gray-800 mb-4 uppercase tracking-tight text-slate-500">Liste des absences actuelles</h2>
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="p-4 font-bold text-gray-400 uppercase">Professeur / Classe</th>
                    <th class="p-4 font-bold text-gray-400 uppercase text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $abs = $db->query("SELECT * FROM absences ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);//Récupération des données des absences dans la BDD afin de les afficher
                foreach($abs as $a): ?>
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="p-4 font-bold text-gray-700"><?= htmlspecialchars($a['nomprof']) ?> (<?= htmlspecialchars($a['classe']) ?>)</td>
                    <td class="p-4 text-center">
                        <a href="delete.php?type=absence&id=<?= $a['id'] ?>" onclick="return confirm('Supprimer ?')" class="bg-red-50 text-red-500 px-4 py-2 rounded-lg text-xs font-bold hover:bg-red-500 hover:text-white transition">Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>