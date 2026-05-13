<?php
include_once "config.php";

// Fungsi ubah **teks** jadi <strong>teks</strong>
function convertToBold($text) {
    return preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $text);
}
?>

<!-- Head style dan font -->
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
    text-align: center !important;
    vertical-align: middle;  /* biar vertikalnya juga rata tengah */
    color: #0f2027 !important;
    font-family: 'Orbitron', sans-serif;
    border: none !important;
}
.table tbody tr td {
    color: #000 !important;
    vertical-align: middle;
    text-align: center;
    border-color: rgba(0, 0, 0, 0.9) !important;
}
.table tbody tr td:nth-child(2) {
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

.btn-warning i.fas, 
.btn-danger i.fas {
    font-size: 1.2rem !important;
}

.btn-sm {
    padding: 8px 9px !important;
    font-size: 1.2rem !important;
}
.table td, .table th {
    white-space: normal !important;
    word-wrap: break-word;
    max-width: 300px; /* Batasi max-width untuk kolom panjang */
}

/* Tambahan responsif agar card tidak overflow di layar kecil */
@media (max-width: 576px) {
    .card {
        margin: 0 -10px;
    }

    .dashboard-container {
        padding: 30px 0px;
    }

    .table {
        font-size: 14px;
    }

    .btn-custom-blue {
        padding: 4px 10px;
        font-size: 0.9rem;
    }
}
.table-fixed {
    table-layout: fixed;
    width: 100%;
}
.table-fixed th,
.table-fixed td {
    overflow-wrap: break-word;
    word-wrap: break-word;
    word-break: break-word;
    white-space: normal;
}
</style>

<div class="container dashboard-container">
    <h1 class="text-light mb-2 text-center">EXPERT SYSTEM</h1>
    <h4 class="text-info mb-4 text-center">Manajemen Data Penyakit</h4>
    <div class="header-line mx-auto" style="border-bottom: 2px solid #00ffc8; width: 100px; margin-bottom: 30px;"></div>

    <div class="card">
        <div class="card-header"><strong>Data Penyakit</strong></div>
        <div class="card-body">
            <a class="btn btn-custom-blue mb-3" href="?page=penyakit&action=tambah">
                <i class="fas fa-plus-circle"></i> Tambah
            </a>

            <div class="overflow-auto">
            <table class="table table-bordered table-sm" id="myTable" style="min-width: 768px;">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Penyakit</th>
                        <th>Keterangan</th>
                        <th>Solusi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $no=1;
                    $sql = "SELECT * FROM penyakit ORDER BY nmpenyakit ASC";
                    $result = $conn->query($sql);
                    while($row = $result->fetch_assoc()) {
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td style="word-break: break-word; text-align: left;"><?= $row['nmpenyakit']; ?></td>
                        <td style="word-break: break-word; text-align: justify;"><?= nl2br(convertToBold($row['keterangan'])); ?></td>
                        <td style="word-break: break-word; text-align: justify;"><?= nl2br(convertToBold($row['solusi'])); ?></td>
                        <td>
                            <a class="btn btn-sm btn-warning mb-1" href="?page=penyakit&action=update&id=<?= $row['idpenyakit']; ?>">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a onclick="return confirm('Yakin menghapus data ini?')" class="btn btn-danger" href="?page=penyakit&action=hapus&id=<?= $row['idpenyakit']; ?>">
                                <i class="fas fa-trash-alt"></i>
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

<!-- Script DataTables -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function() {
    $('#myTable').DataTable();
});
</script>
