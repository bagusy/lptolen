<?php
require_once __DIR__ . '/../config.php';

function require_login(): void {
    if (empty($_SESSION['admin_id'])) {
        header('Location: ' . url('manage/login.php'));
        exit;
    }
}

function current_admin_username(): string {
    return $_SESSION['admin_username'] ?? '';
}
