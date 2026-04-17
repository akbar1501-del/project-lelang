<?php include 'koneksi.php'; ?>
// Read PHP
// Nama: Akbar Ali Sonjaya

<!DOCTYPE html>
<html>
<head>
    <title>Lelang Barang Korupsi</title>
</head>
<body>

<h2>Data Lelang Barang</h2>
<a href="tambah.php">+ Tambah Barang</a>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Nama Barang</th>
    <th>Asal Kasus</th>
    <th>Harga Awal</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php
$data = $conn->query("SELECT * FROM barang_lelang");

while ($row = $data->fetch_assoc()) {
?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['nama_barang']; ?></td>
    <td><?= $row['asal_kasus']; ?></td>
    <td>Rp <?= number_format($row['harga_awal']); ?></td>
    <td><?= $row['status']; ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> |
        <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>