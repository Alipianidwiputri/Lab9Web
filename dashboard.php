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