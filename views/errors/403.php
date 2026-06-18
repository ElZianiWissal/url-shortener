<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accès refusé</title>
    <link rel="stylesheet" href="<?= htmlspecialchars($this->config['base_url']) ?>/assets/css/style.css">
</head>

<body>

<?php require_once __DIR__ . '/../partials/navbar.php'; ?>

<div class="container">

    <div class="alert alert-error">
        Accès non autorisé.
    </div>

    <p>
        Vous n’avez pas le droit d’accéder à cette ressource.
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