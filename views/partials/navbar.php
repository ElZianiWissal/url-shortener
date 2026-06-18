<link
 rel="stylesheet"
 href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
/>

<div class="navbar">

    <a href="<?= htmlspecialchars($this->config['base_url']) ?>" class="logo">
        <i class="fa-solid fa-link"></i>
        <span>URL Shortener</span>
    </a>

    <div class="nav-links">

        <a href="<?= htmlspecialchars($this->config['base_url']) ?>">
            <i class="fa-solid fa-house"></i>
            Accueil
        </a>

        <?php if (isset($_SESSION['user'])): ?>

            <a href="<?= htmlspecialchars($this->config['base_url']) ?>/?url=dashboard">
                <i class="fa-solid fa-chart-line"></i>
                Dashboard
            </a>

            <a href="<?= htmlspecialchars($this->config['base_url']) ?>/?url=logout">
                <i class="fa-solid fa-right-from-bracket"></i>
                Déconnexion
            </a>

        <?php else: ?>

            <a href="<?= htmlspecialchars($this->config['base_url']) ?>/?url=login">
                <i class="fa-solid fa-right-to-bracket"></i>
                Connexion
            </a>

            <a href="<?= htmlspecialchars($this->config['base_url']) ?>/?url=register">
                <i class="fa-solid fa-user-plus"></i>
                Inscription
            </a>

        <?php endif; ?>

        <?php if (isset($_SESSION['user']) && ($_SESSION['user']['is_admin'] ?? false)): ?>

            <a href="<?= htmlspecialchars($this->config['base_url']) ?>/?url=admin">
                <i class="fa-solid fa-user-shield"></i>
                Admin
            </a>

        <?php endif; ?>

    </div>

    <button id="themeToggle" class="theme-btn" type="button">
        🌙
    </button>

</div>