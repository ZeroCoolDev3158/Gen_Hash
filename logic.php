<?php
// Variables SHA1
$resultatSHA1 = '';
$texteSHA1 = '';
$logsSHA1 = [];

// Variables MD5
$resultatMD5 = '';
$texteMD5 = '';
$logsMD5 = [];

// Variables Argon2id
$resultatArgon2id = '';
$texteArgon2id = '';
$logsArgon2id = [];

// Variables Bcrypt
$resultatBcrypt = '';
$texteBcrypt = '';
$logsBcrypt = [];

// Variables Kerberos
$resultatKerberos = '';
$texteKerberos = '';
$realmKerberos = '';
$logsKerberos = [];

// Variables NTLM
$resultatNTLM = '';
$texteNTLM = '';
$challengeNTLM = '';
$logsNTLM = [];

// Variables Cisco IOS
$resultatCiscoIOS = '';
$texteCiscoIOS = '';
$typeChiffrementCisco = '';
$logsCiscoIOS = [];

// Traitement des formulaires
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['texte']) && !empty($_POST['algo'])) {
    $algo = $_POST['algo'];
    $texte = htmlspecialchars($_POST['texte']);
    
    sleep(1);
    
    switch($algo) {
        case 'sha1':
            $texteSHA1 = $texte;
            $logsSHA1[] = " Algorithme: SHA1";
            $logsSHA1[] = " Taille: 40 caractères";
            $logsSHA1[] = " Longueur du texte: " . strlen($texteSHA1) . " caractères";
            $logsSHA1[] = " Texte encodé: '" . $texteSHA1 . "'";
            $resultatSHA1 = sha1($texteSHA1);
            $logsSHA1[] = " Hash généré: " . $resultatSHA1;
            break;
            
        case 'md5':
            $texteMD5 = $texte;
            $logsMD5[] = " Algorithme: MD5";
            $logsMD5[] = " Taille: 32 caractères";
            $logsMD5[] = " Longueur du texte: " . strlen($texteMD5) . " caractères";
            $logsMD5[] = " Texte encodé: '" . $texteMD5 . "'";
            $resultatMD5 = md5($texteMD5);
            $logsMD5[] = " Hash généré: " . $resultatMD5;
            break;
            
        case 'argon2id':
            $texteArgon2id = $texte;
            $logsArgon2id[] = " Algorithme: Argon2id";
            $logsArgon2id[] = " Type: Hachage sécurisé avec salt aléatoire";
            $logsArgon2id[] = " Longueur du texte: " . strlen($texteArgon2id) . " caractères";
            $logsArgon2id[] = " Texte encodé: '" . $texteArgon2id . "'";
            $resultatArgon2id = password_hash($texteArgon2id, PASSWORD_ARGON2ID);
            $logsArgon2id[] = " Hash généré: " . $resultatArgon2id;
            break;
            
        case 'bcrypt':
            $texteBcrypt = $texte;
            $logsBcrypt[] = " Algorithme: Bcrypt";
            $logsBcrypt[] = " Type: Hachage sécurisé avec salt aléatoire";
            $logsBcrypt[] = " Longueur du texte: " . strlen($texteBcrypt) . " caractères";
            $logsBcrypt[] = " Texte encodé: '" . $texteBcrypt . "'";
            $resultatBcrypt = password_hash($texteBcrypt, PASSWORD_BCRYPT);
            $logsBcrypt[] = " Hash généré: " . $resultatBcrypt;
            break;
            
        case 'kerberos':
            $texteKerberos = $texte;
            $realmKerberos = htmlspecialchars($_POST['realm'] ?? 'REALM.LOCAL');
            $principal = htmlspecialchars($_POST['principal'] ?? 'user');
            $logsKerberos[] = " Protocole: Kerberos";
            $logsKerberos[] = " Principal: " . $principal;
            $logsKerberos[] = " Realm: " . $realmKerberos;
            $logsKerberos[] = " Mot de passe: " . str_repeat("*", strlen($texteKerberos));
            $logsKerberos[] = " Longueur du mot de passe: " . strlen($texteKerberos) . " caractères";
            $timestamp = date('YmdHis');
            $logsKerberos[] = " Timestamp: " . $timestamp;
            // Simulation du hash Kerberos (KDC hash)
            $hashKerberos = md5($principal . ':' . $realmKerberos . ':' . $texteKerberos);
            $resultatKerberos = "Ticket Grant Ticket (TGT) - Hash: " . $hashKerberos;
            $logsKerberos[] = " KDC Hash généré: " . $hashKerberos;
            $logsKerberos[] = " Validité TGT: 10 heures (par défaut)";
            break;
            
        
            
        case 'cisco_ios':
            $texteCiscoIOS = $texte;
            $typeChiffrementCisco = htmlspecialchars($_POST['type_cisco'] ?? 'type5');
            $logsCiscoIOS[] = " Protocole: Cisco IOS";
            $logsCiscoIOS[] = " Mot de passe: " . str_repeat("*", strlen($texteCiscoIOS));
            $logsCiscoIOS[] = " Longueur: " . strlen($texteCiscoIOS) . " caractères";
            
            if ($typeChiffrementCisco === 'type5') {
                // Type 5: MD5 (salted)
                $salt = substr(md5(mt_rand()), 0, 2);
                $hashCisco = crypt($texteCiscoIOS, '$1$' . $salt);
                $resultatCiscoIOS = "Type 5: " . $hashCisco;
                $logsCiscoIOS[] = " Type: Type 5 (MD5 avec salt)";
                $logsCiscoIOS[] = " Salt: " . $salt;
                $logsCiscoIOS[] = " Hash généré: " . $hashCisco;
            } elseif ($typeChiffrementCisco === 'type7') {
                // Type 7: Simple XOR obfuscation
                $keys = array(0x64, 0x73, 0x66, 0x64, 0x3b, 0x6b, 0x66, 0x6f, 0x41, 0x2c, 0x2e, 0x69, 0x69, 0x6a, 0x6f, 0x64);
                $seed = rand(0, 15);
                $encryptedPassword = '';
                for ($i = 0; $i < strlen($texteCiscoIOS); $i++) {
                    $encryptedPassword .= dechex(ord($texteCiscoIOS[$i]) ^ $keys[($seed + $i) % 16]);
                }
                $resultatCiscoIOS = "Type 7: " . sprintf("%02d", $seed) . $encryptedPassword;
                $logsCiscoIOS[] = " Type: Type 7 (XOR obfuscation - NON SÉCURISÉ)";
                $logsCiscoIOS[] = " Seed: " . sprintf("%02d", $seed);
                $logsCiscoIOS[] = " Password chiffré: " . $resultatCiscoIOS;
            } elseif ($typeChiffrementCisco === 'type9') {
                // Type 9: SCRYPT
                $hashCisco = password_hash($texteCiscoIOS, PASSWORD_BCRYPT);
                $resultatCiscoIOS = "Type 9: " . $hashCisco;
                $logsCiscoIOS[] = " Type: Type 9 (SCRYPT/Bcrypt - Plus sécurisé)";
                $logsCiscoIOS[] = " Hash généré: " . $hashCisco;
            }
            break;
    }
}
?>
