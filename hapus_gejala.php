<?php
$idgejala = $_GET['id'];

// Hapus data terkait di tabel relasi terlebih dahulu
$sql_detail = "DELETE FROM detail_konsultasi WHERE idgejala='$idgejala'";
$conn->query($sql_detail);

// Lalu hapus gejala
$sql = "DELETE FROM gejala WHERE idgejala='$idgejala'";
if ($conn->query($sql) === TRUE) {
    header("Location:?page=gejala");
}
$conn->close();

?>