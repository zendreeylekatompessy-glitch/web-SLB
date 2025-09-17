<?php
function redirect($path) {
    header("Location: ".$path);
    exit;
}
function is_post() { return $_SERVER['REQUEST_METHOD'] === 'POST'; }

function session_start_safe() {
    if (session_status() === PHP_SESSION_NONE) session_start();
}

function auth_user() {
    session_start_safe();
    return $_SESSION['user'] ?? null;
}

function require_login() {
    if (!auth_user()) redirect('?r=auth/login');
}

function require_role($role) {
    $u = auth_user();
    if (!$u || $u['role'] !== $role) redirect('?r=auth/login');
}

function e($str) { return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8'); }

function tailwind_cdn() {
    echo '<script src="https://cdn.tailwindcss.com"></script>';
    // High contrast mode toggle helper
    echo '<script>try{tailwind.config={theme:{extend:{}}}}catch(e){};</script>';
}

function nav_active($route) {
    $r = $_GET['r'] ?? 'home';
    return ($r === $route) ? 'text-orange-600 font-semibold' : 'text-slate-700';
}

function categories() {
    return [
        'tuna_rungu' => 'Tuna Rungu',
        'tuna_netra' => 'Tuna Netra',
        'tuna_wicara' => 'Tuna Wicara',
        'autis' => 'Autis',
        'disabilitas_lain' => 'Disabilitas/Cacat',
    ];
}
