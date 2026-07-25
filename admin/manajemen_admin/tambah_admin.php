<?php
  $_SESSION['template_admin'] = '';
?>             
<?php
include "../inc/connect.php";

if (session_status() === PHP_SESSION_NONE) {
  session_name('admin_session');
  session_start();
}

// Pastikan admin sudah login
if (empty($_SESSION['nama_admin'])) {
  header('Location: ../login.php');
  exit;
}

if (isset($_POST['tambah'])) {
  $username = trim($_POST['username']);
  $email = trim($_POST['email']);
  $password = trim($_POST['password']);

  if ($username == '' || $email == '' || $password == '') {
    echo "<script>alert('Semua field harus diisi!');</script>";
  } else {
    // Cek apakah username/email sudah digunakan
    $checkSql = "SELECT * FROM admin WHERE username = ? OR email = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param('ss', $username, $email);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows > 0) {
      echo "<script>alert('Username atau email sudah digunakan!');</script>";
    } else {
      // Simpan data admin baru
      $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
      $sql = "INSERT INTO admin (username, email, password) VALUES (?, ?, ?)";
      $stmt = $conn->prepare($sql);
      $stmt->bind_param('sss', $username, $email, $hashedPassword);

      if ($stmt->execute()) {
        echo "<script>alert('Admin baru berhasil ditambahkan!');</script>";
        echo "<script>window.location.href='?page=daftar_admin';</script>";
        exit;
      } else {
        echo "<script>alert('Gagal menambahkan admin!');</script>";
      }
      $stmt->close();
    }
    $checkStmt->close();
  }
}

$conn->close();
?><style>@import url("https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;500;700&display=swap");
@import url("https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css");

:root {
  --main-color: #1900fe;
  --main-gradient: linear-gradient(to right, #c266ff, #7c00fe);
  --text-color: #212529;
  --white-bg: #fff;
}

.tBukuWrapper {
  width: 100%;
  padding: 1.5rem;
  border-top: 0.25rem solid var(--main-color);
  border-radius: 0.5rem;
  background-color: var(--white-bg);
  box-shadow: var(--bs-box-shadow);
  font-family: "Ubuntu", sans-serif;
}

.tBukuWrapper h1 {
  color: #6c757d;
  font-weight: 400;
  margin-bottom: 1.5rem;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.tBukuWrapper h1 i {
  font-size: 1.5rem;
  color: var(--main-color);
}

/* ============================================================== */
/* FORM STRUCTURE */
/* ============================================================== */
.tBukuWrapper ul {
  list-style: none;
  padding: 0;
  margin-bottom: 1rem;
}

.tBukuWrapper ul li {
  display: flex;
  flex-wrap: wrap;
  justify-content: start;
  align-items: center;
  gap: 1rem;
  margin-bottom: 1.25rem;
}

.tBukuWrapper ul li .box-label {
  width: 7rem;
  flex-shrink: 0;
}

.tBukuWrapper ul li .box-label label {
  font-weight: 600;
  color: var(--text-color);
}

.tBukuWrapper ul li .box-input {
  flex: 1;
  min-width: 200px;
}

.tBukuWrapper ul li .box-input input {
  width: 100%;
  padding: 0.5rem 0.75rem;
  border: 1px solid #ced4da;
  border-radius: 0.375rem;
  color: var(--text-color);
  background-color: var(--white-bg);
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.tBukuWrapper ul li .box-input input:focus {
  border-color: var(--main-color);
  box-shadow: 0 0 0 0.25rem rgba(124, 0, 254, 0.25);
  outline: none;
}

/* ============================================================== */
/* BUTTONS */
/* ============================================================== */
.tBukuWrapper .btn {
  margin-top: 2rem;
}

.tBukuWrapper .btn button {
  padding: 0.5rem 1rem;
  font-weight: 500;
  border-radius: 0.5rem;
  transition: all 0.3s ease;
}

/* Simpan */
.tBukuWrapper .btn button.simpan {
  border: 1px solid var(--main-color);
  background-color: transparent;
  color: var(--main-color);
}

.tBukuWrapper .btn button.simpan:hover {
  background-color: var(--main-color);
  color: #fff;
}

/* Reset & Batal Edit */
.tBukuWrapper .btn button.reset,
.tBukuWrapper .btn button.batal-edit {
  border: 1px solid #dc3545;
  background-color: transparent;
  color: #dc3545;
}

.tBukuWrapper .btn button.reset:hover,
.tBukuWrapper .btn button.batal-edit:hover {
  background-color: #dc3545;
  color: #fff;
}

.btn button.batal-edit a {
  color: #dc3545;
  text-decoration: none;
}

.btn button.batal-edit:hover a {
  color: #fff;
}

/* ============================================================== */
/* READONLY INPUT */
/* ============================================================== */
input[readonly] {
  background-color: #e9d4ff !important;
  color: #000 !important;
  border: 1px solid #ced4da;
  border-radius: 0.375rem;
  cursor: not-allowed;
}

/* ============================================================== */
/* RESPONSIVE FIX (Mobile) */
/* ============================================================== */
@media (max-width: 576px) {
  .tBukuWrapper ul li {
    flex-direction: column;
    align-items: flex-start;
  }
  .tBukuWrapper ul li .box-label {
    width: 100%;
  }
}
</style>
<div class="tBukuWrapper">
  <h1><i class="fa-solid fa-user-plus"></i> <span>Tambah Admin</span></h1>
  <form action="" method="POST">
    <ul>
      <!-- Username -->
      <li>
        <div class="box-label">
          <label for="username">Username</label>
        </div>
        <span>:</span>
        <div class="box-input">
          <input type="text" name="username" id="username" placeholder="Masukkan username baru" required>
        </div>
      </li>

      <!-- Email -->
      <li>
        <div class="box-label">
          <label for="email">Email</label>
         
        </div><span>:</span>
        <div class="box-input">
          <input type="email" name="email" id="email" placeholder="Masukkan email admin" required>
        </div>
      </li>

      <!-- Password -->
      <li>
        <div class="box-label">
          <label for="password">Password</label>
        </div>
        <span>:</span>
        <div class="box-input">
          <input type="password" name="password" id="password" placeholder="Masukkan password" required>
        </div>
      </li>

      <!-- Level -->
      <li>
        <div class="box-label">
          <label for="level">Level</label>
        </div>
        <span>:</span>
        <div class="box-input">
          <input type="text" name="level" id="level" value="Admin" readonly>
        </div>
      </li>
    </ul>

    <div class="btn">
      <button class="simpan" type="submit" name="tambah">Simpan</button>
      <button type="reset" class="reset">
        <a href="?page=daftar_admin">Batal</a>
      </button>
    </div>
  </form>
</div>
