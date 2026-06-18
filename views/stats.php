<?php

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

/** @var array $link */
/** @var array $clicks */
?>

<?php

$shortUrl =
    $this->config['base_url']
    . '/?url='
    . $link['short_code'];

$displayShortUrl =
    str_replace('/?url=', '/', $shortUrl);

$qrCode = new QrCode($shortUrl);

$writer = new PngWriter();

$result = $writer->write($qrCode);

$qrCodeDataUri = $result->getDataUri();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques</title>
    <link rel="stylesheet" href="<?= htmlspecialchars($this->config['base_url']) ?>/assets/css/style.css">
</head>

<body>
    <?php require_once __DIR__ . '/partials/navbar.php'; ?>
<div class="container">
    <h1>Statistiques du lien</h1>

<div class="link-card">

    <p>
        <strong>Code court :</strong><br>
        <?= htmlspecialchars($link['short_code']) ?>
    </p>

    <p>
        <strong>URL longue :</strong><br>
        <?= htmlspecialchars($link['long_url']) ?>
    </p>

    <p>
        <strong>Nombre de clics :</strong><br>
        <?= htmlspecialchars($link['clicks']) ?>
    </p>

    <p>
        <strong>Date de création :</strong><br>
        <?= htmlspecialchars($link['created_at']) ?>
    </p>

    <p>
        <strong>Dernière utilisation :</strong><br>
        <?= htmlspecialchars($link['last_accessed_at'] ?? 'Jamais') ?>
    </p>

    <p>
    <strong>URL courte :</strong><br>

    <a href="<?= htmlspecialchars($shortUrl) ?>" target="_blank">
        <?= htmlspecialchars($displayShortUrl) ?>
    </a>
    </p>

    <div style="text-align:center; margin-top:20px;">

        <h3>QR Code</h3>

        <img
            src="<?= htmlspecialchars($qrCodeDataUri) ?>"
            alt="QR Code"
            class="qr-code"
        >

    </div>

    <?php if ($link['is_anonymous']): ?>

        <p>
            <strong>Expiration :</strong><br>
            <?= htmlspecialchars($link['expires_at']) ?>
        </p>

    <?php else: ?>

        <p>
            <strong>Type :</strong><br>
            Utilisateur inscrit
        </p>

    <?php endif; ?>

</div>
<h2>Historique des clics</h2>

<?php if (empty($clicks)): ?>

    <p>Aucun clic enregistré.</p>

<?php else: ?>

    <?php foreach ($clicks as $click): ?>

        <div class="link-card">

            <p>
                <strong>Date :</strong><br>
                <?= htmlspecialchars($click['clicked_at']) ?>
            </p>

            <p>
                <strong>IP :</strong><br>
                <?= htmlspecialchars($click['ip']) ?>
            </p>

            <p>
                <strong>Navigateur :</strong><br>
                <?= htmlspecialchars($click['browser']) ?>
            </p>

        </div>

    <?php endforeach; ?>

<?php endif; ?>
<p>
    <a href="<?= htmlspecialchars($this->config['base_url']) ?>/?url=dashboard" class="button secondary-button">
        Retour au dashboard
    </a>
</p>
</div>
<?php require_once __DIR__ . '/partials/footer.php'; ?>
</body>
</html>