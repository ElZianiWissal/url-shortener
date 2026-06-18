<?php
/** @var string $shortCode */
/** @var string|null $error */
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lien protégé</title>
    <link rel="stylesheet" href="<?= htmlspecialchars($this->config['base_url']) ?>/assets/css/style.css">
</head>

<body>

<?php require_once __DIR__ . '/partials/navbar.php'; ?>

<div class="container">

    <h1>Lien protégé</h1>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form action="<?= htmlspecialchars($this->config['base_url'] . '/?url=unlock/' . $shortCode) ?>" method="POST">

        <label for="password">Mot de passe :</label>

        <input
            type="password"
            id="password"
            name="password"
            required
        >

        <button type="submit">Accéder au lien</button>

    </form>

</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>

</body>
</html>