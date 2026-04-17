<?php
// Delete PHP
// Nama: Farid
include 'koneksi.php';

$id = $_GET['id'];

$conn->query("DELETE FROM barang_lelang WHERE id=$id");

header("Location: index.php");
?>