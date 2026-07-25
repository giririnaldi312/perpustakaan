<?php 
// Reset template sesi buku
$_SESSION['template_buku'] = '';
?>

<main class="main-daftar">
  <div class="container-daftar">
    <div class="head">
      <h1><i class="fa-solid fa-list"></i><span>Daftar Buku</span></h1>

      <div class="search-box">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="search" name="search" id="search" placeholder="Cari buku...">
      </div>

      <div class="btn">
        <a href="?page=tambah_buku"><i class="fa-solid fa-plus"></i><span>Tambah Buku</span></a>
        <a href="?action=print_buku" id="printBtn"><i class="fa-solid fa-print"></i><span>Print Tabel</span></a>

        <button class="hapus"><i class="fa-solid fa-ellipsis-vertical"></i></button>
        <form action="?page=kelola_data" method="POST" style="display:inline;">
          <input type="hidden" name="table_buku" value="buku" readonly>
          <button type="submit" class="hapus-semua" name="reset_buku"
            onclick="return confirm('Apakah anda yakin ingin menghapus semua data buku ini?')">
            Hapus Semua
          </button>
        </form>
      </div>
    </div>

    <div class="table-container">
      <table class="table">
        <thead>
          <tr>
            <th>No</th>
            <th>ID Buku</th>
            <th>Cover Buku</th>
            <th>Judul Buku</th>
            <th>Pengarang</th>
            <th>Penerbit</th>
            <th>Tahun Terbit</th>
            <th>File Buku</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql = "SELECT * FROM buku ORDER BY id_buku ASC";
          $stmt = $conn->prepare($sql);
          $stmt->execute();
          $result = $stmt->get_result();
          $no = 1;
          $data_buku = [];

          if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
              $pdfLink = !empty($row['pdfbuku']) ? "../uploads/" . htmlspecialchars($row['pdfbuku']) : null;
              $coverPath = !empty($row['cover']) ? "../uploads/cover/" . htmlspecialchars($row['cover']) : null;
          ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['id_buku']); ?></td>

                <!-- Tampilkan cover -->
                <td class="text-center">
                  <?php if ($coverPath && file_exists($coverPath)): ?>
                    <img src="<?= $coverPath; ?>" alt="Cover" class="cover-img">
                  <?php else: ?>
                    <i style="color:#888;">Tidak ada</i>
                  <?php endif; ?>
                </td>

                <td><?= htmlspecialchars($row['judul_buku']); ?></td>
                <td><?= htmlspecialchars($row['pengarang']); ?></td>
                <td><?= htmlspecialchars($row['penerbit']); ?></td>
                <td><?= htmlspecialchars($row['tahun_terbit']); ?></td>

                <!-- File PDF -->
                <td class="text-center">
                  <?php if ($pdfLink): ?>
                    <a href="<?= $pdfLink; ?>" target="_blank" class="lihat-file">
                      <i class="fa-solid fa-file-pdf"></i> Lihat
                    </a>
                  <?php else: ?>
                    <i style="color:#888;">Tidak ada</i>
                  <?php endif; ?>
                </td>

                <!-- Tombol Aksi -->
                <td>
                  <div class="dropdown">
                    <button class="dropbtn"><i class="fa-solid fa-ellipsis"></i></button>
                    <div class="dropdown-content">
                      <form action="?page=kelola_data" method="POST">
                        <input type="hidden" name="table_buku" value="buku" readonly>
                        <button type="submit" name="editBuku" value="<?= htmlspecialchars($row['id_buku']); ?>">
                          Edit
                        </button>
                        <button type="submit" name="hapus_buku" value="<?= htmlspecialchars($row['id_buku']); ?>"
                          onclick="return confirm('Apakah anda yakin ingin menghapus data buku ini?')">
                          Hapus
                        </button>
                      </form>
                    </div>
                  </div>
                </td>
              </tr>

          <?php
              $data_buku[] = [
                'id_buku' => $row['id_buku'],
                'judul_buku' => $row['judul_buku'],
                'pengarang' => $row['pengarang'],
                'penerbit' => $row['penerbit'],
                'tahun_terbit' => $row['tahun_terbit'],
                'cover' => $row['cover'],
                'pdfbuku' => $row['pdfbuku']
              ];
            endwhile;
          else:
          ?>
            <tr>
              <td class="data-kosong" colspan="9">Data buku kosong...</td>
            </tr>
          <?php endif;

          $_SESSION['print_buku'] = $data_buku;
          $stmt->close();
          $conn->close();
          ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

<style>
  .lihat-file {
    color: #7c00fe;
    text-decoration: none;
    font-weight: 500;
  }
  .lihat-file:hover {
    text-decoration: underline;
  }
  .text-center {
    text-align: center;
  }
  .cover-img {
    width: 50px;
    height: 70px;
    object-fit: cover;
    border-radius: 5px;
    box-shadow: 0 0 3px rgba(0,0,0,0.2);
  }
</style>
