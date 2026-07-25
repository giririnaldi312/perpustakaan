<?php
include "../inc/connect.php";
session_name('user_session');
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nama_pengguna = trim($_POST['namaPenggunaLogin']);
  $password = trim($_POST['password']);

  if (empty($nama_pengguna) || empty($password)) {
    echo "<script>alert('Harap lengkapi semua informasi yang diperlukan!')</script>";
  } else {
    $sql = "SELECT * FROM pengguna WHERE nama_pengguna = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $nama_pengguna);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
      $row = $result->fetch_assoc();
      if (password_verify($password, $row['password'])) {
        echo "<script>alert('Login Berhasil!')</script>";

        $_SESSION['id_pengguna'] = $row['id_pengguna'];
        $_SESSION['nama_pengguna'] = $row['nama_pengguna'];
        $_SESSION['gender'] = $row['jenis_kelamin'];
        $_SESSION['alamat'] = $row['alamat'];
        $_SESSION['no_telp'] = $row['no_hp'];

        $redirect = $_SESSION['page_redirect'] ?? 'index.php';
        echo "<script>window.location.href = '$redirect'</script>";

        unset($_SESSION['page_redirect']);
        $stmt->close();
        exit;
      } else {
        echo "<script>alert('Password anda salah!')</script>";
      }
    } else {
      echo "<script>alert('Akun tidak ditemukan!')</script>";
    }
  }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | App Perpustakaan</title>
  <link rel="shortcut icon" href="assets/img/logo.png" type="image/x-icon">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Ubuntu:wght@400;500;700&display=swap');
    body {
      margin: 0;
      padding: 0;
      font-family: 'Ubuntu', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      color: #fff;
      background: url('assets/img/bg_login.jpg') no-repeat center center/cover;
      position: relative;
      overflow: hidden;
    }

    /* efek blur dan overlay */
    body::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.55);
      backdrop-filter: blur(3px);
      z-index: 0;
    }

    .container {
      position: relative;
      z-index: 1;
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      border-radius: 1rem;
      padding: 2.5rem 2rem;
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
      width: 90%;
      max-width: 380px;
      text-align: center;
    }

    .container .logo img {
      width: 80px;
      height: 80px;
      margin-bottom: 0.8rem;
      border-radius: 50%;
      box-shadow: 0 0 10px rgba(255,255,255,0.3);
    }

    .container h1 {
      font-size: 1.4rem;
      margin-bottom: 1rem;
      color: #fff;
      text-shadow: 0 2px 5px rgba(0,0,0,0.3);
    }

    .container h2 {
      color: #fff;
      margin-bottom: 1.5rem;
      font-weight: 600;
      letter-spacing: 1px;
    }

    input {
      width: 100%;
      padding: 0.8rem;
      margin-bottom: 1rem;
      border: none;
      border-radius: 8px;
      outline: none;
      font-size: 0.95rem;
    }

    .password {
      position: relative;
    }

    .password i {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: #666;
      cursor: pointer;
    }

    button {
      width: 100%;
      padding: 0.8rem;
      border: none;
      border-radius: 8px;
      background: linear-gradient(90deg, #7c00fe, #9a33ff);
      color: #fff;
      font-size: 1rem;
      font-weight: 600;
      letter-spacing: 1px;
      cursor: pointer;
      transition: 0.3s ease;
    }

    button:hover {
      background: linear-gradient(90deg, #6000c9, #7c00fe);
      transform: scale(1.03);
    }

    .daftar {
      margin-top: 1rem;
      font-size: 0.9rem;
      color: #eee;
    }

    .daftar a {
      color: #fff;
      font-weight: 600;
      text-decoration: none;
    }

    .daftar a:hover {
      text-decoration: underline;
    }

    @media (max-width: 480px) {
      .container {
        padding: 2rem 1.5rem;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="logo">
      <img src="assets/img/favicon2.png" alt="logo perpustakaan">
    </div>
    <h1>App Perpustakaan</h1>
    <h2>Login User</h2>
    <form action="" method="POST">
      <input type="text" name="namaPenggunaLogin" placeholder="Nama Pengguna" required>
      <div class="password">
        <input type="password" name="password" id="password" placeholder="Password" required>
        <i class="fa-regular fa-eye-slash" id="eyeBtn"></i>
      </div>
      <button type="submit" name="login" value="login">Login</button>
      <div class="daftar">
        <span>Belum punya akun? | <a href="daftar_user.php">Daftar</a></span>
      </div>
    </form>
  </div>

  <script>
    // Toggle Password Visibility
    const eyeBtn = document.getElementById('eyeBtn');
    const inputPass = document.getElementById('password');
    eyeBtn.addEventListener('click', () => {
      if (eyeBtn.classList.contains('fa-eye-slash')) {
        eyeBtn.classList.replace('fa-eye-slash', 'fa-eye');
        inputPass.type = 'text';
      } else {
        eyeBtn.classList.replace('fa-eye', 'fa-eye-slash');
        inputPass.type = 'password';
      }
    });
  </script>
</body>
</html>
