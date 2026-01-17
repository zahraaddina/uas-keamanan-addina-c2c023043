<?php
session_start();
include '../config.php';

$error = "";
$success = "";

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($username === "" || $password === "") {
        $error = "Username dan password wajib diisi.";
    } else {
        // cek username sudah ada
        $check = $conn->prepare(
            "SELECT id FROM users_safe WHERE username = ?"
        );
        $check->bind_param("s", $username);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Username sudah terdaftar.";
        } else {
            // hash password
            $hash = password_hash($password, PASSWORD_BCRYPT);

            $stmt = $conn->prepare(
                "INSERT INTO users_safe (username, password_hash)
                 VALUES (?, ?)"
            );
            $stmt->bind_param("ss", $username, $hash);
            $stmt->execute();

            // redirect ke login aman
            header("Location: login.php?register=success");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registrasi | CampusSecure Lab</title>
    <link rel="stylesheet" href="../vulnerable/assets/style.css">
</head>
<body>

<header>
    <h1>CampusSecure Lab</h1>
    <p>Registrasi Akun Aman</p>
</header>

<div class="container">
    <div class="card">
        <h2>Registrasi Pengguna</h2>
        <p>Buat akun untuk mengakses portal praktikum versi aman.</p>

        <?php if ($error): ?>
            <p style="color:red"><?= $error ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>Username</label>
            <input type="text" name="username">

            <label>Password</label>
            <input type="password" name="password">

            <br><br>
            <button name="register">Daftar</button>
        </form>

        <p style="margin-top:15px">
            Sudah punya akun? <a href="login_safe.php">Login</a>
        </p>
    </div>
</div>

<footer>
    Praktikum Keamanan Data & Informasi © 2026
</footer>

</body>
</html>
