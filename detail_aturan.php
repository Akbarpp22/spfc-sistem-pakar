<?php
include_once "config.php";

// Fungsi konversi **teks** menjadi <strong>teks</strong>
function convertToBold($text) {
    return preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $text);
}

// Cek apakah ID tersedia
if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger'>ID Aturan tidak ditemukan.</div>";
    exit;
}

$idaturan = $_GET['id'];

// Ambil data penyakit dan keterangan
$sql = "SELECT 
            basis_aturan.idaturan,
            basis_aturan.idpenyakit,
            penyakit.nmpenyakit,
            penyakit.keterangan
        FROM basis_aturan 
        INNER JOIN penyakit ON basis_aturan.idpenyakit = penyakit.idpenyakit 
        WHERE basis_aturan.idaturan = '$idaturan'";
$result = $conn->query($sql);
$firstRow = $result->fetch_assoc();

// Ambil data gejala terkait
$sqlGejala = "SELECT detail_basis_aturan.idaturan, detail_basis_aturan.idgejala, gejala.nmgejala
            FROM detail_basis_aturan
            INNER JOIN gejala ON detail_basis_aturan.idgejala = gejala.idgejala
            WHERE detail_basis_aturan.idaturan = '$idaturan'";
$resultGejala = $conn->query($sqlGejala);
?>

<!-- CSS dan font dari halaman users -->
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&family=Roboto&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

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

.btn-custom-danger {
    background-color: #e53e3e;
    color: #fff;
    font-weight: 600;
    border-radius: 50px;
    padding: 6px 20px;
    transition: background-color 0.3s ease;
    border: none;
}
.btn-custom-danger:hover {
    background-color: #c53030;
}

/* Tabel styling */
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
    text-align: left;
    border: none !important;
}
.table tbody tr td {
    color: #000 !important;
    vertical-align: middle;
    text-align: left;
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
</style>

<div class="container dashboard-container">
    <h1 class="text-light mb-2 text-center">EXPERT SYSTEM</h1>
    <h4 class="text-info mb-4 text-center">Detail Basis Aturan</h4>
    <div class="header-line mx-auto" style="border-bottom: 2px solid #00ffc8; width: 100px; margin-bottom: 30px;"></div>

    <div class="card">
        <div class="card-header"><strong>Detail Halaman Basis Aturan</strong></div>
        <div class="card-body">
            
            <div class="form-group">
                <label>Nama Penyakit</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($firstRow['nmpenyakit']) ?>" readonly>
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <div class="form-control" style="height: auto; min-height: 100px; background-color: #f8f9fa;">
                    <?= nl2br(convertToBold(htmlspecialchars($firstRow['keterangan']))) ?>
                </div>
            </div>

            <label>Tabel Gejala-Gejala Penyakit:</label>
            <div style="overflow-x: auto;">
                <table class="table table-bordered" >
                    <thead>
                        <tr>
                            <th style="width: 50px;">No.</th>
                            <th style="width: 100%;">Nama Gejala</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $resultGejala->data_seek(0);
                        while ($gejala = $resultGejala->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>$no</td>";
                            echo "<td>" . htmlspecialchars($gejala['nmgejala']) . "</td>";
                            echo "</tr>";
                            $no++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <a class="btn btn-custom-danger mt-3" href="?page=aturan">Kembali</a>
        </div>
    </div>
</div>

<?php $conn->close(); ?>
