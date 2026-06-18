<?php

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

/** @var array $user */
/** @var array $links */

$totalLinks = count($links ?? []);
$totalClicks = 0;

foreach (($links ?? []) as $link) {
    $totalClicks += $link['clicks'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord</title>

    <link rel="stylesheet"
          href="<?= htmlspecialchars($this->config['base_url']) ?>/assets/css/style.css">
</head>

<body>

<?php require_once __DIR__ . '/partials/navbar.php'; ?>

<div class="container">

    <h1>
        <i class="fa-solid fa-chart-line"></i>
        Tableau de bord
    </h1>

    <?php if (isset($_SESSION['success'])): ?>

        <div class="alert alert-success">
            <?= htmlspecialchars($_SESSION['success']) ?>
        </div>

        <?php unset($_SESSION['success']); ?>

    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>

        <div class="alert alert-error">
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>

        <?php unset($_SESSION['error']); ?>

    <?php endif; ?>

    <div class="welcome-card">
        <p>
            Bienvenue,
            <strong><?= htmlspecialchars($user['name']) ?></strong>
        </p>

        <p>
            Email :
            <?= htmlspecialchars($user['email']) ?>
        </p>

        <a href="<?= htmlspecialchars($this->config['base_url']) ?>"
           class="button">
            <i class="fa-solid fa-plus"></i>
            Créer un lien
        </a>
    </div>

    <div class="stats-box">

        <div class="stat-card">
            <h3><?= $totalLinks ?></h3>
            <p>
                <i class="fa-solid fa-link"></i>
                Liens créés
            </p>
        </div>

        <div class="stat-card">
            <h3><?= $totalClicks ?></h3>
            <p>
                <i class="fa-solid fa-mouse-pointer"></i>
                Clics total
            </p>
        </div>

    </div>

    <div class="chart-card">
        <h3>
            <i class="fa-solid fa-chart-column"></i>
            Statistiques globales
        </h3>

        <canvas
            id="clicksChart"
            data-links="<?= htmlspecialchars((string) $totalLinks) ?>"
            data-clicks="<?= htmlspecialchars((string) $totalClicks) ?>"
        ></canvas>
    </div>

    <h2>
        <i class="fa-solid fa-folder-open"></i>
        Mes liens
    </h2>

    <input
        type="text"
        id="searchInput"
        placeholder="Rechercher un lien..."
        class="search-input"
    >

    <?php if (empty($links)): ?>

        <div class="link-card">
            <p>Aucun lien créé pour le moment.</p>
        </div>

    <?php else: ?>

        <div class="links-grid">

            <?php foreach ($links as $link): ?>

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

                <div class="link-card">

                    <p>
                        <strong>
                            <i class="fa-solid fa-globe"></i>
                            URL longue :
                        </strong>
                        <br>

                        <a href="<?= htmlspecialchars($link['long_url']) ?>"
                           target="_blank">
                            <?= htmlspecialchars($link['long_url']) ?>
                        </a>
                    </p>

                    <p>
                        <strong>
                            <i class="fa-solid fa-link"></i>
                            URL courte :
                        </strong>
                        <br>

                        <a href="<?= htmlspecialchars($shortUrl) ?>"
                           target="_blank">
                            <?= htmlspecialchars($displayShortUrl) ?>
                        </a>
                    </p>

                    <button
                        type="button"
                        onclick="copyLink('<?= htmlspecialchars($displayShortUrl) ?>')"
                        class="btn-copy"
                    >
                        <i class="fa-solid fa-copy"></i>
                        Copier
                    </button>

                    <p>
                        <strong>
                            <i class="fa-solid fa-mouse-pointer"></i>
                            Clics :
                        </strong>

                        <?= htmlspecialchars((string) ($link['clicks'] ?? 0)) ?>
                    </p>

                    <p>
                        <strong>
                            <i class="fa-solid fa-calendar-plus"></i>
                            Créé le :
                        </strong>

                        <?= htmlspecialchars($link['created_at'] ?? 'Non disponible') ?>
                    </p>

                    <p>
                        <strong>
                            <i class="fa-solid fa-clock"></i>
                            Dernier accès :
                        </strong>

                        <?= htmlspecialchars($link['last_accessed_at'] ?? 'Jamais visité') ?>
                    </p>

<div class="mini-stats">
    <div>
        <strong><?= htmlspecialchars((string) ($link['clicks'] ?? 0)) ?></strong>
        <span>Total clics</span>
    </div>

    <div>
        <strong><?= htmlspecialchars($link['last_accessed_at'] ?? '-') ?></strong>
        <span>Dernière visite</span>
    </div>
</div>

                    <div class="qr-section">

                        <button
                            type="button"
                            onclick="toggleQr('qr-<?= htmlspecialchars($link['short_code']) ?>')"
                            class="button secondary-button"
                        >
                            <i class="fa-solid fa-qrcode"></i>
                            QR Code
                        </button>

                        <div
                            id="qr-<?= htmlspecialchars($link['short_code']) ?>"
                            style="display:none; margin-top:15px;"
                        >
                            <img
                                src="<?= htmlspecialchars($qrCodeDataUri) ?>"
                                alt="QR Code"
                                class="qr-code"
                            >
                        </div>

                    </div>

                    <p class="actions">

                        <a class="button secondary-button"
                           href="<?= htmlspecialchars(
                               $this->config['base_url']
                               . '/?url=stats/'
                               . $link['short_code']
                           ) ?>">
                            <i class="fa-solid fa-chart-simple"></i>
                            Voir les statistiques
                        </a>

                        <a class="button"
                           href="<?= htmlspecialchars(
                               $this->config['base_url']
                               . '/?url=edit/'
                               . $link['short_code']
                           ) ?>">
                            <i class="fa-solid fa-pen-to-square"></i>
                            Modifier
                        </a>

                    </p>

                    <form
                        action="<?= htmlspecialchars(
                            $this->config['base_url']
                            . '/?url=delete/'
                            . $link['short_code']
                        ) ?>"
                        method="POST"
                        onsubmit="return confirmDelete()"
                    >

                        <button
                            class="danger-button"
                            type="submit"
                        >
                            <i class="fa-solid fa-trash"></i>
                            Supprimer
                        </button>

                    </form>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <p>
        <a href="<?= htmlspecialchars(
            $this->config['base_url']
            . '/?url=logout'
        ) ?>"
           class="button secondary-button">
            <i class="fa-solid fa-right-from-bracket"></i>
            Se déconnecter
        </a>
    </p>

</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>

</body>
</html>