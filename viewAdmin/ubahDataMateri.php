<?php include "header.php"; ?>
<!doctype html>
<?php
$target_dir = "../materi/";

// Ambil ID mahasiswa yang akan diubah
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $query = "SELECT * FROM materi WHERE id = '$id'";
        $result = $conn->query($query);
        $row = $result->fetch_assoc();
    }

// PROSES UPDATE
if (isset($_POST['update'])) {
    $kode           = $_POST['kode_materi'];
    $nama           = $_POST['nama_materi'];
    $deskripsi      = $_POST['deskripsi'];
    $mataKuliahID   = $_POST['mata_kuliah_id'];
    $pertemuanKe    = $_POST['pertemuan_ke'];
    $tujuan         = $_POST['tujuan'];
    $referensi      = $_POST['referensi'];
    $media          = $_POST['media'];
    $linkMateri     = $_POST['link_materi'];
    $statusAktif    = $_POST['status_aktif'];

    $fileSimpan = $row['file_path']; // Default: pakai file lama

    // Jika user upload file baru
    if (!empty($_FILES['file_path']['name'])) {
        $fileName = basename($_FILES["file_path"]["name"]);
        $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedTypes = ['pdf', 'ppt', 'pptx', 'mp4', 'mov'];

        if (!in_array($fileType, $allowedTypes)) {
            echo "File tidak didukung. Hanya PDF, PPT, MP4, MOV diperbolehkan.";
            exit();
        }

        if ($_FILES["file_path"]["size"] > 10000000) {
            echo "File terlalu besar (maks 10MB).";
            exit();
        }

        $newFile = time() . "_" . $fileName;
        $target_file = $target_dir . $newFile;

        if (move_uploaded_file($_FILES["file_path"]["tmp_name"], $target_file)) {
            $fileSimpan = $newFile;
        } else {
            echo "Gagal upload file.";
            exit();
        }
    }

    // Update ke database
    $sql = "UPDATE materi SET 
        kode_materi='$kode',
        nama_materi='$nama',
        deskripsi='$deskripsi',
        mata_kuliah_id='$mataKuliahID',
        pertemuan_ke='$pertemuanKe',
        tujuan='$tujuan',
        referensi='$referensi',
        media='$media',
        file_path='$fileSimpan',
        link_materi='$linkMateri',
        status_aktif='$statusAktif'
        WHERE id='$id'";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['alert'] = "<div class='alert alert-success'>Perubahan data materi berhasil disimpan!</div>";
        header("Location: tampilDataMateri.php");
        exit();
    } else {
        echo "Gagal update: " . $conn->error;
    }
}
?>

<!-- FORM UBAH DATA MATERI -->
<div class="header">
  <h4>Ubah Materi Kuliah</h4>
</div>

<div class="content mt-4">
  <form method="POST" enctype="multipart/form-data" class="border p-4 rounded shadow">

    <div class="mb-3">
      <label>Kode Materi</label>
      <input type="text" name="kode_materi" class="form-control" value="<?php echo $row['kode_materi']; ?>" required>
    </div>

    <div class="mb-3">
      <label>Nama Materi</label>
      <input type="text" name="nama_materi" class="form-control" value="<?php echo $row['nama_materi']; ?>" required>
    </div>

     <div class="mb-3">
      <label>Mata Kuliah</label>
      <select name="mata_kuliah_id" class="form-control" required>
        <option value=""></option>
        <?php
        $mataKuliahQuery = $conn->query("SELECT * FROM matakuliah");
        while ($mk = $mataKuliahQuery->fetch_assoc()) {
            $selected = ($row['mata_kuliah_id'] == $mk['id']) ? "selected" : "";
            echo "<option value='{$mk['id']}' $selected>{$mk['namaMataKuliah']}</option>";
        }
       ?>
      </select>
    </div>

    <div class="mb-3">
      <label>Pertemuan Ke</label>
      <select name="pertemuan_ke" class="form-control" required>
        <option value=""></option>
        <?php for ($i = 1; $i <= 14; $i++): ?>
          <option value="<?= $i ?>" <?= ($row['pertemuan_ke'] == $i) ? 'selected' : '' ?>><?= $i ?></option>
        <?php endfor; ?>
      </select>
    </div>

    <div class="mb-3">
      <label>Deskripsi</label>
      <textarea name="deskripsi" class="form-control" required><?php echo $row['deskripsi']; ?></textarea>
    </div>

    <div class="mb-3">
      <label>Tujuan Pembelajaran</label>
      <textarea name="tujuan" class="form-control" required><?php echo $row['tujuan']; ?></textarea>
    </div>

    <div class="mb-3">
      <label>Referensi</label>
      <textarea name="referensi" class="form-control" required><?php echo $row['referensi']; ?></textarea>
    </div>

    <div class="mb-3">
      <label>Media Pembelajaran</label>
      <select name="media" class="form-control" required>
        <option value="eBook" <?php if($row['media'] == 'eBook') echo 'selected'; ?>>Ebook</option>
        <option value="Video" <?php if($row['media'] == 'Video') echo 'selected'; ?>>Video</option>
        <option value="Video Tutorial" <?php if($row['media'] == 'Video Tutorial') echo 'selected'; ?>>Video Tutorial</option>
      </select>
    </div>

    <div class="mb-3">
      <label>Ganti File Materi (jika ingin mengganti)</label>
      <input type="file" name="file_path" class="form-control">
      <p>File saat ini: 
        <a href="../materi/<?= $row['file_path']; ?>" target="_blank">Lihat</a>
      </p>
      <input type="hidden" name="file_path_lama" value="<?= $row['file_path']; ?>">
    </div>

    <div class="mb-3">
      <label>Link Materi (jika ada)</label>
      <input type="text" name="link_materi" class="form-control" value="<?php echo $row['link_materi']; ?>">
    </div>

    <div class="mb-3">
      <label>Status Aktif</label>
      <select name="status_aktif" class="form-control" required>
       <option value="1" <?php if($row['status_aktif'] == '1') echo 'selected'; ?>>Aktif</option>
       <option value="0" <?php if($row['status_aktif'] == '0') echo 'selected'; ?>>Tidak Aktif</option>
      </select>
    </div>
    <button type="submit" class="btn btn-warning" name="update">Update Data</button>
  </form>
</div>

  
<?php include "footer.php"; ?>