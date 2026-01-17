<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit();
}
include '../config.php';

if (isset($_POST['submit'])) {
    $user = mysqli_real_escape_string($conn, $_POST['user']);
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);

    mysqli_query($conn,
        "INSERT INTO comments (username, comment)
         VALUES ('$user', '$comment')"
    );
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Diskusi | CampusSecure Lab</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header>
    <h1>Forum Diskusi Praktikum</h1>
</header>

<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="file.php">Materi</a>
</nav>

<div class="container">

    <div class="card">
        <h2>Tulis Komentar</h2>
        <p>Diskusikan materi keamanan web di bawah ini.</p>

        <form method="POST">
            <input type="text" name="user" placeholder="Nama Anda">
            <textarea name="comment" placeholder="Tulis komentar..."></textarea>
            <br><br>
            <button name="submit">Kirim</button>
        </form>
    </div>

    <div class="card">
        <h3>Daftar Komentar</h3>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM comments ORDER BY id DESC");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<p><b>{$row['username']}:</b><br>{$row['comment']}</p><hr>";
        }
        ?>
    </div>

</div>

<footer>
    Diskusi Keamanan Web
</footer>

</body>
</html>
