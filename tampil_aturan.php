<?php
include_once "config.php";

// Fungsi ubah **teks** jadi <strong>teks</strong>
function convertToBold($text) {
    return preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $text);
}
?>

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&family=Roboto&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<style>
body {
    font-family: 'Roboto', sans-serif;
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    color: #f8f9fa;
    min-height: 100vh;
    margin: 0;
    padding: 0;
}

h1, h4 {
    font-family: 'Orbitron', sans-serif;
}

.dashboard-container {
    padding: 60px 20px;
}

.card {
    background-color: #1e2a38;
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 15px;
    box-shadow: 0 0 15px rgba(0, 255, 204, 0.1);
}

.card-header {
    background-color: #00ffc8;
    color: #0f2027;
    font-family: 'Orbitron', sans-serif;
    font-weight: 700;
    font-size: 1.25rem;
    border-top-left-radius: 15px;
    border-top-right-radius: 15px;
    border-bottom: none;
}

.btn-custom-blue {
    background-color: #00ffc8;
    color: #0f2027;
    font-weight: 600;
    border-radius: 50px;
    padding: 6px 20px;
    transition: background-color 0.3s ease;
    border: none;
}
.btn-custom-blue:hover {
    background-color: #00cc9a;
    color: #fff;
}

.btn-danger {
    border-radius: 50%;
    padding: 6px 12px;
    font-size: 1.1rem;
    transition: background-color 0.3s ease;
    border: none;
}
.btn-danger:hover {
    background-color: #e53e3e;
}

.table {
    background-color: #f0f0f0 !important;
    border-radius: 10px;
    overflow: hidden;
}
.table thead {
    background-color: #00ffc8 !important;
}
.table thead th {
    color: #0f2027 !important;
    font-family: 'Orbitron', sans-serif;
    text-align: center;
    border: none !important;
}
.table tbody tr td {
    color: #000 !important;
    vertical-align: middle;
    text-align: center;
    border-color: rgba(0, 0, 0, 0.9) !important;
}
.table tbody tr td:nth-child(2),
.table tbody tr td:nth-child(3) {
    text-align: left;
    padding-left: 15px;
}
.table tbody tr:hover {
    background-color: rgba(0, 255, 200, 0.2);
    cursor: pointer;
}
.table tbody tr td:first-child {
    width: 40px;
}

</style>

<div class="container dashboard-container">
    <h1 class="text-light mb-2 text-center">EXPERT SYSTEM</h1>
    <h4 class="text-info mb-4 text-center">Manajemen Basis Aturan</h4>
    <div class="header-line mx-auto" style="border-bottom: 2px solid #00ffc8; width: 100px; margin-bottom: 30px;"></div>

    <div class="card">
        <div class="card-header"><strong>Data Basis Aturan</strong></div>
        <div class="card-body">
            <a class="btn btn-custom-blue mb-3" href="?page=aturan&action=tambah">
                <i class="fas fa-plus-circle"></i> Tambah
            </a>

            <div style="overflow-x: auto;">
            <table class="table table-bordered table-sm" id="myTable" style="min-width: 768px;">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Penyakit</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = "SELECT basis_aturan.idaturan, basis_aturan.idpenyakit,
                                penyakit.nmpenyakit, penyakit.keterangan
                            FROM basis_aturan
                            INNER JOIN penyakit ON basis_aturan.idpenyakit = penyakit.idpenyakit
                            ORDER BY nmpenyakit ASC";
                    $result = $conn->query($sql);

                    while ($row = $result->fetch_assoc()) {
                        $namaFormatted = nl2br(convertToBold($row['nmpenyakit']));
                        $ketFormatted = nl2br(convertToBold($row['keterangan']));
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $namaFormatted; ?></td>
                        <td style="text-align: justify;"><?= $ketFormatted; ?></td>
                        <td>
                            <a class="btn btn-primary btn-sm mb-1" href="?page=aturan&action=detail&id=<?= $row['idaturan']; ?>">
                                <i class="fas fa-list"></i>
                            </a>
                            <a class="btn btn-warning btn-sm mb-1" href="?page=aturan&action=update&id=<?= $row['idaturan']; ?>">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a onclick="return confirm('Yakin menghapus data ini ?')" class="btn btn-danger" href="?page=aturan&action=hapus&id=<?= $row['idaturan']; ?>">
                                <i class="fas fa-eraser"></i>
                            </a>
                        </td>
                    </tr>
                    <?php } $conn->close(); ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>

<!-- jQuery dan DataTables JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function() {
    $('#myTable').DataTable();
});
</script>
