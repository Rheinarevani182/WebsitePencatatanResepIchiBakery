<?php include 'config.php'; ?>

<?php
if (!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id = intval($_GET['id']);

$query = $conn->query("SELECT * FROM recipes WHERE id=$id");

if (!$query || $query->num_rows == 0) {
    die("Resep tidak ditemukan");
}

$data = $query->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($data['nama_roti']); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1><?= htmlspecialchars($data['nama_roti']); ?></h1>
    <a href="index.php" class="btn">⬅ Kembali</a>
</header>

<!-- GAMBAR -->
<?php if (!empty($data['foto'])): ?>
    <div class="detail-image">
        <img src="uploads/<?= htmlspecialchars($data['foto']); ?>" alt="Foto Roti">
    </div>
<?php endif; ?>

<div class="detail-container">

<div class="detail-card">
    <h3>🧾 Bahan</h3>
    <p><?= nl2br(htmlspecialchars($data['bahan'])); ?></p>
</div>

<div class="detail-card">
    <h3>👨‍🍳 Langkah</h3>
    <p><?= nl2br(htmlspecialchars($data['langkah'])); ?></p>
</div>

<div class="detail-card catatan">
    <h3>📌 Catatan Owner</h3>
    <p><?= nl2br(htmlspecialchars($data['catatan'])); ?></p>
</div>

</div>

</body>
</html>