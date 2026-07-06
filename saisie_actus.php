<?php
session_start();
require_once 'db_connect.php';//Connexion a la base de donnée
if (!isset($_SESSION['auth'])) { header("Location: login.php"); exit(); }//verification que ce soit un utilisateur

$status = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titre = $_POST['titre'];
    $contenu = $_POST['contenu'];
    $nom_image = null;

    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
    
    //On récupère l'extension
    $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
    
    //On vérifie le "VRAI" type du fichier (MIME Type)
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $_FILES['image_file']['tmp_name']);
    finfo_close($finfo);

    // Liste des formats autorisés (Extension + MIME correspondant)
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
    $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif'];

    // LA CONDITION STRICTE
    // On vérifie l'extension ET le type MIME ET si c'est bien une image via getimagesize
    if (in_array($ext, $allowed_extensions) && in_array($mimeType, $allowed_mimes) && getimagesize($_FILES['image_file']['tmp_name'])) {
        
        $nom_image = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", $_FILES['image_file']['name']); 
        
        if (!is_dir("uploads")) {
            mkdir("uploads", 0777, true);
        }

        if (move_uploaded_file($_FILES['image_file']['tmp_name'], "uploads/" . $nom_image)) {
            // Ici, l'image est enregistrée avec succès
            $status = "✅ Image enregistrée.";
        }
    } else {
        // SI LE FORMAT EST MAUVAIS
        die("Erreur : Le fichier envoyé n'est pas une image valide (JPG, PNG, GIF uniquement).");
    }
}

    $sql = "INSERT INTO actualites (titre, contenu, image) VALUES (?, ?, ?)";//préparation de la requete de creation d'une actualité
    $query = $db->prepare($sql);
    try {
        $query->execute([$titre, $contenu, $nom_image]);//envoi de la requete de creation d'une actualité
        $status = "<p class='text-green-600 font-bold mb-4'>✅ Actualité publiée !</p>";//message de reussite de la requete
    } catch (Exception $e) { $status = "<p class='text-red-600 mb-4'>❌ Erreur : " . $e->getMessage() . "</p>"; }//message d'erreur d'envoi de la requete
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Saisie Actualités - STJO</title>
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
            <a href="saisie_convocations.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'saisie_convocations.php') ? 'text-white border-b-2 border-blue-400' : 'text-gray-400 hover:text-white' ?> pb-1">Convocations</a>
            <a href="saisie_actus.php" class="text-white border-b-2 border-blue-400 pb-1">Actualités</a>
            <a href="affichage_tv.php" target="_blank" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg transition">📺 Voir la TV</a>
            <a href="logout.php" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg transition">Déconnexion</a>
        </nav>
    </div>

    <div class="max-w-2xl mx-auto bg-white shadow-xl rounded-2xl overflow-hidden p-8"><!-- Affiche le carré et les parties a remplir pour ajouter une actualité-->
        <h2 class="text-2xl font-extrabold text-gray-800 mb-6 border-b pb-4">Publier une Actualité</h2>
        <?= $status ?>
        <form action="saisie_actus.php" method="POST" enctype="multipart/form-data" class="space-y-4">
            <div>
                <label class="block text-xs font-black text-gray-400 uppercase mb-1">Titre de l'actualité</label>
                <input type="text" name="titre" placeholder="Ex: Portes Ouvertes 2026" class="w-full border p-3 rounded-xl bg-gray-50 outline-blue-500" required>
            </div>
            <div>
                <label class="block text-xs font-black text-gray-400 uppercase mb-1">Message / Détails</label>
                <textarea name="contenu" rows="4" placeholder="Écrivez votre message ici..." class="w-full border p-3 rounded-xl bg-gray-50 outline-blue-500"></textarea>
            </div>
            <div>
                <label class="block text-xs font-black text-gray-400 uppercase mb-1">Illustration (Optionnel)</label>
                <input type="file" name="image_file" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white p-4 rounded-xl font-black shadow-lg shadow-blue-200 transition transform hover:scale-[1.02]">
                ENREGISTRER
            </button>
        </form>
    </div>

    <div class="max-w-4xl mx-auto bg-white shadow-xl rounded-2xl overflow-hidden mt-10 p-8 border border-gray-200"><!-- Affiche les actualités enregistrés -->
        <h2 class="text-xl font-bold text-gray-800 mb-4 uppercase tracking-tight text-slate-500">Gérer les actualités</h2>
        <div class="space-y-4">
            <?php $actus = $db->query("SELECT * FROM actualites ORDER BY date_publication DESC")->fetchAll(PDO::FETCH_ASSOC);//Récupération des données des actualités dans la BDD afin de les afficher
            foreach($actus as $actu): ?>
            <div class="flex justify-between items-center p-4 bg-gray-50 rounded-xl border hover:shadow-sm transition">
                <div class="flex items-center gap-4">
                    <?php if($actu['image']): ?>
                        <img src="uploads/<?= $actu['image'] ?>" class="w-12 h-12 rounded-lg object-cover">
                    <?php endif; ?>
                    <div>
                        <span class="font-bold text-gray-700"><?= htmlspecialchars($actu['titre']) ?></span>
                        <p class="text-[10px] text-gray-400 uppercase font-bold"><?= $actu['date_publication'] ?></p>
                    </div>
                </div>
                <a href="delete.php?type=actu&id=<?= $actu['id'] ?>" onclick="return confirm('Supprimer ?')" class="bg-red-50 text-red-500 px-4 py-2 rounded-lg text-xs font-bold hover:bg-red-500 hover:text-white transition">Supprimer</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>