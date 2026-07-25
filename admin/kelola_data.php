<?php
session_start();
include "../inc/connect.php";

/**
 * Fungsi hapus data umum
 */
function hapus_data($id_hapus, $table) {
  global $conn;

  if (!$id_hapus || !$table) {
    echo "<script>alert('Parameter tidak valid!'); window.location.href='?page=dasbhoard';</script>";
    exit;
  }

  switch ($table) {
    case "buku":
    case "pengguna":
      // Cek relasi ke peminjaman & pengembalian
      $q1 = $conn->prepare("SELECT COUNT(*) AS c FROM peminjaman_buku WHERE id_$table = ?");
      $q1->bind_param('s', $id_hapus);
      $q1->execute();
      $r1 = $q1->get_result()->fetch_assoc();

      $q2 = $conn->prepare("SELECT COUNT(*) AS c FROM pengembalian_buku WHERE id_$table = ?");
      $q2->bind_param('s', $id_hapus);
      $q2->execute();
      $r2 = $q2->get_result()->fetch_assoc();

      if ($r1['c'] > 0 || $r2['c'] > 0) {
        echo "<script>alert('Data tidak dapat dihapus karena masih terkait dengan data lain!'); window.location.href='?page=daftar_$table';</script>";
      } else {
        $del = $conn->prepare("DELETE FROM $table WHERE id_$table = ?");
        $del->bind_param('s', $id_hapus);
        if ($del->execute()) {
          echo "<script>alert('Data $table berhasil dihapus!'); window.location.href='?page=daftar_$table';</script>";
        } else {
          echo "<script>alert('Gagal menghapus data $table!');</script>";
        }
      }
      break;

    case "peminjaman_buku":
      $del = $conn->prepare("DELETE FROM $table WHERE id_pinjam = ?");
      $del->bind_param('s', $id_hapus);
      if ($del->execute()) {
        echo "<script>alert('Data peminjaman berhasil dihapus!'); window.location.href='?page=$table';</script>";
      }
      break;

    case "pengembalian_buku":
      $del = $conn->prepare("DELETE FROM $table WHERE id_kembali = ?");
      $del->bind_param('s', $id_hapus);
      if ($del->execute()) {
        echo "<script>alert('Data pengembalian berhasil dihapus!'); window.location.href='?page=$table';</script>";
      }
      break;

    case "admin":
      $del = $conn->prepare("DELETE FROM admin WHERE id_admin = ?");
      $del->bind_param('s', $id_hapus);
      if ($del->execute()) {
        $check = $conn->query("SELECT COUNT(*) AS sisa FROM admin");
        $row = $check->fetch_assoc();
        if ($row['sisa'] == 0) {
          echo "<script>alert('Semua admin dihapus, sesi dihentikan!');</script>";
          session_destroy();
        } else {
          echo "<script>alert('Admin berhasil dihapus!');</script>";
        }
        echo "<script>window.location.href='?page=daftar_admin';</script>";
      }
      break;

    default:
      echo "<script>alert('Tabel tidak dikenali!'); window.location.href='?page=dasbhoard';</script>";
  }
}

/**
 * Fungsi edit data
 */
function edit_data($id_edit, $table) {
  global $conn;

  if (in_array($table, ['buku', 'pengguna', 'admin'])) {
    $sql = $conn->prepare("SELECT * FROM $table WHERE id_$table = ?");
    $sql->bind_param('s', $id_edit);
    $sql->execute();
    $res = $sql->get_result();

    if ($res->num_rows > 0) {
      $_SESSION["template_$table"] = $res->fetch_assoc();
      echo "<script>window.location.href='?page=edit_$table';</script>";
    } else {
      echo "<script>alert('Data tidak ditemukan!'); window.location.href='?page=daftar_$table';</script>";
    }
  } else {
    echo "<script>alert('Tabel tidak valid!'); window.location.href='?page=dasbhoard';</script>";
  }
}

/**
 * Fungsi reset data
 */
function reset_data($table) {
  global $conn;

  if (in_array($table, ['buku', 'pengguna'])) {
    // Cek relasi
    $r1 = $conn->query("SELECT COUNT(*) AS c FROM peminjaman_buku")->fetch_assoc();
    $r2 = $conn->query("SELECT COUNT(*) AS c FROM pengembalian_buku")->fetch_assoc();

    if ($r1['c'] > 0 || $r2['c'] > 0) {
      echo "<script>alert('Data tidak dapat dihapus karena masih terkait dengan data lain!'); window.location.href='?page=daftar_$table';</script>";
      return;
    }

    $conn->query("DELETE FROM $table");
    echo "<script>alert('Semua data $table berhasil dihapus!'); window.location.href='?page=daftar_$table';</script>";

  } elseif ($table == 'admin') {
    $conn->query("TRUNCATE TABLE admin");
    echo "<script>alert('Semua data admin dihapus, sesi dihentikan!');</script>";
    session_destroy();
    echo "<script>window.location.href='?page=daftar_admin';</script>";

  } elseif (in_array($table, ['peminjaman_buku', 'pengembalian_buku'])) {
    $conn->query("TRUNCATE TABLE $table");
    $name = str_replace("_", " ", $table);
    echo "<script>alert('Semua data $name berhasil dihapus!'); window.location.href='?page=$table';</script>";

  } else {
    echo "<script>alert('Tabel tidak valid!'); window.location.href='?page=dasbhoard';</script>";
  }
}

/**
 * Handler tombol POST
 */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $opsi = [
    'hapus' => 'hapus_data',
    'edit' => 'edit_data',
    'reset' => 'reset_data'
  ];

  foreach ($opsi as $prefix => $fungsi) {
    foreach ($_POST as $key => $value) {
      if (strpos($key, $prefix) === 0 && !empty($_POST["table_$prefix"])) {
        $fungsi($value, $_POST["table_$prefix"]);
        exit;
      }
    }
  }
}
?>
