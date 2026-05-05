<?php
require_once 'logic.php';

$page_title = 'Générateur Kerberos';
$result = '';
$text = '';
$realm = '';
$principal = '';
$logs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['texte'])) {
    $text = htmlspecialchars($_POST['texte']);
    $realm = htmlspecialchars($_POST['realm'] ?? 'REALM.LOCAL');
    $principal = htmlspecialchars($_POST['principal'] ?? 'user');
    sleep(1);
    
    $logs[] = " Protocole: Kerberos";
    $logs[] = " Principal: " . $principal;
    $logs[] = " Realm: " . $realm;
    $logs[] = " Mot de passe: " . str_repeat("*", strlen($text));
    $logs[] = " Longueur du mot de passe: " . strlen($text) . " caractères";
    $timestamp = date('YmdHis');
    $logs[] = " Timestamp: " . $timestamp;
    $result = md5($principal . ':' . $realm . ':' . $text);
    $logs[] = " Hash Kerberos (KDC): " . $result;
}
?>
<?php include 'header.php'; ?>

<div class="container">
    <h1>Générateur Kerberos</h1>
    
    <form method="POST">
        <label for="principal">Principal :</label>
        <input type="text" id="principal" name="principal" value="<?php echo htmlspecialchars($principal); ?>" placeholder="ex: user" autofocus>
        
        <label for="realm">Realm :</label>
        <input type="text" id="realm" name="realm" value="<?php echo htmlspecialchars($realm); ?>" placeholder="ex: REALM.LOCAL">
        
        <label for="texte">Mot de passe :</label>
        <input type="text" id="texte" name="texte" value="<?php echo htmlspecialchars($text); ?>" placeholder="Mot de passe">
        
        <button type="submit">Générer Hash Kerberos</button>
    </form>

    <?php if ($result): ?>
        <div class="console">
            <div class="console-header">
                CONSOLE KERBEROS 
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
