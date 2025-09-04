<?php include "header.php"; ?>
<?php 
$target_dir = "../materi/";
//Kode materi
$kelas_result = $conn->query("SELECT * FROM materi");

if (isset($_POST['submit'])) {
    $kode          = $_POST['kode_materi'];
    $nama          = $_POST['nama_materi'];
    $deskripsi     = $_POST['deskripsi'];
    $mataKuliahID  = $_POST['mata_kuliah_id'];
    $pertemuanKe   = $_POST['pertemuan_ke'];
    $tujuan        = $_POST['tujuan'];
    $referensi     = $_POST['referensi'];
    $media         = $_POST['media'];
    $linkMateri    = $_POST['link_materi'];
    $statusAktif   = $_POST['status_aktif'];

    // Handle file
    $fileName = basename($_FILES["file_path"]["name"]);
    $uploadOk = 1;
    $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $target_file = $target_dir . time() . "_" . $fileName;

    $allowedTypes = ['pdf', 'ppt', 'pptx', 'mp4', 'mov'];
    if (!empty($fileName) && !in_array($fileType, $allowedTypes)) {
        echo "File tidak valid. Hanya PDF, PPT, MP4, MOV diperbolehkan.";
        $uploadOk = 0;
    }

    if ($_FILES["file_path"]["size"] > 10000000) {
        echo "File terlalu besar. Maksimum 10MB.";
        $uploadOk = 0;
    }

    $finalFile = "";
    if (!empty($fileName) && $uploadOk == 1) {
        if (move_uploaded_file($_FILES["file_path"]["tmp_name"], $target_file)) {
            $finalFile = basename($target_file);
        } else {
            echo "Upload file gagal.";
            $uploadOk = 0;
        }
    }

    // Simpan ke database jika valid
    if ($uploadOk == 1) {
        $sql = "INSERT INTO materi (kode_materi, nama_materi, deskripsi, mata_kuliah_id, pertemuan_ke, tujuan, referensi, media, file_path, link_materi, status_aktif)
                VALUES ('$kode', '$nama', '$deskripsi', '$mataKuliahID', '$pertemuanKe', '$tujuan', '$referensi', '$media', '$finalFile', '$linkMateri', '$statusAktif')";

         if ($conn->query($sql) === TRUE) {
            $_SESSION['alert'] = "<div class='alert alert-success'>Data materi berhasil ditambahkan!</div>";
            header("Location: tampilDataMateri.php");
            exit();
        } else {
            echo "Terjadi kesalahan: " . $conn->error;
        }
    }
}
function buildOptions($table, $idField, $nameField) {
    global $conn;
    $opt = "";
    $q = $conn->query("SELECT $idField, $nameField FROM $table");
    while ($r = $q->fetch_assoc()) {
        $opt .= "<option value='{$r[$idField]}'>{$r[$nameField]}</option>";
    }
    return $opt;
}
?>

<!-- FORM TAMBAH MATERI -->
<div class="header">
  <h4>Tambah Materi Kuliah</h4>
</div>

<div class="content mt-4">
  <form method="POST" enctype="multipart/form-data" class="border p-4 rounded shadow">

    <div class="mb-3">
      <label>Kode Materi</label>
      <input type="text" name="kode_materi" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Nama Materi</label>
      <input type="text" name="nama_materi" class="form-control" required>
    </div>

     <div class="mb-3">
      <label>Mata Kuliah</label>
      <select name="mata_kuliah_id" class="form-control" required>
        <option value="">-- Pilih Mata Kuliah --</option>
        <?= buildOptions("matakuliah", "id", "namaMataKuliah") ?>
      </select>
    </div>

    <div class="mb-3">
      <label>Pertemuan Ke</label>
      <select name="pertemuan_ke" class="form-control" required>
        <option value=""></option>
        <?php for ($i = 1; $i <= 14; $i++): ?>
          <option value="<?= $i ?>"><?= $i ?></option>
        <?php endfor; ?>
      </select>
    </div>

    <div class="mb-3">
      <label>Deskripsi</label>
      <textarea name="deskripsi" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
      <label>Tujuan Pembelajaran</label>
      <textarea name="tujuan" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
      <label>Referensi</label>
      <textarea name="referensi" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
      <label>Media Pembelajaran</label>
      <select name="media" class="form-control" required>
        <option value="">-- Pilih --</option>
        <option value="eBook">Ebook</option>
        <option value="Video">Video</option>
        <option value="Video Tutorial">Video Tutorial</option>
      </select>
    </div>

    <div class="mb-3">
      <label>File Materi  (PDF, PPT, MP4, MOV)</label>
      <input type="file" name="file_path" class="form-control">
    </div>

    <div class="mb-3">
      <label>Link Materi (jika ada)</label>
      <input type="text" name="link_materi" class="form-control">
    </div>

    <div class="mb-3">
      <label>Status Aktif</label>
      <select name="status_aktif" class="form-control" required>
        <option value="">-- Pilih --</option>
        <option value="1">Aktif</option>
        <option value="0">Tidak Aktif</option>
      </select>
    </div>

   <div class="row">
        <div class="col-8"></div> <!-- Div kosong di sebelah kiri -->
         <div class="col-4 text-end"> <!-- Div berisi tombol di sebelah kanan -->
                <button type="submit" class="btn btn-primary mb-3" name="submit">Tambah Data</button>
                <button type="button" class="btn btn-secondary mb-3" onclick="window.history.back()">Kembali</button>
        </div>
    </div>
  </form>
</div>

<?php include "footer.php"; ?>