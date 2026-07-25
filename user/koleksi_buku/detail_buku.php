<?php
$redirect = isset($_SESSION['page_redirect']) ? $_SESSION['page_redirect'] : 'index.php';

if (!isset($_GET['id_buku']) || $_GET['id_buku'] == '') {
  header("Location: $redirect");
  unset($_SESSION['page_redirect']);
  exit;
}

$cek_lastId = "SELECT id_buku FROM buku ORDER BY id_buku DESC LIMIT 1";
$stmt = $conn->prepare($cek_lastId);
$stmt->execute();
$result = $stmt->get_result();

$last_id_buku = ($result->num_rows > 0)
  ? $result->fetch_assoc()['id_buku']
  : "A000";
$stmt->close();

if (strcmp($_GET['id_buku'], $last_id_buku) > 0) {
  header("Location: $redirect");
  unset($_SESSION['page_redirect']);
  exit;
}

$data_sql = "SELECT * FROM buku WHERE id_buku = ?";
$stmt = $conn->prepare($data_sql);
$stmt->bind_param('s', $_GET['id_buku']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  header("Location: $redirect");
  unset($_SESSION['page_redirect']);
  exit;
}

$row = $result->fetch_assoc();
$stmt->close();

// Update views
$update_sql = "UPDATE buku SET views = views + 1 WHERE id_buku = ?";
$update_stmt = $conn->prepare($update_sql);
$update_stmt->bind_param('s', $_GET['id_buku']);
$update_stmt->execute();
$update_stmt->close();

// Path file
$coverPath = !empty($row['cover']) && file_exists("../uploads/cover/" . $row['cover'])
  ? "../uploads/cover/" . htmlspecialchars($row['cover'])
  : "https://picsum.photos/255/300";

$pdfPath = !empty($row['pdfbuku']) && file_exists("../uploads/" . $row['pdfbuku'])
  ? "../uploads/" . htmlspecialchars($row['pdfbuku'])
  : null;
?>

<section class="book-details">
  <div class="details-header">
    <div class="img">
      <img src="<?= $coverPath; ?>" alt="cover-book" class="cover-view">
    </div>

    <div class="details-content">
      <div class="tabs" role="tablist">
        <button role="tab" aria-selected="true" aria-controls="panel1" id="tab1">Informasi Buku</button>
        <button role="tab" aria-selected="false" aria-controls="panel2" id="tab2">Deskripsi</button>
      </div>

      <div role="tabpanel" id="panel1" aria-labelledby="tab1">
        <h2><?= htmlspecialchars($row['judul_buku']); ?></h2>
        <p>ID Buku : <span><?= htmlspecialchars($row['id_buku']); ?></span></p>
        <p>Pengarang : <span><?= htmlspecialchars($row['pengarang']); ?></span></p>
        <p>Penerbit : <span><?= htmlspecialchars($row['penerbit']); ?></span></p>
        <p>Tahun Terbit : <span><?= htmlspecialchars($row['tahun_terbit']); ?></span></p>

        <?php if (empty($_SESSION['id_pengguna'])): ?>
          <p class="login">Harap Login terlebih dahulu untuk meminjam buku ini.</p>
        <?php else: ?>
          <form id="formPinjam" action="?page=kelola_data_buku" method="post">
            <input type="hidden" name="id_pengguna" value="<?= $_SESSION['id_pengguna']; ?>" readonly>
            <input type="hidden" name="id_pinjam" value="<?= htmlspecialchars($row['id_buku']); ?>" readonly>
            <button type="button" id="btnPinjam">Pinjam</button>
          </form>

          <!-- Tombol PDF muncul setelah dipinjam -->
          <div id="pdfSection" style="margin-top:10px; display:none;">
            <?php if ($pdfPath): ?>
              <a href="<?= $pdfPath; ?>" target="_blank" class="pdf-btn">
                📘 Baca Buku (PDF)
              </a>
            <?php else: ?>
              <p class="no-file">File buku belum tersedia.</p>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>

      <div role="tabpanel" id="panel2" aria-labelledby="tab2" hidden>
        <h2><?= htmlspecialchars($row['judul_buku']); ?></h2>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam accusantium dolorem corporis, molestiae...</p>
      </div>
    </div>
  </div>

  <div class="details-story">
    <div class="tabs" role="tablist">
      <button role="tab" aria-selected="true" aria-controls="panel4" id="tab4">Cerita</button>
    </div>

    <div role="tabpanel" id="panel4" aria-labelledby="tab4">
      <div class="bab">
        <?php if (empty($_SESSION['nama_pengguna'])): ?>
          <p class="message">Nikmati pengalaman membaca tanpa batas! <a href="login_user.php" class="login">Login</a> sekarang untuk membaca buku ini.</p>
        <?php else: ?>
          <h2><?= htmlspecialchars($row['judul_buku']); ?></h2>
          <p>Mulai membaca buku setelah menekan tombol <strong>Pinjam</strong>.</p>
        <?php endif; ?>
      </div>
    </div>

    <div role="tabpanel" id="panel5" aria-labelledby="tab5" hidden>
      <?php if (empty($_SESSION['nama_pengguna'])): ?>
        <p class="message">Nikmati pengalaman membaca tanpa batas! <a href="login_user.php" class="login">Login</a> sekarang untuk membaca buku ini.</p>
      <?php else: ?>
       
      <?php endif; ?>
    </div>
  </div>
</section>

<script>
document.getElementById('btnPinjam')?.addEventListener('click', function() {
  const form = document.getElementById('formPinjam');
  const formData = new FormData(form);

  fetch(form.action, {
    method: 'POST',
    body: formData
  }).then(response => response.text())
    .then(result => {
      document.getElementById('pdfSection').style.display = 'block';
      alert('Buku berhasil dipinjam!');
    }).catch(error => {
      console.error('Error:', error);
      alert('Terjadi kesalahan saat meminjam buku.');
    });
});
</script>

<style>
.book-details {
  display: flex;
  flex-direction: column;
  gap: 30px;
}

.details-header {
  display: flex;
  align-items: flex-start;
  gap: 25px;
}

.details-header .img img.cover-view {
  width: 255px;
  height: 300px;
  object-fit: cover;
  border-radius: 10px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.25);
}

.pdf-btn {
  display: inline-block;
  background-color: #7c00fe;
  color: #fff;
  padding: 8px 15px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 500;
  transition: 0.2s;
}

.pdf-btn:hover {
  background-color: #5b00c7;
}

.no-file {
  color: #999;
  font-style: italic;
}
</style>
