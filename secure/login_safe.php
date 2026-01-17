<?php
session_start();
include '../config.php';

$error = "";

// Konfigurasi rate limiting
$max_attempt = 5;
$lock_time = 120; // 2 menit

// Inisialisasi session
if (!isset($_SESSION['login_attempt'])) {
    $_SESSION['login_attempt'] = 0;
}

// Cek apakah sedang dalam masa lock
if (isset($_SESSION['lock_until']) && time() < $_SESSION['lock_until']) {
    $remaining = $_SESSION['lock_until'] - time();
    $error = "Terlalu banyak percobaan login. Coba lagi dalam $remaining detik.";
} else {
    // Jika waktu lock habis, reset
    unset($_SESSION['lock_until']);
}

// Proses login
if (isset($_POST['login']) && !isset($_SESSION['lock_until'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($username !== "" && $password !== "") {

        $stmt = $conn->prepare(
            "SELECT password_hash FROM users_safe WHERE username = ?"
        );
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($hash);
            $stmt->fetch();

            if (password_verify($password, $hash)) {
                // Login sukses
                $_SESSION['loggedin'] = true;
                $_SESSION['login_attempt'] = 0;
                unset($_SESSION['lock_until']);

                header("Location: dashboard.php");
                exit();
            }
        }

        // Jika gagal
        $_SESSION['login_attempt']++;

        if ($_SESSION['login_attempt'] >= $max_attempt) {
            $_SESSION['lock_until'] = time() + $lock_time;
            $_SESSION['login_attempt'] = 0;
            $error = "Terlalu banyak percobaan login. Akun dikunci sementara.";
        } else {
            $error = "Login gagal. Username atau password salah.";
        }
    } else {
        $error = "Username dan password wajib diisi.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login | CampusSecure Lab</title>
    <link rel="stylesheet" href="../vulnerable/assets/style.css">
</head>
<body>

<header>
    <h1>CampusSecure Lab</h1>
    <p>Portal Praktikum Keamanan Data & Informasi</p>
</header>

<div class="container">
    <div class="card">
        <h2>Login Mahasiswa / Admin</h2>

        <?php if ($error): ?>
            <p style="color:red"><?= $error ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>Username</label>
            <input type="text" name="username">

            <label>Password</label>
            <input type="password" name="password">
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
