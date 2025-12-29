<?php
require_once "koneksi.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if ($password !== $confirm) {
        $error = "Password dan konfirmasi password tidak sama!";
    } else {

        $cek = mysqli_query($conn, "SELECT * FROM daftar WHERE email='$email'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Email sudah terdaftar!";
        } else {

            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // INSERT KE TABEL DAFTAR
            $query_daftar = "INSERT INTO daftar (nama, email, password)
                             VALUES ('$nama', '$email', '$password_hash')";

            // INSERT KE TABEL LOGIN
            $query_login = "INSERT INTO login (email, pasword)
                            VALUES ('$email', '$password_hash')";

            if (mysqli_query($conn, $query_daftar) && mysqli_query($conn, $query_login)) {
                $success = "Akun berhasil dibuat. Silakan login.";
            } else {
                $error = "Gagal mendaftar: " . mysqli_error($conn);
            }
        }
    }
}
?>



<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Akun | Lyon Travel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="login.css">
</head>
<body>

<div class="register-container">
  <form class="register-box" method="POST">
    <h2>Daftar Akun</h2>
    <p class="subtitle">Buat akun baru Lyon Travel</p>

    <?php if ($error) : ?>
      <p class="error"><?= $error; ?></p>
    <?php endif; ?>

    <?php if ($success) : ?>
      <p class="success"><?= $success; ?></p>
    <?php endif; ?>

    <label>Nama Lengkap</label>
    <input type="text" name="nama" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <label>Konfirmasi Password</label>
    <input type="password" name="confirm_password" required>

    <button type="submit">Daftar</button>

    <p class="login-link">
      Sudah punya akun?
      <a href="login.php">Login di sini</a>
    </p>
  </form>
</div>

</body>
</html>