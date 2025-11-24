<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Jika tombol logout ditekan
if (isset($_POST['confirm_logout'])) {
    session_destroy();
    header("Location: index.php?page=auth/login");
    exit();
}

// Jika batal logout
if (isset($_POST['cancel_logout'])) {
    header("Location: index.php?page=dashboard");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - Sistem Manajemen Barang</title>
    <link href="../assets/css/style.css" rel="stylesheet" type="text/css">
</head>
<body>
    <div class="login-container">
        <div class="logout-box slide-in">
            <h2>Konfirmasi Logout</h2>
            <p>Apakah Anda yakin ingin keluar dari sistem?</p>
            
            <form method="POST" class="logout-actions">
                <button type="submit" name="confirm_logout" class="btn-logout">
                    Ya, Logout
                </button>
                <button type="submit" name="cancel_logout" class="btn-cancel-logout">
                    Batal
                </button>
            </form>
        </div>
    </div>
</body>
</html>