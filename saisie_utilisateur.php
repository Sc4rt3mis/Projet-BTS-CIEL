<?php
session_start();
require_once 'db_connect.php'; //Connexion a la base de donnée

// Sécurité : Seul un admin peut accéder à cette page
if (!isset($_SESSION['auth']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$admin_name = isset($_SESSION['username']) ? $_SESSION['username'] : 'admin';

$status = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Hachage du mot de passe pour la sécurité
        $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        
        $stmt = $db->prepare("INSERT INTO utilisateurs (username, password, role, secteur) VALUES (?, ?, ?, ?)");//Préparation de la requete d'ajout d'utilisateur
        $stmt->execute([//envoi de la requete d'ajout
            $_POST['username'], 
            $password_hash, 
            $_POST['role'], 
            $_POST['secteur']
        ]);
        $status = "<p class='text-green-600 font-bold mb-4 italic'>✅ Utilisateur créé avec succès !</p>";//requete reussie
    } catch (Exception $e) { 
        $status = "<p class='text-red-600 mb-4 font-bold'>❌ Erreur : " . $e->getMessage() . "</p>"; //requete échouée
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Utilisateurs - STJO</title>
    <script src="tail.js"></script><!-- facilite l'affichage et allège la creations de fichiers -->
</head>
<body class="bg-[#f0f2f5] pb-10 font-sans"><!-- Affiche la bande haute et le "lien" vers les autres pages ainsi que la deconnexion et la vue de l'ecran-->
    <div class="bg-slate-100 pb-10">
            <div class="bg-slate-900 text-white p-4 shadow-md flex justify-between items-center mb-10">
                <div class="flex items-center gap-6">
                    <span class="text-xl font-bold text-blue-400">TV STJO</span>
                    <span class="text-sm opacity-75 border-l border-slate-700 pl-6">Connecté : <strong><?= htmlspecialchars($admin_name) ?></strong></span>
                </div>
                <nav class="flex items-center gap-6 text-sm font-semibold">
                    <a href="index.php" class="text-gray-400 hover:text-white transition">Tableau de bord</a>
                    <a href="saisie_utilisateur.php" class="text-white border-b-2 border-blue-400 pb-1">Utilisateurs</a>
                    <a href="saisie_absences.php" class="text-gray-400 hover:text-white transition">Absences</a>
                    <a href="saisie_convocations.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'saisie_convocations.php') ? 'text-white border-b-2 border-blue-400' : 'text-gray-400 hover:text-white' ?> pb-1">Convocations</a>
                    <a href="saisie_actus.php" class="text-gray-400 hover:text-white transition">Actualités</a>
                    <a href="affichage_tv.php" target="_blank" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg transition">📺 Voir la TV</a>
                    <a href="logout.php" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg transition">Déconnexion</a>
                </nav>
            </div>
        </div>

    <div class="max-w-xl mx-auto bg-white shadow-xl rounded-[2rem] overflow-hidden p-12 border border-slate-100"><!-- Affiche le carré et les parties a remplir pour ajouter un compte-->
        <h2 class="text-2xl font-black text-[#1e293b] mb-8 tracking-tight">Créer un nouveau compte</h2>
        <?= $status ?>
        
        <form method="POST" class="space-y-4">
            <div class="text">
                <label class="block text-xs font-black text-gray-400 uppercase mb-1">Identifiant / Pseudo</label>
                <input type="text" name="username" placeholder="Ex: M. Martin" class="w-full border p-3 rounded-xl bg-gray-50 outline-blue-500" required>
            </div>

            <div class="text">
                <label class="block text-xs font-black text-gray-400 uppercase mb-1">Mot de passe</label>
                <input type="password" name="password" placeholder="••••••••" class="w-full border p-3 rounded-xl bg-gray-50 outline-blue-500" required>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div class="text">
                    <label class="block text-xs font-black text-gray-400 uppercase mb-1">Rôle</label>
                    <select name="role" class="w-full bg-[#f8fafc] border border-slate-200 p-4 rounded-2xl outline-none focus:border-indigo-500 transition text-sm font-bold text-slate-600 uppercase text-center appearance-none cursor-pointer">
                        <option value="user">👤 Utilisateur</option>
                        <option value="admin">⭐ Administrateur</option>
                    </select>
                </div>
                <div class="text">
                    <label class="block text-xs font-black text-gray-400 uppercase mb-1">Secteur</label>
                    <select name="secteur" class="w-full bg-[#f8fafc] border border-slate-200 p-4 rounded-2xl outline-none focus:border-indigo-500 transition text-sm font-bold text-slate-600 uppercase text-center appearance-none cursor-pointer">
                        <option value="hall">🏢 Hall</option>
                        <option value="cours">📖 Cours</option>
                        <option value="all">🌟 Tous</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white p-4 rounded-xl font-black shadow-lg shadow-blue-200 transition transform hover:scale-[1.02]">
                ENREGISTRER
            </button>
        </form>
    </div>

    <div class="max-w-4xl mx-auto bg-white shadow-xl rounded-2xl overflow-hidden mt-10 p-8 border border-gray-200"><!-- Affiche les comptes enregistrés -->
        <h2 class="text-xl font-bold text-gray-800 mb-4 uppercase tracking-tight text-slate-500">Comptes enregistrés</h2>
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="text-left text-[13px] font-black uppercase text-slate-400 tracking-widest border-b border-slate-100">
                    <th class="pb-6 px-2">Utilisateur</th>
                    <th class="pb-6 px-2 text-center">Secteur</th>
                    <th class="pb-6 px-2 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                <?php 
                $users = $db->query("SELECT * FROM utilisateurs ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);//Récupération des données des comptes dans la BDD afin de les afficher
                foreach($users as $u): ?>
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="py-5 px-2 font-black text-slate-800 text-sm italic"><?= htmlspecialchars($u['username']) ?></td>
                    <td class="py-5 px-2 text-center italic uppercase text-[10px] font-bold text-slate-400">
                        <?= strtoupper($u['secteur']) ?>
                    </td>
                    <td class="py-5 px-2 text-right">
                        <?php if($u['username'] !== $_SESSION['identifiant']): // Empêche de se supprimer soi-même ?>
                        <a href="delete.php?type=user&id=<?= $u['id'] ?>" onclick="return confirm('Supprimer ce compte ?')" class="bg-red-50 text-red-500 hover:bg-red-500 hover:text-white px-4 py-1.5 rounded-lg text-[9px] font-black uppercase transition tracking-tighter shadow-sm">Supprimer</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>