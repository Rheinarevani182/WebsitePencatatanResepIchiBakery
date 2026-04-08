<?php 
session_start();
include 'config.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>🔐 Login</h1>
    <a href="index.php" class="btn">⬅ Kembali</a>
</header>

<div class="form-container">

<form method="POST" class="form-box">

    <label>Username</label>
    <input type="text" name="username" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit" name="login" class="btn-submit">Login</button>

</form>

<?php
if (isset($_POST['login'])) {

    $user = $_POST['username'];
    $pass = md5($_POST['password']);

    $query = $conn->query("SELECT * FROM users WHERE username='$user' AND password='$pass'");

    if ($query && $query->num_rows > 0) {
        $data = $query->fetch_assoc();

        $_SESSION['login'] = true;
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];

        header("Location: index.php");
        exit;
    } else {
        echo "<p class='error'>❌ Username / Password salah</p>";
    }
}
?>

</div>

</body>
</html>