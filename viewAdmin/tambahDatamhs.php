<?php include "header.php"; ?>
<!doctype html>
<?php 
    $target_dir = "../uploads/";
    //Kode kelas
    $kelas_result = $conn->query("SELECT * FROM kelas");

    if (isset($_POST['submit'])) {
      $nama           = $_POST['nama'];
      $nipd           = $_POST['nipd'];
      $kelas_id       = $_POST['kelas_id'];
      $tanggal_lahir  = $_POST['tanggalLahir'];
      $alamat         = $_POST['Alamat'];
      $photoProfile   = $_POST['photoProfile'];
 
      // handle gambar
      $fileName = basename($_FILES["photoProfile"]["name"]);
      $uploadOk = 1;
      $imageFileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
      $target_file = $target_dir . $nama . "." .$imageFileType;

      // Check if file is an actual image
      $check = getimagesize($_FILES["photoProfile"]["tmp_name"]);
      if ($check !== false) {
        $uploadOk = 1; 
      } else {
        echo "File yang di Upload bukan berupa Gambar.";
        $uploadOk = 0;
      }

      // Check file size
      if ($_FILES["photoProfile"]["size"] > 5000000) {
        echo "Maaf, File Terlalu Besar.";
        $uploadOk = 0;
      }

      // Allow certain file formats
    if (!in_array($imageFileType, ["jpg", "png", "jpeg", "gif"])) {
      echo "Maaf, Hanya JPG, JPEG, PNG & GIF format yang diperbolehkan.";
      $uploadOk = 0;
  }

  // Process upload
  if ($uploadOk == 1) {
    if (move_uploaded_file($_FILES["photoProfile"]["tmp_name"], $target_file)) {
        $photoProfile = $nama.".".$imageFileType;
        $sql = "INSERT INTO mhs (namaMhs,NIPD,tanggalLahir,kelas_id,Alamat,photoProfile)
        VALUES('$nama','$nipd','$tanggal_lahir','$kelas_id','$alamat','$photoProfile')";
    } else {
        echo "Maaf, Terjadi Kesalahan Ketika upload Photo Anda.";
    }
}
// end handle gambar

      if ($conn->query($sql) && TRUE) {
          $_SESSION['alert'] = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                                  Data berhasil di Tambah!
                                  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                </div>";
          $conn->close();
          header("Location: tampilDatamhs.php");
          exit();
      } else {
          $_SESSION['alert'] = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                                  Error: ".$sql." - " . $conn->error . "
                                  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                </div>";
          $conn->close();
          header("Location: tampilDatamhs.php");
          exit();
      }
    }
    function buildOptions($table, $idField, $nameField) {
      global $conn;
      $options = "";
      $query = "SELECT $idField, $nameField FROM $table";
      $res = $conn->query($query);
      while ($r = $res->fetch_assoc()) {
        $options .= "<option value='".$r[$idField]."'>".$r[$nameField]."</option>";
      }
      return $options;
    }
?>

      <!-- Header dengan Logout -->
      <div class="header">
        <h4>Tambah Data Mahasiswa ASE10</h4>
      </div>

        <div class="content" style="margin-top: 70px;">
            <form action="" method="POST" class="border p-4 rounded shadow" enctype="multipart/form-data">
              <div class="mb-3">
                <label for="" class="form-label">Nama</label>
                <input type="text" for="" name="nama" class="form-control" required>
              </div>

              <div class="mb-3">
                <label for="" class="form-label">NIPD</label>
                <input type="text" for="" name="nipd" class="form-control" maxlength="12" required>
              </div>

              <div class="mb-3">
              <label for="" class="form-label">Kelas</label>
              <select name="kelas_id" class="form-control" required>
                  <option value="">-- Pilih Kelas --</option>
                  <?= buildOptions("kelas", "id", "nama_kelas"); ?>
              </select>
              </div>

              <div class="mb-3">
                <label for="" class="form-label">Tanggal Lahir</label>
                <input type="date" for="" name="tanggalLahir" class="form-control" max="2011-12-31" required>
              </div>

              <div class="mb-3">
                <label for="" class="form-label">Alamat</label>
                <textarea name="Alamat" id="" col="3" class="form-control" required></textarea>
              </div>

              <div class="mb-3">
                <label for="" class="form-label">Photo Profile</label>
                <input name="photoProfile" type="file" class="form-control" required>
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