<?php
/** @var string $longUrl */
/** @var string $shortUrl */
/** @var string $qrCodeDataUri */

$displayShortUrl = str_replace('/?url=', '/', $shortUrl);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lien créé</title>
    <link rel="stylesheet" href="<?= htmlspecialchars($this->config['base_url']) ?>/assets/css/style.css">
</head>

<body>

<?php require_once __DIR__ . '/partials/navbar.php'; ?>

<div class="container">

    <h1>Lien créé avec succès</h1>

    <div class="alert alert-success">
        Votre lien court a été généré et enregistré.
    </div>

    <div class="link-card">

        <p>
            <strong>URL longue :</strong><br>
            <?= htmlspecialchars($longUrl) ?>
        </p>

        <p>
            <strong>URL courte :</strong><br>

            <a href="<?= htmlspecialchars($shortUrl) ?>" target="_blank">
                <?= htmlspecialchars($displayShortUrl) ?>
            </a>
        </p>
        <h2>QR Code</h2>

        <img
            src="<?= htmlspecialchars($qrCodeDataUri) ?>"
            alt="QR Code du lien court"
            class="qr-code"
        >

    </div>

    <p>
        <a href="<?= htmlspecialchars($this->config['base_url']) ?>" class="button">
            Créer un autre lien
        </a>

        <?php if (isset($_SESSION['user'])): ?>
            <a href="<?= htmlspecialchars($this->config['base_url']) ?>/?url=dashboard" class="button secondary-button">
                Voir mon dashboard
            </a>
        <?php endif; ?>
    </p>

</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>

</body>
</html>