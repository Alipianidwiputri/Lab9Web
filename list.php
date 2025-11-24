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