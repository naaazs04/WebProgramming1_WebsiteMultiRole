<?php include "header.php"; ?>

<!doctype html>
<?php 
    //session_start();
    include "../koneksi.php";

    // Ambil ID dosen yang akan diubah
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $query = "SELECT * FROM matakuliah WHERE id = '$id'";
        $result = $conn->query($query);
        $row = $result->fetch_assoc();
    }

    if (isset($_POST['update'])) {
        $mata_kuliah    = $_POST['namaMataKuliah'];
        $desk           = $_POST['deskripsi'];

        $sql = "UPDATE matakuliah SET  namaMataKuliah='$mata_kuliah', deskripsi='$desk' WHERE id='$id'";

        if ($conn->query($sql) === TRUE) {
            $_SESSION['alert'] = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                                    Data berhasil Di ubah!
                                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                  </div>";
            $conn->close();
            header("Location: tampilDataMatkul.php");
            exit();
        } else {
            $_SESSION['alert'] = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                                    Error: ".$sql." - " . $conn->error . "
                                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                  </div>";
            $conn->close();
            header("Location: tampilDataMatkul.php");
            exit();
        }
    }

?>

    <div class="header">
        <h4>Ubah Data Mata Kuliah ASE10</h4>
    </div>
    <div class="content" style="margin-top: 70px;">
        <form method="POST" class="border p-4 rounded shadow">
            <div class="mb-3">
                <label for="" class="form-label">Mata Kuliah</label>
                <select name="namaMataKuliah" class="form-control" cols="4" required>
                    <option value="Database Administration" <?php if($row['namaMataKuliah'] == 'Database Administration') echo 'selected'; ?>>Database Administration</option>
                    <option value="Web Programming" <?php if($row['namaMataKuliah'] == 'Web Programming') echo 'selected'; ?>>Web Programming</option>
                    <option value="Algorithm & Basic Programming" <?php if($row['namaMataKuliah'] == 'Algorithm & Basic Programming') echo 'selected'; ?>>Algorithm & Basic Programming</option>
                    <option value="Technique Presentation" <?php if($row['namaMataKuliah'] == 'Technique Presentation') echo 'selected'; ?>>Technique Presentation</option>
                    <option value="Personality Development & Communication Skill" <?php if($row['namaMataKuliah'] == 'Personality Development & Communication Skill') echo 'selected'; ?>>Personality Development & Communication Skill</option>
                </select>

            </div>
            <div class="mb-3">
            <label for="" class="form-label">Deskripsi</label>
            <textarea name="deskripsi" id="" cols="4" class="form-control" required><?php echo $row['deskripsi']; ?></textarea>
            </div>
            <button type="submit" class="btn btn-warning" name="update">Update Data</button>
        </form>
    </div>

   <?php include "footer.php"; ?>