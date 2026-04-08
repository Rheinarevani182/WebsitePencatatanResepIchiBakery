<?php
session_start();
include 'config.php';

// proteksi admin
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// cek id
if (!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id = intval($_GET['id']);

// ambil data dulu (buat hapus foto)
$data = $conn->query("SELECT foto FROM recipes WHERE id=$id")->fetch_assoc();

if ($data) {

    // hapus file foto kalau ada
    if (!empty($data['foto']) && file_exists('uploads/'.$data['foto'])) {
        unlink('uploads/'.$data['foto']);
    }

    // hapus dari database
    $conn->query("DELETE FROM recipes WHERE id=$id");
}

// kembali ke index
header("Location: index.php");
exit;