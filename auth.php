<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}

function is_admin(): bool {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function require_auth(): void {
    if (!is_logged_in()) {
        header('Location: /?page=login');
        exit;
    }
}

function require_admin(): void {
    if (!is_logged_in() || !is_admin()) {
        header('Location: /?page=home');
        exit;
    }
}

function current_user(): array|null {
    if (!is_logged_in()) {
        return null;
    }
    return [
        'id'          => $_SESSION['user_id'],
        'login'       => $_SESSION['login'],
        'role'        => $_SESSION['role'],
        'first_name'  => $_SESSION['first_name'],
        'last_name'   => $_SESSION['last_name'],
    ];
}
