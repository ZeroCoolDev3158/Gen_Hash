<?php
require_once 'logic.php';

$page_title = 'Générateur Cisco IOS';
$result = '';
$text = '';
$encryption_type = '';
$logs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['texte'])) {
    $text = htmlspecialchars($_POST['texte']);
    $encryption_type = htmlspecialchars($_POST['encryption_type'] ?? 'type5');
    sleep(1);
    
    $logs[] = " Système: Cisco IOS";
    $logs[] = " Type de chiffrement: " . $encryption_type;
    $logs[] = " Mot de passe: " . str_repeat("*", strlen($text));
    $logs[] = " Longueur du mot de passe: " . strlen($text) . " caractères";
    
    if ($encryption_type === 'type5') {
        $salt = rand(0, 255);
        $result = md5($salt . $text);
        $logs[] = " Hash Type 5 (MD5 + salt): " . $result;
    } else if ($encryption_type === 'type7') {
        $result = bin2hex($text);
        $logs[] = " Encodage Type 7 (hexadécimal): " . $result;
    } else {
        $result = sha1($text);
        $logs[] = " Hash SHA1: " . $result;
    }
}
?>
<?php include 'header.php'; ?>

<div class="container">
    <h1>Générateur Cisco IOS</h1>
    
    <form method="POST">
        <label for="texte">Mot de passe :</label>
        <input type="text" id="texte" name="texte" value="<?php echo htmlspecialchars($text); ?>" placeholder="Mot de passe" autofocus>
        
        <label for="encryption_type">Type de chiffrement :</label>
        <select id="encryption_type" name="encryption_type">
            <option value="type5" <?php echo $encryption_type === 'type5' ? 'selected' : ''; ?>>Type 5 (MD5)</option>
            <option value="type7" <?php echo $encryption_type === 'type7' ? 'selected' : ''; ?>>Type 7 (Hexadécimal)</option>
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
