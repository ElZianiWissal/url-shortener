<?php
/** @var array $link */
/** @var string|null $error */
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le lien</title>
    <link rel="stylesheet" href="<?= htmlspecialchars($this->config['base_url']) ?>/assets/css/style.css">
</head>

<body>

<?php require_once __DIR__ . '/partials/navbar.php'; ?>

<div class="container">

    <h1>Modifier le lien</h1>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form action="<?= htmlspecialchars($this->config['base_url'] . '/?url=update/' . $link['short_code']) ?>" method="POST">

        <label for="long_url">URL longue :</label>
        <input
            type="url"
            id="long_url"
            name="long_url"
            value="<?= htmlspecialchars($link['long_url']) ?>"
            required
        >
        <label for="custom_alias">Alias personnalisé :</label>
        <input
            type="text"
            id="custom_alias"
            name="custom_alias"
            value="<?= htmlspecialchars($link['short_code']) ?>"
            required
        >
        <label for="expiration_days">Expiration :</label>
        <select id="expiration_days" name="expiration_days">
            <option value="0">Jamais</option>
            <option value="7">7 jours</option>
            <option value="30">30 jours</option>
            <option value="90">90 jours</option>
        </select>

        <button type="submit">Enregistrer</button>

        <a href="<?= htmlspecialchars($this->config['base_url']) ?>/?url=dashboard" class="button secondary-button">
            Annuler
        </a>

    </form>

</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>

</body>
</html>