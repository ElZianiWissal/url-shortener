<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="<?= htmlspecialchars($this->config['base_url']) ?>/assets/css/style.css">
</head>

<body>
    <?php require_once __DIR__ . '/partials/navbar.php'; ?>
<div class="container">

    <h1>Créer un compte</h1>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <form action="<?= htmlspecialchars($this->config['base_url']) ?>/?url=register" method="POST">
        <label for="name">Nom :</label>
        <input type="text" id="name" name="name" required>

        <label for="email">Email :</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">S’inscrire</button>
    </form>

    <p>
        Déjà un compte ?
        <a href="<?= htmlspecialchars($this->config['base_url']) ?>/?url=login">Se connecter</a>
    </p>

</div>
<?php require_once __DIR__ . '/partials/footer.php'; ?>
</body>
</html>