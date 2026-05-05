<?php
// En-tête avec navigation commune
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Générateur de Hash'; ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="header">
        <div class="header-content">
            <a href="index.php" class="logo">$Gen_Hash</a>
            <nav class="navbar">
                <ul>
                    <li><a href="index.php" class="nav-link <?php echo $current_page === 'index.php' ? 'active' : ''; ?>">Accueil</a></li>
                    <li><a href="sha1.php" class="nav-link <?php echo $current_page === 'sha1.php' ? 'active' : ''; ?>">SHA1</a></li>
                    <li><a href="md5.php" class="nav-link <?php echo $current_page === 'md5.php' ? 'active' : ''; ?>">MD5</a></li>
                    <li><a href="argon2id.php" class="nav-link <?php echo $current_page === 'argon2id.php' ? 'active' : ''; ?>">Argon2id</a></li>
                    <li><a href="bcrypt.php" class="nav-link <?php echo $current_page === 'bcrypt.php' ? 'active' : ''; ?>">Bcrypt</a></li>
                    <li><a href="kerberos.php" class="nav-link <?php echo $current_page === 'kerberos.php' ? 'active' : ''; ?>">Kerberos</a></li>
                    <li><a href="ntlm.php" class="nav-link <?php echo $current_page === 'ntlm.php' ? 'active' : ''; ?>">NTLM</a></li>
                    <li><a href="cisco_ios.php" class="nav-link <?php echo $current_page === 'cisco_ios.php' ? 'active' : ''; ?>">Cisco IOS</a></li>
                </ul>
            </nav>
        </div>
    </div>
