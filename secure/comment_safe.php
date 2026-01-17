<?php
session_start();
include '../config.php';

if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit();
}

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (isset($_POST['submit'])) {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf'])) {
        die("CSRF token tidak valid");
    }

    $user = trim($_POST['user']);
    $comment = trim($_POST['comment']);

    if ($user !== "" && $comment !== "") {
        $stmt = $conn->prepare(
            "INSERT INTO comments_safe (username, comment) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $user, $comment);
        $stmt->execute();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Diskusi | CampusSecure Lab</title>
    <link rel="stylesheet" href="../vulnerable/assets/style.css">
</head>
<body>

<header>
    <h1>Forum Diskusi Praktikum</h1>
</header>

<nav>
    <a href="../dashboard.php">Dashboard</a>
    <a href="file.php">Materi</a>
</nav>

<div class="container">

<div class="card">
    <h2>Tulis Komentar</h2>

    <form method="POST">
        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf_token'] ?>">
        <input type="text" name="user" placeholder="Nama Anda">
        <textarea name="comment"></textarea>
        <br><br>
        <button name="submit">Kirim</button>
    </form>
</div>

<div class="card">
    <h3>Daftar Komentar</h3>
    <?php
    $result = $conn->query(
        "SELECT * FROM comments_safe ORDER BY id DESC"
    );
    while ($row = $result->fetch_assoc()) {
        echo "<p><b>" . htmlspecialchars($row['username']) . ":</b><br>"
           . htmlspecialchars($row['comment']) . "</p><hr>";
    }
    ?>
</div>

</div>

<footer>
    Diskusi Keamanan Web
</footer>

</body>
</html>
