<?php
require_once 'database.php';

$msg = "";
if (isset($_POST["register"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $password2 = $_POST["password2"];

    if (empty($username) || empty($password) || empty($password2)) {
        $msg = "Semua Kolom harus di isi!";
    } elseif ($password !== $password2) {
        $msg = "Konfirmasi password tidak sesuai!";
    }elseif(strlen($password) < 6) {
        $msg = "Password Minimal 6 Karakter!";
    } else {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?,?)");
        $stmt->bind_param("ss", $username, $hashpassword, );
        $stmt->execute();

        if ($conn->affected_rows > 0) {
            $msg = "Akun Berhasil dibuat";
        } else {
            $msg = "Akun Tidak Berhasil Dibuat Silahkan Coba Lagi!";
        }
    }
}
?>

<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Login - BlueWaves</title>
  <link rel="stylesheet" href="css/register.css">
</head>

<body>
  <main class="container">
    <h1>BlueWaves</h1>

    <video autoplay loop muted playsinline class="bg-video">
      <source src="img/ombak.mp4" type="video/mp4">
    </video>

    <section id="auth">
      <div class="card">
        <div id="forms">

          <form action="" method="post" id="registerForm"> 
           <h2>Register</h2>
        <p style="font-style:italic; color: red;"><?= $msg ?></p>
        <input type="text" placeholder="username" name="username">
        <input type="password" placeholder="password" name="password">
        <input type="password" placeholder="konfirmasi password" name="password2">
        <button type="submit" name="register">Daftar</button>
            <p>
              Sudah punya akun? Yuk login <a href="login.php" id="showLogin">Login</a>
            </p>
            <div id="regrisMsg" class="msg"></div>
          </form>
      </div>
    </section>
  </main>

  <script src="/js/app.js"></script>

</body>

</html>