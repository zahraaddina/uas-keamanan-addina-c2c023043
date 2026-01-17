<?php
session_start();

if (!isset($_SESSION['loggedin'])) {
    header("Location: login_safe.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Secure | CampusSecure Lab</title>
    <link rel="stylesheet" href="../vulnerable/assets/style.css">
</head>
<body>

<header>
    <h1>CampusSecure Lab</h1>
    <p>Dashboard Praktikum Keamanan Web (Versi Aman)</p>
</header>

<nav>
    <a href="comment_safe.php">Diskusi Aman</a>
    <a href="file_safe.php">Materi Aman</a>
    <a href="../logout.php">Logout</a>
</nav>

<div class="container">

    <div class="card">
        <h2>Selamat Datang 👋</h2>
        <p>
            Anda sedang berada di <b>Dashboard Versi Aman</b> dari aplikasi CampusSecure Lab.
            Versi ini telah menerapkan berbagai kontrol keamanan untuk mencegah eksploitasi
            kerentanan pada aplikasi web.
        </p>
    </div>

    <div class="card">
        <h3>Modul Praktikum (Secure)</h3>
        <ul>
            <li>Login Aman (Hashing & Rate Limiting)</li>
            <li>Diskusi Aman (CSRF & XSS Protection)</li>
            <li>File Viewer Aman (Whitelist & Validasi)</li>
        </ul>
    </div>

</div>

<footer>
    CampusSecure Lab – Secure Environment
</footer>

</body>
</html>
