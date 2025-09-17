<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

session_start_safe();

$route = $_GET['r'] ?? 'home';

function render($viewPath, $data = []) {
    $view = __DIR__ . '/views/' . $viewPath;
    if (!file_exists($view)) {
        http_response_code(404);
        echo "View not found";
        exit;
    }
    extract($data); // jika ingin passing data ke view
    require __DIR__ . '/views/layout.php';
    exit;
}

// --- Auth Routes ---
if ($route === 'auth/login') {
    if (is_post()) {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = db()->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'role' => $user['role'],
                'name' => $user['name'],
                'username' => $user['username']
            ];
            $_SESSION['flash'] = "Halo, " . $user['name'] . "!";

            // Redirect berdasarkan role
            $redirectRoutes = [
                'admin' => 'admin/dashboard',
                'guru'  => 'guru/dashboard',
                'ortu'  => 'ortu/dashboard'
            ];
            redirect('?r=' . ($redirectRoutes[$user['role']] ?? 'home'));
        } else {
            $_SESSION['flash'] = "Login gagal.";
        }
    }
    render('auth/login.php');
}

if ($route === 'auth/logout') {
    session_destroy();
    redirect('?r=home');
}

// --- Public Pages ---
$publicPages = ['home', 'kelas'];
if (in_array($route, $publicPages)) {
    render($route . '.php');
}

// --- Role-based Routes ---
$routes = [
    'admin' => [
        'dashboard', 'users', 'classes', 'students', 'enrollments'
    ],
    'guru' => [
        'dashboard', 'kelas', 'subjects', 'absensi', 'nilai'
    ],
    'ortu' => [
        'dashboard'
    ]
];

foreach ($routes as $role => $pages) {
    if (str_starts_with($route, "$role/")) {
        require_login();
        require_role($role);

        $page = substr($route, strlen("$role/"));
        if (in_array($page, $pages)) {
            render("$role/$page.php");
        } else {
            http_response_code(404);
            echo "Not Found";
            exit;
        }
    }
}

// Default 404
http_response_code(404);
echo "Not Found";
