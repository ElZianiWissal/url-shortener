<?php

namespace Wissal\UrlShortener\Helpers;

use Wissal\UrlShortener\Controllers\AuthController;
use Wissal\UrlShortener\Controllers\LinkController;

class Router
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function handle(string $url): void
    {
        $url = trim($url, '/');

        $linkController = new LinkController($this->config);
        $authController = new AuthController($this->config);

        switch (true) {

            case $url === '':
                require_once __DIR__ . '/../../views/home.php';
                break;

            case $url === 'create':
                $linkController->create();
                break;

            case str_starts_with($url, 'stats/'):
                $shortCode = str_replace('stats/', '', $url);
                $linkController->stats($shortCode);
                break;

            case $url === 'register':
                $authController->register();
                break;

            case $url === 'login':
                $authController->login();
                break;

            case $url === 'dashboard':
                $authController->dashboard();
                break;

            case $url === 'logout':
                $authController->logout();
                break;

            case str_starts_with($url, 'edit/'):
                $shortCode = str_replace('edit/', '', $url);
                $linkController->showEdit($shortCode);
                break;

            case str_starts_with($url, 'update/'):
                $shortCode = str_replace('update/', '', $url);
                $linkController->update($shortCode);
                break;

            case str_starts_with($url, 'delete/'):
                $shortCode = str_replace('delete/', '', $url);
                $linkController->delete($shortCode);
                break;
            case $url === 'admin':
                $authController->admin();
                break;
            case str_starts_with($url, 'admin/delete-link/'):
                $shortCode = str_replace('admin/delete-link/', '', $url);
                $authController->deleteLinkAsAdmin($shortCode);
                break;
            case str_starts_with($url, 'admin/delete-user/'):
                $userId = str_replace('admin/delete-user/', '', $url);
                $authController->deleteUserAsAdmin($userId);
                break;
            case str_starts_with($url, 'unlock/'):
                $shortCode = str_replace('unlock/', '', $url);
                $linkController->unlock($shortCode);
                break;
            default:
                $linkController->redirect($url);
                break;
        }
    }
}