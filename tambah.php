<?php 
session_start();
include 'config.php';

// proteksi admin
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$message = "";

// ================= PROSES SIMPAN =================
if (isset($_POST['simpan'])) {

    $nama     = $conn->real_escape_string($_POST['nama_roti']);
    $bahan    = $conn->real_escape_string($_POST['bahan']);
    $langkah  = $conn->real_escape_string($_POST['langkah']);
    $catatan  = $conn->real_escape_string($_POST['catatan']);

    // upload foto
    $namaFile = $_FILES['foto']['name'];
    $tmpFile  = $_FILES['foto']['tmp_name'];
    $size     = $_FILES['foto']['size'];
    $error    = $_FILES['foto']['error'];

    if ($error === 4) {
        $message = "<div class='error'>❌ Pilih gambar dulu!</div>";
    } else {

        $extValid = ['jpg','jpeg','png'];
        $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

        if (!in_array($ext, $extValid)) {
            $message = "<div class='error'>❌ Format harus JPG/JPEG/PNG</div>";
        } elseif ($size > 2000000) {
            $message = "<div class='error'>❌ Ukuran max 2MB</div>";
        } else {

            // nama unik file
            $namaBaru = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "_", $namaFile);

            // buat folder jika belum ada
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }

            move_uploaded_file($tmpFile, 'uploads/' . $namaBaru);

            // simpan ke database
            $sql = "INSERT INTO recipes (nama_roti, bahan, langkah, catatan, foto)
                    VALUES ('$nama', '$bahan', '$langkah', '$catatan', '$namaBaru')";

            if ($conn->query($sql)) {
                $message = "<div class='success'>✨ Resep berhasil ditambahkan! <a href='index.php'>Lihat</a></div>";
            } else {
                $message = "<div class='error'>❌ Gagal: ".$conn->error."</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Resep</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>➕ Tambah Resep</h1>
    <a href="index.php" class="btn">⬅ Kembali</a>
</header>

<!-- NOTIFIKASI -->
<?php echo $message; ?>

<div class="form-container">

<form method="POST" class="form-box" enctype="multipart/form-data">

    <label>Nama Roti</label>
    <input type="text" name="nama_roti" required>

    <label>Foto Roti</label>
    <input type="file" name="foto" accept="image/*" required>

    <label>Bahan</label>
    <textarea name="bahan" rows="5" required></textarea>

    <label>Langkah</label>
    <textarea name="langkah" rows="5" required></textarea>

    <label>Catatan</label>
    <textarea name="catatan" rows="3"></textarea>

    <button type="submit" name="simpan" class="btn-submit">Simpan Resep</button>

</form>

</div>

</body>
</html>