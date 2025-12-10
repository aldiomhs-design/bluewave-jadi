<?php
require_once 'database.php';
session_start();

$msg = "";

if (isset($_POST["login"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = $conn->prepare("SELECT * FROM users WHERE username=?");
    $sql->bind_param("s", $username);
    $sql->execute();
    $result = $sql->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        if (password_verify($password, $data["password"])) {
            $_SESSION["username"] = $data["username"];
            $_SESSION["user_id"] = $data["id"];
            $_SESSION["role"] = $data["role"];
            $_SESSION["is_login"] = true;
            
            // Redirect berdasarkan role
            if ($_SESSION["role"] == 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            $msg = "Password salah!";
        }
    } else {
        $msg = "Akun tidak ditemukan!";
    }
}
?>

<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Login - BlueWaves</title>
  <form action="index.php" method="POST"></form>
  <link rel="stylesheet" href="css/login.css">
</head>

<body>
  <main class="container">
    <h1>BlueWaves</h1>
    <section id="auth">
      <div class="card">
        <div id="forms">

          <form action="" method="post" id="loginForm">
            <h2>Login</h2>
            <p style="font-style:italic; color: red;"><?= $msg ?></p>
            <input name="username" class="input-container" placeholder="username" />
            <input name="password" type="password" class="input-container" placeholder="Password" /><br><br>
            <button type="submit" name="login" class="btn-submit">Login</button>
            <p>
              Belum punya akun? <a href="register.php" id="showRegister">Daftar</a>
            </p>
            <div id="loginMsg" class="msg"></div>
          </form>
    </section>
  </main>

  <script src="/js/app.js"></script>

</body>

</html>