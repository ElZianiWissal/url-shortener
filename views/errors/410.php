<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Lien expiré</title>
    <link rel="stylesheet" href="<?= htmlspecialchars($this->config['base_url']) ?>/assets/css/style.css">
</head>

<body>

<?php require_once __DIR__ . '/../partials/navbar.php'; ?>

<div class="container">

    <div class="alert alert-error">
        Ce lien anonyme a expiré.
    </div>

    <p>
        Les liens anonymes sont valables pendant 30 jours seulement.
    </p>

    <p>
        <a href="<?= htmlspecialchars($this->config['base_url']) ?>" class="button">
            Retour à l’accueil
        </a>
    </p>

</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

</body>
</html>