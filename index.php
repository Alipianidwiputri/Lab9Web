<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Routing sederhana
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Mapping halaman
$pages = [
    'dashboard' => 'views/dashboard.php',
    'barang/list' => 'modules/barang/list.php',
    'barang/add' => 'modules/barang/add.php',
    'auth/login' => 'modules/auth/login.php',
    'auth/logout' => 'modules/auth/logout.php'
];

// Cek autentikasi untuk halaman yang membutuhkan login
$protected_pages = ['dashboard', 'barang/list', 'barang/add'];
if (in_array($page, $protected_pages) && !isset($_SESSION['user'])) {
    header("Location: index.php?page=auth/login");
    exit();
}

// Cek apakah halaman ada
if (array_key_exists($page, $pages)) {
    // Include header untuk semua halaman kecuali login
    if ($page != 'auth/login') {
        require_once('views/header.php');
    }
    
    // Include konten halaman
    require_once($pages[$page]);
    
    // Include footer untuk semua halaman kecuali login
    if ($page != 'auth/login') {
        require_once('views/footer.php');
    }
} else {
    // Halaman tidak ditemukan
    http_response_code(404);
    echo "Halaman tidak ditemukan";
}
?>