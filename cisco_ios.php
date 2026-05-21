<?php
require_once 'logic.php';

$page_title = 'Générateur Cisco IOS';
$result = '';
$text = '';
$encryption_type = '';
$logs = [];



function exportToFile($logs, $hashcatFormat, $cisco7) {
    $ciscoDir = __DIR__ . '/CISCO7';
    
    // Créer le dossier s'il n'existe pas
    if (!is_dir($ciscoDir)) {
        mkdir($ciscoDir, 0755, true);
    }
    
    // Générer le nom du fichier avec timestamp
    $timestamp = date('Y-m-d_H-i-s');
    $filename = $ciscoDir . '/cisco7_' . $timestamp . '.txt';
    
    // Préparer le contenu
    
    $content .= "--- LOGS DÉTAILLÉS ---\n";
    foreach ($logs as $log) {
        $content .= $log . "\n";
    }

    $content .= "\n--- CISCO7 RESPONSE (complet) ---\n";
    $content .= $cisco7 . "\n";
    
    // Écrire le fichier
    file_put_contents($filename, $content);
    
    return $filename;
}

// Cisco Type 7 XOR key (static, hardcoded in IOS firmware)
$xlat = "dsfd;kfoA,.iyewrkldJKDHSUBsgvca69834ncxv9873254k;fg87";

// ── Fonction de décryptage Cisco Type 7 ────────────────────────
function cisco7decode($enc, $xlat) {
    // First 2 characters are the seed (starting offset into the XOR key) - base 10
    $seed = intval(substr($enc, 0, 2));
    
    $result = '';
    // Process remaining hex pairs (each pair = one encrypted character)
    for ($i = 2; $i < strlen($enc); $i += 2) {
        $hexPair = substr($enc, $i, 2);
        $charValue = intval($hexPair, 16);
        $xlatIndex = ($seed + (intval($i / 2)) - 1) % 53;
        $xorChar = ord($xlat[$xlatIndex]);
        $result .= chr($charValue ^ $xorChar);
    }
    
    return $result;
}

// ── Fonction d'encodage Cisco Type 7 ────────────────────────
function cisco7encode($password, $xlat, $seed = null) {
    // Générer un seed aléatoire si non fourni
    if ($seed === null) {
        $seed = rand(0, 255);
    }
    
    $seedHex = str_pad(dechex($seed), 2, '0', STR_PAD_LEFT);
    $encoded = $seedHex;
    
    // Encoder chaque caractère
    for ($i = 0; $i < strlen($password); $i++) {
        $charValue = ord($password[$i]);
        $xlatIndex = ($seed + $i) % 53;
        $xorChar = ord($xlat[$xlatIndex]);
        $xorResult = $charValue ^ $xorChar;
        $encoded .= str_pad(dechex($xorResult), 2, '0', STR_PAD_LEFT);
    }
    
    return $encoded;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['texte'])) {
    $text = htmlspecialchars($_POST['texte']);
    $encryption_type = htmlspecialchars($_POST['encryption_type'] ?? 'type5');
    sleep(1);
    
    $logs[] = " Système: Cisco IOS";
    $logs[] = " Type de chiffrement: " . $encryption_type;
    $logs[] = " Mot de passe: " . str_repeat("*", strlen($text));
    $logs[] = " Longueur du mot de passe: " . strlen($text) . " caractères";
    
    if ($encryption_type === 'type5') {
        // Générer un salt aléatoire (2 caractères hex)
        $salt = bin2hex(random_bytes(1));
        // Calculer le hash MD5 avec le salt
        $saltBinary = hex2bin($salt);
        $hashRaw = md5($saltBinary . $text, true);
        $hashHex = bin2hex($hashRaw);
        // Format Cisco Type 5 : $1$salt$hash
        $result = '$1$' . $salt . '$' . $hashHex;
        $logs[] = " Salt généré: " . $salt;
        $logs[] = " Hash Type 5 (MD5 + salt): " . $hashHex;
        $logs[] = " Format Cisco: " . $result;
    } else if ($encryption_type === 'type7') {
        // Encoder le mot de passe en Type 7 Cisco
        $encoded = cisco7encode($text, $xlat);
        $result = $encoded;
        $logs[] = " Type 7 (XOR encodé): " . $result;
        $logs[] = " Seed: " . substr($result, 0, 2);
        $logs[] = " Format Cisco: 7 " . $result;
    } else if ($encryption_type === 'type7_decode') {
        // Décoder un Type 7 Cisco
        if (preg_match('/^[0-9a-fA-F]+$/', $text) && strlen($text) >= 2) {
            $decoded = cisco7decode($text, $xlat);
            $result = $decoded;
            $logs[] = " Type 7 (décodé): " . $result;
            $logs[] = " Seed d'entrée: " . substr($text, 0, 2);
        } else {
            $result = "Erreur: Format hexadécimal invalide";
            $logs[] = " Erreur: Entrez un code hexadécimal valide (ex: 025017705B3907344E)";
        }
    } else {
        $result = sha1($text);
        $logs[] = " Hash SHA1: " . $result;
    }
            // Enregistrement en txt pour export
        $exportedFile = exportToFile($logs, $hashcatFormat, $ntlmv2Response);
        $logs[] = "";
        $logs[] = "Export enregistré : " . basename($exportedFile);
}
?>
<?php include 'header.php'; ?>

<div class="container">
    <h1>Cisco IOS</h1>
    
    <form method="POST">
        <label for="texte">Mot de passe :</label>
        <input type="text" id="texte" name="texte" value="<?php echo htmlspecialchars($text); ?>" placeholder="Mot de passe" autofocus>
        
        <label for="encryption_type">Type de chiffrement :</label>
        <select id="encryption_type" name="encryption_type">
            <option value="type5" <?php echo $encryption_type === 'type5' ? 'selected' : ''; ?>>Type 5 (MD5)</option>
            <option value="type7" <?php echo $encryption_type === 'type7' ? 'selected' : ''; ?>>Type 7 (XOR Encode)</option>
            <option value="type7_decode" <?php echo $encryption_type === 'type7_decode' ? 'selected' : ''; ?>>Type 7 (XOR Decode)</option>
            <option value="sha1" <?php echo $encryption_type === 'sha1' ? 'selected' : ''; ?>>SHA1</option>
        </select>
        
        <button type="submit">Générer Hash Cisco</button>
    </form>

    <?php if ($result): ?>
        <div class="console">
            <div class="console-header">
                CONSOLE CISCO IOS 
            </div>
            <div class="console-divider"></div>
            <?php foreach ($logs as $log): ?>
                <div class="console-line"><?php echo htmlspecialchars($log); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
