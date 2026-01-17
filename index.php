<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CampusSecure Lab | Praktikum Keamanan Web</title>

    <!-- Pakai font & warna yang sama -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            background: #f4f6f8;
            color: #333;
        }

        header {
            background: #1e293b;
            color: white;
            padding: 40px 20px;
            text-align: center;
        }

        header h1 {
            margin-bottom: 10px;
        }

        header p {
            max-width: 700px;
            margin: auto;
            color: #cbd5e1;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
        }

        .intro {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            border-top: 6px solid;
        }

        .card h2 {
            margin-top: 0;
        }

        .vuln {
            border-color: #dc2626;
        }

        .secure {
            border-color: #16a34a;
        }

        .card ul {
            padding-left: 18px;
        }

        .card a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            background: #2563eb;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            font-weight: 500;
        }

        .card a:hover {
            background: #1d4ed8;
        }

        .secure a {
            background: #16a34a;
        }

        .secure a:hover {
            background: #15803d;
        }

        footer {
            text-align: center;
            padding: 20px;
            background: #1e293b;
            color: #cbd5e1;
            margin-top: 50px;
        }
    </style>
</head>
<body>

<header>
    <h1>CampusSecure Lab</h1>
    <p>
        Laboratorium simulasi dan praktikum <b>Keamanan Data & Informasi</b>
        untuk memahami perbedaan aplikasi web <b>rentan</b> dan <b>aman</b>.
    </p>
</header>

<div class="container">

    <div class="intro">
        <h2>Tujuan Praktikum</h2>
        <p>
            Website ini dibuat sebagai media pembelajaran untuk memahami bagaimana
            kerentanan keamanan web terjadi akibat kesalahan desain, serta bagaimana
            mitigasi yang tepat dapat mencegah eksploitasi.
        </p>
        <p>
            Mahasiswa dapat mencoba langsung serangan secara <b>terkontrol</b> pada versi rentan,
            lalu membandingkannya dengan versi aman.
        </p>
    </div>

    <div class="cards">

        <!-- VERSI RENTAN -->
        <div class="card vuln">
            <h2>Versi Rentan</h2>
            <p>
                Versi ini <b>sengaja dibuat tidak aman</b> untuk keperluan praktikum.
                Digunakan untuk simulasi serangan.
            </p>
            <ul>
                <li>Login tanpa rate limiting (Brute Force)</li>
                <li>Input komentar rentan XSS</li>
                <li>File Viewer rentan LFI</li>
            </ul>
            <a href="vulnerable/login.php">Masuk Versi Rentan</a>
        </div>

        <!-- VERSI AMAN -->
        <div class="card secure">
            <h2>Versi Aman</h2>
            <p>
                Versi ini menerapkan <b>kontrol keamanan</b> sesuai best practice
                pengembangan aplikasi web.
            </p>
            <ul>
                <li>Password hashing (bcrypt)</li>
                <li>Rate limiting & account lock</li>
                <li>CSRF protection</li>
                <li>Whitelist file inclusion</li>
            </ul>
            <a href="secure/register.php">Masuk Versi Aman</a>
        </div>

    </div>

</div>

<footer>
    CampusSecure Lab © 2026 <br>
    Praktikum Keamanan Data & Informasi
</footer>

</body>
</html>
