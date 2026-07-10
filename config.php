<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '1234');
define('DB_NAME', 'kilinochchi_tourism');
define('SITE_NAME', 'Kilinochchi Explorer');


function db(): mysqli
{
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            die('<div style="font-family:sans-serif;padding:40px;background:#fff0f0;border:2px solid red;margin:40px;border-radius:8px;">
                <h2>&#x26A0; Database Connection Failed</h2>
                <p><strong>Error:</strong> ' . htmlspecialchars($conn->connect_error) . '</p>
                <p>Please check your <code>config.php</code> and make sure MySQL is running in XAMPP.</p>
            </div>');
        }
        $conn->set_charset('utf8mb4');
    }
    return $conn;
}




if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


function h(?string $s): string
{
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}


function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}


function isAdminLoggedIn(): bool
{
    return !empty($_SESSION['admin_logged_in']);
}

function requireAdmin(): void
{
    if (!isAdminLoggedIn()) {
        redirect('login.php');
    }
}


function isUserLoggedIn(): bool
{
    return !empty($_SESSION['user_logged_in']);
}

function userName(): string
{
    return $_SESSION['user_name'] ?? '';
}

function userId(): int
{
    return (int)($_SESSION['user_id'] ?? 0);
}


function requireUserLogin(): void
{
    if (!isUserLoggedIn()) {
        $_SESSION['flash'] = [
            'type' => 'info',
            'msg'  => 'Please login or register to create your visit plan.'
        ];
        $_SESSION['login_redirect'] = 'planner.php';
        redirect('user_login.php');
    }
}


function catEmoji(string $name): string
{
    return ['Heritage' => '&#x1F3DB;', 'Nature' => '&#x1F33F;', 'Religious' => '&#x1F54C;', 'Cultural' => '&#x1F3AD;'][$name] ?? '&#x1F4CD;';
}

function catColor(string $name): string
{
    return [
        'Heritage'  => '#6B3A2A',
        'Nature'    => '#1B4332',
        'Religious' => '#3C1464',
        'Cultural'  => '#7A3B00',
    ][$name] ?? '#1B4332';
}
