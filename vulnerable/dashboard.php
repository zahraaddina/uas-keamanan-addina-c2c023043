<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: vulnerable/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard | CampusSecure Lab</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header>
    <h1>CampusSecure Lab</h1>
    <p>Dashboard Praktikum Keamanan Web</p>
</header>

<nav>
    <a href="comment.php">Diskusi</a>
    <a href="file.php">Materi</a>
    <a href="login.php">Logout</a>
</nav>

<div class="container">

    <div class="card">
        <h2>Selamat Datang 👋</h2>
        <p>
            Website ini digunakan untuk simulasi dan pengujian keamanan aplikasi web
            dalam konteks praktikum <b>Keamanan Data dan Informasi</b>.
        </p>
    </div>

    <div class="card">
        <h3>Modul Praktikum</h3>
        <ul>
            <li>Brute Force Login</li>
            <li>Cross-Site Scripting (XSS)</li>
            <li>Local File Inclusion (LFI)</li>
        </ul>
    </div>

</div>

<footer>
    CampusSecure Lab – Universitas
</footer>

</body>
</html>
