<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(
    dirname(__DIR__)
);

$dotenv->safeLoad();

if (PHP_SAPI !== 'cli') {
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
    header('X-Frame-Options: DENY');
    if (!filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOL)) {
        ini_set('display_errors', '0');
    }
}

// Use the executed entry point, independent of URL aliases or PATH_INFO.
$adminRoot = dirname(__DIR__) . '/public/admin';
$entryPoint = realpath((string) ($_SERVER['SCRIPT_FILENAME'] ?? ''));
if (PHP_SAPI !== 'cli' && (!$entryPoint || !is_file($entryPoint))) {
    http_response_code(500);
    exit('Ungültiger Einstiegspunkt.');
}

if (is_string($entryPoint)
    && str_starts_with($entryPoint, $adminRoot . DIRECTORY_SEPARATOR)
    && $entryPoint !== $adminRoot . '/login.php') {
    $adminSession = new App\Service\AdminSessionService();
    if (!$adminSession->isAuthenticated()) {
        header('Location: /admin/login.php');
        exit;
    }

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        $token = $_POST['csrf_token'] ?? null;
        if (!is_string($token) || !$adminSession->verifyCsrfToken($token)) {
            http_response_code(403);
            header('Content-Type: text/plain; charset=UTF-8');
            exit('Formular abgelaufen. Bitte lade die Seite neu und versuche es erneut.');
        }
    }
}
