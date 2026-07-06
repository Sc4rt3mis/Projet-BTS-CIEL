<?php
require_once 'db_connect.php'; //Connexion a la base de donnée

//Détecter l'IP de la Raspberry qui regarde la page
$ip_rasp = $_SERVER['REMOTE_ADDR'];

$update = $db->prepare("UPDATE tvs SET etat = 1, derniere_connexion = NOW() WHERE ip = ?");//Vérifie que la demande de la raspberry est récente et que la tv fonctionne toujours
$update->execute([$ip_rasp]);

// 1. Récupérer les réglages de la TV
$stmt = $db->prepare("SELECT * FROM tvs WHERE ip = ?");
$stmt->execute([$ip_rasp]);
$tv = $stmt->fetch();

$heure_actuelle = date("H:i:s");
$en_veille = false;

if ($tv) {
    // Vérification Veille Manuelle OU Hors Horaires
    if ($tv['veille_manuelle'] == 1 || 
        ($heure_actuelle < $tv['h_allumage'] || $heure_actuelle > $tv['h_extinction'])) {
        $en_veille = true;
    }
}

// 2. Si en veille, on affiche un écran noir et on stoppe le reste du script
if ($en_veille) {
    echo "<!DOCTYPE html><html style='background:#000;'><head><meta http-equiv='refresh' content='60'></head><body></body></html>";
    exit;
}

// CONFIGURATION MÉTÉO
$apiKey = "f8a0c5e30727cce36e294902021d6133"; // Utilisation d'une clé open weather map
$city = "Dijon"; 
$apiUrl = "https://api.openweathermap.org/data/2.5/weather?q={$city}&units=metric&lang=fr&appid={$apiKey}";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$weatherData = curl_exec($ch);
curl_close($ch);

$temp = "--"; $icon = "01d"; $desc = "Météo...";
if ($weatherData) {
    $data = json_decode($weatherData, true);
    if (isset($data['main'])) {
        $temp = round($data['main']['temp']);//température
        $icon = $data['weather'][0]['icon'];//image(solei,nuage...)
        $desc = ucfirst($data['weather'][0]['description']);
    }
}

// Récupération des données
$absences = $db->query("SELECT * FROM absences ORDER BY id DESC LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);
$actus = $db->query("SELECT * FROM actualites ORDER BY date_publication DESC LIMIT 2")->fetchAll(PDO::FETCH_ASSOC);// On limite à 2 actus pour qu'elles soient grandes et lisibles
$convs = $db->query("SELECT * FROM convocations ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate">
    <title>TV SAINT JOSEPH </title>
    <script src="tail.js"></script><!-- facilite l'affichage et allège la creations de fichiers -->
    <meta http-equiv="refresh" content="60"> 
    <style>
        @keyframes scroll-clean {
            0% { transform: translateY(100%); }
            100% { transform: translateY(-120%); } /* Un peu plus pour bien vider l'écran */
        }
        /* création de l'animation de défilement pour la partie convocation */
        .animate-scroll-unique { animation: scroll-clean 25s linear infinite; }
        .scroll-container { position: relative; height: 100%; overflow: hidden; }
        .mask-top { position: absolute; top: 0; left: 0; right: 0; height: 50px; background: linear-gradient(to bottom, #dc2626, transparent); z-index: 10; }
        .mask-bottom { position: absolute; bottom: 0; left: 0; right: 0; height: 50px; background: linear-gradient(to top, #dc2626, transparent); z-index: 10; }
        
        .layout-grid {
            display: grid;
            grid-template-columns: 1.2fr 1.2fr 1fr;/* creation des parties*/
            grid-template-rows: 90px 1fr;/* découpage entre le haut et le bas*/
            gap: 20px;/* écart entre les parties*/
            height: 100vh;/*pour que cela prenne 100% de l'ecran TV*/
            padding: 20px;/*empeche le contenu de toucher les bord des parties*/
            background-color: #050505;
        }
    </style>
</head>
<body class="text-white overflow-hidden font-sans">

    <div class="layout-grid">
        
        <header class="col-span-3 bg-slate-900/80 rounded-2xl border border-slate-800 flex justify-between items-center px-10 shadow-2xl">
            <img src="LOGO_STJO_NOIR-2.png" alt="Logo Saint Joseph" class="h-16 invert brightness-0 object-contain">
            <div class="text-right">
                <div id="current-date" class="text-xl font-bold text-slate-450 uppercase tracking-widest leading-none"></div>
                <div id="clock" class="text-5xl font-mono font-black text-white"></div><!-- Affiche la date et l'horloge a la place et la forme demandée -->
            </div>
        </header>

        <section class="bg-slate-900/40 rounded-3xl p-6 border border-slate-800 flex flex-col">
            <h2 class="text-2xl font-black text-blue-400 uppercase mb-6 flex items-center gap-3">
                <span class="bg-blue-400 w-2 h-8 rounded-full"></span>  Absences Profs <!-- titre de partie avec logo et bande colorée -->
            </h2>
            <div class="space-y-4">
                <?php foreach($absences as $abs): ?><!-- affiche les lignes avec toutes les info(nom, matière, horaires...) -->
                <div class="p-5 bg-slate-800/40 rounded-3xl border border-slate-700/50 flex justify-between items-center">
                    <div>
                        <div class="text-3xl font-black text-white"><?= htmlspecialchars($abs['nomprof']) ?></div>
                        <div class="text-lg font-bold text-slate-400 uppercase italic"><?= htmlspecialchars($abs['matiere']) ?></div>
                    </div>
                    <div class="text-right">
                        <div class="text-2xl font-black text-blue-400 uppercase"><?= htmlspecialchars($abs['classe']) ?></div>
                        <div class="text-xl font-bold text-orange-400 bg-orange-900/30 px-4 py-1 rounded-xl mt-1 inline-block">
                            <?= htmlspecialchars($abs['horaire']) ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="bg-slate-900/40 rounded-3xl p-6 border border-slate-800 flex flex-col h-full">
    <h2 class="text-2xl font-black text-green-400 uppercase mb-6 flex items-center gap-3">
        <span class="bg-green-500 w-2 h-8 rounded-full"></span>  Actualités<!-- titre de partie avec logo et bande colorée -->
    </h2>
    <div class="space-y-8 flex-1 overflow-hidden"><!-- affiche les lignes avec toutes les actus et l'image si il y en a une -->
        <?php foreach($actus as $actu): ?>
        <div class="flex flex-col gap-4">
            <?php if(!empty($actu['image'])): ?><!--partie image-->
                <div class="w-full rounded-2xl overflow-hidden bg-white"> 
                    <img src="/TV_STJO/uploads/<?= $actu['image'] ?>" class="w-full h-auto block shadow-lg">
                </div>
            <?php endif; ?>

            <div class="px-2"><!--partie contenu (titre et description)-->
                <h3 class="font-black text-3xl text-white leading-tight uppercase">
                    <?= htmlspecialchars($actu['titre']) ?>
                </h3>
                <p class="text-2xl text-slate-430 mt-2">
                    <?= htmlspecialchars($actu['contenu']) ?>
                </p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

        <div class="flex flex-col gap-6 overflow-hidden">
            <section class="bg-red-600 rounded-3xl border-4 border-white shadow-2xl overflow-hidden relative h-[65%] flex flex-col"><!--couleur de la partie-->
                <div class="bg-red-700 p-4 text-center z-20">
                    <h2 class="text-2xl font-black uppercase italic text-white tracking-widest">⚠️ Convocations Élèves</h2><!-- titre de partie avec logo -->
                </div>
                <div class="scroll-container flex-1">
    
    <?php if(count($convs) > 2): ?>
        <div class="mask-top"></div>
    <?php endif; ?>

    <div class="<?= (count($convs) > 2) ? 'animate-scroll-unique' : '' ?> flex flex-col p-4 gap-6">
        <?php foreach($convs as $c): ?>
        <div class="bg-white/15 p-6 rounded-3xl text-center border border-white/20 shadow-xl">
            <p class="text-3xl font-black text-white mb-1 uppercase tracking-tighter">
                <?= htmlspecialchars($c['nom_eleve']) ?>
            </p>
            <p class="text-lg font-bold text-red-100 italic mb-2"><?= htmlspecialchars($c['classe']) ?></p>
            <div class="text-lg font-black bg-white text-red-600 inline-block px-6 py-2 rounded-full uppercase shadow-2xl">
                RDV : <?= htmlspecialchars($c['lieu']) ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php if(count($convs) > 2): ?>
        <div class="mask-bottom"></div>
    <?php endif; ?>

</div>
            </section>

            <section class="flex-1 bg-gradient-to-br from-blue-600 to-blue-800 rounded-3xl border-4 border-white shadow-2xl flex items-center justify-center p-4"><!-- affiche la météo -->
                <div class="flex items-center gap-6">
                    <img src="icones_meteo/<?= $icon ?>.png" class="w-24 h-24 drop-shadow-lg" alt="Météo">
                    <div class="text-left">
                        <div class="text-6xl font-black text-white"><?= $temp ?>°C</div>
                        <div class="text-lg font-bold uppercase text-blue-200"><?= $desc ?></div>
                    </div>
                </div>
            </section>
        </div>

    </div>

    <script> /* affichage de l'heure HH:MM*/
        function updateClock() {
            const now = new Date();
            document.getElementById('clock').innerText = now.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
            const options = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
            document.getElementById('current-date').innerText = now.toLocaleDateString('fr-FR', options);
        }
        setInterval(updateClock, 1000);
        updateClock();
    </script>
</body>
</html>