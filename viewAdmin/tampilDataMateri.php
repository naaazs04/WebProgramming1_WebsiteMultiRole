<?php 
include "header.php"; 
?>

<!-- Header dengan Logout -->
<div class="header">
    <h4>Data Materi ASE10</h4>
</div>

<!-- Body Content -->
<div class="content" style="margin-top: 70px;">
    <!-- <h1 class='text-center'>Data Mahasiswa ASE10</h1> -->
    <?php
    if (isset($_SESSION['alert'])) {
        echo $_SESSION['alert']; // Display the alert message
        unset($_SESSION['alert']); // Remove message after displaying
    }
    ?>
    <form action="cetakDataMateri.php" method="POST">
        <button type="submit" class="btn-primary float-end"><i class="fa fa-print"></i> Export Data</button>
    </form>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Kode</th>
                <th>Nama Materi</th>
                <th>Pertemuan</th>
                <th>Mata Kuliah</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                // Query JOIN antara tabel materi dan mata kuliah
                $sql = "SELECT a.id, a.kode_materi, a.nama_materi, a.pertemuan_ke, a.mata_kuliah_id, b.namaMataKuliah, a.status_aktif 
                        FROM materi a
                        LEFT JOIN matakuliah b ON a.mata_kuliah_id = b.id";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    $i = 1;
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<th scope='row'>".$i++."</th>";
                        echo "<td>".$row['kode_materi']."</td>"; 
                        echo "<td>".$row['nama_materi']."</td>";
                        echo "<td>Pertemuan ke-".$row['pertemuan_ke']."</td>";
                        echo "<td>".$row['namaMataKuliah']."</td>";
                        $status = $row['status_aktif'] == 1 ? "Aktif" : "Tidak Aktif";
                        echo "<td>$status</td>";
                        echo "<td>
                                <a href='ubahDataMateri.php?id=".$row['id']."'>
                                    <button class='btn btn-primary btn-sm'>Ubah</button></a> | 
                                <a href='prosesHapusMateri.php?id=".$row['id']."' 
                                 onclick=\"return confirm('Yakin ingin menghapus?')\" 
                                 class='btn btn-danger btn-sm'>Hapus</a>
                              </td>";
                        echo "</tr>";
                    }
                }    
            ?>
        </tbody>
    </table>
    <a href="tambahDataMateri.php"><button type="button" class="form-control btn btn-success mb-3" name="submit">Tambah Data</button></a>
</div>

<?php include "footer.php"; ?>