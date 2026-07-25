<?php
  $redirect = isset($_SESSION['page_redirect']) ? $_SESSION['page_redirect'] : 'index.php';

  if (!(isset($_GET['id_buku'])) || $_GET['id_buku'] == '') {
    header("Location: $redirect");
    unset($_SESSION['page_redirect']);
    exit;
  } 

  $cek_lastId = "SELECT id_buku FROM buku ORDER BY id_buku DESC LIMIT 1";
  $stmt = $conn->prepare($cek_lastId);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $last_row = $result->fetch_assoc();
    $last_id_buku = $last_row['id_buku']; 
  } else {
    $last_id_buku = "A000";
  }
  $stmt->close();

  if (strcmp($_GET['id_buku'], $last_id_buku) > 0) {
    header("Location: $redirect");
    unset($_SESSION['page_redirect']);
    exit;
  }

  $data_sql = "SELECT pm.*, b.*
          FROM peminjaman_buku pm
          INNER JOIN buku b ON pm.id_buku = b.id_buku
          WHERE pm.id_buku = ? AND pm.id_pengguna = ? AND pm.status = 'Dipinjam'";
  $data_stmt = $conn->prepare($data_sql);
  $data_stmt->bind_param('ss', $_GET['id_buku'], $_SESSION['id_pengguna']);
  $data_stmt->execute();
  $result = $data_stmt->get_result();
  $row = [];

  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
  } else {
    header("Location: $redirect");
    unset($_SESSION['page_redirect']);
    exit;
  }
  $data_stmt->close();
// Path file
$coverPath = !empty($row['cover']) && file_exists("../../uploads/cover/" . $row['cover'])
  ? "../uploads/cover/" . htmlspecialchars($row['cover'])
  :;


?>

<section class="book-details">
  <div class="details-header">
    <div class="img">
      <img src="<?= $coverPath; ?>" alt="cover-book" class="cover-view">
    </div>
    <div class="details-content">
      <div class="tabs" role="tablist">
        <button role="tab" aria-selected="true" aria-controls="panel1" id="tab1">Peminjaman</button>
        <button role="tab" aria-selected="false" aria-controls="panel2" id="tab2">Buku</button>
        <button role="tab" aria-selected="false" aria-controls="panel3" id="tab3">Deskripsi</button>
      </div>

      <div role="tabpanel" id="panel1" aria-labelledby="tab1">
        <p>Judul Buku : <span><?= $row['judul_buku']; ?></span></p>
        <p>Nama Peminjam : <span><?= $_SESSION['nama_pengguna']; ?></span></p>
        <p>Tgl Peminjaman : <span><?= date("d/M/Y", strtotime($row['tgl_peminjaman'])); ?></span></p>
        <p>Batas Waktu Peminjaman : 7 hari - <span><?= date("d/M/Y", strtotime($row['batas_waktu'])); ?></span></p>
        <p>Status : <span>Dipinjam</span></p>
        <p>NB : <span>Dikenakan denda Rp. 2.000,00/hari jika pengembalian buku lewat dari batas waktu peminjaman.</span></p>
        <form action="?page=kelola_data_buku" method="post" onsubmit="return confirm('Apakah anda benar benar ingin mengembalikan buku ini?');">
          <input type="hidden" name="id_pengguna" value="<?= $_SESSION['id_pengguna']; ?>" style="display: none;" readonly>
          <input type="hidden" name="id_buku" value="<?= $row['id_buku']; ?>" style="display: none;" readonly>
          <input type="hidden" name="id_kembalikan" value="<?= $row['id_pinjam']; ?>" style="display: none;" readonly>
          <button type="submit">Kembalikan</button>
        </form>
      </div>

      <div role="tabpanel" id="panel2" aria-labelledby="tab2" hidden>
        <h2><?= $row['judul_buku']; ?></h2>
        <p>ID Buku : <span><?= $row['id_buku']; ?></span></p>
        <p>Pengarang : <span><?= $row['pengarang']; ?></span></p>
        <p>Penerbit : <span><?= $row['penerbit']; ?></span></p>
        <p>Tahun Terbit : <span><?= $row['tahun_terbit']; ?></span></p>
        <p>Jumlah Halaman : <span>305</span></p>
      </div>
      <div role="tabpanel" id="panel3" aria-labelledby="tab3" hidden>
        <h2><?= $row['judul_buku']; ?></h2>
        <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Quisquam accusantium dolorem corporis, molestiae, totam quia cum magnam saepe atque velit corrupti quis, commodi consectetur iste vitae a ducimus recusandae id deleniti esse maiores maxime sit porro dicta. Laborum minus repellendus inventore soluta sint, voluptate at itaque magnam cumque quas nihil ex nisi dolorem quis, delectus ab unde earum quod dignissimos!</p>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quam autem reiciendis asperiores facilis nesciunt quod quibusdam tempora ratione ipsum! Aliquid est voluptatibus quidem voluptatum veniam eaque similique? Ipsa, asperiores minima officia accusantium labore neque quaerat, quod, recusandae odit magni vel culpa laborum voluptates nulla quidem provident. Incidunt inventore doloremque saepe.</p>
      </div>
    </div>
  </div>
  <div class="details-story">
    <div class="tabs" role="tablist">
      <button role="tab" aria-selected="true" aria-controls="panel4" id="tab4">Cerita</button>
      <button role="tab" aria-selected="false" aria-controls="panel5" id="tab5">Author Bio</button>
    </div>
  
   
  </div>
</section>
<?php $conn->close(); ?>