<?php include "header.php"; ?>

<!doctype html>
<?php 
    //session_start();
    include "../koneksi.php";

    // Ambil ID dosen yang akan diubah
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $query = "SELECT * FROM dsn WHERE id = '$id'";
        $result = $conn->query($query);
        $row = $result->fetch_assoc();
    }

    if (isset($_POST['update'])) {
        $nama           = $_POST['nama'];
        $nid           = $_POST['nid'];
        $mata_kuliah  = $_POST['mata_kuliah'];
        $alamat         = $_POST['alamat'];

        $sql = "UPDATE dsn SET namaDosen='$nama', NID='$nid', matakuliah='$mata_kuliah', Alamat='$alamat' WHERE id='$id'";

        if ($conn->query($sql) === TRUE) {
            $_SESSION['alert'] = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                                    Data berhasil Di ubah!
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

    <div class="header">
        <h4>Ubah Data Dosen ASE10</h4>
    </div>

    <div class="content" style="margin-top: 70px;">
        <form method="POST" class="border p-4 rounded shadow">
            <div class="mb-3">
                <label for="" class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" value="<?php echo $row['namaDosen']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">NID</label>
                <input type="text" name="nid" class="form-control" maxlength="12" value="<?php echo $row['NID']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Mata Kuliah</label>
                <select name="mata_kuliah" class="form-control" cols="4" required>
                    <option value="Database Administration" <?php if($row['matakuliah'] == 'Database Administration') echo 'selected'; ?>>Database Administration</option>
                    <option value="Web Programming" <?php if($row['matakuliah'] == 'Web Programming') echo 'selected'; ?>>Web Programming</option>
                    <option value="Algorithm & Basic Programming" <?php if($row['matakuliah'] == 'Algorithm & Basic Programming') echo 'selected'; ?>>Algorithm & Basic Programming</option>
                    <option value="Technique Presentation" <?php if($row['matakuliah'] == 'Technique Presentation') echo 'selected'; ?>>Technique Presentation</option>
                    <option value="Personality Development & Communication Skill" <?php if($row['matakuliah'] == 'Personality Development & Communication Skill') echo 'selected'; ?>>Personality Development & Communication Skill</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" required><?php echo $row['Alamat']; ?></textarea>
            </div>
            <button type="submit" class="btn btn-warning" name="update">Update Data</button>
        </form>
    </div>

   <?php include "footer.php"; ?>