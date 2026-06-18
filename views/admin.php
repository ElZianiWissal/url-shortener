<?php
/** @var array $users */
/** @var array $links */
/** @var int $totalUsers */
/** @var int $totalLinks */
/** @var int $totalClicks */
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration</title>
    <link rel="stylesheet" href="<?= htmlspecialchars($this->config['base_url']) ?>/assets/css/style.css">
</head>

<body>

<?php require_once __DIR__ . '/partials/navbar.php'; ?>

<div class="container">

    <h1>Administration</h1>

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

<div class="links-grid">

    <div class="link-card">

        <h2>Utilisateurs</h2>

        <p><?= htmlspecialchars($totalUsers) ?></p>

        <a href="#users-list" class="button">
            Afficher la liste
        </a>

    </div>

    <div class="link-card">

        <h2>Liens</h2>

        <p><?= htmlspecialchars($totalLinks) ?></p>

        <a href="#links-list" class="button secondary-button">
            Afficher la liste
        </a>

    </div>

    <div class="link-card">

        <h2>Clics</h2>

        <p><?= htmlspecialchars($totalClicks) ?></p>

    </div>

</div>

<div id="users-list"></div>
    <h2>Utilisateurs</h2>

    <?php foreach ($users as $user): ?>
        <div class="link-card">
            <p><strong>Nom :</strong><br><?= htmlspecialchars($user['name']) ?></p>
            <p><strong>Email :</strong><br><?= htmlspecialchars($user['email']) ?></p>
            <p><strong>Admin :</strong><br><?= !empty($user['is_admin']) ? 'Oui' : 'Non' ?></p>
            <?php if ($user['id'] !== $_SESSION['user']['id']): ?>
                <form action="<?= htmlspecialchars($this->config['base_url'] . '/?url=admin/delete-user/' . $user['id']) ?>" method="POST">
                    <button class="danger-button" type="submit" onclick="return confirm('Supprimer cet utilisateur ?');">
                        Supprimer utilisateur
                    </button>
                </form>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<div id="links-list"></div>
    <h2>Tous les liens</h2>

    <?php foreach ($links as $link): ?>
        <div class="link-card">
            <p><strong>Code :</strong><br><?= htmlspecialchars($link['short_code']) ?></p>
            <p><strong>URL :</strong><br><?= htmlspecialchars($link['long_url']) ?></p>
            <p><strong>Clics :</strong><br><?= htmlspecialchars($link['clicks']) ?></p>
            <form action="<?= htmlspecialchars($this->config['base_url'] . '/?url=admin/delete-link/' . $link['short_code']) ?>" method="POST">
                <button class="danger-button" type="submit" onclick="return confirm('Supprimer ce lien abusif ?');">
                    Supprimer ce lien
                </button>
            </form>
        </div>
    <?php endforeach; ?>

</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>

</body>
</html>