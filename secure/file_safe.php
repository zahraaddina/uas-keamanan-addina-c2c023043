<?php
$allowed_pages = [
    'materi1' => '../vulnerable/materi1.php',
    'materi2' => '../vulnerable/materi2.php'
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Materi | CampusSecure Lab</title>
    <link rel="stylesheet" href="../vulnerable/assets/style.css">
</head>
<body>

<header>
    <h1>Materi Praktikum</h1>
</header>

<nav>
    <a href="../dashboard.php">Dashboard</a>
    <a href="comment.php">Diskusi</a>
</nav>

<div class="container">

<div class="card">
    <h2>Daftar Materi</h2>
    <ul>
        <li><a href="file_safe.php?page=materi1">Pengantar Keamanan Web</a></li>
        <li><a href="file_safe.php?page=materi2">XSS & LFI</a></li>
    </ul>
</div>

<div class="card">
<?php
if (isset($_GET['page']) && isset($allowed_pages[$_GET['page']])) {
    include $allowed_pages[$_GET['page']];
} else {
    echo "<p>Pilih materi yang tersedia.</p>";
}
?>
</div>

</div>

<footer>
    Materi Praktikum
</footer>

</body>
</html>
