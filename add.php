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