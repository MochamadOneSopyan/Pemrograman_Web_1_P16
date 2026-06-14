<?php
session_start();
include 'koneksi.php';

// Jika sudah login, langsung lempar ke dashboard utama
if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$error = '';

if (isset($_POST['submit_login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']); // Menggunakan MD5 sesuai enkripsi database default

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    
    if (mysqli_num_rows($query) === 1) {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; display: flex; align-items: center; min-height: 100vh; }
        .card-login { width: 100%; max-width: 400px; padding: 15px; margin: auto; }
    </style>
</head>
<body>
<div class="card-login">
    <div class="card shadow border-0 p-4">
        <h3 class="text-center mb-4 font-weight-bold">SIAKAD LOGIN</h3>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger py-2 text-center" role="alert"><?= $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autocomplete="off">
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" name="submit_login" class="btn btn-primary w-100 py-2">Masuk Ke Sistem</button>
        </form>
    </div>
</div>
</body>
</html>