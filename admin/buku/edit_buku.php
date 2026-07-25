<?php
// Pastikan session aktif
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}

// Cek apakah data buku tersedia
if (!(isset($_SESSION['template_buku'])) || $_SESSION['template_buku'] == '') {
  header('Location: ?page=daftar_buku');
  exit;
} else {
  $row = $_SESSION['template_buku'];
}

// Jika tombol Ubah diklik
if (isset($_POST['ubah'])) {
  $idBuku = trim($_POST['idBuku']);
  $judulBuku = trim($_POST['judulBuku']);
  $pengarang = trim($_POST['pengarang']);
  $penerbit = trim($_POST['penerbit']);
  $tahunTerbit = trim($_POST['tahunTerbit']);

  // ==== HANDLE UPLOAD COVER ====
  $coverNamaBaru = $row['cover']; // default cover lama
  if (!empty($_FILES['cover']['name'])) {
    $coverNama = basename($_FILES['cover']['name']);
    $coverTmp = $_FILES['cover']['tmp_name'];

    // Buat folder upload cover jika belum ada
    $coverDir = realpath(__DIR__ . '/../../uploads/cover');
    if (!$coverDir) {
      mkdir(__DIR__ . '/../../uploads/cover', 0777, true);
      $coverDir = realpath(__DIR__ . '/../../uploads/cover');
    }

    $coverPath = $coverDir . '/' . $coverNama;
    if (move_uploaded_file($coverTmp, $coverPath)) {
      $coverNamaBaru = $coverNama;

      // Hapus file cover lama jika diganti dan berbeda
      if (!empty($row['cover']) && file_exists($coverDir . '/' . $row['cover'])) {
        unlink($coverDir . '/' . $row['cover']);
      }
    } else {
      echo "<script>alert('Gagal mengunggah cover baru! Pastikan folder uploads/cover bisa diakses.');</script>";
    }
  }

  // ==== HANDLE UPLOAD PDF ====
  $pdfNamaBaru = $row['pdfbuku']; // default file lama
  if (!empty($_FILES['pdfbuku']['name'])) {
    $pdfNama = basename($_FILES['pdfbuku']['name']);
    $pdfTmp = $_FILES['pdfbuku']['tmp_name'];

    // Buat folder upload jika belum ada
    $uploadDir = realpath(__DIR__ . '/../../uploads');
    if (!$uploadDir) {
      mkdir(__DIR__ . '/../../uploads', 0777, true);
      $uploadDir = realpath(__DIR__ . '/../../uploads');
    }

    $pdfPath = $uploadDir . '/' . $pdfNama;
    if (move_uploaded_file($pdfTmp, $pdfPath)) {
      $pdfNamaBaru = $pdfNama;

      // Hapus file lama jika diganti dan berbeda
      if (!empty($row['pdfbuku']) && file_exists($uploadDir . '/' . $row['pdfbuku'])) {
        unlink($uploadDir . '/' . $row['pdfbuku']);
      }
    } else {
      echo "<script>alert('Gagal mengunggah file PDF baru! Pastikan folder uploads bisa diakses.');</script>";
    }
  }

  // ==== UPDATE DATABASE ====
  $sql = "UPDATE buku 
          SET judul_buku = ?, pengarang = ?, penerbit = ?, tahun_terbit = ?, cover = ?, pdfbuku = ? 
          WHERE id_buku = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param('sssssss', $judulBuku, $pengarang, $penerbit, $tahunTerbit, $coverNamaBaru, $pdfNamaBaru, $idBuku);

  if ($stmt->execute()) {
    echo "<script>alert('Data buku berhasil diubah!');</script>";
  } else {
    echo "<script>alert('Data buku gagal diubah');</script>";
  }

  echo "<script>window.location.href = '?page=daftar_buku';</script>";
  $_SESSION['template_buku'] = '';
  $stmt->close();
  exit;
}
$conn->close();
?>

<div class="tBukuWrapper">
  <h1><i class="fas fa-edit"></i> <span>Edit Buku</span></h1>
  <form action="" method="POST" enctype="multipart/form-data">
    <ul>
      <li>
        <div class="box-label"><label for="idBuku">ID Buku</label></div>
        <span>:</span>
        <div class="box-input">
          <input type="text" name="idBuku" id="idBuku" value="<?= $row['id_buku']; ?>" readonly>
        </div>
      </li>

      <li>
        <div class="box-label"><label for="judulBuku">Judul Buku</label></div>
        <span>:</span>
        <div class="box-input">
          <input type="text" name="judulBuku" id="judulBuku" placeholder="Judul Buku" value="<?= $row['judul_buku']; ?>" required>
        </div>
      </li>

      <li>
        <div class="box-label"><label for="pengarang">Pengarang</label></div>
        <span>:</span>
        <div class="box-input">
          <input type="text" name="pengarang" id="pengarang" placeholder="Nama Pengarang" value="<?= $row['pengarang']; ?>" required>
        </div>
      </li>

      <li>
        <div class="box-label"><label for="penerbit">Penerbit</label></div>
        <span>:</span>
        <div class="box-input">
          <input type="text" name="penerbit" id="penerbit" placeholder="Penerbit" value="<?= $row['penerbit']; ?>" required>
        </div>
      </li>

      <li>
        <div class="box-label"><label for="tahunTerbit">Tahun Terbit</label></div>
        <span>:</span>
        <div class="box-input">
          <input type="number" name="tahunTerbit" id="tahunTerbit" placeholder="Tahun Terbit" value="<?= $row['tahun_terbit']; ?>" inputmode="numeric" required>
        </div>
      </li>

      <!-- === INPUT COVER BARU === -->
      <li>
        <div class="box-label"><label for="cover">Cover Buku</label></div>
        <span>:</span>
        <div class="box-input">
          <input type="file" name="cover" id="cover" accept="image/*">
          <?php if (!empty($row['cover'])): ?>
            <div class="cover-preview">
              <img src="../uploads/cover/<?= htmlspecialchars($row['cover']); ?>" alt="Cover Lama" class="cover-img">
              <small>Cover saat ini: <?= htmlspecialchars($row['cover']); ?></small>
            </div>
          <?php else: ?>
            <small><i>Tidak ada cover tersimpan</i></small>
          <?php endif; ?>
        </div>
      </li>

      <!-- === INPUT FILE PDF === -->
      <li>
        <div class="box-label"><label for="pdfbuku">File PDF Buku</label></div>
        <span>:</span>
        <div class="box-input">
          <input type="file" name="pdfbuku" id="pdfbuku" accept="application/pdf">
          <?php if (!empty($row['pdfbuku'])): ?>
            <small>File saat ini: 
              <a href="../uploads/<?= htmlspecialchars($row['pdfbuku']); ?>" target="_blank">
                <?= htmlspecialchars($row['pdfbuku']); ?>
              </a>
            </small>
          <?php else: ?>
            <small><i>Tidak ada file PDF tersimpan</i></small>
          <?php endif; ?>
        </div>
      </li>
    </ul>

    <div class="btn">
      <button class="simpan" type="submit" name="ubah">Ubah</button>
      <button type="reset" class="batal-edit"><a href="?page=daftar_buku">Batal</a></button>
    </div>
  </form>
</div>

<style>
.cover-preview {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-top: 8px;
}
.cover-img {
  width: 60px;
  height: 80px;
  object-fit: cover;
  border-radius: 6px;
  box-shadow: 0 0 4px rgba(0,0,0,0.3);
}
</style>
