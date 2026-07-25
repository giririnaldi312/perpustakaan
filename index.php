<?php 
  include "inc/connect.php";
  session_name('user_session');
  session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>App Perpustakaan</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <link rel="shortcut icon" href="user/assets/img/logo.png" type="image/x-icon">
  <link rel="stylesheet" href="user/assets/bootstrap/css/bootstrap.css">

  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                  url('user/assets/img/library-bg.jpg') no-repeat center center/cover;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      color: #fff;
    }

    .overlay {
      text-align: center;
      background: rgba(0, 0, 0, 0.5);
      padding: 50px 70px;
      border-radius: 20px;
      box-shadow: 0 0 20px rgba(255, 255, 255, 0.1);
    }

    .overlay img {
      width: 90px;
      height: 90px;
      margin-bottom: 20px;
    }

    h1 {
      font-size: 36px;
      margin-bottom: 15px;
      font-weight: 600;
    }

    p {
      font-size: 16px;
      margin-bottom: 40px;
      color: #ddd;
    }

    .btn-login {
      display: inline-block;
      margin: 10px;
      padding: 12px 30px;
      border-radius: 50px;
      font-size: 18px;
      font-weight: 500;
      text-decoration: none;
      transition: 0.3s;
    }

    .btn-user {
      background: #6f42c1;
      color: #fff;
    }

    .btn-user:hover {
      background: #5a2ea6;
    }

    .btn-admin {
      background: #ffc107;
      color: #000;
    }

    .btn-admin:hover {
      background: #e0a800;
      color: #000;
    }

    footer {
      position: absolute;
      bottom: 15px;
      width: 100%;
      text-align: center;
      color: #ccc;
      font-size: 14px;
    }

    @media (max-width: 768px) {
      .overlay {
        width: 90%;
        padding: 40px 20px;
      }
      h1 {
        font-size: 28px;
      }
      .btn-login {
        width: 80%;
        margin: 8px 0;
      }
    }
  </style>
</head>
<body>

  <div class="overlay">
    <img src="user/assets/img/logo.png" alt="Logo">
    <h1>Selamat Datang di Perpustakaan</h1>
    <p>Temukan berbagai koleksi buku dan kelola data perpustakaan dengan mudah.</p>
    <a href="admin/login.php" class="btn-login btn-admin"><i class="fa-solid fa-user-tie"></i> Login Admin</a>
    <a href="user/login_user.php" class="btn-login btn-user"><i class="fa-solid fa-user"></i> Login User</a>
  </div>

  
</body>
</html>
