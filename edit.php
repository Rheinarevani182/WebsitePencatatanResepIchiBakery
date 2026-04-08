<?php 
session_start();
include 'config.php';

// proteksi admin
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// ambil data
if (!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id = intval($_GET['id']);
$data = $conn->query("SELECT * FROM recipes WHERE id=$id")->fetch_assoc();

if (!$data) {
    die("Data tidak ditemukan");
}

$message = "";

// ================= UPDATE =================
if (isset($_POST['update'])) {

    $nama     = $conn->real_escape_string($_POST['nama_roti']);
    $bahan    = $conn->real_escape_string($_POST['bahan']);
    $langkah  = $conn->real_escape_string($_POST['langkah']);
    $catatan  = $conn->real_escape_string($_POST['catatan']);

    $fotoLama = $data['foto'];
    $namaBaru = $fotoLama;

    // kalau upload foto baru
    if ($_FILES['foto']['error'] !== 4) {

        $fileName = $_FILES['foto']['name'];
        $tmp      = $_FILES['foto']['tmp_name'];
        $size     = $_FILES['foto']['size'];

        $extValid = ['jpg','jpeg','png'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($ext, $extValid)) {
            $message = "<p class='error'>❌ Format harus JPG/JPEG/PNG</p>";
        } elseif ($size > 2000000) {
            $message = "<p class='error'>❌ Max 2MB</p>";
        } else {

            $namaBaru = time().'_'.$fileName;

            move_uploaded_file($tmp, 'uploads/'.$namaBaru);

            // hapus foto lama
            if ($fotoLama && file_exists('uploads/'.$fotoLama)) {
                unlink('uploads/'.$fotoLama);
            }
        }
    }

    // update DB
    $sql = "UPDATE recipes SET 
            nama_roti='$nama',
            bahan='$bahan',
            langkah='$langkah',
            catatan='$catatan',
            foto='$namaBaru'
            WHERE id=$id";

    if ($conn->query($sql)) {
        $message = "<p class='success'>✅ Berhasil diupdate!</p>";
    } else {
        $message = "<p class='error'>❌ Gagal: ".$conn->error."</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Resep</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>✏️ Edit Resep</h1>
    <a href="index.php" class="btn">⬅ Kembali</a>
</header>

<div class="form-container">

<form method="POST" class="form-box" enctype="multipart/form-data">

    <label>Nama Roti</label>
    <input type="text" name="nama_roti" value="<?= htmlspecialchars($data['nama_roti']); ?>" required>

    <label>Foto Sekarang</label><br>
    <?php if ($data['foto']): ?>
        <img src="uploads/<?= $data['foto']; ?>" width="100%" style="margin-bottom:10px;">
    <?php endif; ?>

    <label>Ganti Foto (opsional)</label>
    <input type="file" name="foto" accept="image/*">

    <label>Bahan</label>
    <textarea name="bahan" rows="5"><?= htmlspecialchars($data['bahan']); ?></textarea>

    <label>Langkah</label>
    <textarea name="langkah" rows="5"><?= htmlspecialchars($data['langkah']); ?></textarea>

    <label>Catatan</label>
    <textarea name="catatan" rows="3"><?= htmlspecialchars($data['catatan']); ?></textarea>

    <button type="submit" name="update" class="btn-submit">Update Resep</button>

</form>

<?= $message; ?>

</div>

</body>
</html>