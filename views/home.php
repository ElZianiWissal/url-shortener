<?php
$isLoggedIn = isset($_SESSION['user']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($this->config['app_name']) ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars($this->config['base_url']) ?>/assets/css/style.css">
</head>

<body>
    <?php require_once __DIR__ . '/partials/navbar.php'; ?>
<div class="container">
    <h1>URL Shortener</h1>

    <p>Collez votre URL longue pour générer un lien court.</p>
    <?php if (isset($_SESSION['error'])): ?>

        <div class="alert alert-error">
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>

        <?php unset($_SESSION['error']); ?>

    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>

        <div class="alert alert-success">
            <?= htmlspecialchars($_SESSION['success']) ?>
        </div>

        <?php unset($_SESSION['success']); ?>

    <?php endif; ?>
<?php if ($isLoggedIn): ?>

    <div class="alert alert-success">
        Connecté en tant que
        <strong><?= htmlspecialchars($_SESSION['user']['name']) ?></strong>
    </div>

    <p>
        <a href="<?= htmlspecialchars($this->config['base_url']) ?>/?url=dashboard" class="button">
            Dashboard
        </a>

        <a href="<?= htmlspecialchars($this->config['base_url']) ?>/?url=logout" class="button secondary-button">
            Déconnexion
        </a>
    </p>

<?php else: ?>

    <div class="alert alert-error">
        Vous utilisez l’application en mode anonyme. Les liens anonymes expirent après 30 jours.
    </div>

    <p>
        <a href="<?= htmlspecialchars($this->config['base_url']) ?>/?url=login" class="button">
            Connexion
        </a>

        <a href="<?= htmlspecialchars($this->config['base_url']) ?>/?url=register" class="button secondary-button">
            Inscription
        </a>
    </p>

<?php endif; ?>
    <form action="<?= htmlspecialchars($this->config['base_url']) ?>/?url=create" method="POST">
        <label for="long_url">URL longue :</label>

        <input 
            type="url" 
            id="long_url" 
            name="long_url" 
            placeholder="https://exemple.com/page"
            required
        >

        <?php if ($isLoggedIn): ?>

            <label for="custom_alias">
                Alias personnalisé (optionnel) :
            </label>

            <input
                type="text"
                id="custom_alias"
                name="custom_alias"
                placeholder="ex: monlien"
            >

            <label for="expiration_days">
                Expiration du lien :
            </label>

            <select id="expiration_days" name="expiration_days">

                <option value="0">
                    Jamais
                </option>

                <option value="7">
                    7 jours
                </option>

                <option value="30">
                    30 jours
                </option>

                <option value="90">
                    90 jours
                </option>

            </select>
            <label for="link_password">
                Mot de passe du lien (optionnel) :
            </label>

            <input
                type="password"
                id="link_password"
                name="link_password"
                placeholder="Laisser vide si aucun mot de passe"
            >

        <?php endif; ?>

        <button type="submit">
            Raccourcir
        </button>
    </form>

</div>
<?php require_once __DIR__ . '/partials/footer.php'; ?>
</body>
</html>