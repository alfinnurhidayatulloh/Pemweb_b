<?php
session_start();
require_once __DIR__ . "/koneksi.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Ambil data user berdasarkan email
    $query = "SELECT pasword FROM login WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // Cek password
        if (password_verify($password, $row['pasword'])) {
            // Login berhasil
            $_SESSION['login'] = true;
            $_SESSION['email'] = $email;

            header("Location: index.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak terdaftar!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Lyon Tour & Travel</title>
  <link rel="stylesheet" href="login.css">
</head>
<body>

<div class="login-container">
  <div class="login-box">
    <img src="logo lyon.jpg" alt="Lyon Tour & Travel" class="logo">

    <h2>Login</h2>
    <p>Silakan masuk untuk melanjutkan</p>

    <?php if ($error): ?>
      <p style="color:red; text-align:center; margin-bottom:10px;">
        <?= htmlspecialchars($error); ?>
      </p>
    <?php endif; ?>

    <form method="POST">
      <div class="input-group">
        <label>Email</label>
        <input type="email" name="email" placeholder="Masukkan email" required>
      </div>

      <div class="input-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan password" required>
      </div>

      <button type="submit">Login</button>
    </form>

    <div class="extra">
      <p>Belum punya akun? <a href="register.php">Daftar</a></p>
      <a href="index.php" class="back">← Kembali ke Beranda</a>
    </div>
  </div>
</div>

</body>
</html>
