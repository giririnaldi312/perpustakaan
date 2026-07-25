<?php
// Membuat Id buku secara otomatis.
function generated_ID($conn) {
  $sql = "SELECT id_buku FROM buku ORDER BY id_buku DESC LIMIT 1";
  $result = $conn->query($sql);
  
  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $lasID = $row['id_buku'];
    $num = (intval(substr($lasID, 1))) + 1;
    $new_ID = "A" . str_pad($num, 3, "0", STR_PAD_LEFT);
  } else {
    $new_ID = "A001";
  }
  return $new_ID;
}
$new_ID = generated_ID($conn);


// Memasukkan data buku ke database. 
if (isset($_POST['simpan'])) {
  $idBuku = trim($_POST['idBuku']);
  $judulBuku = trim($_POST['judulBuku']);
  $pengarang = trim($_POST['pengarang']);
  $penerbit = trim($_POST['penerbit']);
  $tahunTerbit = trim($_POST['tahunTerbit']);

  // Ambil file cover
  $cover = $_FILES['cover']['name'];
  $coverTmp = $_FILES['cover']['tmp_name'];
  $coverFolder = __DIR__ . "/../../uploads/cover/" . basename($cover);

  // Ambil file PDF
  $pdfbuku = $_FILES['pdfbuku']['name'];
  $pdfTmp = $_FILES['pdfbuku']['tmp_name'];
  $pdfFolder = __DIR__ . "/../../uploads/" . basename($pdfbuku);

  // Validasi input
  if (empty($idBuku) || empty($judulBuku) || empty($pengarang) || empty($penerbit) || empty($tahunTerbit) || empty($pdfbuku) || empty($cover)) {
    echo "<script>alert('Harap isi semua bidang input dan unggah file cover serta file PDF!');</script>";
  } else {
    $cek_sql = "SELECT * FROM buku WHERE judul_buku = ?  AND pengarang = ? AND penerbit = ? AND tahun_terbit = ?";
    $stmt = $conn->prepare($cek_sql);
    $stmt->bind_param('ssss', $judulBuku, $pengarang, $penerbit, $tahunTerbit);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
      echo "<script>alert('Data Buku tersebut telah terdaftar!')</script>";
    } else {
      if ($tahunTerbit < 1901 || $tahunTerbit > 2155) {
        echo "<script>alert('Mohon masukkan tahun terbit yang valid!');</script>";
      } else {
        // Upload cover terlebih dahulu
        if (move_uploaded_file($coverTmp, $coverFolder)) {
          // Lalu upload PDF
          if (move_uploaded_file($pdfTmp, $pdfFolder)) {
            $sql = "INSERT INTO buku (id_buku, judul_buku, pengarang, penerbit, tahun_terbit, cover, pdfbuku) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('sssssss', $idBuku, $judulBuku, $pengarang, $penerbit, $tahunTerbit, $cover, $pdfbuku);

            if ($stmt->execute()) {
              echo "<script>alert('Data buku berhasil ditambah!');</script>";
            } else {
              echo "<script>alert('Data buku gagal ditambah');</script>";
            }

            echo "<script>window.location.href = '?page=daftar_buku';</script>";
            $stmt->close();
            exit;
          } else {
            echo "<script>alert('Gagal mengunggah file PDF!');</script>";
          }
        } else {
          echo "<script>alert('Gagal mengunggah cover buku!');</script>";
        }
      }
    }
  }
}
$conn->close();
?>

<div class="tBukuWrapper">
  <h1><i class="fa-solid fa-circle-plus"></i> <span>Tambah Buku</span></h1>
  <form action="" method="POST" enctype="multipart/form-data">
    <ul>
      <li>
        <div class="box-label">
          <label for="idBuku">ID Buku </label>
        </div>
        <span>:</span>
        <div class="box-input">
          <input type="text" name="idBuku" id="idBuku" value="<?= $new_ID; ?>" readonly>
        </div>
      </li>

      <li>
        <div class="box-label">
          <label for="judulBuku">Judul Buku </label>
        </div>
        <span>:</span>
        <div class="box-input">
          <input type="text" name="judulBuku" id="judulBuku" placeholder="Judul Buku" required>
        </div>
      </li>

      <li>
        <div class="box-label">
          <label for="pengarang">Pengarang </label>
        </div>
        <span>:</span>
        <div class="box-input">
          <input type="text" name="pengarang" id="pengarang" placeholder="Nama Pengarang" required>
        </div>
      </li>

      <li>
        <div class="box-label">
          <label for="penerbit">Penerbit </label>
        </div>
        <span>:</span>
        <div class="box-input">
          <input type="text" name="penerbit" id="penerbit" placeholder="Penerbit" required>
        </div>
      </li>

      <li>
        <div class="box-label">
          <label for="tahunTerbit">Tahun Terbit</label>
        </div>
        <span>:</span>
        <div class="box-input">
          <input type="number" name="tahunTerbit" id="tahunTerbit" placeholder="Tahun Terbit" inputmode="numeric" required>
        </div>
      </li>

      <!-- Input cover buku -->
      <li>
        <div class="box-label">
          <label for="cover">Cover Buku</label>
        </div>
        <span>:</span>
        <div class="box-input">
          <input type="file" name="cover" id="cover" accept="image/*" required>
        </div>
      </li>

      <!-- Input PDF buku -->
      <li>
        <div class="box-label">
          <label for="pdfbuku">File PDF Buku</label>
        </div>
        <span>:</span>
        <div class="box-input">
          <input type="file" name="pdfbuku" id="pdfbuku" accept="application/pdf" required>
        </div>
      </li>
    </ul>

    <div class="btn">
      <button class="simpan" type="submit" name="simpan" value="simpan">Simpan</button>
      <button type="reset" class="reset">Reset</button>
    </div>
  </form>
</div>
