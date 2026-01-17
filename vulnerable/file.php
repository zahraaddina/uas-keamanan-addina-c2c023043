<!DOCTYPE html>
<html>
<head>
    <title>Materi | CampusSecure Lab</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header>
    <h1>Materi Praktikum</h1>
</header>

<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="comment.php">Diskusi</a>
</nav>

<div class="container">

    <div class="card">
        <h2>Daftar Materi</h2>
        <ul>
            <li><a href="file.php?page=materi1.php">Pengantar Keamanan Web</a></li>
            <li><a href="file.php?page=materi2.php">XSS & LFI</a></li>
        </ul>
    </div>

    <div class="card">
        <?php
        if (isset($_GET['page'])) {
            include($_GET['page']);
        } else {
            echo "<p>Pilih materi untuk ditampilkan.</p>";
        }
        ?>
    </div>

</div>

<footer>
    Materi Praktikum
</footer>

</body>
</html>
