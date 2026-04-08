<?php 
session_start();
include 'config.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku Resep Roti</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>🍞 Buku Resep Roti</h1>

    <div class="header-right">
        <?php if (isset($_SESSION['login'])): ?>
            <span>Halo, <?= htmlspecialchars($_SESSION['username']); ?></span>

            <?php if ($_SESSION['role'] == 'admin'): ?>
                <a href="tambah.php" class="btn">+ Tambah Resep</a>
            <?php endif; ?>

            <a href="logout.php" class="btn">Logout</a>

        <?php else: ?>
            <a href="login.php" class="btn">Login</a>
        <?php endif; ?>
    </div>
</header>

<div class="container">

<?php
$result = $conn->query("SELECT * FROM recipes ORDER BY id DESC");

if ($result && $result->num_rows > 0):
    while($row = $result->fetch_assoc()):
?>

<div class="card">

    <!-- FOTO -->
    <?php if (!empty($row['foto'])): ?>
        <img src="uploads/<?= htmlspecialchars($row['foto']); ?>" alt="Foto Roti">
    <?php endif; ?>

    <!-- NAMA -->
    <h2><?= htmlspecialchars($row['nama_roti']); ?></h2>

    <!-- BUTTON -->
    <div style="display:flex; gap:8px; flex-wrap:wrap;">

        <a href="detail.php?id=<?= $row['id']; ?>" class="detail-btn">
             Lihat
        </a>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
            <a href="edit.php?id=<?= $row['id']; ?>" class="detail-btn" style="background:#f59e0b;">
                Edit
            </a>
                    <a href="hapus.php?id=<?= $row['id']; ?>" 
           class="detail-btn" 
           style="background:#ef4444;"
           onclick="return confirm('Yakin mau hapus resep ini?')">
            🗑️ Hapus
        </a>
        <?php endif; ?>

    </div>

</div>

<?php
    endwhile;
else:
?>
<p class="kosong">Belum ada resep 😢</p>
<?php endif; ?>

</div>

</body>
</html>