<?php
declare(strict_types=1);

require_once __DIR__ . '/src/Auth.php';
require_once __DIR__ . '/src/Helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && Auth::cekCsrf($_POST['csrf_token'] ?? null)) {
    Auth::logout();
}

header('Location: login.php');
exit;
