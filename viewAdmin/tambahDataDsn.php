<?php include "header.php"; ?>

<!doctype html>
<?php 
    include "../koneksi.php";

if (isset($_POST['submit'])) {
    $nama           = $_POST['nama'];
    $nid            = $_POST['nid'];
    $mata_kuliah    = $_POST['mata_kuliah'];
    $alamat         = $_POST['alamat'];

    $sql = "INSERT INTO dsn (namaDosen,NID,matakuliah,Alamat) VALUES('$nama','$nid','$mata_kuliah','$alamat')";

      if ($conn->query($sql) === TRUE) {
          $_SESSION['alert'] = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                                  Data berhasil di Tambah!
                                  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                </div>";
          $conn->close();
          header("Location: tampilDataDsn.php");
          exit();
      } else {
          $_SESSION['alert'] = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                                  Error: ".$sql." - " . $conn->error . "
                                  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                </div>";
          $conn->close();
          header("Location: tampilDataDsn.php");
          exit();
      }
    }
?>

      <!-- Header dengan Logout -->
      <div class="header">
        <h4>Tambah Data Dosen ASE10</h4>
      </div>

      <div class="content" style="margin-top: 70px;">
        <form action="" method="POST" class="border p-4 rounded shadow">
            <div class="mb-3">
            <label for="" class="form-label">Nama</label>
            <input type="nama" for="" name="nama" class="form-control" required>
            </div>

            <div class="mb-3">
            <label for="" class="form-label">NID</label>
            <input type="nid" for="" name="nid" class="form-control" required>
            </div>

            <div class="mb-3">
            <label for="" class="form-label">Mata Kuliah</label>
            <select type="mata_kuliah" for="" name="mata_kuliah" class="form-control" cols="4" required>
                <option>Database Administration</option>
                <option>Web Programming</option>
                <option>Algorithm & Basic Programming</option>
                <option>Technique Presentation</option>
                <option>Personality Development & Communication Skill</option>
            </select>
            </div>

            <div class="mb-3">
            <label for="" class="form-label">Alamat</label>
            <textarea name="alamat" id="" cols="3" class="form-control" required></textarea>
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