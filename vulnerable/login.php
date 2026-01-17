<?php
session_start();
include '../config.php';

$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,
        "SELECT * FROM users WHERE username='$username' AND password='$password'"
    );

    if (mysqli_num_rows($query) > 0) {
        $_SESSION['loggedin'] = true;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Login gagal. Username atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login | CampusSecure Lab</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header>
    <h1>CampusSecure Lab</h1>
    <p>Portal Praktikum Keamanan Data & Informasi</p>
</header>

<div class="container">
    <div class="card">
        <h2>Login Mahasiswa / Admin</h2>
        <p>Silakan login untuk mengakses dashboard praktikum keamanan web.</p>

        <?php if ($error): ?>
            <p style="color:red"><?= $error ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" placeholder="masukkan username anda...">

            <label>Password</label>
            <input type="password" name="password" placeholder="masukkan password anda...">

            <br><br>
            <button name="login">Login</button>
        </form>
    </div>
</div>

<footer>
    Praktikum Keamanan Data & Informasi © 2026
</footer>

</body>
</html>
