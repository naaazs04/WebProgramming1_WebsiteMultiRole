<?php
session_start();
include "../koneksi.php";

// Set headers for Excel file
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=jadwal_data.csv");

$output = fopen("php://output", "w");

// Write the headers row
fputcsv($output, ["nama_kelas", "namaMataKuliah", "namaDosen", "nama_hari", "nama_ruangan", "semester", "tahun_ajaran"]);

//Fetch data from the table
$sql = "SELECT  a.id,
                b.nama_kelas,
                c.namaMataKuliah,
                d.namaDosen,
                e.nama_hari,
                f.jam_mulai,
                f.jam_selesai,
                g.nama_ruangan,
                a.semester,
                a.tahun_ajaran
                FROM jadwal_kuliah a
                LEFT JOIN kelas b ON a.id_kelas = b.id
                LEFT JOIN matakuliah c ON a.id_matkul = c.id
                LEFT JOIN dsn d ON a.id_dosen = d.id
                LEFT JOIN hari e ON a.id_hari = e.id
                LEFT JOIN jam_kuliah f ON a.id_jam_kuliah = f.id
                LEFT JOIN ruangan g ON a.id_ruangan = g.id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
}

fclose($output);
$conn->close();

exit;
?>