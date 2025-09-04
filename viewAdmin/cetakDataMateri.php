<?php
session_start();
include "../koneksi.php";

// Set headers for Excel file
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=materi_data.csv");

$output = fopen("php://output", "w");

// Write the headers row
fputcsv($output, ["id","kode_materi", "nama_materi", "pertemuan_ke", "mata_kuliah_id", "namaMataKuliah","status_aktif"]);

//Fetch data from the table
$sql = "SELECT a.id, a.kode_materi, a.nama_materi, a.pertemuan_ke, a.mata_kuliah_id, b.namaMataKuliah, a.status_aktif 
        FROM materi a
        LEFT JOIN matakuliah b ON a.mata_kuliah_id = b.id";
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