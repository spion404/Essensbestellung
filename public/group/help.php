<?php

declare(strict_types=1);

use App\Database;
use App\Repository\GroupRepository;
use App\Repository\SettingsRepository;
use App\Service\GroupSessionService;

require dirname(__DIR__, 2) . '/config/bootstrap.php';

$groupSession = new GroupSessionService();
$groupId = $groupSession->groupId();
if ($groupId === null) {
    header('Location: /group/login.php');
    exit;
}

$pdo = Database::connect();
$group = (new GroupRepository($pdo))->findById($groupId);
if ($group === null) {
    $groupSession->logout();
    header('Location: /group/login.php');
    exit;
}

$settings = (new SettingsRepository($pdo))->get();
$csrfToken = $groupSession->csrfToken();

require dirname(__DIR__, 2) . '/templates/group/help.php';
