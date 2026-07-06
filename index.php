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
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try{
        $stmt = $db->prepare("INSERT INTO tvs (nom, ip, secteur) VALUES (?, ?, ?)");//Préparation de la requete d'ajout d'une tv 
        $stmt->execute([$_POST['nom'], $_POST['ip'], $_POST['secteur']]);//envoi de la requete d'ajout
        $status = "<p class='text-green-600 font-bold mb-4 italic'>✅ Télévision créé avec succès !</p>";//requete reussie
    } catch (Exception $e) { 
        $status = "<p class='text-red-600 mb-4 font-bold'>❌ Erreur : " . $e->getMessage() . "</p>"; }//requete échouée
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion TV - STJO</title>
    <script src="tail.js"></script><!-- facilite l'affichage et allège la creations de fichiers -->
</head>
<body class="bg-slate-100 pb-10">

    
        <div class="bg-slate-100 pb-10"><!-- Affiche la bande haute et le "lien" vers les autres pages ainsi que la deconnexion et la vue de l'ecran-->
            <div class="bg-slate-900 text-white p-4 shadow-md flex justify-between items-center mb-10">
                <div class="flex items-center gap-6">
                    <span class="text-xl font-bold text-blue-400">TV STJO</span>
                    <span class="text-sm opacity-75 border-l border-slate-700 pl-6">Connecté : <strong><?= htmlspecialchars($admin_name) ?></strong></span>
                </div>
                <nav class="flex items-center gap-6 text-sm font-semibold">
                    <a href="index.php" class="text-white border-b-2 border-blue-400 pb-1">Tableau de bord</a>
                    <a href="saisie_utilisateur.php" class="text-gray-400 hover:text-white transition">Utilisateurs</a>
                    <a href="saisie_absences.php" class="text-gray-400 hover:text-white transition">Absences</a>
                    <a href="saisie_convocations.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'saisie_convocations.php') ? 'text-white border-b-2 border-blue-400' : 'text-gray-400 hover:text-white' ?> pb-1">Convocations</a>
                    <a href="saisie_actus.php" class="text-gray-400 hover:text-white transition">Actualités</a>
                    <a href="affichage_tv.php" target="_blank" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg transition">📺 Voir la TV</a>
                    <a href="logout.php" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg transition">Déconnexion</a>
                </nav>
            </div>
        </div>
    

    <main class="max-w-2xl mx-auto">

        <div class="bg-white rounded-[2rem] shadow-xl p-12 mb-10 border border-slate-100"><!-- Affiche le carré et les parties a remplir pour ajouter une television-->
            <h2 class="text-2xl font-black text-[#1e293b] mb-10 text tracking-tight">Ajouter une borne TV</h2>
            
            <form method="POST" class="space-y-6">
                <div class="text-center">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Nom de la borne</label>
                    <input type="text" name="nom" placeholder="Ex: TV1 (Hall)" class="w-full bg-[#f8fafc] border border-slate-200 p-4 rounded-2xl outline-none focus:border-[#4f46e5] transition text-sm text-center" required>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div class="text-center">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Adresse IP</label>
                        <input type="text" name="ip" placeholder="Ex: 192.168.x.x" class="w-full bg-[#f8fafc] border border-slate-200 p-4 rounded-2xl outline-none focus:border-[#4f46e5] transition text-sm text-center font-mono" required>
                    </div>
                    <div class="text-center">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Secteur</label>
                        <select name="secteur" class="w-full bg-[#f8fafc] border border-slate-200 p-4 rounded-2xl outline-none focus:border-[#4f46e5] transition text-sm font-bold text-slate-600 uppercase text-center appearance-none cursor-pointer">
                            <option value="hall">🏢 Secteur Hall</option>
                            <option value="cours">📖 Secteur Cours</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white p-4 rounded-2xl font-black">
                    ENREGISTRER
                </button>
            </form>
        </div>
</main>
        <div class="max-w-4xl mx-auto bg-white shadow-xl rounded-2xl overflow-hidden mt-10 p-8 border border-gray-200"><!-- Affiche les televisions enregistrés -->
            <h2 class="text-xl font-bold text-gray-800 mb-4 uppercase tracking-tight text-slate-500">Parc TV actuel</h2>
            
            <div class="overflow-x-auto">
                <table class="w-full ">
                    <thead>
                        <tr class="text-left text-[13px] font-black uppercase text-slate-400 tracking-widest border-b border-slate-100">
                            <th class="pb-6 px-2">Borne</th>
                            <th class="pb-6 px-2 text-center">IP</th>
                            <th class="pb-6 px-2 text-center">Secteur</th>
                            <th class="pb-6 px-2 text-center">Horaires</th> 
                            <th class="pb-6 px-2 text-center">Veille</th>
                            <th class="pb-6 px-2 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
    <?php 
    // On récupère les TV en calculant si elles sont en ligne (moins de 2 min)
    $q = $db->query("SELECT *, 
        (CASE WHEN derniere_connexion > DATE_SUB(NOW(), INTERVAL 2 MINUTE) THEN 1 ELSE 0 END) as is_online 
        FROM tvs ORDER BY id DESC");
    
    while ($tv = $q->fetch(PDO::FETCH_ASSOC)): 
    ?>
        <tr class="hover:bg-slate-50/50 transition text-sm">
            <td class="p-4">
                <div class="flex items-center gap-3">
                    <div class="w-2 h-2 rounded-full <?php echo $tv['is_online'] ? 'bg-green-500 animate-pulse' : 'bg-red-500'; ?>"></div>
                    <span class="font-bold text-slate-800"><?= htmlspecialchars($tv['nom']) ?></span>
                </div>
            </td>
            
            <td class="p-4 text-center font-mono text-xs text-slate-400">
                <?= htmlspecialchars($tv['ip']) ?>
            </td>
            
            <td class="p-4 text-center">
                <span class="px-2 py-1 bg-slate-100 rounded text-[10px] font-bold text-slate-500 uppercase">
                    <?= htmlspecialchars($tv['secteur']) ?>
                </span>
            </td>

            <td class="p-4 text-center text-xs text-slate-500 font-medium">
                <?= substr($tv['h_allumage'], 0, 5) ?> - <?= substr($tv['h_extinction'], 0, 5) ?>
            </td>

            <td class="p-4 text-center">
                <form method="POST" action="toggle_veille.php">
                    <input type="hidden" name="id" value="<?= $tv['id'] ?>">
                    <button type="submit" class="px-3 py-1 rounded-full text-[10px] font-black uppercase transition shadow-sm 
                        <?= $tv['veille_manuelle'] ? 'bg-red-500 text-white' : 'bg-emerald-100 text-emerald-600 hover:bg-emerald-200' ?>">
                        <?= $tv['veille_manuelle'] ? 'En Veille' : 'Actif' ?>
                    </button>
                </form>
            </td>

            <td class="p-4 text-right">
                <a href="delete.php?type=tv&id=<?= $tv['id'] ?>" onclick="return confirm('Supprimer ?')" class="bg-red-50 text-red-500 hover:bg-red-500 hover:text-white px-4 py-1.5 rounded-lg text-[9px] font-black uppercase transition tracking-tighter shadow-sm">Supprimer</a>
            </td>
        </tr>
    <?php endwhile; ?>
</tbody>
                </table>
            </div>
        </div>

    

</body>
</html>