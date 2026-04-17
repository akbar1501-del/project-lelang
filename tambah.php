<?php include 'koneksi.php'; ?>
// tambah PHP
// Nama: Fadhil

<?php
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_barang'];
    $kasus = $_POST['asal_kasus'];
    $harga = $_POST['harga_awal'];

    $conn->query("INSERT INTO barang_lelang (nama_barang, asal_kasus, harga_awal) 
                  VALUES ('$nama', '$kasus', '$harga')");

    header("Location: index.php");
}
?>

<h2>Tambah Barang</h2>

<form method="POST">
    Nama Barang: <br>
    <input type="text" name="nama_barang" required><br><br>

    Asal Kasus: <br>
    <input type="text" name="asal_kasus" required><br><br>

    Harga Awal: <br>
    <input type="number" name="harga_awal" required><br><br>

    <button name="simpan">Simpan</button>
</form>