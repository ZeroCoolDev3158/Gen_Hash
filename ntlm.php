<?php
require_once 'logic.php';
$page_title = 'Générateur NTLM';
$result = '';
$text = '';
$challenge = '';
$domaine = '';
$username = '';
$logs = [];


// ── Fonction d'export en fichier txt────────────────────────────────
function exportToFile($logs, $hashcatFormat, $ntlmv2Response) {
    $ntlmDir = __DIR__ . '/NTLM';
    
    // Créer le dossier s'il n'existe pas
    if (!is_dir($ntlmDir)) {
        mkdir($ntlmDir, 0755, true);
    }
    
    // Générer le nom du fichier avec timestamp
    $timestamp = date('Y-m-d_H-i-s');
    $filename = $ntlmDir . '/ntlm_' . $timestamp . '.txt';
    
    // Préparer le contenu
    $content = "=== EXPORT NTLM HASH ===\n";
    $content .= "Date/Heure : " . date('Y-m-d H:i:s') . "\n\n";
    
    $content .= "--- LOGS DÉTAILLÉS ---\n";
    foreach ($logs as $log) {
        $content .= $log . "\n";
    }
    
    $content .= "\n--- FORMAT HASHCAT (mode 5600) ---\n";
    $content .= $hashcatFormat . "\n";
    
    $content .= "\n--- NTLMv2 RESPONSE (complet) ---\n";
    $content .= $ntlmv2Response . "\n";
    
    // Écrire le fichier
    file_put_contents($filename, $content);
    
    return $filename;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['texte'])) {
    $text     = $_POST['texte'];
    $domaine  = htmlspecialchars($_POST['domaine']  ?? 'WORKGROUP');
    $username = htmlspecialchars($_POST['username'] ?? 'user');
    $serverChallenge = $_POST['challenge'] ?? '';

    sleep(1);

    // Validation longueur
    if (strlen($text) > 127) {
        $logs[] = " ⚠ Erreur: mot de passe > 127 caractères (limite NTLM)";
    } else {

        // Génération/validation du challenge
        if (empty($serverChallenge) || !ctype_xdigit($serverChallenge) || strlen($serverChallenge) !== 16) {
            $serverChallenge = bin2hex(random_bytes(8));
            $logs[] = " Challenge auto-généré (format invalide ou absent)";
        }

        $logs[] = " Protocole   : NTLM (NT LAN Manager)";
        $logs[] = " Domaine     : " . $domaine;
        $logs[] = " Username    : " . $username;
        $logs[] = " Mot de passe: " . str_repeat("*", strlen($text));
        $logs[] = " Longueur    : " . strlen($text) . " caractères";
        $logs[] = "";

        // ── PHASE 1 : LM Hash ──────────────────────────────────────
        $logs[] = "=== PHASE 1 : LM Hash (legacy) ===";
        $lmPassword = strtoupper(substr($text . str_repeat("\x00", 14), 0, 14));
        $lmKey1  = str_pad(substr($lmPassword, 0, 7), 8, "\x00");
        $lmKey2  = str_pad(substr($lmPassword, 7, 7), 8, "\x00");
        $magic   = "KGS!@#$%";
        $lmHash1 = openssl_encrypt($magic, 'DES-ECB', $lmKey1, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING);
        $lmHash2 = openssl_encrypt($magic, 'DES-ECB', $lmKey2, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING);
        $lmHash  = bin2hex($lmHash1 . $lmHash2);
        $logs[] = " LM Hash (DES)  : " . $lmHash;
        $logs[] = " ⚠ Désactivé par défaut depuis Windows Vista";
        $logs[] = "";

        // ── PHASE 2 : NT Hash ──────────────────────────────────────
        $logs[] = "=== PHASE 2 : NT Hash ===";
        $passwordUTF16 = iconv('UTF-8', 'UTF-16LE', $text);
        $ntHash        = hash('md4', $passwordUTF16, true);
        $ntHashHex     = bin2hex($ntHash);
        $logs[] = " Encodage       : UTF-16LE (" . strlen($passwordUTF16) . " bytes)";
        $logs[] = " NT Hash (MD4)  : " . $ntHashHex;
        $logs[] = "";

        // ── PHASE 3 : NTLMv2 Hash ──────────────────────────────────
        $logs[] = "=== PHASE 3 : NTLMv2 Hash ===";
        $identity    = iconv('UTF-8', 'UTF-16LE', strtoupper($username) . $domaine);
        $ntHashV2    = hash_hmac('md5', $identity, $ntHash, true);
        $ntHashV2Hex = bin2hex($ntHashV2);
        $logs[] = " Identity       : strtoupper(username) + domaine";
        $logs[] = " NTLMv2 Hash    : " . $ntHashV2Hex;
        $logs[] = "";

        // ── PHASE 4 : Blob NTLMv2 ──────────────────────────────────
        $logs[] = "=== PHASE 4 : Blob NTLMv2 ===";
        $unixTime      = time();
        $winTime       = ($unixTime + 11644473600) * 10000000;
        $timestampLow  = $winTime & 0xFFFFFFFF;
        $timestampHigh = ($winTime >> 32) & 0xFFFFFFFF;
        $timestamp     = pack('V2', $timestampLow, $timestampHigh);

        $clientChallenge    = random_bytes(8);
        $clientChallengeHex = bin2hex($clientChallenge);

        $blob =
            "\x01\x01\x00\x00"
            . "\x00\x00\x00\x00"
            . $timestamp
            . $clientChallenge
            . "\x00\x00\x00\x00"
            . pack('v', 0x0002)
            . pack('v', strlen($domaine) * 2)
            . iconv('UTF-8', 'UTF-16LE', $domaine)
            . pack('v', 0x0000)
            . pack('v', 0x0000)
            . "\x00\x00\x00\x00";

        $logs[] = " Client Challenge : " . $clientChallengeHex;
        $logs[] = " Server Challenge : " . $serverChallenge;
        $logs[] = " Timestamp (Win)  : " . bin2hex($timestamp) . " (" . date('Y-m-d H:i:s', $unixTime) . ")";
        $logs[] = " Taille blob      : " . strlen($blob) . " bytes";
        $logs[] = "";

        // ── PHASE 5 : NTLMv2 Response ──────────────────────────────
        $logs[] = "=== PHASE 5 : NTLMv2 Response ===";
        $serverChallengeRaw = hex2bin($serverChallenge);
        $ntProofStr         = hash_hmac('md5', $serverChallengeRaw . $blob, $ntHashV2, true);
        $ntProofStrHex      = bin2hex($ntProofStr);
        $ntlmv2Response     = $ntProofStrHex . bin2hex($blob);
        $sessionBaseKeyHex  = bin2hex(hash_hmac('md5', $ntProofStr, $ntHashV2, true));

        $logs[] = " NTProofStr       : " . $ntProofStrHex;
        $logs[] = " Session Base Key : " . $sessionBaseKeyHex;
        $logs[] = " NTLMv2 Response  : " . substr($ntlmv2Response, 0, 64) . "...";
        $logs[] = "";

        // ── FORMAT HASHCAT CONCATENATION─────────────────────────────────────────
        $logs[] = "=== FORMAT HASHCAT (mode 5600) ===";
        $hashcatFormat =
            strtoupper($username) . "::" . strtoupper($domaine) . ":"
            . $serverChallenge . ":"
            . $ntProofStrHex . ":"
            . bin2hex($blob);
        $logs[] = " " . $hashcatFormat;
        $logs[] = "";
        $logs[] = " Commande : .\hashcat -m 5600 -a 0 hashes\hashNTLM.txt dictionnaire/rockyou.txt -r rules/best66.rule";

        // Enregistrement en txt pour export
        $exportedFile = exportToFile($logs, $hashcatFormat, $ntlmv2Response);
        $logs[] = "";
        $logs[] = "Export enregistré : " . basename($exportedFile);

        $result = "NTLMv2 Response : " . substr($ntlmv2Response, 0, 32) . "...";
    }
}
?>
<?php include 'header.php'; ?>
<div class="container">
    <h1>NTLM</h1>

    <form method="POST">
        <label for="domaine">Domaine :</label>
        <input type="text" id="domaine" name="domaine" value="<?php echo htmlspecialchars($domaine); ?>" placeholder="WORKGROUP">

        <label for="username">Username :</label>
        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" placeholder="user">

        <label for="texte">Mot de passe :</label>
        <input type="text" id="texte" name="texte" value="<?php echo htmlspecialchars($text); ?>" placeholder="Mot de passe" autofocus>

        <label for="challenge">Challenge :</label>
        <input type="text" id="challenge" name="challenge" value="<?php echo htmlspecialchars($challenge); ?>" placeholder="16 hex chars (auto si vide)">

        <button type="submit">Générer Hash NTLM</button>
    </form>

    <?php if ($result): ?>
        <div class="console">
            <div class="console-header">
                CONSOLE NTLM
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