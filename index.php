<?php
/*Variables, logs est un tableaux*/
$resultat = '';
$texte = '';
$logs = [];


/*Vérification formulaire basique*/
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['texte'])) {
    $texte = htmlspecialchars($_POST['texte']);
    
    // Log des étapes
    $logs[] = " Algorithme: SHA1";
    $logs[] = " Taille SHA1: 40 caractères";
    $logs[] = " Longueur du texte: " . strlen($texte) . " caractères";
    $logs[] = " Texte encoder: '" . $texte . "'";

    
    // Simulation du traitement
    sleep(1);
    //Conversion du texte avec fonction SHA1

    $resultat = sha1($texte);
    $logs[] = " Hash généré: " . $resultat;
    
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Générateur SHA1</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            background-color: #000000;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 2px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        label {
            font-weight: bold;
            color: #555;
        }
        input[type="text"] {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        button {
            padding: 10px;
            background-color: #ff0000;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            
        }
        button:hover {
            background-color: #b32a00;
        }
        .resultat {
            margin-top: 20px;
            padding: 15px;
            background-color: #e7f3ff;
            border-left: 4px solid #ff0000;
            border-radius: 4px;
        }
        .resultat h3 {
            margin: 0 0 10px 0;
            color: #007bff;
        }
        .resultat p {
            margin: 0;
            word-break: break-all;
            font-family: monospace;
            color: #333;
        }
        .console {
            margin-top: 20px;
            background-color: #1e1e1e;
            color: #ffffff;
            padding: 15px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
            max-height: 250px;
            overflow-y: auto;
            border: 2px solid #ffffff;
        }
        .console-line {
            margin: 5px 0;
            line-height: 1.5;
        }
        .console-label {
            color: #ffff00;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Générateur SHA1</h1>
        
        <form method="POST">
            <label for="texte">Entrez le texte à encoder :</label>
            <input type="text" id="texte" name="texte" value="<?php echo $texte; ?>" placeholder="Texte à encoder">
            <button type="submit">Encoder en SHA1</button>
        </form>

 /* On récupère la variable résultat       
        <?php if ($resultat): ?>
           
            <div class="console">
                <div style="color: #ffffff; margin-bottom: 10px; font-weight: bold;">
                     CONSOLE SHA1 
                </div>

/* On boucle sur le tableaus logs pour affichés divers infos
                <div style="border-bottom: 1px solid #ffffff; margin-bottom: 10px; font-weight: bold;"></div>
                <?php foreach ($logs as $log): ?>
                    <div class="console-line"><?php echo htmlspecialchars($log); ?></div>
                <?php endforeach; ?>
                
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
