<?php
$page_title = 'Accueil - Générateur de Hash';
include 'header.php';
?>

    <div class="container welcome">
        <h2>Bienvenue</h2>
        <p>Sélectionnez un générateur dans le menu ci-dessus pour commencer à encoder vos textes.</p>
        <div class="info-grid">
            <div class="info-box">
                <h3>SHA1</h3>
                <p>Hash cryptographique de 40 caractères. Rapide mais moins sécurisé.</p>
            </div>
            <div class="info-box">
                <h3>MD5</h3>
                <p>Hash de 32 caractères. Déprécié pour la cryptographie, utilisé pour l'intégrité.</p>
            </div>
            <div class="info-box">
                <h3>Argon2id</h3>
                <p>Hash sécurisé moderne avec salt aléatoire. Idéal pour les mots de passe.</p>
            </div>
            <div class="info-box">
                <h3>Bcrypt</h3>
                <p>Hash adaptatif avec salt aléatoire. Très sécurisé pour les mots de passe.</p>
            </div>
        </div>
    </div>

</body>
</html>

    
</body>
</html>
