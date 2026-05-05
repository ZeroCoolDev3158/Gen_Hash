<?php
require_once 'logic.php';

$page_title = 'Générateur SHA1';
$result = '';
$text = '';
$logs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['texte'])) {
    $text = htmlspecialchars($_POST['texte']);
    sleep(1);
    
    $logs[] = " Algorithme: SHA1";
    $logs[] = " Taille: 40 caractères";
    $logs[] = " Longueur du texte: " . strlen($text) . " caractères";
    $logs[] = " Texte encodé: '" . $text . "'";
    $result = sha1($text);
    $logs[] = " Hash généré: " . $result;
}
?>
<?php include 'header.php'; ?>

<div class="container">
    <h1>Générateur SHA1</h1>
    
    <form method="POST">
        <label for="texte">Entrez le texte à encoder :</label>
        <input type="text" id="texte" name="texte" value="<?php echo htmlspecialchars($text); ?>" placeholder="Texte à encoder" autofocus>
        <button type="submit">Encoder en SHA1</button>
    </form>

    <?php if ($result): ?>
        <div class="console">
            <div class="console-header">
                CONSOLE SHA1 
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
