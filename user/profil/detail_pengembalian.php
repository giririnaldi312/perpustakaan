<?php
$redirect = $_SESSION['page_redirect'] ?? 'index.php';

// Pastikan id_buku ada
if (empty($_GET['id_buku'])) {
  header("Location: $redirect");
  unset($_SESSION['page_redirect']);
  exit;
}

// Cek ID buku terakhir (pastikan id valid)
$cek_lastId = "SELECT id_buku FROM buku ORDER BY id_buku DESC LIMIT 1";
$stmt = $conn->prepare($cek_lastId);
$stmt->execute();
$result = $stmt->get_result();

$last_id_buku = ($result->num_rows > 0) ? $result->fetch_assoc()['id_buku'] : "A000";
$stmt->close();

// Jika id tidak valid, redirect
if (strcmp($_GET['id_buku'], $last_id_buku) > 0) {
  header("Location: $redirect");
  unset($_SESSION['page_redirect']);
  exit;
}

// Ambil data pengembalian + buku
$data_sql = "
  SELECT u.*, b.*
  FROM user_pengembalian_buku u
  INNER JOIN buku b ON u.id_buku = b.id_buku
  WHERE u.id_buku = ? AND u.id_pengguna = ?
";
$data_stmt = $conn->prepare($data_sql);
$data_stmt->bind_param('ss', $_GET['id_buku'], $_SESSION['id_pengguna']);
$data_stmt->execute();
$result = $data_stmt->get_result();

if ($result->num_rows === 0) {
  header("Location: $redirect");
  unset($_SESSION['page_redirect']);
  exit;
}

$row = $result->fetch_assoc();
$data_stmt->close();

// Tentukan gambar cover
$cover_path = (!empty($row['cover']) && file_exists("../uploads/cover/" . $row['cover']))
  ? "../uploads/cover/" . htmlspecialchars($row['cover'])
  : "assets/img/default_cover.png"; // fallback image

?>

<section class="book-details-pengembalian">
  <div class="details-header">
    <div class="img">
      <img src="<?= $cover_path; ?>" alt="cover-book" style="width:255px; height:300px; object-fit:cover; border-radius:10px;">
    </div>
    
    <div class="details-content">
      <div class="tabs" role="tablist">
        <button role="tab" aria-selected="true" aria-controls="panel1" id="tab1">Pengembalian</button>
        <button role="tab" aria-selected="false" aria-controls="panel2" id="tab2">Buku</button>
      </div>
    
      <div role="tabpanel" id="panel1" aria-labelledby="tab1">
        <p>Judul Buku : <span><?= htmlspecialchars($row['judul_buku']); ?></span></p>
        <p>Nama Peminjam : <span><?= htmlspecialchars($_SESSION['nama_pengguna']); ?></span></p>
        <p>Tgl Pengembalian : <span><?= date("d/M/Y", strtotime($row['tgl_pengembalian'])); ?></span></p>
        <p>Status : <span>Telah Dikembalikan</span></p>
        <p>Terlambat Pengembalian : <span><?= $row['terlambat']; ?> Hari</span></p>
        <p>Denda : <span><?= "Rp " . number_format($row['denda'], 2, ',', '.'); ?></span></p>

        <form action="?page=kelola_data_buku" method="post">
          <input type="hidden" name="id_pengguna" value="<?= $_SESSION['id_pengguna']; ?>">
          <input type="hidden" name="id_pinjam" value="<?= $row['id_buku']; ?>">
          <button type="submit">Pinjam Lagi</button>
        </form>
      </div>

      <div role="tabpanel" id="panel2" aria-labelledby="tab2" hidden>
        <h2><?= htmlspecialchars($row['judul_buku']); ?></h2>
        <p>ID Buku : <span><?= htmlspecialchars($row['id_buku']); ?></span></p>
        <p>Pengarang : <span><?= htmlspecialchars($row['pengarang']); ?></span></p>
        <p>Penerbit : <span><?= htmlspecialchars($row['penerbit']); ?></span></p>
        <p>Tahun Terbit : <span><?= htmlspecialchars($row['tahun_terbit']); ?></span></p>
      </div>

    </div>
  </div>


  </div>
</section>

<?php $conn->close(); ?>
