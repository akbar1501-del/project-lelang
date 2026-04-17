<?php
// Koneksi PHP
// Nama: Zikra
$conn = new mysqli("localhost", "root", "", "lelang_db");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>