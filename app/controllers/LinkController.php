<?php

namespace Wissal\UrlShortener\Controllers;

use Couchbase\QueryOptions;
use Wissal\UrlShortener\Models\Click;
use Wissal\UrlShortener\Models\Link;
use Wissal\UrlShortener\Services\CouchbaseService;
use Wissal\UrlShortener\Services\ShortCodeService;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class LinkController
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            http_response_code(405);

            $_SESSION['error'] = "Méthode non autorisée";

            header('Location: ' . $this->config['base_url']);

            exit;
        }

        $longUrl = trim($_POST['long_url'] ?? '');

        if (empty($longUrl)) {

            $_SESSION['error'] = "URL obligatoire";

            header('Location: ' . $this->config['base_url']);

            exit;
        }

        if (!filter_var($longUrl, FILTER_VALIDATE_URL)) {

            $_SESSION['error'] = "URL invalide";

            header('Location: ' . $this->config['base_url']);

            exit;
        }

        try {

            $isAnonymous = !isset($_SESSION['user']);

            $userId = $_SESSION['user']['id'] ?? null;

            $customAlias = trim($_POST['custom_alias'] ?? '');

            $expirationDays = (int) ($_POST['expiration_days'] ?? 0);

            $linkPassword = trim($_POST['link_password'] ?? '');

            $couchbase = new CouchbaseService($this->config);

            $collection = $couchbase->linksCollection();

            if ($isAnonymous && !empty($customAlias)) {

                $_SESSION['error'] =
                    "Les utilisateurs anonymes ne peuvent pas personnaliser l'alias";

                header('Location: ' . $this->config['base_url']);

                exit;
            }

            if (!$isAnonymous && !empty($customAlias)) {

                if (!preg_match('/^[a-zA-Z0-9_-]+$/', $customAlias)) {

                    $_SESSION['error'] =
                        "Alias invalide : lettres, chiffres, - et _ uniquement";

                    header('Location: ' . $this->config['base_url']);

                    exit;
                }

                $shortCode = $customAlias;

                try {

                    $collection->get($shortCode);

                    $_SESSION['error'] = "Cet alias existe déjà";

                    header('Location: ' . $this->config['base_url']);

                    exit;

                } catch (\Throwable $e) {

                }

            } else {

                $shortCodeService = new ShortCodeService();

                do {

                    $shortCode = $shortCodeService->generate();

                    try {

                        $collection->get($shortCode);

                        $exists = true;

                    } catch (\Throwable $e) {

                        $exists = false;
                    }

                } while ($exists);
            }

            $link = new Link(
                $shortCode,
                $longUrl,
                $isAnonymous,
                $userId,
                $expirationDays,
                $linkPassword
            );

            $collection->insert($shortCode, $link->toArray());

            $shortUrl = $this->config['base_url'] . '/?url=' . $shortCode;

            $qrCode = new QrCode($shortUrl);

            $writer = new PngWriter();

            $result = $writer->write($qrCode);

            $qrCodeDataUri = $result->getDataUri();


            require_once __DIR__ . '/../../views/result.php';

        } catch (\Throwable $e) {

            $_SESSION['error'] =
                "Erreur lors de la création du lien : " . $e->getMessage();

            header('Location: ' . $this->config['base_url']);

            exit;
        }
    }

    public function redirect(string $shortCode): void
    {
        try {

            $couchbase = new CouchbaseService($this->config);

            $collection = $couchbase->linksCollection();

            $result = $collection->get($shortCode);

            $link = $result->content();

            if (
                $link['is_anonymous']
                && $link['expires_at'] !== null
                && strtotime($link['expires_at']) < time()
            ) {
                http_response_code(410);
                require_once __DIR__ . '/../../views/errors/410.php';
                return;
            }

            if (!empty($link['password'])) {
                if (!isset($_SESSION['unlocked_links'][$shortCode])) {
                    $error = null;
                    require_once __DIR__ . '/../../views/link-password.php';
                    return;
                }
            }

            $link['clicks']++;

            $link['last_accessed_at'] = date('Y-m-d H:i:s');

            $collection->replace($shortCode, $link);

            $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

            $browser = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

            $click = new Click($shortCode, $ip, $browser);

            $clicksCollection = $couchbase->clicksCollection();

            $clicksCollection->insert(
                $click->id,
                $click->toArray()
            );

            header('Location: ' . $link['long_url']);

            exit;

        } catch (\Throwable $e) {

            http_response_code(404);

            require_once __DIR__ . '/../../views/errors/404.php';
        }
    }

    public function stats(string $shortCode): void
    {
        try {

            $couchbase = new CouchbaseService($this->config);

            $collection = $couchbase->linksCollection();

            $result = $collection->get($shortCode);

            $link = $result->content();

            $query = "
                SELECT clicks.*
                FROM `{$this->config['couchbase']['bucket']}`.
                     `{$this->config['couchbase']['scope']}`.
                     `{$this->config['couchbase']['collection_clicks']}` AS clicks
                WHERE clicks.link_id = \$link_id
                ORDER BY clicks.clicked_at DESC
            ";

            $options = new QueryOptions();

            $options->namedParameters([
                'link_id' => $shortCode
            ]);

            $clicksResult = $couchbase->cluster()->query(
                $query,
                $options
            );

            $clicks = $clicksResult->rows();

            if (!$link['is_anonymous']) {

                if (
                    !isset($_SESSION['user'])
                    || $link['user_id'] !== $_SESSION['user']['id']
                ) {

                    http_response_code(403);

                    require_once __DIR__ . '/../../views/errors/403.php';

                    return;
                }
            }

            require_once __DIR__ . '/../../views/stats.php';

        } catch (\Throwable $e) {

            http_response_code(404);

            require_once __DIR__ . '/../../views/errors/404.php';
        }
    }

    public function showEdit(string $shortCode): void
    {
        if (!isset($_SESSION['user'])) {

            header('Location: ' . $this->config['base_url'] . '/?url=login');

            exit;
        }

        try {

            $couchbase = new CouchbaseService($this->config);

            $collection = $couchbase->linksCollection();

            $result = $collection->get($shortCode);

            $link = $result->content();

            if ($link['user_id'] !== $_SESSION['user']['id']) {

                http_response_code(403);

                require_once __DIR__ . '/../../views/errors/403.php';

                return;
            }

            $error = null;

            require_once __DIR__ . '/../../views/edit.php';

        } catch (\Throwable $e) {

            echo '<div class="alert alert-error">
                    Erreur lors de la modification :
                    ' . htmlspecialchars($e->getMessage()) . '
                  </div>';
        }
    }

    public function update(string $shortCode): void
    {
        if (!isset($_SESSION['user'])) {

            header('Location: ' . $this->config['base_url'] . '/?url=login');

            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            http_response_code(405);

            echo '<div class="alert alert-error">
                    Méthode non autorisée
                  </div>';

            return;
        }

        try {

            $couchbase = new CouchbaseService($this->config);

            $collection = $couchbase->linksCollection();

            $result = $collection->get($shortCode);

            $link = $result->content();

            if ($link['user_id'] !== $_SESSION['user']['id']) {

                http_response_code(403);

                require_once __DIR__ . '/../../views/errors/403.php';

                return;
            }

            $longUrl = trim($_POST['long_url'] ?? '');

            $newAlias = trim($_POST['custom_alias'] ?? '');

            $expirationDays = (int) ($_POST['expiration_days'] ?? 0);

            $error = null;

            if (empty($longUrl)) {

                $error = 'URL obligatoire';

            } elseif (!filter_var($longUrl, FILTER_VALIDATE_URL)) {

                $error = 'URL invalide';

            } elseif (empty($newAlias)) {

                $error = 'Alias obligatoire';

            } elseif (!preg_match('/^[a-zA-Z0-9_-]+$/', $newAlias)) {

                $error =
                    'Alias invalide : lettres, chiffres, - et _ uniquement';
            }

            if ($newAlias !== $shortCode) {

                try {

                    $collection->get($newAlias);

                    $error = 'Cet alias existe déjà';

                } catch (\Throwable $e) {

                }
            }

            if ($error !== null) {

                require_once __DIR__ . '/../../views/edit.php';

                return;
            }

            $link['long_url'] = $longUrl;

            $link['short_code'] = $newAlias;

            if ($expirationDays > 0) {

                $link['expires_at'] = date(
                    'Y-m-d H:i:s',
                    strtotime("+{$expirationDays} days")
                );

            } else {

                $link['expires_at'] = null;
            }

            if ($newAlias !== $shortCode) {

                $collection->insert($newAlias, $link);

                $collection->remove($shortCode);

            } else {

                $collection->replace($shortCode, $link);
            }

            $_SESSION['success'] = 'Lien mis à jour avec succès';

            header(
                'Location: '
                . $this->config['base_url']
                . '/?url=dashboard'
            );

            exit;

        } catch (\Throwable $e) {

            echo '<div class="alert alert-error">
                    Erreur lors de la modification :
                    ' . htmlspecialchars($e->getMessage()) . '
                  </div>';
        }
    }

    public function delete(string $shortCode): void
    {
        if (!isset($_SESSION['user'])) {

            header('Location: ' . $this->config['base_url'] . '/?url=login');

            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            http_response_code(405);

            echo '<div class="alert alert-error">
                    Méthode non autorisée
                  </div>';

            return;
        }

        try {

            $couchbase = new CouchbaseService($this->config);

            $collection = $couchbase->linksCollection();

            $result = $collection->get($shortCode);

            $link = $result->content();

            if ($link['user_id'] !== $_SESSION['user']['id']) {

                http_response_code(403);

                require_once __DIR__ . '/../../views/errors/403.php';

                return;
            }

            $collection->remove($shortCode);

            $_SESSION['success'] = "Lien supprimé avec succès";

            header(
                'Location: '
                . $this->config['base_url']
                . '/?url=dashboard'
            );

            exit;

        } catch (\Throwable $e) {

            echo '<div class="alert alert-error">
                    Erreur lors de la suppression :
                    ' . htmlspecialchars($e->getMessage()) . '
                  </div>';
        }
    }
    public function unlock(string $shortCode): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $password = $_POST['password'] ?? '';

        try {
            $couchbase = new CouchbaseService($this->config);
            $collection = $couchbase->linksCollection();

            $result = $collection->get($shortCode);
            $link = $result->content();

            if (empty($link['password']) || !password_verify($password, $link['password'])) {
                $error = "Mot de passe incorrect";
                require_once __DIR__ . '/../../views/link-password.php';
                return;
            }

            $_SESSION['unlocked_links'][$shortCode] = true;

            header('Location: ' . $this->config['base_url'] . '/?url=' . $shortCode);
            exit;

        } catch (\Throwable $e) {
            http_response_code(404);
            require_once __DIR__ . '/../../views/errors/404.php';
        }
    }
}