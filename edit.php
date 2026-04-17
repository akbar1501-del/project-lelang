<?php include 'koneksi.php'; 
// Update / Edit PHP
// Nama: Ketrin

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM barang_lelang WHERE id=$id")->fetch_assoc();

if (isset($_POST['update'])) {
    $nama = $_POST['nama_barang'];
    $kasus = $_POST['asal_kasus'];
    $harga = $_POST['harga_awal'];
    $status = $_POST['status'];

    $conn->query("UPDATE barang_lelang SET 
        nama_barang='$nama',
        asal_kasus='$kasus',
        harga_awal='$harga',
        status='$status'
        WHERE id=$id");

    header("Location: index.php");
}
?>

<h2>Edit Barang</h2>

<form method="POST">
    Nama Barang:<br>
    <input type="text" name="nama_barang" value="<?= $data['nama_barang']; ?>"><br><br>

    Asal Kasus:<br>
    <input type="text" name="asal_kasus" value="<?= $data['asal_kasus']; ?>"><br><br>

    Harga Awal:<br>
    <input type="number" name="harga_awal" value="<?= $data['harga_awal']; ?>"><br><br>

    Status:<br>
    <select name="status">
        <option <?= $data['status']=='Tersedia'?'selected':''; ?>>Tersedia</option>
        <option <?= $data['status']=='Terjual'?'selected':''; ?>>Terjual</option>
    </select><br><br>

    <button name="update">Update</button>
</form>