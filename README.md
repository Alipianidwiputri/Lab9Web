**Nama : Alipiani Dwi Putri**

**NIM : 312410691**

**Kelas : TI 24 A2**

**Mata Kuliah : Pemrograman Web 1**

# Lab9Web

# Langkah - langkah Praktikum 9



# Pertanyaan & Tugas

**Implementasikan konsep modularisasi pada kode program praktikum 8 tentang database, 
sehingga setiap halamannya memiliki template tampilan yang sama. Dan terapkan 
penggunaan Routing agar project menjadi lebih modular. 
Gunakan struktur direktory seperti berikut:**





<img width="846" height="576" alt="image" src="https://github.com/user-attachments/assets/20b6eaa5-0864-4f67-8f94-d4b27d28ae16" />





# Penyelesaian

# LAPORAN PRAKTIKUM 9: PHP MODULAR

**Sistem Manajemen Barang**

**1. HALAMAN LOGIN (Pink Theme)**

Fitur:
- Tema Pink yang aesthetic dengan gradient background
- Form login dengan validasi
- Username: alipiani
- Password: alipiani
- Animasi slide-in untuk efek modern

  Code modules/auth/login.php
```
<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user'])) {
    header("Location: index.php?page=dashboard");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Validasi login sederhana
    if ($username == 'alipiani' && $password == 'alipiani') {
        $_SESSION['user'] = $username;
        header("Location: index.php?page=dashboard");
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Manajemen Barang</title>
    <style>
        /* ===== PINK LOGIN THEME ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ffafbd 0%, #ffc3a0 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 1rem;
        }
        
        .login-container {
            width: 100%;
            max-width: 400px;
        }
        
        .login-form {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(233, 30, 99, 0.2);
            border: 2px solid #f8bbd9;
        }
        
        .login-form h2 {
            color: #d63384;
            text-align: center;
            margin-bottom: 2rem;
            font-size: 2rem;
            font-weight: 300;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #d63384;
            font-weight: 600;
        }
        
        .form-group input {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid #f8bbd9;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #e91e63;
            box-shadow: 0 0 0 3px rgba(233, 30, 99, 0.1);
            transform: translateY(-1px);
        }
        
        .login-btn {
            width: 100%;
            background: linear-gradient(135deg, #e91e63 0%, #d63384 100%);
            color: white;
            padding: 1rem;
            border: none;
            border-radius: 25px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-top: 1rem;
        }
        
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
            background: linear-gradient(135deg, #c2185b 0%, #ad1457 100%);
        }
        
        .error {
            background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%);
            color: white;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        
        .login-footer {
            text-align: center;
            margin-top: 1.5rem;
            color: #666;
            font-size: 0.9rem;
        }
        
        .login-footer strong {
            color: #e91e63;
        }
        
        /* Animation */
        .slide-in {
            animation: slideIn 0.5s ease-out;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-form slide-in">
            <h2>Login Sistem</h2>
            
            <?php if (isset($error)): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" class="form">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required 
                           placeholder="Masukkan username">
                </div>
                
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required 
                           placeholder="Masukkan password">
                </div>
                
                <button type="submit" class="login-btn">Login</button>
            </form>
            
            <div class="login-footer">
                <p>Gunakan: username <strong>alipiani</strong> / password <strong>alipiani</strong></p>
            </div>
        </div>
    </div>
</body>
</html>
```


Output




<img width="1917" height="956" alt="Screenshot 2025-11-24 212642" src="https://github.com/user-attachments/assets/d181ed39-17de-47f0-8369-9e44ea399a5a" />






  **2. DASHBOARD (Halaman Utama)**
  
Fitur:

- Statistik sistem dalam card yang informatif
- Navigasi ke semua fitur
- Total Barang, Kategori, dan Stok
- Design responsive dengan grid layout

  Kode views/dashboard.php
```
<?php 
// Hitung total barang untuk dashboard
require_once('config/database.php');
$query = "SELECT COUNT(*) as total FROM data_barang";
$result = mysqli_query($conn, $query);

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $totalBarang = $row['total'];
} else {
    $totalBarang = 0;
}
?>

<?php require('views/header.php'); ?>

<div class="content">
    <h2>Dashboard</h2>
    <p>Selamat datang di sistem manajemen barang.</p>
    
    <div class="stats">
        <div class="stat-card">
            <h3>Total Barang</h3>
            <p><?php echo $totalBarang; ?></p>
        </div>
        
        <div class="stat-card">
            <h3>Total Kategori</h3>
            <p><?php 
                $queryKategori = "SELECT COUNT(DISTINCT kategori) as total FROM data_barang";
                $resultKategori = mysqli_query($conn, $queryKategori);
                $rowKategori = mysqli_fetch_assoc($resultKategori);
                echo $rowKategori['total'];
            ?></p>
        </div>
        
        <div class="stat-card">
            <h3>Total Stok</h3>
            <p><?php 
                $queryStok = "SELECT SUM(stok) as total FROM data_barang";
                $resultStok = mysqli_query($conn, $queryStok);
                $rowStok = mysqli_fetch_assoc($resultStok);
                echo $rowStok['total'];
            ?></p>
        </div>
    </div>
</div>

<?php require('views/footer.php'); ?>
```

Output




<img width="1919" height="941" alt="Screenshot 2025-11-24 212714" src="https://github.com/user-attachments/assets/5124cbed-cebc-42f7-92d8-e308ec054743" />







**3. DATA BARANG (Tabel Management)**

Fitur:

- Tabel data barang dari database
- Kolom: ID, Kategori, Nama, Gambar, Harga, Stok
- Aksi: Edit dan Hapus
- Tombol "Tambah Barang" untuk navigasi

Kode modules/barang/list.php
```
<?php
require_once(__DIR__ . '/../../config/database.php');

$query = "SELECT * FROM data_barang";
$result = mysqli_query($conn, $query);

if (!$result) {
    echo "<div class='error'>Tabel data_barang tidak ditemukan atau kosong</div>";
    exit;
}
?>

<div class="content">
    <h2>Data Barang</h2>
    <a href="index.php?page=barang/add" class="btn">Tambah Barang</a>
    
    <?php if (mysqli_num_rows($result) > 0): ?>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Kategori</th>
                <th>Nama Barang</th>
                <th>Gambar</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['id_barang']; ?></td>
                <td><?php echo $row['kategori']; ?></td>
                <td><?php echo $row['nama']; ?></td>
                <td>
                    <?php if (!empty($row['gambar'])): ?>
                        <img src="../images/<?php echo $row['gambar']; ?>" alt="<?php echo $row['nama']; ?>" width="50" height="50">
                    <?php else: ?>
                        No Image
                    <?php endif; ?>
                </td>
                <td>Rp <?php echo number_format($row['harga_beli'], 0, ',', '.'); ?></td>
                <td>Rp <?php echo number_format($row['harga_jual'], 0, ',', '.'); ?></td>
                <td><?php echo $row['stok']; ?></td>
                <td>
                    <a href="index.php?page=barang/edit&id=<?php echo $row['id_barang']; ?>" class="btn-edit">Edit</a>
                    <a href="index.php?page=barang/delete&id=<?php echo $row['id_barang']; ?>" class="btn-delete">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>Tidak ada data barang.</p>
    <?php endif; ?>
</div>
```

Output




<img width="1919" height="952" alt="Screenshot 2025-11-24 212744" src="https://github.com/user-attachments/assets/50215adf-76ce-43ca-a450-96f7c364cae2" />








**4. TAMBAH BARANG (Form Input)**

Fitur:

- Form input data barang lengkap
- Field: Kategori, Nama, Gambar, Harga Beli, Harga Jual, Stok
- Upload gambar support
- Validasi form dan error handling

Kode modules/barang/add.php
```
<?php
require_once(__DIR__ . '/../../config/database.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga_beli = mysqli_real_escape_string($conn, $_POST['harga_beli']);
    $harga_jual = mysqli_real_escape_string($conn, $_POST['harga_jual']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);
    
    // Handle file upload
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $gambar_name = $_FILES['gambar']['name'];
        $gambar_tmp = $_FILES['gambar']['tmp_name'];
        $gambar = $gambar_name;
        
        // Move uploaded file
        move_uploaded_file($gambar_tmp, __DIR__ . '/../../images/' . $gambar);
    }
    
    $query = "INSERT INTO data_barang (kategori, nama, gambar, harga_beli, harga_jual, stok) 
              VALUES ('$kategori', '$nama', '$gambar', '$harga_beli', '$harga_jual', '$stok')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?page=barang/list&success=1");
        exit();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<div class="content">
    <h2>Tambah Barang</h2>
    
    <?php if (isset($error)): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" class="form" enctype="multipart/form-data">
        <div class="form-group">
            <label for="kategori">Kategori:</label>
            <input type="text" id="kategori" name="kategori" required>
        </div>
        
        <div class="form-group">
            <label for="nama">Nama Barang:</label>
            <input type="text" id="nama" name="nama" required>
        </div>
        
        <div class="form-group">
            <label for="gambar">Gambar:</label>
            <input type="file" id="gambar" name="gambar">
        </div>
        
        <div class="form-group">
            <label for="harga_beli">Harga Beli:</label>
            <input type="number" id="harga_beli" name="harga_beli" required>
        </div>
        
        <div class="form-group">
            <label for="harga_jual">Harga Jual:</label>
            <input type="number" id="harga_jual" name="harga_jual" required>
        </div>
        
        <div class="form-group">
            <label for="stok">Stok:</label>
            <input type="number" id="stok" name="stok" required>
        </div>
        
        <button type="submit" class="btn">Simpan</button>
        <a href="index.php?page=barang/list" class="btn-cancel">Batal</a>
    </form>
</div>
```

Output




<img width="612" height="644" alt="Screenshot 2025-11-24 212904" src="https://github.com/user-attachments/assets/4e2c2ac3-57fe-4e14-8bc4-4bd60683df2b" />







**5. LOGOUT (Konfirmasi)**

Fitur:

- Konfirmasi logout sebelum keluar sistem
- Pilihan: Ya, Logout atau Batal
- Design konsisten dengan tema pink

Kode modules/auth/logout.php
```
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
```

Output




<img width="1916" height="950" alt="Screenshot 2025-11-24 213223" src="https://github.com/user-attachments/assets/a20ce2c0-b2bc-4398-9938-2a624f9e073b" />







