<?php

namespace Wissal\UrlShortener\Controllers;

use Couchbase\QueryOptions;
use Wissal\UrlShortener\Models\User;
use Wissal\UrlShortener\Services\CouchbaseService;

class AuthController
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function showRegister(): void
    {
        if (isset($_SESSION['user'])) {
            header('Location: ' . $this->config['base_url'] . '/?url=dashboard');
            exit;
        }

        require_once __DIR__ . '/../../views/register.php';
    }

    public function showLogin(): void
    {
        if (isset($_SESSION['user'])) {
            header('Location: ' . $this->config['base_url'] . '/?url=dashboard');
            exit;
        }

        require_once __DIR__ . '/../../views/login.php';
    }

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->showRegister();
            return;
        }

        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($name) || empty($email) || empty($password)) {
            $_SESSION['error'] = "Tous les champs sont obligatoires";
            header('Location: ' . $this->config['base_url'] . '/?url=register');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = "Email invalide";
            header('Location: ' . $this->config['base_url'] . '/?url=register');
            exit;
        }

        try {
            $couchbase = new CouchbaseService($this->config);
            $collection = $couchbase->usersCollection();

            $query = "
                SELECT users.email
                FROM `{$this->config['couchbase']['bucket']}`.`{$this->config['couchbase']['scope']}`.`{$this->config['couchbase']['collection_users']}` AS users
                WHERE users.email = \$email
                LIMIT 1
            ";

            $options = new QueryOptions();
            $options->namedParameters([
                'email' => $email
            ]);

            $result = $couchbase->cluster()->query($query, $options);

            if (!empty($result->rows())) {
                $_SESSION['error'] = "Cet email existe déjà";
                header('Location: ' . $this->config['base_url'] . '/?url=register');
                exit;
            }

            $user = new User($name, $email, $password);

            $collection->insert($user->id, $user->toArray());

            $_SESSION['success'] = "Compte créé avec succès. Vous pouvez maintenant vous connecter.";
            header('Location: ' . $this->config['base_url'] . '/?url=login');
            exit;

        } catch (\Throwable $e) {
            $_SESSION['error'] = "Erreur lors de l'inscription : " . $e->getMessage();
            header('Location: ' . $this->config['base_url'] . '/?url=register');
            exit;
        }
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->showLogin();
            return;
        }

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['error'] = "Tous les champs sont obligatoires";
            header('Location: ' . $this->config['base_url'] . '/?url=login');
            exit;
        }

        try {
            $couchbase = new CouchbaseService($this->config);

            $query = "
                SELECT users.*
                FROM `{$this->config['couchbase']['bucket']}`.`{$this->config['couchbase']['scope']}`.`{$this->config['couchbase']['collection_users']}` AS users
                WHERE users.email = \$email
                LIMIT 1
            ";

            $options = new QueryOptions();
            $options->namedParameters([
                'email' => $email
            ]);

            $result = $couchbase->cluster()->query($query, $options);
            $rows = $result->rows();

            if (empty($rows)) {
                $_SESSION['error'] = "Utilisateur introuvable";
                header('Location: ' . $this->config['base_url'] . '/?url=login');
                exit;
            }

            $user = $rows[0];

            if (!password_verify($password, $user['password'])) {
                $_SESSION['error'] = "Mot de passe incorrect";
                header('Location: ' . $this->config['base_url'] . '/?url=login');
                exit;
            }

            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'is_admin' => $user['is_admin'] ?? false,
            ];

            header('Location: ' . $this->config['base_url'] . '/?url=dashboard');
            exit;

        } catch (\Throwable $e) {
            $_SESSION['error'] = "Erreur : " . $e->getMessage();
            header('Location: ' . $this->config['base_url'] . '/?url=login');
            exit;
        }
    }

    public function dashboard(): void
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . $this->config['base_url'] . '/?url=login');
            exit;
        }

        $user = $_SESSION['user'];

        try {
            $couchbase = new CouchbaseService($this->config);

            $query = "
                SELECT links.*
                FROM `{$this->config['couchbase']['bucket']}`.`{$this->config['couchbase']['scope']}`.`{$this->config['couchbase']['collection_links']}` AS links
                WHERE links.user_id = \$user_id
                ORDER BY links.created_at DESC
            ";

            $options = new QueryOptions();
            $options->namedParameters([
                'user_id' => $user['id']
            ]);

            $result = $couchbase->cluster()->query($query, $options);
            $links = $result->rows();

        } catch (\Throwable $e) {
            $links = [];
        }

        require_once __DIR__ . '/../../views/dashboard.php';
    }

    public function admin(): void
    {
        if (
            !isset($_SESSION['user'])
            || !($_SESSION['user']['is_admin'] ?? false)
        ) {
            http_response_code(403);
            require_once __DIR__ . '/../../views/errors/403.php';
            return;
        }

        try {
            $couchbase = new CouchbaseService($this->config);

            $queryUsers = "
                SELECT users.*
                FROM `{$this->config['couchbase']['bucket']}`.`{$this->config['couchbase']['scope']}`.`{$this->config['couchbase']['collection_users']}` AS users
                ORDER BY users.created_at DESC
            ";

            $queryLinks = "
                SELECT links.*
                FROM `{$this->config['couchbase']['bucket']}`.`{$this->config['couchbase']['scope']}`.`{$this->config['couchbase']['collection_links']}` AS links
                ORDER BY links.created_at DESC
            ";

            $usersResult = $couchbase->cluster()->query($queryUsers);
            $linksResult = $couchbase->cluster()->query($queryLinks);

            $users = $usersResult->rows();
            $links = $linksResult->rows();

            $totalUsers = count($users);

            $totalLinks = count($links);

            $queryClicks = "
                SELECT COUNT(*) AS total
                FROM `{$this->config['couchbase']['bucket']}`.
                    `{$this->config['couchbase']['scope']}`.
                    `{$this->config['couchbase']['collection_clicks']}`
            ";

            $clicksResult = $couchbase->cluster()->query($queryClicks);

            $totalClicks = $clicksResult->rows()[0]['total'];

            require_once __DIR__ . '/../../views/admin.php';

        } catch (\Throwable $e) {
            echo '<div class="alert alert-error">Erreur admin : ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
    }

    public function logout(): void
    {
        session_destroy();

        header('Location: ' . $this->config['base_url'] . '/?url=login');
        exit;
    }
    public function deleteLinkAsAdmin(string $shortCode): void
    {
        if (
            !isset($_SESSION['user'])
            || !($_SESSION['user']['is_admin'] ?? false)
        ) {
            http_response_code(403);
            require_once __DIR__ . '/../../views/errors/403.php';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            $_SESSION['error'] = "Méthode non autorisée";
            header('Location: ' . $this->config['base_url'] . '/?url=admin');
            exit;
        }

        try {
            $couchbase = new CouchbaseService($this->config);
            $collection = $couchbase->linksCollection();

            $collection->remove($shortCode);

            $_SESSION['success'] = "Lien supprimé par l'administrateur";

            header('Location: ' . $this->config['base_url'] . '/?url=admin');
            exit;

        } catch (\Throwable $e) {
            $_SESSION['error'] = "Erreur suppression admin : " . $e->getMessage();
            header('Location: ' . $this->config['base_url'] . '/?url=admin');
            exit;
        }
    }
    public function deleteUserAsAdmin(string $userId): void
    {
        if (
            !isset($_SESSION['user'])
            || !($_SESSION['user']['is_admin'] ?? false)
        ) {
            http_response_code(403);
            require_once __DIR__ . '/../../views/errors/403.php';
            return;
        }

        if ($_SESSION['user']['id'] === $userId) {
            $_SESSION['error'] = "Vous ne pouvez pas supprimer votre propre compte admin";
            header('Location: ' . $this->config['base_url'] . '/?url=admin');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            $_SESSION['error'] = "Méthode non autorisée";
            header('Location: ' . $this->config['base_url'] . '/?url=admin');
            exit;
        }

        try {
            $couchbase = new CouchbaseService($this->config);
            $usersCollection = $couchbase->usersCollection();

            $usersCollection->remove($userId);

            $_SESSION['success'] = "Utilisateur supprimé avec succès";

            header('Location: ' . $this->config['base_url'] . '/?url=admin');
            exit;

        } catch (\Throwable $e) {
            $_SESSION['error'] = "Erreur suppression utilisateur : " . $e->getMessage();
            header('Location: ' . $this->config['base_url'] . '/?url=admin');
            exit;
        }
    }
}