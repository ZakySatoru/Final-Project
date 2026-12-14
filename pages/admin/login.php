<?php
session_start();
include '../../config/koneksi.php';

// Kalau sudah login, langsung ke dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$galat = "";

if (isset($_POST['login'])) {
    $input    = trim($_POST['username']);
    $password = $_POST['password'];

    // Boleh login memakai username ATAU email
    if (filter_var($input, FILTER_VALIDATE_EMAIL)) {
        $user = ambil_satu($conn, "SELECT * FROM users WHERE email = ?", "s", [$input]);
    } else {
        $user = ambil_satu($conn, "SELECT * FROM users WHERE username = ?", "s", [$input]);
    }

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']      = $user['id'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['username']     = $user['username'];

        header("Location: dashboard.php");
        exit();
    } else {
        $galat = "Username / email atau password salah";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Dapur Rizalesh</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/admin/adminStyle.css">
</head>
<body class="halaman-login">

    <div class="login-box">
        <h1>Dapur Rizalesh</h1>
        <p class="sub">Login Admin</p>

        <?php if ($galat !== "") { ?>
            <div class="pesan pesan-gagal"><?= e($galat) ?></div>
        <?php } ?>

        <form method="POST" action="" class="form-admin">
            <label for="username">Username / Email</label>
            <input type="text" id="username" name="username" required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <label class="cek" id="wadah-tampil" hidden>
                <input type="checkbox" id="tampil-password"> Tampilkan password
            </label>

            <button type="submit" name="login" class="tombol">Login</button>
        </form>

        <a href="../../index.php" class="kembali">&larr; Kembali ke website</a>
    </div>

    <script src="../../assets/js/script.js"></script>
</body>
</html>
