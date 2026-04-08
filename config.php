<?php
$conn = new mysqli("localhost", "root", "", "resep_roti");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
